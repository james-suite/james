<!-- aurelius-skill: version=1.2.0; sha256=52f9d881c55692a8 -->
---
name: aurelius-decision
description: Create, update, or validate a decision (Decision (ADR)) page in an Aurelius documentation site.
---

# Decision (ADR)

Scaffold a new page matching the declared schema with `aurelius new decision <id> --site <dir> --title "<Title>"`. Inspect live schema/rules anytime with `aurelius schema --site <dir> --json` (or MCP `aurelius_schema`).

## Fields

- `status` (required): proposed | accepted | deprecated | superseded
- `date`
- `supersedes`
- `superseded_by`

## Status transitions

- `proposed` -> `accepted`, `deprecated`
- `accepted` -> `deprecated`, `superseded`
- `deprecated` -> (terminal)
- `superseded` -> (terminal)

## Expected sections

## Context
## Decision
## Consequences

## Invariants

- When `status` is `superseded`, frontmatter `superseded_by` must point to an existing document `id` (`decision-missing-supersession`).
- Remove all `<!-- TODO: ... -->` markers before committing (`unfilled-template`).

## Validation

Run `aurelius check --site <dir> --json` (or `--strict` to fail on warnings) after editing. Common issues for typed pages: `type-missing-field`, `type-invalid-value`, `type-missing-section`, `unfilled-template`.
