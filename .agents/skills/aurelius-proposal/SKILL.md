<!-- aurelius-skill: version=1.2.0; sha256=7f4c58f71006a45c -->
---
name: aurelius-proposal
description: Create, update, or validate a proposal (Proposal (RFC/Pitch)) page in an Aurelius documentation site.
---

# Proposal (RFC/Pitch)

Scaffold a new page matching the declared schema with `aurelius new proposal <id> --site <dir> --title "<Title>"`. Inspect live schema/rules anytime with `aurelius schema --site <dir> --json` (or MCP `aurelius_schema`).

## Fields

- `status` (required): draft | review | approved | rejected
- `appetite`

## Status transitions

- `draft` -> `review`, `rejected`
- `review` -> `approved`, `rejected`, `draft`
- `approved` -> (terminal)
- `rejected` -> (terminal)

## Expected sections

## Motivation
## Drawbacks
## Alternatives
## No-gos

## Invariants

- Keep `Drawbacks`, `Alternatives`, and `No-gos` filled before moving past `draft` (`type-missing-section`, `unfilled-template`).

## Validation

Run `aurelius check --site <dir> --json` (or `--strict` to fail on warnings) after editing. Common issues for typed pages: `type-missing-field`, `type-invalid-value`, `type-missing-section`, `unfilled-template`.
