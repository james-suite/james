---
id: migration-25-links
title: Migration 25 — Links e ler depois
description: Contrato lógico de tabela, índices e invariantes para URLs salvas com tags, nota e status.
type: migration-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, migrations, modelo-de-dados, enums, links-ler-depois, enum-saved-link-status, migration-02-records, migration-04-tags
source_refs:
updated: 2026-12-21
---

## `saved_links`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, record_id` | Dono e identidade vinculável para tags via `tag_assignments` ([Migration 04](doc:migration-04-tags)). |
| `url, title, notes` | Endereço web, título editável e nota curta opcional. |
| `status, read_at, archived_at` | [SavedLinkStatus](doc:enum-saved-link-status) (`unread`, `read`, `archived`) e marcos opcionais. |

## Integridade, índices e comportamento

- Validar esquema seguro na URL (`http` ou `https`) antes de renderizar como link clicável.
- Não exigir título vindo da rede: cadastro manual salva mesmo offline.
- Índice por `(user_id, status, created_at)` para filtros da lista. Duplicidade de URL pode gerar aviso sem bloquear ou mesclar automaticamente.

## Conversão do James 1.x

Módulo novo. Sem tabelas equivalentes no 1.x.

## Componentes previstos

SaveLink; UpdateSavedLinkStatus; ArchiveSavedLink.
