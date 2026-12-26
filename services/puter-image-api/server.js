"use strict";

const http = require("node:http");
const crypto = require("node:crypto");
const { init } = require("@heyputer/puter.js/src/init.cjs");
const sharp = require("sharp");

const PORT = Number(process.env.PORT || 10000);
const AUTH_SECRET = process.env.FEC_NEWS_AGENT_SECRET || "";
const PUTER_AUTH_TOKEN = process.env.PUTER_AUTH_TOKEN || "";
const MODEL = process.env.PUTER_IMAGE_MODEL || "gpt-image-2.6-flare";
const MAX_PROMPT = 1000;
const MAX_IMAGE_BYTES = 8 * 1024 * 1024;
const MAX_REQUEST_BYTES = 16 * 1024;
const WINDOW_MS = 60_000;
const RATE_LIMIT = 12;
const requests = new Map();

function json(res, status, payload) {
  const body = Buffer.from(JSON.stringify(payload));
  res.writeHead(status, {
    "content-type": "application/json; charset=utf-8",
    "content-length": body.length,
    "cache-control": "no-store",
    "x-content-type-options": "nosniff"
  });
  res.end(body);
}

function authorized(req) {
  if (!AUTH_SECRET || AUTH_SECRET.length < 32) return false;
  const value = req.headers.authorization || "";
  if (!value.startsWith("Bearer ")) return false;
  const supplied = Buffer.from(value.slice(7));
  const expected = Buffer.from(AUTH_SECRET);
  return supplied.length === expected.length && crypto.timingSafeEqual(supplied, expected);
}

function allowed(req) {
  const key = req.socket.remoteAddress || "unknown";
  const now = Date.now();
  const recent = (requests.get(key) || []).filter(t => now - t < WINDOW_MS);
  if (recent.length >= RATE_LIMIT) {
    requests.set(key, recent);
    return false;
  }
  recent.push(now);
  requests.set(key, recent);
  if (requests.size > 2000) {
    for (const [ip, times] of requests) {
      if (!times.length || now - times[times.length - 1] >= WINDOW_MS) requests.delete(ip);
    }
  }
  return true;
}

async function readJson(req) {
  const chunks = [];
  let size = 0;
  for await (const chunk of req) {
    size += chunk.length;
    if (size > MAX_REQUEST_BYTES) throw new Error("Request body too large");
    chunks.push(chunk);
  }
  return JSON.parse(Buffer.concat(chunks).toString("utf8"));
}

async function imageBytes(imageResult) {
  const source = imageResult && imageResult.src ? String(imageResult.src) : String(imageResult || "");
  if (!source) throw new Error("Puter returned an empty image result");

  if (source.startsWith("data:")) {
    const match = source.match(/^data:image\/(?:png|jpeg|webp);base64,([A-Za-z0-9+/=]+)$/i);
    if (!match) throw new Error("Puter returned an unsupported data URL");
    const bytes = Buffer.from(match[1], "base64");
    if (!bytes.length || bytes.length > MAX_IMAGE_BYTES) throw new Error("Image size is outside allowed limits");
    return bytes;
  }

  let url;
  try { url = new URL(source); } catch { throw new Error("Puter returned an invalid image URL"); }
  if (url.protocol !== "https:") throw new Error("Puter image URL must use HTTPS");

  const response = await fetch(url, { signal: AbortSignal.timeout(45_000), redirect: "error" });
  if (!response.ok) throw new Error("Could not retrieve the generated image");
  const type = (response.headers.get("content-type") || "").toLowerCase();
  if (!type.startsWith("image/")) throw new Error("Puter image URL did not return an image");
  const declared = Number(response.headers.get("content-length") || 0);
  if (declared > MAX_IMAGE_BYTES) throw new Error("Generated image exceeds the size limit");
  const bytes = Buffer.from(await response.arrayBuffer());
  if (!bytes.length || bytes.length > MAX_IMAGE_BYTES) throw new Error("Generated image size is invalid");
  return bytes;
}

async function generate(prompt) {
  if (!PUTER_AUTH_TOKEN) throw new Error("Puter authentication is not configured");
  const puter = init(PUTER_AUTH_TOKEN);
  const result = await Promise.race([
    puter.ai.txt2img(prompt, { model: MODEL, aspect_ratio: "16:9" }),
    new Promise((_, reject) => setTimeout(() => reject(new Error("Puter image generation timed out")), 110_000))
  ]);
  const original = await imageBytes(result);
  const jpeg = await sharp(original, { limitInputPixels: 40_000_000 })
    .rotate()
    .resize({ width: 1600, height: 900, fit: "inside", withoutEnlargement: true })
    .jpeg({ quality: 88, mozjpeg: true })
    .toBuffer();
  if (!jpeg.length || jpeg.length > MAX_IMAGE_BYTES || jpeg[0] !== 0xff || jpeg[1] !== 0xd8 || jpeg[2] !== 0xff) {
    throw new Error("Image conversion failed validation");
  }
  return jpeg;
}

const server = http.createServer(async (req, res) => {
  const url = new URL(req.url, "http://localhost");

  if (req.method === "GET" && url.pathname === "/health") {
    return json(res, 200, { ok: true, service: "fec-puter-image-api", sdk: "@heyputer/puter.js", model: MODEL });
  }

  if (req.method !== "POST" || url.pathname !== "/generate") {
    return json(res, 404, { ok: false, error: "Not found" });
  }
  if (!authorized(req)) return json(res, 401, { ok: false, error: "Unauthorized" });
  if (!allowed(req)) return json(res, 429, { ok: false, error: "Rate limit exceeded" });

  try {
    const body = await readJson(req);
    const prompt = typeof body.prompt === "string" ? body.prompt.trim() : "";
    if (!prompt || prompt.length > MAX_PROMPT) {
      return json(res, 400, { ok: false, error: "Prompt must contain 1–1000 characters" });
    }
    const bytes = await generate(prompt);
    return json(res, 200, { mime: "image/jpeg", image: bytes.toString("base64") });
  } catch (error) {
    const message = error && error.message ? error.message : "Image generation failed";
    const status = message.includes("too large") ? 413 : 502;
    console.error("[image-generation]", message);
    return json(res, status, { ok: false, error: message });
  }
});

server.requestTimeout = 130_000;
server.headersTimeout = 135_000;
server.listen(PORT, "0.0.0.0", () => {
  console.log("FEC Puter image API listening on " + PORT);
});
