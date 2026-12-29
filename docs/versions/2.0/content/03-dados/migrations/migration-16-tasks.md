---
id: migration-16-tasks
title: Migration 16 — Tarefas, checklists e listas de compras
description: Contrato lógico de tabelas, FKs, índices e conversão: tarefas, checklists e listas de compras.
type: migration-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, migrations, modelo-de-dados, enums, agenda-tarefas, componentes-tecnicos
source_refs:
updated: 2026-12-07
---

## `tasks`

| Campo ou grupo | Contrato |
| --- | --- |
| `record_id, title, status, due_at, completed_at` | TaskStatus e marcos; prazo opcional. |
| `related_record_id, maintenance_plan_id` | Alvo autorizado e plano de manutenção opcional. A FK maintenance_plan_id é uma extensão criada após o pacote 15, quando veículos estiver habilitado. |
| `priority, notes` | Prioridade validada e contexto. |

## `checklist_templates / checklist_template_items`

| Campo ou grupo | Contrato |
| --- | --- |
| `name, revision / template_id, position, label, requires_reason` | Modelo versionado; executar clona os itens. |

## `checklists / checklist_items`

| Campo ou grupo | Contrato |
| --- | --- |
| `task_id, template_revision / checklist_id, position, label, status` | Instância com labels congelados e ChecklistItemStatus. |
| `completed_at, completed_by_user_id, reason` | Histórico de conferência; reabertura auditada. |

## `shopping_lists / shopping_list_items`

| Campo ou grupo | Contrato |
| --- | --- |
| `record_id, title, is_default, archived_at` | Lista principal (`is_default = true`, única ativa por espaço) e listas separadas por contexto/loja/evento. |
| `place_id, party_id, related_record_id` | Vínculos opcionais (extensão após pacotes 03/13 quando disponíveis) para loja preferencial ou compromisso/viagem. |
| `shopping_list_id, position, name, quantity, unit, notes` | Item com texto livre, quantidade/unidade opcionais e ordenação explícita. |
| `product_id, status, bought_at` | Vínculo opcional a `Product` (extensão após pacote 21); estado (`pending`, `bought`, `cancelled`) sem criar transação financeira. |

## Integridade, índices e comportamento

- Concluir tarefa registra o estado de organização. A ação explícita Registrar serviço e concluir cria o evento real e atualiza tarefa/checklist na mesma operação autorizada.
- Marcar item em `shopping_list_items` como comprado (`bought`) não cria transação financeira nem altera saldo; cada espaço mantém no máximo uma lista padrão ativa (`is_default = true`).
- Template alterado não muda checklist já executado. Item não aplicável pode exigir motivo.
- Índices por espaço/status/prazo; relógio usa timezone da pessoa e persiste instantes UTC.

## Conversão do James 1.x

Sem tabelas equivalentes no 1.x. Criar tarefas de migração somente por decisão, sem notificações externas automáticas.

## Componentes previstos

CreateChecklistFromTemplate; CompleteTask; CompleteMaintenanceTask; ReopenChecklistItem; AddShoppingListItem; ToggleShoppingListItem; CreateShoppingList.
