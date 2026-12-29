---
id: migration-26-media
title: Migration 26 — Mídia e jogos
description: Contrato lógico de tabelas e índices para catálogo isolado de filmes, séries, livros e jogos.
type: migration-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, migrations, modelo-de-dados, enums, midia-jogos, enum-media-kind, enum-media-status, migration-02-records, migration-04-tags
source_refs:
updated: 2026-12-21
---

## `media_items`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, record_id` | Dono e identidade vinculável (tags opcionais e citação no diário). |
| `kind, title, release_year` | [MediaKind](doc:enum-media-kind) (`movie`, `series`, `book`, `game`), título e ano opcional. |
| `platform, status, total_units` | Plataforma opcional (uso principal em `game`), [MediaStatus](doc:enum-media-status) e total opcional (temporadas/páginas). |
| `external_source, external_id, metadata_snapshot` | Referência opcional de API externa de metadados; cadastro manual funciona com tudo nulo. |
| `archived_at` | Preserva histórico após arquivar. |

## `media_entries`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, media_item_id` | Registro datado ligado ao item do catálogo. |
| `season_number, progress_value, progress_unit` | Progresso opcional (temporada em `series`, páginas/percentual em `book`). |
| `rating, review, consumed_on` | Nota, resenha pessoal e data opcionais. |

## Integridade, índices e comportamento

- Nova leitura, sessão ou reassistida cria outra linha em `media_entries` sem sobrescrever a resenha anterior.
- Não cria vínculo financeiro nem tabela de coleções standalone.
- Índices por `(user_id, kind, status)` em `media_items` e `(user_id, media_item_id, consumed_on)` em `media_entries`.

## Conversão do James 1.x

Módulo novo. Sem tabelas equivalentes no 1.x.

## Componentes previstos

SaveMediaItem; RecordMediaEntry; LookupOptionalMediaMetadata.
