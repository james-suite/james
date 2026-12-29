---
id: enum-reservation-kind
title: Enum — ReservationKind
description: Valores e invariantes propostos de ReservationKind.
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
| `Lodging` | `lodging` | Hospedagem |
| `Transport` | `transport` | Passagem, aluguel de carro ou deslocamento |
| `Activity` | `activity` | Passeio ou atividade agendada |
| `Ticket` | `ticket` | Ingresso |
| `Other` | `other` | Outro tipo de reserva |

## Regras e transições

Classificação leve da reserva. Não gera lançamento financeiro nem check-in automático.
