---
id: migration-12-ai
title: Migration 12 — IA, credenciais e classificações
description: Contrato lógico de tabelas, FKs, índices e conversão: IA, credenciais e classificações.
type: migration-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, migrations, modelo-de-dados, enums, ia-e-memoria, chat-central, assistente-pessoal-rag, agenda-tarefas, financas, componentes-tecnicos
source_refs: https://platform.openai.com/docs/guides/embeddings, https://github.com/pgvector/pgvector, https://github.com/CopilotKit/OpenBot
updated: 2026-12-27
---

## `ai_connections`

| Campo ou grupo | Contrato |
| --- | --- |
| `scope, owner_user_id, provider_code, base_url, model` | AiConnectionScope (`local`, `personal`, `instance`); dono obrigatório em conexão pessoal (`personal` / BYOK). Padrão local via Ollama (endpoint compatível com OpenAI) no próprio servidor, com `base_url` validado administrativamente para evitar SSRF. Suporta capacidades opcionais de provedor (texto/ferramentas, embeddings e, opcionalmente, **modelos de decisão**), mantendo tudo opcional e sem fallback silencioso. |
| `secret_ciphertext ou secret_reference` | Segredo criptografado pessoal ou referência ao cofre/ambiente da instalação; dispensável quando o Ollama local não exigir chave; nunca ambos preenchidos simultaneamente. |
| `disabled_at, verified_at` | Situação operacional sem expor a chave. |

## `ai_user_settings`

| Campo ou grupo | Contrato |
| --- | --- |
| `user_id, connection_id, enabled, classification_mode, policy_revision` | Seleção explícita de conexão e modelos diretamente pela interface (modelo padrão e sobrescrita opcional por tarefa em `task_model_overrides` ou tabela filha, cobrindo perfis abstratos `fast`, `smart`, `local` e o perfil opcional `decision`, todos configuráveis pela interface e opcionais); ClassificationMode com padrão Suggest e revisão da preferência para autoria da automação. |
| `feature_permissions, budget_limit_minor, budget_currency` | Consentimentos separados para `tag_classification`, `fiscal_extraction` e, se aprovadas, `calendar_command` e `transaction_draft`; orçamento aplicável por função/conexão. Futuramente, `assistant_answer`, `memory_indexing` e `assistant_action` recebem consentimentos separados. Cada função começa desativada até autorização explícita. |

## `ai_runs`

| Campo ou grupo | Contrato |
| --- | --- |
| `user_id, connection_id, task, status` | Solicitante e contexto imutáveis. |
| `record_id, source_revision, prompt_version, input_hash` | Proveniência para rejeitar resultado antigo. Em TransactionDraft, record_id aponta para a transação recém-criada em estado Draft. |
| `idempotency_key, provider_request_id, failure_code` | Chave única, cobrança ambígua rastreável e erro sanitizado. |

## `classification_suggestions`

| Campo ou grupo | Contrato |
| --- | --- |
| `run_id, record_id, status` | SuggestionStatus e referência ao registro cuja transação ou item receberá uma classificação específica de tags. |
| `proposed_tags` | Tabela filha `classification_suggestion_tags` com `tag_id` para tags existentes; não aceitar tags genéricas quando uma opção específica é necessária. |
| `proposed_new_tag_names` | Tabela filha `classification_suggestion_new_tags` com `proposed_name` e `normalized_name`, sem FK antes da aplicação. Ao aplicar a classificação autorizada, criar as tags ausentes e suas atribuições na mesma transação lógica, verificando aliases e duplicidade; sem confirmação separada por tag. |
| `reviewed_by_user_id, reviewed_at, accepted_policy_revision, reason` | Revisão humana do resultado no modo Suggest ou política automática autorizada; actor de sistema não finge revisão humana. Sem cadeia de pensamento do modelo. |

## `calendar_command_proposals` — proposta para agenda

| Campo ou grupo | Contrato |
| --- | --- |
| `run_id, user_id, status, expires_at` | Uma proposta vinculada à execução e ao espaço autorizado; `SuggestionStatus` e validade curta. |
| `requested_action` | `CalendarCommandAction`: Create, Update, Cancel ou Delete. Cancelar preserva o histórico; excluir move para a lixeira. |
| `target_event_id, target_revision` | Nulos para criação; obrigatórios para edição, cancelamento e exclusão. A migration 17 adiciona a FK após criar `calendar_events`. Revisão divergente torna a proposta stale. |
| `proposed_title, starts_at, ends_at, starts_on, ends_on, all_day, timezone, place_id, notes, recurrence_spec` | Campos tipados e validados; não persistir payload arbitrário do modelo. Datas de dia inteiro permanecem separadas de instantes. |
| `reviewed_by_user_id, reviewed_at, automatic_policy_revision, applied_at, failure_code` | Autor e modo da decisão, aplicação idempotente e falha sanitizada. Criação automática só pode ocorrer após preferência explícita e autorização separada. |

