# FEC autonomous news agent (development)

This function defaults to **dry-run**. The branch contains opt-in live publication code, but nothing has been deployed or enabled. Dry-run does not upload images, modify Supabase tables, send notifications or enable Cron.

## Configuration
Set Edge Function secrets server-side (never commit values):
- FEC_NEWS_AGENT_SECRET: random secret of at least 32 characters; caller sends it as x-fec-agent-secret.
- FEC_NEWS_SOURCES: JSON array of approved HTML/RSS/Atom sources, e.g. [{"name":"Example","feed":"https://example.org/feed","primary":false}]. Use only verified Nigerian education sources; do not use this example in production.
- GEMINI_API_KEY: server-side Gemini API key. Confirm cost and quotas before enabling.
- FEC_NEWS_MODEL: optional model override; defaults to gemini-2.5-flash.\n- FEC_NEWS_IMAGE_MODEL: optional image model; defaults to gemini-2.5-flash-image.\n- CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY, CLOUDINARY_API_SECRET: server-side signed upload credentials.\n- FEC_NEWS_LIVE: only set to true after testing and applying the reviewed SQL. Default is dry-run.

Only configure feeds you trust: source URLs are fetched by the function and redirects are disabled. The example source list is not production-verified. Use dedicated, stable feed endpoints. This first version requires exact normalized headlines across two sources unless a source is explicitly marked primary. That is deliberately conservative and can miss stories. The agent retrieves full article evidence from the configured source host before drafting. HTML discovery requires dated article markup; sites without it need a source-specific adapter. Review dry-run results before live publication is implemented.

## Before production
1. Verify source feeds and primary-source status.
2. Validate each source against live markup, implement robots.txt compliance and source-specific selectors where required, and strengthen semantic event deduplication. Current matching uses exact normalized headlines, source URL hashes and existing article titles; it can miss differently worded reports of the same event.
3. Test image generation and signed Cloudinary uploads end-to-end. Illustrations must not be presented as photographs of actual events.
4. Review and test ../news-agent/publishing.sql against a non-production database. It provides atomic insertion into existing public.news and a private event ledger, without changing existing news columns. Add monitoring and stronger duplicate detection.
5. Add bounded retries, monitoring and alerts; run the included Deno tests and end-to-end tests.
6. Configure scheduler authentication and Supabase Vault; only then enable Cron. See https://supabase.com/docs/guides/functions/schedule-functions.
7. Test against existing website rendering and keep MCP routes unchanged.

The hybrid reader is conservative: inaccessible pages, missing dates and cross-host redirects are rejected. It does not bypass access restrictions. Do not deploy this function as a public endpoint. Configure gateway authentication and a separate agent secret before any invocation. No credentials belong in GitHub.
