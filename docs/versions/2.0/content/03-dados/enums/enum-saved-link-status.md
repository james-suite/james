---
id: enum-saved-link-status
title: Enum — SavedLinkStatus
description: Valores e invariantes propostos de SavedLinkStatus.
type: enum-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, enums, migrations, links-ler-depois, migration-25-links
source_refs:
updated: 2026-12-21
---

## Contrato proposto

| Case | Valor persistido | Significado |
| --- | --- | --- |
| `Unread` | `unread` | Salvo para ler depois |
| `Read` | `read` | Marcado como lido |
| `Archived` | `archived` | Arquivado |

## Regras e transições

Arquivar ou marcar como lido preserva URL, título, tags e nota. Reabrir para `unread` não apaga `read_at` histórico se houver necessidade de consulta.
