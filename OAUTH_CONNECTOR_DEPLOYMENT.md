# Flexi Educational Consult OAuth Connector — deployment checklist

## Public endpoints

The OAuth server and user consent page live on the existing PHP website:

- Consent page: `https://flexieduconsult.com.ng/connect.php`
- Authorization endpoint: `/oauth-authorize.php`
- Token endpoint: `/oauth-token.php`
- Dynamic Client Registration endpoint: `/oauth-register.php`
- User data endpoint: `/oauth-api.php`
- Revocation endpoint: `/oauth-revoke.php`
- Platform lookup: `/oauth-client-info.php`
- Admin API: `/oauth-admin-api.php`

The static admin interface is hosted separately:

- Admin panel: `https://flexisystems2000.github.io/F.E.CAdminpanel/`
- Platform management page: `https://flexisystems2000.github.io/F.E.CAdminpanel/oauth-admin.html`

## PHP host configuration

Configure these values in the environment of the PHP host that serves `flexieduconsult.com.ng`:

- `FIREBASE_SERVICE_ACCOUNT_JSON`: the Firebase service-account JSON for project `waec2026jamb2027`. Keep the private key server-side; never put it in GitHub Pages or browser JavaScript.
- `FLEXI_OAUTH_ADMIN_EMAILS` or `FLEXI_OAUTH_ADMIN_UIDS` (recommended): comma-separated email addresses or Firebase UIDs permitted to register and manage Agents. When either explicit allowlist is configured, it is authoritative.
- `FLEXI_OAUTH_ALLOWED_ORIGINS` (optional): comma-separated exact browser origins. If unset, the PHP helper allows only `https://flexisystems2000.github.io` for the static admin panel.

The PHP helper can also authorize administrators from the existing Firestore `admins/{uid}` records when neither explicit admin allowlist is configured. This matches the existing F.E.CAdminpanel login check.

The PHP host must support PHP 8.1+ and outbound HTTPS access to Firebase Identity Toolkit, Google OAuth token service, and Firestore REST API.

## Firebase / Firestore

1. Confirm Firebase Authentication is enabled for the existing Flexi project.
2. Confirm the website's Firebase Auth domain is authorized in Firebase Authentication settings.
3. Ensure the service account has permission to read and write the Firestore collections used by the connector.
4. The connector stores registered clients in `oauthClients`, one-time authorization codes in `oauthCodes`, and hashed access-token records in `oauthTokens`.
5. Never expose `FIREBASE_SERVICE_ACCOUNT_JSON` or a confidential client secret in a public frontend.

## Client registration methods

FEC supports both Client ID Metadata Documents (CIMD) and OAuth 2.0 Dynamic Client Registration (DCR):

- **Prefer CIMD** when a client supports it. The client supplies its HTTPS metadata-document URL as `client_id`; FEC validates the document and its callback URLs.
- **DCR fallback** is available at `POST https://flexieduconsult.com.ng/oauth-register` for clients that require RFC 7591 registration. Send a JSON object containing `client_name`, `redirect_uris`, and optionally `scope`, `grant_types`, `response_types`, `token_endpoint_auth_method`, and `application_type`.
- DCR issues public client IDs only. It does not issue client secrets. Clients must use Authorization Code + PKCE (S256).
- DCR accepts exact HTTPS callback URLs and HTTP loopback callbacks (`localhost`, `127.0.0.1`, or `[::1]`). It rejects wildcard callbacks, URL credentials, query strings and fragments.
- Allowed scopes are `profile:read`, `results:read`, and `attempts:read`. If omitted, all three are requested; clients should request only what they need.
- Registered clients are stored in the same Firestore `oauthClients` collection used by the existing admin-registered platforms. Their IDs can be disabled through the existing platform-management process.

DCR is retained for backwards compatibility with clients that do not support CIMD. The current MCP specification prefers CIMD and marks DCR as deprecated for new integrations.

## OAuth flow

The Agent redirects the user to `/connect.php` with `response_type=code`, `client_id`, exact `redirect_uri`, `scope`, unpredictable `state`, and a PKCE S256 `code_challenge`. The consent page uses the existing Flexi sign-in and explicit user-consent flow. On approval, the connector redirects to the registered callback with a short-lived, single-use authorization code and the original state.

The Agent exchanges the code at `/oauth-token.php` using the original redirect URI and PKCE verifier. Access tokens are bearer tokens and expire after one hour. API data is always restricted to the Flexi UID associated with the token. Use `/oauth-revoke.php` to revoke a token.

## Deployment caution

The public website repository contains PHP and must be deployed to a PHP-capable host. The existing Render service previously inspected was configured as Node.js; do not deploy these PHP files to that Node service without a deliberate runtime migration. Updating GitHub does not itself deploy the PHP website unless its configured host is connected to this repository.

## MCP endpoint

The MCP integration remains on the same website (no separate subdomain or database):

- MCP Streamable HTTP endpoint: `https://flexieduconsult.com.ng/mcp`
- OAuth authorization endpoint: `https://flexieduconsult.com.ng/oauth-authorize`
- OAuth token endpoint: `https://flexieduconsult.com.ng/oauth-token`
- OAuth client registration endpoint: `https://flexieduconsult.com.ng/oauth-register`
- OAuth authorization-server metadata: `https://flexieduconsult.com.ng/.well-known/oauth-authorization-server`
- Protected-resource metadata: `https://flexieduconsult.com.ng/.well-known/oauth-protected-resource/mcp`

The MCP endpoint exposes three read-only tools: `get_my_profile`, `get_my_results`, and `get_my_cbt_attempts`. Each tool requires its matching read scope. All tools are bound to the Firebase UID inside the FEC access token; they do not accept a student UID or arbitrary student identifier.

### ChatGPT and other MCP clients

1. Deploy this branch to the existing PHP host for `flexieduconsult.com.ng`. GitHub commits alone do not publish the PHP endpoints.
2. Configure the MCP server URL as `https://flexieduconsult.com.ng/mcp` and select OAuth.
3. Leave advanced OAuth settings alone when the client discovers server metadata automatically.
4. Clients that support CIMD can use their own HTTPS client metadata URL. Clients that require DCR can POST their registration metadata to the advertised `registration_endpoint`.
5. The user signs in on the existing FEC website, reviews requested permissions, and explicitly connects the client.
6. Test profile, results and CBT attempts with a test student account first.

The FEC authorization server binds access tokens to `https://flexieduconsult.com.ng/mcp`. The MCP tools are read-only; no tool can edit student records, change marks, or access another student's UID. The Firebase service-account private key remains exclusively in the PHP host environment.

Runtime requirement: PHP 8.1+.
