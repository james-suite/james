# Standards

Recommendations, not enforced rules. Nothing here blocks a push, a
force-push, or a rollback — the maintainer's judgment wins over this file.
These are the habits that keep the repositories readable.

## Commits

- Conventional commits style: `feat:`, `fix:`, `docs:`, `chore:`,
  `refactor:`, `test:`.
- One subject per commit when practical; describe what and why, not how.
- Never commit secrets, tokens, `.env` files, or personal data.

## Branches

- `master` (or `main`) is the working branch; direct commits are fine for
  the maintainer.
- Use a branch for larger or risky work, and for anything an AI agent
  produces before review.
- Delete branches after merging when they are done.

## Pull requests

- One subject per PR, with what changes, why, and how to test.
- Screenshot or video when a screen changes.
- Tests passing before merge, whenever the repository has tests.

## Issues

- Bug and feature forms exist for a reason: reproduction steps and the
  problem before the solution.
- Questions go to Discussions.

## Avoid

- Force-pushing over someone else's work without telling them.
- Rewriting published history that other people may have pulled, except
  for the maintainer's own rollback when needed.
- Giant mixed commits that cannot be reverted in parts.
- Committing generated files, dependencies, or local configuration.
