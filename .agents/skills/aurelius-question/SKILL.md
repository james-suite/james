<!-- aurelius-skill: version=1.2.0; sha256=6a1a2368e8e4a279 -->
---
name: aurelius-question
description: Create, update, or validate a question (Question) page in an Aurelius documentation site.
---

# Question

Scaffold a new page matching the declared schema with `aurelius new question <id> --site <dir> --title "<Title>"`. Inspect live schema/rules anytime with `aurelius schema --site <dir> --json` (or MCP `aurelius_schema`).

## Fields

- `status` (required): open | blocked | closed
- `blocks`
- `closes_when`
- `closed_by`

## Status transitions

- `open` -> `blocked`, `closed`
- `blocked` -> `open`, `closed`
- `closed` -> (terminal)

## Expected sections

## Question
## Options
## Resolution

## Invariants

- When `status` is `closed`, frontmatter `closed_by` must point to an existing decision or document `id` (`question-missing-resolution`).
- Remove all `<!-- TODO: ... -->` markers before committing (`unfilled-template`).

## Validation

Run `aurelius check --site <dir> --json` (or `--strict` to fail on warnings) after editing. Common issues for typed pages: `type-missing-field`, `type-invalid-value`, `type-missing-section`, `unfilled-template`.
