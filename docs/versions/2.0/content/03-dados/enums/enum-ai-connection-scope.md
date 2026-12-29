---
id: enum-ai-connection-scope
title: Enum — AiConnectionScope
description: Valores e invariantes propostos de AiConnectionScope.
type: enum-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, enums, migrations, ia-e-memoria, chat-central
source_refs:
updated: 2026-12-03
---

## Contrato proposto

| Case | Valor persistido | Significado |
| --- | --- | --- |
| `Local` | `local` | Provedor local padrão no próprio servidor (ex.: Ollama compatível com OpenAI), gratuito e sem envio de dados para fora |
| `Personal` | `personal` | Credencial pessoal do usuário (BYOK), com cobrança e quota separadas |
| `Instance` | `instance` | Conexão oferecida pela instalação (opcional), com orçamento por usuário |

## Regras e transições

`local` é o padrão self-hosted gratuito (endpoint validado administrativamente); `personal` exige `owner_user_id`; `instance` exige autorização explícita e limites por usuário. Não há fallback silencioso de provedor, chave ou modelo entre escopos.
