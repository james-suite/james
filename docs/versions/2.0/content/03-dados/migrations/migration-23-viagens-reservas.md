---
id: migration-23-viagens-reservas
title: Migration 23 — Viagens e reservas
description: Contrato lógico de tabelas, FKs, índices e invariantes: viagens, roteiro opcional e reservas.
type: migration-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, migrations, modelo-de-dados, enums, viagens-reservas, enum-trip-mode, enum-reservation-kind, migration-02-records, migration-06-transactions, migration-15-vehicles, migration-22-documents
source_refs:
updated: 2026-12-21
---

## `trips`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, record_id` | Dono e identidade vinculável para tags, notas e anexos. |
| `title, mode, starts_on, ends_on` | Nome, [TripMode](doc:enum-trip-mode) (`light` ou `full`) e período civil opcional. |
| `destination, vehicle_id, notes, archived_at` | Destino textual, veículo opcional (FK após pacote 15) e ciclo de vida. |

## `trip_itinerary_items`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, trip_id, day_on, position` | Item opcional do roteiro dia a dia, ordenado dentro da viagem. |
| `title, place_id, notes` | Descrição curta e lugar opcional (FK após pacote 13). |

## `reservations`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, record_id, trip_id` | Identidade própria; `trip_id` é opcional para reserva avulsa. |
| `kind, title, locator_code` | [ReservationKind](doc:enum-reservation-kind), nome e código localizador. |
| `starts_at, ends_at, timezone` | Datas/horários e fuso original da reserva. |
| `transaction_id, document_id, notes` | Vínculos opcionais com pagamento/compra ([Migration 06](doc:migration-06-transactions)) e PDF ([Migration 22](doc:migration-22-documents)). |

## Integridade, índices e comportamento

- Excluir ou arquivar `trips` não apaga transações, documentos, acertos nem check-ins vinculados.
- Cadastrar reserva não cria transação financeira nem `Visit` em Lugares.
- Índices por `(user_id, starts_on)` em `trips` e `(user_id, trip_id, starts_at)` em `reservations`.

## Conversão do James 1.x

Módulo novo. Sem tabelas equivalentes no 1.x.

## Componentes previstos

CreateTrip; UpdateTrip; AddItineraryItem; AddReservation; LinkReservationToTransaction.