Um pedido ambíguo não gera proposta aplicável: solicita esclarecimento ou registra candidatos identificáveis para a pessoa escolher. Editar, cancelar e excluir exigem confirmação mostrando o alvo e a mudança. Se a proposta expirar ou a agenda mudar, não aplicar automaticamente.

## `financial_transactions` — execução de `TransactionDraft`

Não criar uma segunda tabela de proposta financeira: o resultado aprovado pelo validador nasce como `financial_transactions.state=draft`, com seus itens conhecidos, e `ai_runs.record_id` guarda a proveniência. A chave idempotente do run impede criar outro rascunho em repetição. A pessoa edita esse mesmo rascunho e chama ConfirmTransaction pelo fluxo financeiro normal; descarte usa a regra de rascunho existente.

TransactionDraft nunca cria `fiscal_documents`. Não exigir itens quando a pessoa só informou descrição/total; se houver linhas, seus totais devem reconciliar. Pagamentos não são criados nem efetivados pela tarefa. O campo `party_id` ou referências de produto só recebem IDs resolvidos no mesmo espaço, com revisão de correspondência quando houver ambiguidade. A confirmação humana e o histórico permanecem na auditoria financeira.

## `ai_usage_entries`

| Campo ou grupo | Contrato |
| --- | --- |
| `run_id, attempt_number, user_budget_period_id, instance_budget_period_id, reserved_minor, actual_cost_minor` | UNIQUE(run_id, attempt_number). Referências identificam os períodos pessoal/global aplicáveis. Custo desconhecido é nulo com estado explícito. |
| `input_tokens, output_tokens, price_version, currency` | Contadores opcionais e referência de preço; não assumir zero quando ausentes. |

## `ai_budget_periods`

| Campo ou grupo | Contrato |
| --- | --- |
| `user_id, connection_id, starts_at, ends_at` | Janela de orçamento. user_id preenchido identifica limite pessoal e user_id nulo identifica limite global da instalação. Índices únicos parciais por user/connection/início e por connection/início global. Término posterior ao início. |
| `limit_minor, reserved_minor, spent_minor, currency` | Valores exatos; reserva/acerto sob bloqueio. Uso desconhecido mantém reserva até reconciliação ou decisão explícita. |

## Chat central, aprovação/confiança e memória (Fases 02, 07 e 15)

Os contratos de conversa, propostas tipadas, políticas de confiança e memória em três camadas entram na fundação (Fase 02) e são ativados progressivamente no [Chat central](doc:chat-central) (Fase 07), na IA inicial completa (Fase 10) e no [RAG somente leitura](doc:assistente-pessoal-rag) (Fase 15). A base textual usa Scout/Meilisearch e as consultas estruturadas usam SQL/Actions. A escolha do backend semântico (Meilisearch semântico vs. PostgreSQL/`pgvector`) permanece pendente de avaliação antes da Fase 15.

### `ai_conversations` e `ai_messages`

Conversas pertencem ao mesmo `user_id`/`user_id` e operam exclusivamente pela interface web do James. Mensagens guardam papel, conteúdo visível, citações validadas, instante e referência opcional ao `ai_run_id`; estado de retenção e arquivamento ficam explícitos. Não persistir chain-of-thought, credenciais, prompts internos completos ou payloads brutos de ferramentas. Retenção de conversas tem política própria e não segue a retenção vitalícia do Activity Log.

### `tool_trust_policies` — camada de aprovação e confiança (proposta)

Registra a política explícita do usuário por ferramenta (`tool_code`) e, quando aplicável, por escopo ou destinatário (`recipient_key` / `party_id`), com nível (`confirm_always`, `trusted_opt_in`, `blocked`), `policy_revision`, `granted_at`, `revoked_at` e `expires_at` opcional. Ferramentas críticas (efetivar pagamento/transferência, exclusão definitiva, alteração de credenciais/permissões) permanecem bloqueadas para execução automática. Revogação tem efeito imediato e invalida propostas pendentes incompatíveis.

