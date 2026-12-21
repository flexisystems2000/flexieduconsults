# Flexi Educational Consult OAuth Connector — deployment checklist

## Public endpoints

The OAuth server and user consent page live on the existing PHP website:

- Consent page: `https://flexieduconsult.com.ng/connect.php`
- Authorization endpoint: `/oauth-authorize.php`
- Token endpoint: `/oauth-token.php`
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

The PHP host must support PHP 8+ (the connector uses typed properties/return types and `array_is_list`) and outbound HTTPS access to Firebase Identity Toolkit, Google OAuth token service, and Firestore REST API.

## Firebase / Firestore

1. Confirm Firebase Authentication is enabled for the existing Flexi project.
2. Confirm the website's Firebase Auth domain is authorized in Firebase Authentication settings.
3. Ensure the service account has permission to read and write the Firestore collections used by the connector.
4. The connector stores registered clients in `oauthClients`, one-time authorization codes in `oauthCodes`, and hashed access-token records in `oauthTokens`.
5. Never expose `FIREBASE_SERVICE_ACCOUNT_JSON` or a confidential client secret in a public frontend.

## Registering a third-party Agent

1. Sign in to the F.E.CAdminpanel with an account that has the existing Firestore `admins/{uid}` record (or is in the configured connector-admin allowlist).
2. Open **Connected Platforms**.
3. Register the Agent's name, optional HTTPS logo URL, exact HTTPS callback URL(s), and only the scopes it needs.
4. Give the approved operator the generated public `client_id` and the exact registered callback URL. Public/browser/mobile Agents must use Authorization Code + PKCE with S256; they do not receive a client secret.
5. Test with a real Flexi user account. The user must sign in on the official Flexi website, review the requested permissions, and explicitly connect the Agent.

## OAuth flow

The Agent redirects the user to `/connect.php` with `response_type=code`, `client_id`, exact `redirect_uri`, `scope`, unpredictable `state`, and a PKCE S256 `code_challenge`. The consent page redirects unauthenticated users to the existing `/login.php` and returns them to the original consent request after login. On approval, the connector redirects to the registered callback with a short-lived, single-use authorization code and the original state.

The Agent exchanges the code at `/oauth-token.php` using the original redirect URI and PKCE verifier. Access tokens are bearer tokens and expire after one hour. API data is always restricted to the Flexi UID associated with the token. Use `/oauth-revoke.php` to revoke a token.

## Deployment caution

The public website repository contains PHP and must be deployed to a PHP-capable host. The existing Render service previously inspected was configured as Node.js; do not deploy these PHP files to that Node service without a deliberate runtime migration. Updating GitHub does not itself deploy the PHP website unless its configured host is connected to this repository.
