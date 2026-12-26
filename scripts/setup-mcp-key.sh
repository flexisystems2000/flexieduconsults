#!/usr/bin/env bash
set -euo pipefail
umask 077
tmp=$(mktemp)
trap 'rm -f "$tmp"' EXIT
openssl genpkey -algorithm Ed25519 -out "$tmp"
private=$(openssl pkey -in "$tmp" -noout -text | sed -n '/priv:/,/pub:/p' | sed '1d;$d' | tr -d ' :\n')
public=$(openssl pkey -in "$tmp" -pubout -outform DER | tail -c 32 | base64 -w0)
if [[ ! "$private" =~ ^[0-9a-f]{64}$ ]]; then echo "Key extraction failed; nothing saved." >&2; exit 1; fi
if gh secret list --repo flexisystems2000/flexieduconsults | grep -q '^MCP_PRIVATE_KEY'; then
  echo "MCP_PRIVATE_KEY already exists. Refusing to replace it." >&2
  exit 1
fi
printf '%s' "$private" | gh secret set MCP_PRIVATE_KEY --repo flexisystems2000/flexieduconsults
unset private
echo "Private key saved. Add this TXT value to HostAfrica:"
echo "v=MCPv1; k=ed25519; p=$public"
