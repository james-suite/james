---
id: migration-00-base
title: Migration 00 — Base técnica do starter kit
description: Contrato lógico de tabelas, FKs, índices e conversão: base técnica do starter kit.
type: migration-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, migrations, modelo-de-dados, enums, arquitetura-2-0, componentes-tecnicos
source_refs:
updated: 2026-11-14
---

## `users`

| Campo ou grupo | Contrato |
| --- | --- |
| `Campos nativos` | Conservar autenticação e segurança fornecidas pelo starter kit escolhido em 2027; não fixar schema desatualizado agora. |
| `onboarding_completed_at` | Timestamp nullable. Primeiro acesso exige revisão do perfil e definição de senha antes de liberar os módulos. |
| `Cardinalidade` | PK convencional e múltiplas linhas permitidas no banco. O seeder de instalação cria um único usuário inicial, com criação idempotente e serializada. |

O proprietário da instalação executa as operações administrativas. O escopo atual dispensa papéis e flag de administrador. O bootstrap e o primeiro acesso seguem [Arquitetura do James](doc:arquitetura-2-0).

## `user_preferences`

| Campo ou grupo | Contrato |
| --- | --- |
| `user_id` | FK users, única. |
| `locale` | Identificador validado de apresentação, com fallback na configuração da instalação. O contexto regional compartilha esse valor com Number, Carbon e frontend. Moeda padrão e fuso de negócio têm fonte canônica em spaces.currency/timezone. |
| `capture_location_on_save` | Boolean false por padrão, por ser um dado sensível pessoal; ao ativar, tenta capturar uma posição do navegador em cada mutação manual no site. A permissão do navegador continua obrigatória. Ausência, recusa ou timeout curto não bloqueiam nem atrasam indefinidamente o salvamento. |

## `cache / jobs / failed_jobs / sessions`

| Campo ou grupo | Contrato |
| --- | --- |
| `Estrutura nativa` | Usar migrations dos pacotes selecionados; não duplicar a infraestrutura. |

## `media`

| Campo ou grupo | Contrato |
| --- | --- |
| `Estrutura do pacote` | Binários privados e metadados de mídia ficam fora do domínio. Em documentos, cada objeto é propriedade de uma `document_version`; outras coleções específicas, como avatar de perfil, podem manter seu próprio Model. |
| `user_id` | Coluna adicional e índice; deve corresponder ao espaço do Model proprietário do arquivo. |
| `Entrega e portabilidade` | Download sempre autorizado no servidor, sem URL pública permanente; nomes físicos opacos, validação de tipo/tamanho e exportação com metadados. Backup de banco não substitui backup de originais. |
| `Contrato completo` | A [Migration 22 — Documentos e anexos](doc:migration-22-documents) cria o registro documental e versões; módulos e formulários usam esse serviço comum para todos os uploads contextuais. |

## `activity_log`

| Campo ou grupo | Contrato |
| --- | --- |
| `Estrutura do pacote` | Adaptar a versão efetiva do Spatie em 2027. |
| `user_id, correlation_id` | Escopo persistido e correlação; autoria usa causer_type/causer_id nativos, com User como autor humano e nulo para sistema. |
| `properties.source_snapshot, attribute_changes` | Usar campos nativos para snapshot mínimo e diff permitido, sem duas fontes de mudanças; sem segredos ou texto íntimo completo. |

## Contrato lógico: `activity_location_contexts`

Tabela separada e opcional, criada após `spaces` no pacote 01 e ligada à submissão por `user_id` e `correlation_id` único. Guardar `user_id`, `latitude`, `longitude`, `accuracy_meters` nullable, `captured_at` e `source` (`BrowserLocation`). Uma ação do usuário recebe no máximo um contexto, ainda que gere várias linhas no `activity_log`. Coordenadas e precisão nunca entram em `activity_log.properties` ou diffs permanentes. Indexar por espaço/horário para a consulta histórica; avaliar índice espacial só quando o volume ou as consultas justificarem.

## Integridade, índices e comportamento

- Não executar migrations do 1.x no banco novo. Baseline dos pacotes precede as extensões de domínio.
- Auditoria funcional tem retenção vitalícia como na convenção atual; qualquer mudança nessa política exige decisão própria. Logs técnicos, arquivos temporários e respostas de IA têm retenção independente.
- Contextos geográficos têm retenção e exclusão independentes do Activity Log. Definir o prazo/opções antes do schema final; expirar ou apagar a localização não apaga a autoria, ação ou diff funcional.
- Obter coordenadas somente numa submissão iniciada pela pessoa, com permissão do navegador; sem IP fallback, tracking em segundo plano ou posição inventada para jobs. Uma confirmação de importação pode guardar uma posição para a ação de importação, nunca para os registros históricos importados. Falha da geolocalização não impede o salvamento.
- Mídia e auditoria recebem as FKs de spaces no pacote 01, depois de a tabela existir. Não criar FK para tabela futura neste pacote.

## Conversão do James 1.x

Não importar senhas, sessões, tokens, 2FA ou flags de administração da instalação antiga. Mídia e histórico têm conversores próprios e preservam origem.

## Componentes previstos

Policies de arquivos/auditoria; contexto regional e formatadores compartilhados com Number/Carbon conforme [Componentes técnicos](doc:componentes-tecnicos); jobs com contexto explícito; integração dos pacotes e Scout/Meilisearch.
