---
id: migration-28-asset-extensions
title: Migration 28 — Extensões de patrimônio (garantias, empréstimos e locais)
description: Extensão aditiva da Migration 18 com árvore de locais/cômodos, garantia livre e empréstimos de bens.
type: migration-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, migrations, modelo-de-dados, enums, patrimonio, casa, garantias-emprestei, migration-03-parties, migration-18-assets, migration-22-documents
source_refs:
updated: 2026-12-21
---

Extensão aditiva da [Migration 18](doc:migration-18-assets), criada sem renumerar pacotes existentes. Serve tanto a [Garantias e "emprestei"](doc:garantias-emprestei) quanto à tela [Casa](doc:casa) (que não possui tabela própria).

## `asset_locations`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, record_id, parent_id` | Árvore hierárquica simples (ex.: Casa > Escritório > Gaveta 2), sem ciclos. |
| `name, property_asset_id, qr_code_key` | Nome do local/cômodo, imóvel dono opcional (`assets.id`) e identificador QR opcional. |
| `archived_at` | Preserva referências históricas. |

## Colunas adicionais em `assets`

| Campo | Contrato |
| --- | --- |
| `location_id` | FK opcional para `asset_locations` (localização atual do bem). |
| `warranty_expires_on` | Data civil livre do fim da garantia; sem presets de CDC. |
| `notice_window_days` | Inteiro positivo nullable para alerta antes do fim da garantia ([Migration 24](doc:migration-24-procedures)). |

## `asset_loans`

| Campo ou grupo | Contrato |
| --- | --- |
| `id, user_id, asset_id, party_id` | Bem emprestado e destinatário em `parties` ([Migration 03](doc:migration-03-parties)). |
| `lent_on, expected_return_on, returned_on` | Saída, previsão opcional e devolução efetiva. |
| `notes` | Condição do bem ou observações curtas. |

## Integridade, índices e comportamento

- Validar ausência de ciclos em `asset_locations.parent_id`.
- Um bem só pode ter um empréstimo aberto (`returned_on IS NULL`) por vez (`UNIQUE(user_id, asset_id) WHERE returned_on IS NULL`).
- Emprestar bem não cria obrigação financeira nem altera o valor patrimonial.
- Notas datadas sobre imóvel, cômodo ou bem reutilizam a primitiva polimórfica geral (a mesma do diário de veículos).
- Índices por `(user_id, parent_id)` em `asset_locations`, `(user_id, warranty_expires_on)` em `assets` e `(user_id, returned_on)` em `asset_loans`.

## Conversão do James 1.x

Módulo novo. Sem tabelas equivalentes no 1.x.

## Componentes previstos

SaveAssetLocation; MoveAssetToLocation; LendAsset; ReturnAsset; ExpiringWarrantiesQuery.