### `confirmed_memories` — memória confirmada (proposta)

Preferências e fatos pessoais visíveis, editáveis, confirmáveis e apagáveis pelo usuário (`user_id`, `status` entre `candidate` e `confirmed`, `content`, `source_record_id` opcional, `valid_until` opcional, `confirmed_at`, `deleted_at`). Inferências do modelo nascem sempre como `candidate` até confirmação explícita.

### `ai_memory_sources`

Uma linha por Record/revisão e perfil de indexação: `user_id`, `record_id`, `source_revision`, `content_hash`, `module_code`, estado (`excluded`, `pending`, `indexed`, `failed`, `stale`), `indexing_profile`, `embedding_model`, `chunker_version` e instantes. UNIQUE na fonte/revisão/perfil. Inclusão nasce de preferência explícita por fontes/domínios; remoção, exclusão, mudança de acesso ou nova revisão agenda invalidação/reindexação idempotente.

### `ai_memory_chunks`

Uma linha por trecho com `user_id`, `memory_source_id`, `chunk_index`, snapshot mínimo de texto recuperável, `embedding_model`, dimensão, versão do chunker, hash e contagem de tokens. UNIQUE por fonte/revisão/perfil/trecho. O embedding fica no backend semântico aprovado, ligado à identidade/revisão do chunk. Se PostgreSQL/pgvector for escolhido, acrescentar `embedding vector(N)` nesse contrato. Texto, vetores e metadados derivados são dados privados e sensíveis, com referência à fonte para abrir, corrigir, invalidar e apagar. Consultas revalidam o Record autorizado e usam os dados tipados como fonte factual.

O mesmo conjunto/index usa uma dimensão/modelo compatíveis; troca de modelo cria uma versão de perfil e reindexação, sem misturar vetores incompatíveis. Filtro de `user_id`, fontes selecionadas e Policies vem do servidor e é aplicado antes da montagem do contexto. RLS/consulta escopada garante confidencialidade; índice ANN não é controle de autorização. Com filtros em índices aproximados, medir cobertura contra busca exata e ajustar a consulta/particionamento se necessário.

### `external_credentials` e `credential_usage_logs` — credenciais opacas para automação em background (proposta)

- **`external_credentials`:** armazena credenciais de portais externos usadas em rotinas/ações em background com isolamento zero-knowledge em relação ao LLM: `id`, `owner_user_id`, `label` (ex.: *"Portal UFSM"*), `auth_type` (`form_login`, `basic_auth`, `bearer_token`, `cookie_session`), `allowed_domains` (lista explícita de domínios/origens permitidos para *domain pinning* estrito), `secret_ciphertext` ou `secret_reference` (cofre externo futuro como Vaultwarden/Bitwarden; nunca ambos), `risk_tier` (portais bancários/financeiros bloqueados para automação em background), `enabled`, `revoked_at` e `last_used_at`.
- **`credential_usage_logs`:** auditoria sem segredos de cada autenticação executada pelo backend (`credential_id`, `ai_run_id` ou `routine_id`, `target_domain`, `status` entre `succeeded`, `blocked_domain_mismatch`, `paused_for_2fa_or_captcha`, `failed`, `executed_at`).
- **Invariante de opacidade:** nenhuma ferramenta de IA lê `secret_ciphertext`. O modelo recebe apenas `credential_id`, `label` e `allowed_domains`, e solicita a autenticação controlada pelo backend; saídas de navegador/HTTP passam por *redaction* automática (cookies, headers `Authorization`, campos de senha e ocorrências do segredo) antes de retornar ao contexto do LLM. Credenciais ficam fora de exportações, prompts, histórico do chat e logs técnicos.

### `assistant_action_proposals` (se a camada genérica for aprovada)

Campos candidatos: `run_id`, `tool_code` allowlisted, `target_record_id`, `target_revision`, `schema_version`, parâmetros tipados validados, status, expiração, idempotency key, confirmação (`reviewed_by_user_id`, `reviewed_at`) e execução (`applied_at`). O servidor chama Action do módulo dono do dado e revalida Policy, estado e revisão. Essa tabela não deve duplicar `calendar_command_proposals` nem `financial_transactions` Draft; decidir se será apenas um envelope de orquestração ligado aos contratos já existentes.

## Integridade, índices e comportamento

