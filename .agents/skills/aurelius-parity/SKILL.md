<!-- aurelius-skill: version=1.2.0; sha256=448d4e39f919c10e -->
---
name: aurelius-parity
description: Review and synchronize out-of-date translations flagged by Aurelius parity checks (i18n).
---

# Translation parity

This site does not declare `i18n` in `site.config.json` yet. Once enabled, mirror documents under `content/<locale>/` with matching `id` and `{#anchor}` IDs.

## Diagnostic codes

Run `aurelius check --site <dir> --json` (or MCP `aurelius_check`) to inspect:
- `i18n-missing-translation` — page missing in a secondary locale (falls back to default locale at build time; use `i18n: source-only` when intentional).
- `i18n-stale-section` — source section changed since last sync in `.aurelius/i18n-lock.json`.
- `i18n-heading-id-mismatch` — heading anchors `{#id}` differ between locales.
- `i18n-draft-translation` — never set `draft: true` on a translation.
- `i18n-orphan-translation` — translated page has no matching source document.

## Commands

- `aurelius i18n sync --site <dir> --doc <id> --locale <locale> [--section <sec>]` after updating a translation.
- `aurelius i18n ack --site <dir> --doc <id> [--section <sec>]` to absorb typo or formatting edits in the source without re-translating.

## Glossary terms

Keep terminology aligned with `site.config.json` glossary entries: `settlement`, `transaction`, `recurrence`, `invoice`, `party`.
