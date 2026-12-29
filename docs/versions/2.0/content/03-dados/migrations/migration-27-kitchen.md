---
id: migration-27-kitchen
title: Migration 27 — Cozinha e despensa
description: Contrato lógico de tabelas para receita viva com versões, plano de refeições e despensa frouxa.
type: migration-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, migrations, modelo-de-dados, enums, cozinha-despensa, enum-pantry-item-status, migration-02-records, migration-16-tasks
source_refs:
updated: 2026-12-21
---

## `recipes`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, record_id` | Dono e identidade vinculável. |
| `title, current_revision_id, archived_at` | Nome da receita e ponteiro para a versão atual exibida no topo. |

## `recipe_revisions`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, recipe_id, version_number` | Histórico datado; `UNIQUE(recipe_id, version_number)`. |
| `ingredients_text, steps_text, note` | Ingredientes, preparo e anotação do preparo. |
| `prepared_on, created_at` | Data do preparo/versão; versões antigas permanecem imutáveis. |

## `meal_plan_entries`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, planned_on, meal_slot` | Data civil e refeição do dia. |
| `recipe_id, custom_title, notes` | Referência opcional a `recipes` ou texto livre. |

## `pantry_items`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, name, status, notes` | Item da despensa frouxa com [PantryItemStatus](doc:enum-pantry-item-status) (`in_stock`, `running_low`, `out_of_stock`). Sem coluna de estoque exato em gramas. |
| `updated_at` | Última revisão manual do estado. |

## Integridade, índices e comportamento

- Lista de compras reutiliza `shopping_lists` e `shopping_list_items` ([Migration 16](doc:migration-16-tasks)); nenhuma tabela paralela de lista é criada aqui.
- Salvar um novo preparo cria uma nova linha em `recipe_revisions` e atualiza `recipes.current_revision_id`.
- Alterar `pantry_items` nunca cria transação financeira nem dá baixa automática em listas de compras.
- Índices por `(user_id, planned_on)` em `meal_plan_entries` e `(user_id, status)` em `pantry_items`.

## Conversão do James 1.x

Módulo novo. Sem tabelas equivalentes no 1.x.

## Componentes previstos

SaveRecipeRevision; PlanMeal; UpdatePantryItemStatus; SuggestShoppingListFromPantry.
