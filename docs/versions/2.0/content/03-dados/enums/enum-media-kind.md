---
id: enum-media-kind
title: Enum — MediaKind
description: Valores e invariantes propostos de MediaKind.
type: enum-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, enums, migrations, midia-jogos, migration-26-media
source_refs:
updated: 2026-12-21
---

## Contrato proposto

| Case | Valor persistido | Significado |
| --- | --- | --- |
| `Movie` | `movie` | Filme |
| `Series` | `series` | Série acompanhada por temporada |
| `Book` | `book` | Livro com progresso de leitura |
| `Game` | `game` | Jogo com plataforma, status, nota e resenha |

## Regras e transições

Define quais campos opcionais de progresso fazem sentido na interface (temporada para `series`, página/percentual para `book`, plataforma para `game`).
