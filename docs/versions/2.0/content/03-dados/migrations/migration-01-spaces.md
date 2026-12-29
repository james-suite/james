---
id: migration-01-spaces
title: Migration 01 — Identidade e usuário dono (sem espaços)
description: Contrato lógico de identidade, contexto regional e localização opcional — sem tabela de espaços separados.
type: migration-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, migrations, modelo-de-dados, enums, arquitetura-2-0, componentes-tecnicos
source_refs:
updated: 2026-12-21
---

> **Decisão fechada (19/12/2026):** a tabela `spaces` e a coluna `space_id` foram **removidas** da fundação. O James 2.0 opera como um espaço único por usuário dono, com propriedade resolvida diretamente por `user_id` / `owner_user_id`. Este arquivo mantém o ID `migration-01-spaces` apenas para preservar links internos do site.

## Preferências regionais e contexto do usuário

| Campo ou grupo | Contrato |
| --- | --- |
| `users.id` (`user_id` / `owner_user_id`) | Dono direto dos registros de domínio. A instalação é pessoal e opera com um único usuário inicial criado por seeder idempotente; a estrutura mantém a FK de proprietário. |
| `currency, timezone` | Moeda padrão ISO 4217 (padrão `BRL`) e fuso IANA nas preferências do usuário. O contexto regional compartilha esses valores com formulários, Number/Carbon, filas e relatórios. Cada fato preserva sua própria moeda e fuso observado quando conhecidos. |

## Integridade, índices e comportamento

- A propriedade sempre vem da conta autenticada (`user_id`); importação nunca escolhe proprietário pelo arquivo.
- Policies e Actions revalidam `user_id` em toda consulta, mutação, arquivo, busca e Job.
- `activity_location_contexts` é extensão opcional de `activity_log`, com `user_id` e `correlation_id` único; coordenadas não ficam no JSON de auditoria.
- A retenção de `activity_location_contexts` é separada da retenção vitalícia do Activity Log; apagar o contexto geográfico preserva a ação auditada.
- Jobs usam IDs persistidos e nunca `auth()` como fonte de contexto. Eventos automáticos não recebem localização da pessoa que os iniciou em outro momento.

## Conversão do James 1.x

A conta autenticada no 2.0 é a dona do arquivo importado. O usuário do 1.x aparece somente como proveniência histórica quando necessário.

## Componentes previstos

Contexto regional compartilhado conforme [Componentes técnicos](doc:componentes-tecnicos); criação idempotente do usuário inicial; Policies por proprietário; casts de timezone e moeda.
