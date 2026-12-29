---
id: migration-24-procedures
title: Migration 24 — Procedimentos burocráticos e janela de aviso
description: Contrato lógico de tabelas e campo leve de antecedência para processos em etapas, sem workflow engine.
type: migration-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, migrations, modelo-de-dados, enums, procedimentos-burocraticos, assinaturas, enum-procedure-step-status, migration-02-records, migration-09-recurrences, migration-17-calendar, migration-22-documents
source_refs:
updated: 2026-12-21
---

## `procedures`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, record_id` | Dono e identidade vinculável. |
| `title, due_on, notes, archived_at` | Nome do processo (ex.: renovação de CNH), prazo opcional e arquivamento. |
| `related_record_id` | Alvo opcional (veículo, imóvel, documento ou pessoa) no mesmo usuário. |

## `procedure_steps`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, procedure_id, position` | Sequência ordenada do procedimento. |
| `title, status, due_on, completed_at` | Nome do passo, [ProcedureStepStatus](doc:enum-procedure-step-status), data opcional e conclusão. |
| `document_id, calendar_event_id, notes` | Documento comprobatório ([Migration 22](doc:migration-22-documents)) e evento de agenda ([Migration 17](doc:migration-17-calendar)) opcionais. |

## Campo leve `notice_window_days`

| Tabela alvo | Contrato |
| --- | --- |
| `financial_recurrences` ([Migration 09](doc:migration-09-recurrences)) | Inteiro positivo nullable: dias de antecedência para alertar antes da renovação ou prazo de cancelamento. |
| `documents` ([Migration 22](doc:migration-22-documents)) | Inteiro positivo nullable: dias de antecedência antes de `expires_on`. |

Em garantias de patrimônio, o mesmo campo leve entra junto da [Migration 28](doc:migration-28-asset-extensions).

## Integridade, índices e comportamento

- **Sem workflow engine:** `procedure_steps` não guarda expressões condicionais, transições automáticas nem grafos.
- Concluir um passo não altera estado do registro vinculado, não quita pagamento e não gera protocolo externo.
- Índice por `(user_id, procedure_id, position)` em `procedure_steps` e `(user_id, due_on)` em `procedures`.

## Conversão do James 1.x

Módulo novo. Sem tabelas equivalentes no 1.x.

## Componentes previstos

CreateProcedure; ReorderProcedureSteps; UpdateProcedureStepStatus; NoticeWindowAlertQuery.
