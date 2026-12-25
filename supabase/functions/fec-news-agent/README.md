# FEC autonomous news agent (development)

This function currently runs in **dry-run only**. It does not publish, upload images, modify Supabase tables, send notifications or enable Cron.

## Configuration
Set Edge Function secrets server-side (never commit values):
- FEC_NEWS_AGENT_SECRET: random secret of at least 32 characters; caller sends it as x-fec-agent-secret.
- FEC_NEWS_SOURCES: JSON array of explicitly approved RSS/Atom sources, e.g. [{"name":"Example","feed":"https://example.org/feed","primary":false}]. Use only verified Nigerian education sources; do not use this example in production.
- GEMINI_API_KEY: server-side Gemini API key. Confirm cost and quotas before enabling.
- FEC_NEWS_MODEL: optional model override; defaults to gemini-2.5-flash.

Only configure feeds you trust: source URLs are fetched by the function and redirects are disabled. Use dedicated, stable feed endpoints. This first version requires exact normalized headlines across two sources unless a source is explicitly marked primary. That is deliberately conservative and can miss stories. The model receives only feed summaries, not full article text, so it must reject insufficient evidence. Review dry-run results before live publication is implemented.

## Before production
1. Verify source feeds and primary-source status.
2. Add full-text evidence retrieval with domain restrictions, semantic event deduplication and cross-source corroboration.
3. Add image generation with clearly labelled editorial illustrations, signed Cloudinary upload, retries and verified delivery.
4. Add atomic idempotent publishing to existing public.news with private run records and a unique event key.
5. Add bounded retries, monitoring, alerts and tests.
6. Configure scheduler authentication and Supabase Vault; only then enable Cron. See https://supabase.com/docs/guides/functions/schedule-functions.
7. Test against existing website rendering and keep MCP routes unchanged.

Do not deploy this function as a public endpoint. Configure gateway authentication and a separate agent secret before any invocation. No credentials belong in GitHub.
