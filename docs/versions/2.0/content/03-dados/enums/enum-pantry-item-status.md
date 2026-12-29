---
id: enum-pantry-item-status
title: Enum — PantryItemStatus
description: Valores e invariantes propostos de PantryItemStatus.
type: enum-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, enums, migrations, cozinha-despensa, migration-27-kitchen
source_refs:
updated: 2026-12-21
---

## Contrato proposto

| Case | Valor persistido | Significado |
| --- | --- | --- |
| `InStock` | `in_stock` | Tenho |
| `RunningLow` | `running_low` | Acabando |
| `OutOfStock` | `out_of_stock` | Acabou |

## Regras e transições

Representa despensa frouxa, sem quantidade exata em gramas. Mudar para `running_low` ou `out_of_stock` pode sugerir inclusão em `shopping_lists`, sem alterar compras nem finanças automaticamente.
