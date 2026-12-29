---
id: midia-jogos
title: Mídia e jogos
description: Catálogo isolado estilo Letterboxd para filmes, séries, livros e jogos.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio
related: planejamento-2-0, diario, tags, migration-26-media, enum-media-kind, enum-media-status, modulos-e-integracoes
source_refs:
updated: 2026-12-21
---

## Contrato

Módulo isolado estilo Letterboxd para registrar o que foi visto, lido ou jogado:

- **Tipos suportados ([MediaKind](doc:enum-media-kind)):** filme (nota e resenha), série (acompanhamento por temporada), livro (progresso de leitura) e jogo (plataforma, status, nota e resenha no mesmo módulo).
- **Status ([MediaStatus](doc:enum-media-status)):** planejado, em andamento, concluído ou abandonado, com datas opcionais.
- **Metadado opcional:** busca por API externa pode sugerir título, ano, capa ou sinopse, mas o cadastro manual funciona sempre sem chave nem conexão.
- **Isolamento:** não cria vínculos financeiros nem depende de outros módulos; entradas podem ser citadas no [Diário](doc:diario) quando fizer sentido.

## Banco de dados

As tabelas `media_items` e `media_entries` ficam na [Migration 26 — Mídia e jogos](doc:migration-26-media). Tags opcionais usam `tag_assignments` via `record_id`.

## Regras e limites

- Não é player de vídeo/música, leitor de e-book nem LMS.
- Reassistir, reler ou rejogar cria nova entrada datada sem sobrescrever a nota ou resenha anterior.
- Nota e resenha são pessoais; não há feed social nem compartilhamento público.
- Coleções standalone genéricas ficam fora de escopo; agrupamento usa filtros por tipo, status, ano, plataforma e tags.
