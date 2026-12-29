---
id: viagens-reservas
title: Viagens e reservas
description: Contêiner flexível para carona/bate-volta e viagem longa, com roteiro opcional e entidade Reservas enxuta.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio
related: planejamento-2-0, agenda-tarefas, veiculos, acertos, lugares-checkins, documentos-arquivos, financas, migration-23-viagens-reservas, enum-trip-mode, enum-reservation-kind, modulos-e-integracoes
source_refs:
updated: 2026-12-21
---

## Contrato

Viagens reúne carona/bate-volta e viagem longa na mesma entidade flexível, usando o modo ([TripMode](doc:enum-trip-mode)) para ajustar o peso da tela:

- **Modo leve:** carona ou bate-volta com data, destino, veículo e divisão de custos, sem exigir roteiro nem reservas.
- **Viagem longa:** período completo, destinos, roteiro dia a dia opcional e lista de reservas.
- **Reservas como entidade enxuta:** tipo ([ReservationKind](doc:enum-reservation-kind)), datas de início e fim, código localizador, observações, vínculo opcional com pagamento/transação em [Finanças](doc:financas) e PDF em [Documentos e arquivos](doc:documentos-arquivos).
- **Integrações sem duplicação:** aponta para [Veículos](doc:veiculos), [Acertos](doc:acertos) (rateio), [Agenda e tarefas](doc:agenda-tarefas) e [Lugares e check-ins](doc:lugares-checkins), cada qual dono do seu registro.

## Banco de dados

As tabelas `trips`, `trip_itinerary_items` e `reservations` ficam na [Migration 23 — Viagens e reservas](doc:migration-23-viagens-reservas). Pagamentos, documentos, check-ins e obrigações de rateio permanecem nos pacotes de origem.

## Regras e limites

- Cadastrar ou anexar uma reserva não cria pagamento nem despesa em Finanças; o vínculo com a transação é explícito.
- Reserva ou passagem nunca gera check-in automático em Lugares; presença continua manual.
- Timeline e GPS contínuo ficam fora de escopo.
- Excluir uma viagem não apaga transações, documentos, acertos ou check-ins vinculados.
