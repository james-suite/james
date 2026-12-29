---
id: cozinha-despensa
title: Cozinha e despensa
description: Receita viva com versões datadas, plano de refeições, lista de compras e despensa frouxa.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio
related: planejamento-2-0, agenda-tarefas, produtos-precos, financas, migration-16-tasks, migration-27-kitchen, enum-pantry-item-status, modulos-e-integracoes
source_refs:
updated: 2026-12-21
---

## Contrato

Cozinha reúne o preparo do dia a dia sem controle pesado de estoque:

- **Receita viva:** cada preparo guarda versão e anotação própria, com histórico datado e a versão atual no topo (`recipes` e `recipe_revisions`). Ajustes feitos num preparo não apagam versões anteriores.
- **Plano de refeições:** organiza o que preparar por data e refeição, ligando receitas ou texto livre.
- **Despensa frouxa:** acompanha o que está em casa apenas com três estados (`tenho`, `acabando`, `acabou` — [PantryItemStatus](doc:enum-pantry-item-status)). Não há estoque exato em gramas ou unidades contínuas (descartado explicitamente).
- **Lista de compras:** reaproveita `shopping_lists` e `shopping_list_items` de [Agenda e tarefas](doc:agenda-tarefas) ([Migration 16](doc:migration-16-tasks)), sem criar uma segunda lista paralela.

## Banco de dados

As tabelas `recipes`, `recipe_revisions`, `meal_plan_entries` e `pantry_items` estão na [Migration 27 — Cozinha e despensa](doc:migration-27-kitchen). Listas de compras continuam no pacote 16.

## Regras e limites

- Marcar um item como `acabando` ou `acabou` pode sugerir adição à lista de compras, mas não cria compra nem lançamento em [Finanças](doc:financas).
- Marcar um item como comprado na lista não altera automaticamente a despensa nem gera movimento financeiro.
- Receita pode existir e ser editada manualmente sem vínculo com produto de [Produtos e preços](doc:produtos-precos) ou IA.
- Estoque exato em gramas, contagem de validade por lote e ficha nutricional ficam fora de escopo.
