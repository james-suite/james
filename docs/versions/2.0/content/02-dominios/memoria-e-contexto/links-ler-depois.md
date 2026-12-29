---
id: links-ler-depois
title: Links e ler depois
description: Lista enxuta para salvar URLs com título, tags, nota e status lido ou arquivado.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio
related: planejamento-2-0, tags, chat-central, migration-25-links, enum-saved-link-status, modulos-e-integracoes
source_refs:
updated: 2026-12-25
---

## Contrato

Lista enxuta para guardar endereços da web sem virar navegador de favoritos nem leitor de artigos completo:

- **Campos principais:** URL, título, nota curta, [tags](doc:tags) do catálogo privado e status ([SavedLinkStatus](doc:enum-saved-link-status): não lido, lido ou arquivado).
- **Cadastro manual garantido:** colar URL e preencher título/nota funciona offline e sem IA. Eventual busca de título da página é opcional e não bloqueia o salvamento.
- **Busca e filtros:** por título, domínio, nota, status e tags.

## Banco de dados

A tabela `saved_links` está na [Migration 25 — Links e ler depois](doc:migration-25-links). Tags usam `tag_assignments` ([Migration 04](doc:migration-04-tags)) via `record_id`.

## Regras e limites

- **Arquivamento leve por padrão *(default delegado em 25/12/2026, reversível)*:** ao salvar um link, o James arquiva **texto extraído + screenshot** como padrão (evitando perda quando a página sai do ar). Cópia de **página inteira** (HTML/assets completos) fica disponível apenas como **opt-in explícito por item**.
- Não cria leitor RSS/feed nem player.
- URLs duplicadas podem ser avisadas ao salvar, sem mesclar nem apagar a entrada anterior automaticamente.
- Excluir ou arquivar um link não afeta outros módulos.
- O módulo não navega para compra nem executa ações em sites salvos.
