/**
 * Server-side image upload for the autonomous FEC news agent.
 * Never import this module into browser-facing code.
 */
export type CloudinaryConfig = {
  cloudName: string;
  apiKey: string;
  apiSecret: string;
};

export async function uploadNewsImage(
  bytes: Uint8Array,
  mime: string,
  articleKey: string,
  config: CloudinaryConfig,
): Promise<string> {
  if (!["image/jpeg", "image/png", "image/webp"].includes(mime)) {
    throw new Error("Unsupported news image format");
  }
  if (bytes.byteLength === 0 || bytes.byteLength > 8 * 1024 * 1024) {
    throw new Error("News image must be between 1 byte and 8 MiB");
  }
  if (!/^[a-f0-9]{64}$/.test(articleKey)) {
    throw new Error("Expected a SHA-256 article key");
  }
  if (!/^[a-zA-Z0-9_-]+$/.test(config.cloudName)) {
    throw new Error("Invalid Cloudinary cloud name");
  }
  const validMagic = mime === "image/png" ? [137,80,78,71,13,10,26,10].every((v,i)=>bytes[i]===v) : mime === "image/jpeg" ? bytes[0]===255&&bytes[1]===216&&bytes[2]===255 : bytes.length>=12&&String.fromCharCode(...bytes.slice(0,4))==="RIFF"&&String.fromCharCode(...bytes.slice(8,12))==="WEBP";
  if (!validMagic) throw new Error("Image bytes do not match declared format");
  const timestamp = Math.floor(Date.now() / 1000);
  const publicId = `fec-news/${articleKey}`;
  const params = {
    overwrite: "false",
    public_id: publicId,
    timestamp: String(timestamp),
  };
  const canonical = Object.entries(params)
    .sort(([a], [b]) => a < b ? -1 : a > b ? 1 : 0)
    .map(([k, v]) => `${k}=${v}`)
    .join("&");
  const signatureBytes = await crypto.subtle.digest(
    "SHA-1",
    new TextEncoder().encode(canonical + config.apiSecret),
  );
  const signature = Array.from(new Uint8Array(signatureBytes))
    .map((b) => b.toString(16).padStart(2, "0")).join("");
  const form = new FormData();
  form.set("file", new Blob([Uint8Array.from(bytes).buffer], { type: mime }));
  for (const [key, value] of Object.entries(params)) form.set(key, value);
  form.set("api_key", config.apiKey);
  form.set("signature", signature);
  const response = await fetch(
    `https://api.cloudinary.com/v1_1/${config.cloudName}/image/upload`,
    { method: "POST", body: form, signal: AbortSignal.timeout(30000) },
  );
  if (!response.ok) {
    throw new Error(`Cloudinary upload failed: HTTP ${response.status}`);
  }
  const data = await response.json();
  const url = new URL(data.secure_url);
  if (url.protocol !== "https:" || url.hostname !== "res.cloudinary.com" || !url.pathname.startsWith("/"+config.cloudName+"/image/upload/") ||
      data.public_id !== publicId) {
    throw new Error("Unexpected Cloudinary upload response");
  }
  return url.toString();
}
