---
id: enum-procedure-step-status
title: Enum — ProcedureStepStatus
description: Valores e invariantes propostos de ProcedureStepStatus.
type: enum-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, enums, migrations, procedimentos-burocraticos, migration-24-procedures
source_refs:
updated: 2026-12-21
---

## Contrato proposto

| Case | Valor persistido | Significado |
| --- | --- | --- |
| `Pending` | `pending` | Passo ainda não iniciado |
| `InProgress` | `in_progress` | Em andamento |
| `Done` | `done` | Concluído |
| `Skipped` | `skipped` | Dispensado ou não aplicável |

## Regras e transições

Alteração manual apenas, sem workflow engine nem transições automáticas. Reabrir um passo preserva o histórico em auditoria.