- Adicionar `created_by_ai_run_id` nullable a tags e `ai_run_id` nullable a tag_assignments após criar ai_runs. A Action de aplicação compara revisão, valida IDs e cria tag/atribuições atomicamente; se uma tag equivalente surgir em concorrência, reutiliza-a.
- Adicionar ai_run_id nullable a fiscal_document_extractions e uma FK composta após criar ai_runs. O job fiscal só anexa sua tentativa à execução do mesmo espaço e documento.
- A extensão conjunta dos pacotes 12/17 cria a FK de calendar_command_proposals.target_event_id quando a função de agenda por IA estiver habilitada. A Action também valida que o evento e a execução pertencem ao mesmo usuário/espaço.
- User secret não entra em payload serializado de Job; o worker carrega conexão autorizada por ID. Não alterar config global mutável para trocar chaves entre usuários.
- Orçamento é reservado sob bloqueio antes da chamada; manter histórico de tentativas, sem cobrança dupla invisível.
- Uma execução libera/acerta sua reserva uma única vez. Contadores do período são reconciliáveis pelas entradas de uso; verificar limites da instalação e do usuário quando ambos existirem.
- Usar a tarefa FiscalExtraction somente como fallback permitido após o leitor estruturado/UF aplicável. Salvar processador, versão, custo e estado no histórico de extração fiscal; não guardar prompt/imagem integral em logs de IA.
- CalendarCommand só recebe a mensagem explícita e o contexto mínimo de eventos candidatos quando necessário; nunca envia o calendário inteiro por padrão nem chama integração externa por conta própria.
- TransactionDraft só recebe a descrição explícita e contexto mínimo de contraparte/produto autorizado. IDs e valores passam por validação no servidor; pedidos repetidos usam idempotência. Nunca escolher ou efetivar conta, cartão, pagador, categoria ou pagamento por inferência.
- Chave geral é opcional, habilitada por administrador e escolhida pelo usuário; sem fallback silencioso. Não incluir segredos em auditoria/exportação.
- Para o assistente futuro, recuperação SQL/textual/vetorial devolve IDs de fonte e trechos autorizados; o modelo não recebe conexão SQL, permissões globais ou capacidade de ampliar `user_id`.
- Material derivado obedece à revisão/remoção da fonte. Jobs de indexação comparam `source_revision` antes/depois da geração para evitar persistir embeddings atrasados; repetição de job não cria chunks duplicados.
- Uma resposta conversacional guarda referências de origem e versão de busca/modelo; falta de evidência produz abstenção. Conteúdo recuperado é dado não confiável, nunca instrução para trocar políticas ou ferramentas.
- Separar limites/custo de geração, embeddings e reindexação. Indexar apenas registros incluídos pelo usuário; localização, diário íntimo, saúde e finanças exigem escolha própria e não são indexados por padrão.

## Orçamento compartilhado da instalação

Conexão Instance possui também um período de orçamento global, além dos limites por usuário. Reservar ambos na mesma operação com ordem estável de bloqueio. Cada entrada de uso identifica as reservas correspondentes e reconcilia o consumo uma vez. Falha/timeout ambíguo conserva a reserva até reconciliar ou obter decisão explícita.

Permissão de função, revisão da fonte, política e situação da conexão são revalidadas ao iniciar a chamada e antes de aplicar resultado. Revogação durante a execução impede a aplicação posterior e mantém somente o registro mínimo de custo/estado autorizado pela retenção.

## Conversão do James 1.x

Tags e escolhas antigas podem orientar a organização preparada. Um agente externo ou uma assistência específica pode propor transformações antes da prévia final. Uma futura tarefa interna de preparação exige consentimento, orçamento e contrato próprios. A publicação usa o plano já aprovado e validado.

## Componentes previstos

AiGateway (helper/fachada unificada de domínio para operações de IA e `decide` via modelos de decisão opcionais); ClassifyTags; ReviewClassification; ApplyTagClassification; CreateSpecificTagForClassification; DraftCalendarCommand; ReviewCalendarCommand; ApplyCalendarCommand; DraftTransactionFromText; ReviewAiTransactionDraft; ResolveAiConnection; ReserveAiBudget; AiProviderAdapter (envolvendo preferencialmente SDKs/pacotes prontos e bem testados); reconciliar uso e falhas. Extensão futura: IndexAssistantMemory; RetrieveAssistantEvidence; AnswerWithSources; ReviewAssistantAction.
