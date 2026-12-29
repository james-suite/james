---
id: enum-trip-mode
title: Enum — TripMode
description: Valores e invariantes propostos de TripMode.
type: enum-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, enums, migrations, viagens-reservas, migration-23-viagens-reservas
source_refs:
updated: 2026-12-21
---

## Contrato proposto

| Case | Valor persistido | Significado |
| --- | --- | --- |
| `Light` | `light` | Carona ou bate-volta |
| `Full` | `full` | Viagem longa com roteiro e reservas opcionais |

## Regras e transições

O modo apenas orienta a densidade da interface; alterar de `light` para `full` preserva data, veículo, destino e rateios já vinculados.
