---
id: enum-media-status
title: Enum — MediaStatus
description: Valores e invariantes propostos de MediaStatus.
type: enum-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, enums, migrations, midia-jogos, migration-26-media
source_refs:
updated: 2026-12-21
---

## Contrato proposto

| Case | Valor persistido | Significado |
| --- | --- | --- |
| `Planned` | `planned` | Na lista para ver, ler ou jogar |
| `InProgress` | `in_progress` | Em andamento |
| `Completed` | `completed` | Concluído |
| `Dropped` | `dropped` | Abandonado |

## Regras e transições

Transição livre pela pessoa. Nova visita a um item já concluído cria nova entrada datada em `media_entries` sem sobrescrever a avaliação anterior.
