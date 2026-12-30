---
id: ia-e-memoria
title: IA, provedores, contexto e contratos
description: Contratos de IA desde a fundação (opcionais por desenho), provedor local Ollama, BYOK, três camadas de memória, controle de contexto e funções iniciais.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio, IA
related: planejamento-2-0, modelo-de-dados, financas, produtos-precos, tags, agenda-tarefas, diario, lugares-checkins, notificacoes, chat-central, assistente-pessoal-rag, migrations, enums
source_refs: https://laravel.com/docs/13.x/ai-sdk, https://github.com/CopilotKit/OpenBot
updated: 2026-12-27
---

## Princípio central: na fundação, mas opcional por desenho

O James 2.0 traz os contratos de IA, contexto e memória para a fundação (Fase 02) e oferece o [Chat central](doc:chat-central) desde cedo (Fase 07), mantendo o produto completo, self-hosted e gratuito. Ao mesmo tempo, a IA é **estritamente opcional por desenho**:

- **Código determinístico primeiro, LLM por último:** automatizar o máximo possível apenas com código (regras locais, parsers determinísticos, filtros, agregações SQL, validações e fluxos prontos). Quanto mais trabalho o código fizer antes e depois, menos tokens e menos rodadas de LLM são consumidos — o modelo só entra onde linguagem natural, desambiguação ou síntese realmente forem necessários.
- **Sem IA, o James funciona 100%:** todo cadastro manual, formulário, relatório, importação, exportação, agenda, CalDAV e notificação opera integralmente sem IA configurada, sem chave de API e sem conexão externa.
- **Falha de IA nunca bloqueia o uso manual:** indisponibilidade do Ollama, erro de provedor, timeout ou orçamento esgotado degradam apenas o recurso assistido, permitindo salvar e editar qualquer registro normalmente.

### O que a IA pode fazer vs. o que nunca faz

| A IA pode | A IA nunca faz |
| --- | --- |
| Consultar dados autorizados via ferramentas de leitura do domínio (Allowlist por tarefa). | Escrever diretamente no banco de dados ou contornar Models/Actions/Policies. |
| Classificar transações/itens escolhendo apenas entre tags existentes no catálogo (sugerindo candidata para aprovação quando faltar) e atuar como fallback fiscal revisável. | Somar valores financeiros manualmente ou substituir cálculos determinísticos do domínio. |
| Preparar propostas tipadas de escrita (rascunhos financeiros, comandos de agenda, tarefas, notas, mensagens) para revisão e confirmação proporcional. | Executar SQL arbitrário, receber nomes de tabela/classe livres ou chamar ferramentas fora da allowlist da tarefa. |
| Responder perguntas no [Chat central](doc:chat-central) com citações validadas e abster-se quando faltar evidência. | Alternar silenciosamente de provedor, chave ou modelo em caso de erro ou quota excedida. |
| Aprender preferências apenas como candidatas até confirmação explícita do usuário. | Efetivar pagamentos/transferências, alterar categorias financeiras ou enviar mensagens externas sem autorização/confirmação. |

## Contratos desde a fundação

Trazer estes contratos para a Fase 02 evita retrabalho quando o chat central, a IA inicial completa e o RAG forem ativados:

- **Fontes autorizadas por módulo:** cada módulo declara o que pode ser consultado/indexado; o usuário liga ou desliga fontes (diário íntimo, saúde, finanças, coordenadas e **dados sensíveis do perfil pessoal** como CPF/RG exigem consentimento explícito).
- **Propostas tipadas de ação:** toda escrita assistida nasce como proposta estruturada com alvo, revisão esperada e esquema validado no servidor.
- **Confirmação proporcional ao efeito:** leitura autorizada roda na allowlist; escrita exige revisão/confirmação por padrão, com suporte a políticas explícitas de confiança por ferramenta e destinatário no [Chat central](doc:chat-central).
- **Idempotência e desfazer:** toda execução e aplicação usa chave idempotente e verificação de revisão para não duplicar registros nem aplicar mudanças obsoletas; operações aplicáveis oferecem desfazer rastreável.
- **Auditoria, retenção e revogação:** registrar quem pediu, qual ferramenta/modelo rodou, qual política autorizou e o resultado sanitizado (sem chain-of-thought nem segredos). Revogar permissão ou apagar fonte tem efeito imediato e invalida propostas e dados derivados.

## Três camadas de memória e contexto

O James separa três camadas com contratos e ciclos de vida distintos:

1. **Fonte factual:** os registros tipados dos módulos (transações, pagamentos, faturas, eventos, veículos, documentos, entradas de diário, lugares). É sempre a única fonte oficial dos fatos.
2. **Índice derivado:** trechos, resumos e embeddings reconstruíveis, sempre armazenando fonte (`record_id`), revisão (`source_revision`), modelo e versão do chunker. Editar, arquivar fora do escopo, revogar acesso ou apagar a fonte invalida imediatamente seus trechos, vetores e resumos.
3. **Memória confirmada (Decisão fechada — 25/12/2026; detalhamento como default delegado em 25/12/2026, reversível):** guarda apenas o **curado pequeno** (preferências, contexto pessoal e instruções permanentes). **Fatos de ERP** (saldo, transação, tarefa, evento) nunca moram na memória do agente — moram no módulo dono e são consultados por ferramenta.
   - **Armazenamento e proveniência fora da prosa *(default delegado em 25/12/2026, reversível)*:** modelo híbrido em que **metadados estruturados** — origem (`explicit_user`, `extracted`, `inferred`), escopo (`global`, `module`, `sidechat`/audiência), data/validade e estado (`active`, `pending`, `rejected`, `forgotten`) — vivem em campos estruturados no banco (PostgreSQL), fora da prosa que o modelo poderia reescrever, enquanto o conteúdo curado permanece pequeno, legível e editável/exportável em Markdown, com índice derivado reconstruível.
   - **Snapshot congelado por sessão *(default delegado em 25/12/2026, reversível)*:** a memória aplicável é congelada no início da sessão; alterações feitas durante a conversa passam a valer na próxima sessão, preservando previsibilidade e cache de contexto.
   - **Entrada direta vs. inbox `pending` *(default delegado em 25/12/2026, reversível)*:** o que o dono disser explicitamente (*"lembra que…"* ) entra direto como `active`, com desfazer visível e auditoria. O que a IA extrair ou inferir nasce **`pending`** em uma inbox visível com contador (aprovar, editar ou recusar em lote), impedindo pilha silenciosa.
   - **Esquecer com honestidade:** apagar uma memória remove de verdade o registro, o índice derivado e eventuais embeddings, e grava entrada em blocklist (*"não re-extrair"*). A promessa de exclusão informa explicitamente que backups anteriores expiram apenas na retenção normal.
   - **Escopo, transcrições e receitas:** memória global é compartilhada por padrão, com opção de sidechat isolado (*"sem memória global"*). Transcrições de conversa **não** são indexadas automaticamente por inteiro: a busca alcança apenas a memória e as conversas autorizadas pelo dono (opt-in de módulo), sem vazar contexto de um sidechat para outro escopo ou audiência. Conversas via cliente MCP externo podem ser gravadas com badge de proveniência (`mcp_client_id`), e procedimentos recorrentes aprendidos nascem como rascunho de receita/regra reutilizável ativado somente após aprovação do dono.

### Rotina noturna (sleep) de memória em duas fases

Por decisão de 21/12/2026 (refinada como **default delegado em 25/12/2026, reversível**), a consolidação noturna roda com **pré-check determinístico** antes de acionar qualquer modelo: se não houver novidade desde a última rodada, **não chama LLM (`0` tokens)**. Não existe *heartbeat* periódico de LLM, e a rotina de agente nasce desligada por padrão, com teto e auditoria.
- Fase 1 faz apenas higiene não-destrutiva: deduplica cópias exatas, reindexa e marca memórias possivelmente obsoletas como candidatas.
- Fase 2 concentra edição, fusão semântica e poda, sempre esperando aprovação do dono e sem apagar histórico.

## Controle de contexto explícito

Antes de montar qualquer prompt, o backend aplica um pipeline determinístico de contexto:

1. **Roteador explícito e Skills sob demanda (`SKILL.md`):** classifica a entrada em **busca textual**, **consulta numérica**, **ação** ou **não suportado** (evitando enviar consultas simples ou não permitidas ao modelo sem necessidade). Seguindo o padrão `managed-skills` (como em [OpenBot (Nightly Labs)](https://github.com/nightly-labs/openbot)), mantém apenas um catálogo mínimo (nome + descrição curta) de *skills* por domínio (`financas`, `agenda`, `veiculos`, `gmail-triagem`, `agendamentos-filtros` etc.) e carrega o `SKILL.md` completo e suas ferramentas **somente** quando relevantes para a solicitação atual.
2. **Recuperação híbrida e camadas de contexto:** antes de acionar RAG, o roteador monta o contexto em camadas em vez de despejar tudo no prompt. O pacote de evidência é limitado e deduplicado, e a busca declara sua completude (quando não varreu tudo). Combina SQL/Actions para valores, saldos e relações tipadas com o **Meilisearch desde a fundação** (busca textual e semântica).
3. **Orçamento, compactação e retenção (`retain`):** impõe limites explícitos de fontes, quantidade de trechos, janela de período e tamanho máximo de contexto, filtrados por `user_id` e permissões no servidor. No Chat Central contínuo, aplica **janela deslizante** nas mensagens recentes, monitor de uso da janela e **compactação progressiva** do histórico antigo — precedida por extração (`retain`) de fatos/preferências candidatas para a memória confirmada (evitando "amnésia de compactação"), mantendo Side Chats isolados quando configurado.
4. **Validação de citações e abstenção:** toda referência retornada pelo modelo é validada contra os registros autorizados antes de ser exibida. Sem evidência suficiente, a resposta declara claramente que não encontrou dados — sem completar lacunas com palpite.

## Provedores gratuitos e self-hosted

- **Padrão — Ollama local (endpoint compatível com OpenAI):** roda no próprio servidor do usuário (instalação direta no sistema operacional), sem custo por uso e sem enviar dados pessoais para serviços externos.
- **Opção — Chave pessoal do usuário (BYOK):** conexão própria para provedor externo compatível, mantendo cobrança e quota separadas por usuário.
- **Opção — Chave da instalação:** oferecida pelo administrador da instalação apenas quando explicitamente habilitada e sempre acompanhada de orçamento por usuário.
- **Configuração pela interface:** provedor, modelo padrão, modelo específico por função/tarefa (ex.: chat, classificação de tags, fallback fiscal, embeddings na Fase 15), chave pessoal (BYOK), orçamento e teste de conexão podem ser configurados e trocados diretamente pela interface do James, sem precisar editar arquivos de ambiente no servidor a cada ajuste.
- **Segurança de credenciais:** chaves pessoais ficam criptografadas no servidor, mascaradas na UI e fora de exportações, auditoria e logs. A chave de criptografia integra o procedimento de backup/recuperação da instalação (não equivale a criptografia ponta a ponta contra o administrador do servidor). O mesmo princípio estende-se à proposta de **credenciais opacas (*Blind Credential Injection*)** para login em portais externos em background: o LLM nunca recebe senhas/tokens (apenas um `credential_id` e `allowed_domains`), o backend aplica *domain pinning* estrito e *redaction* automática nas saídas, pausa em 2FA/CAPTCHA e mantém credenciais bancárias bloqueadas para automação ([Chat central](doc:chat-central) e [Migration 12](doc:migration-12-ai)).
- **Sem fallback silencioso:** falha, indisponibilidade ou quota excedida nunca trocam automaticamente de provedor, chave ou modelo em segundo plano. Endpoints locais/customizados passam por validação administrativa para impedir SSRF contra serviços internos não autorizados.

## Tokenização reversível de dado sensível para IA (Decisão fechada — 25/12/2026; fronteira refinada como default delegado em 25/12/2026, reversível)

Antes de qualquer contexto chegar ao modelo, o backend substitui deterministicamente dados sensíveis por placeholders efêmeros, garantindo que a IA não veja valores reais sem necessidade. O desenho **não confia em promessa de retenção zero** de provedor externo para pessoa física — assume que o provedor pode reter o que recebeu, motivo pelo qual o valor real não sai:

- **Fronteira única de sanitização:** tudo que sai para qualquer modelo passa obrigatoriamente por uma única fronteira **antes** de qualquer adaptador/SDK — incluindo mensagem do usuário, retorno e erro de ferramenta e contexto montado.
- **Detecção primária:** cofre de valores conhecidos pelo próprio James (fonte da verdade) combinado com padrões determinísticos (dígito verificador e contexto), sem prometer cobertura mágica total e sem duplicar segredos em registro paralelo.
- **Escopo tokenizado (dono e terceiros):** CPF, CNPJ, RG e números de documento, conta/agência, cartão, chave Pix, telefone/WhatsApp, e-mail, endereço e placa/RENAVAM. **Não tokenizam:** nomes de contato e valores/saldos financeiros.
- **Placeholders por conversa e por valor canônico:** cada conversa gera tokens novos (`{{CPF_1}}`, `{{PIX_1}}` etc.). Quando o mesmo valor canônico aparece em vários papéis (ex.: CPF que também é chave Pix ou telefone), recebe **um único token** com os papéis anotados.
- **Ferramenta opaca e allow-list de placeholders:** a IA solicita a ação por referência (*"usar a chave Pix do contato X"*), e o código determinístico resolve o valor real. **Não existe ferramenta ou modo "revelar" para a IA**, e qualquer placeholder inventado pelo modelo que não conste no mapa da conversa é tratado como texto inerte (*allow-list*).
- **Mapa efêmero e persistência limpa:** o mapa `token ↔ valor` existe apenas no servidor e **expira com a conversa**. Memória confirmada, transcrições, logs, embeddings e índices de busca guardam apenas a referência à entidade/campo ou o placeholder — nunca valores reais nem tokens reaproveitados de conversas antigas.
- **Detokenização, saídas externas e mídia:** o software substitui de volta pelo valor real automaticamente apenas na tela/canal autenticado do dono. Qualquer saída para terceiros (ex.: WhatsApp/e-mail) exige **confirmação explícita exibindo a prévia do texto final detokenizado** antes do envio. **Imagem ou PDF bruto nunca vai para visão externa sem confirmação por documento.**
- **Limite conceitual e exceção:** tokenizar identificadores **não** protege conteúdo narrativo de saúde ou diário — isso é controlado por opt-in de módulo, não por tokenização. Caso uma tarefa exija liberar um valor real ao provedor, isso ocorre somente mediante consentimento explícito pontual do dono na UI (nunca por iniciativa do modelo).

## Harness do agente: Laravel AI SDK (em avaliação)

O [Laravel AI SDK](https://laravel.com/docs/13.x/ai-sdk) (MIT) é o candidato principal para atuar como harness do agente dentro do Laravel:

- Modela **agentes** e **ferramentas** como classes PHP com `description`, `schema` e `handle`, gerenciando o loop de chamadas de ferramenta, saída estruturada e streaming sobre provedores (incluindo Ollama/OpenAI-compatible e BYOK).
- **Limite explícito:** o SDK não concede controle automático sobre todo o Laravel nem acesso direto ao banco. Cada ferramenta precisa ser criada, descrita, validada e autorizada explicitamente no domínio do James, passando pelas Policies e Actions correspondentes e evitando configuração global mutável entre usuários em workers compartilhados.
- A adoção definitiva será validada em protótipo (compatibilidade com o kit de 2027, streaming, Ollama local e isolamento de credenciais por execução).
- **Alternativa pronta antes de implementação própria:** para toda a camada de IA (harness de agentes, SDKs de provedores, adaptadores de modelos de decisão, extração e embeddings), **sempre procurar alternativas prontas e bem testadas** (licença compatível com AGPL-3.0, manutenção ativa e sem *lock-in*) antes de construir implementação própria. O código do James mantém apenas um **helper/fachada unificada de domínio** fino por cima dos adaptadores prontos para impor opt-in, tokenização, orçamento, Policies e auditoria.

## Funções iniciais especializadas

Além do [Chat central](doc:chat-central) (que entra em versão mínima na Fase 07), a Fase 10 entrega as funções especializadas integradas aos formulários:

### Classificação de tags para transações e itens (Decisão fechada — 25/12/2026)

1. Aplicar regra local explícita por empresa/texto e opções já confirmadas antes de chamar o modelo.
2. Enviar somente descrição, tipo de registro e contexto mínimo autorizado, com a lista de tags existentes do catálogo do dono.
3. **A IA classifica apenas em tags já existentes no catálogo (nunca cria tag nova sozinha).** Se nenhuma tag existente descrever o registro com precisão, a IA apenas **sugere um nome candidato** para aprovação explícita do dono antes de criar a tag.
4. Registrar execução, provedor/modelo, versão do prompt, revisão do registro, uso e resultado sanitizado. Categorias financeiras nunca são alteradas por IA.

### Técnicas de IA — desenho base *(default delegado em 25/12/2026, reversível)*

O desenho permanece **model-agnostic** e independente de biblioteca ou adaptador concreto (ferramenta concreta é escolhida apenas na implementação após teste):

- **SQL e código determinístico primeiro:** RAG aplica-se apenas a texto livre e documentos, nunca no lugar de consulta estruturada. Entrada rápida simples (ex.: *"gastei 42 padaria"*) tenta primeiro **parser local determinístico** com desfazer (`0` tokens); o LLM só entra quando o parser não tiver confiança suficiente, devolvendo proposta revisável.
- **Chunking e busca híbrida sob gatilho:** chunking recursivo/estrutural por registro tipado como baseline. Busca léxica no Meilisearch entra desde a fundação; **busca híbrida com vetor fica para fase posterior**, ativada apenas por **gatilho concreto** (golden set próprio mostrando o documento certo fora do top-10 na busca léxica). Sem banco vetorial separado — se houver vetor no futuro, roda no próprio Meilisearch.
- **Validação determinística de saída estruturada:** saída estruturada do modelo nunca é tratada como garantia de valor correto; todo dado extraído (valor, data, conta, tag existente) passa por validação determinística em PHP. NFC-e é extraída deterministicamente primeiro, com IA apenas como fallback revisável.
- **Ferramentas por escopo, loop curto e guardrails fora do modelo:** o agente recebe apenas as ferramentas do escopo/módulo ativo (nunca o catálogo inteiro por padrão), opera em loop curto com **teto de passos** *(default: 6 passos/turno, editável)* e **teto de custo/tokens**, e aplica todos os guardrails em código fora do modelo.
- **Aprovação vinculada aos argumentos e fronteira de conteúdo externo:** cada aprovação trava o hash dos **argumentos exatos aprovados** (e revisão do alvo); mudou qualquer argumento, exige nova aprovação. Conteúdo externo (e-mail, página, documento, mensagem de terceiro) é sempre dado não confiável, nunca instrução. Manifestos de servidores MCP externos exigem aprovação explícita do dono, e qualquer alteração de manifesto dispara nova aprovação.
- **Interface própria de provedor e inferência local:** o domínio conversa com um **helper/fachada unificada de domínio** por cima de SDKs/pacotes prontos e bem testados, com perfis abstratos (**`fast` / `smart` / `local` / `decision` (opcional)**), aplicando a fronteira única de tokenização **antes** de qualquer adaptador/SDK. Inferência local pesada (embedding, STT ou OCR em sidecar dedicado) não entra agora: prevê-se apenas a interface, implementando só com necessidade medida. Ditado será escolhido apenas após teste real com a voz do dono em pt-BR.
- **Observabilidade e evals enxutos:** telemetria em **tabela própria** no banco (custo, latência, ferramenta chamada, erro e causador), sem serviço externo de tracing. Evals pequenos avaliam o **estado final** (*"a ação certa aconteceu?"*), apoiados por um golden set enxuto desde a fundação que cresce a partir de erros reais.
- **Explicitamente descartados (25/12/2026):** enxame multi-agente, fine-tuning, cache semântico em finanças, GraphRAG e banco vetorial separado. Um agente, ferramentas bem recortadas e código determinístico em volta.

### Modelos de decisão e helper unificado de IA (opcional)

- **O que é (*model-agnostic*):** modelos de decisão (*System One* / *zero text generation*, tendo como referência conceitual modelos como Jev e Gemini Decision) recebem estado/contexto (texto ou multimodal quando suportado) + perguntas fechadas/tipadas (múltipla escolha, sim/não, rubrica/score) e retornam rótulos e **probabilidades calibradas**, sem gerar texto livre. Nenhum fornecedor ou modelo específico é obrigatório ou amarrado no contrato.
- **Sempre opcional:** o James nunca depende de um modelo de decisão. Quando não configurado ou desabilitado, cada fluxo opera normalmente via código determinístico, LLM `fast` (se o usuário habilitou) ou operação manual — sempre **sem fallback silencioso** de provedor, chave ou modelo.
- **Onde agrega valor no James 2.0:**
  - *Classificação de tags existentes:* escolher apenas no catálogo do dono com probabilidade calibrada (abaixo do limiar configurado, cai para sugestão/pergunta em vez de aplicar).
  - *Roteamento de intenção no Chat central:* identificar módulo/escopo antes de carregar `SKILL.md` e ferramentas, reduzindo contexto e tokens.
  - *Triagem em lote:* priorizar e-mails (Gmail), mensagens (WhatsApp), caixa de entrada de documentos e candidatos a memória (`pending` vs. ignorar).
  - *Camada auxiliar de risco/guardrail:* sinalizar comando sensível ou possível *prompt injection* em conteúdo externo — sempre como reforço adicional, **nunca** substituindo validação em PHP, allowlist de ferramentas, aritmética em centavos ou aprovação humana.
  - *Pré-triagem multimodal (quando suportado pelo provedor):* classificar anexos/recibos antes de decidir por leitor determinístico ou fallback LLM (mantendo confirmação por documento antes de enviar mídia bruta para provedor externo).
- **Helper unificado para qualquer IA e modelo de decisão:** todo módulo chama uma fachada/helper único de domínio (ex.: operações tipadas para decidir, classificar, gerar, estruturar ou indexar) que aplica em um só lugar: (1) verificação de opt-in/habilitação com degradação limpa quando desligado, (2) fronteira única de tokenização reversível antes do adaptador/SDK, (3) resolução de conexão/perfil/sobrescrita por tarefa sem fallback silencioso, (4) reserva/reconciliação de orçamento e (5) auditoria/telemetria sanitizada em `ai_runs` e `ai_usage_entries`.
- **Pronto e bem testado antes de próprio:** antes de escrever cliente HTTP, parser ou adaptador próprio para qualquer provedor de IA ou modelo de decisão, avaliar pacotes/SDKs prontos e bem testados compatíveis com AGPL-3.0, envolvendo-os apenas na fina camada do helper do domínio.

### Fallback para documentos fiscais

Primeiro tentar XML/payload estruturado e o leitor determinístico disponível para a UF. Usar `FiscalExtraction` apenas como fallback quando esses caminhos não cobrirem o documento, com autorização específica antes de enviar nota/imagem à conexão escolhida. Campos extraídos são candidatos revisáveis com proveniência; o modelo nunca confirma compra, pagador, conta ou pagamento.

### Rascunho de transação sem nota (`TransactionDraft`)

Interpreta descrições naturais (ex.: “ontem gastei R$ 28 no Café Central”) e cria uma `FinancialTransaction` em estado `Draft`, sem `FiscalDocument`. Campos ausentes ou ambíguos geram pergunta, não palpite. Não presume pagador, conta, cartão, categoria ou pagamento efetivado. Identificação de produtos respeita GTIN global vs. PLU/SKU/RCN por estabelecimento/empresa e decodificação determinística de etiquetas variáveis.

### Comandos explícitos de agenda (`CalendarCommand`)

Interpreta pedidos como “dia 2 de novembro às 14h tenho dentista” em proposta tipada (`Create`, `Update`, `Cancel` ou `Delete`) usando as mesmas ferramentas de agenda do [Chat central](doc:chat-central). Edição, cancelamento e exclusão exigem confirmação mostrando alvo e mudanças; criação inequívoca pode usar política de confiança delegada (opt-in) com desfazer e auditoria.

## Custo, orçamento e falhas

- **Local e determinístico primeiro:** automatizar o máximo de etapas possível só com código (regras locais, parsers, consultas SQL/Scout já filtradas e agregadas, validações e cálculos prontos) antes de acionar qualquer LLM. Oferecer o máximo de ferramentas prontas e específicas para devolver respostas já resumidas/estruturadas, evitando enviar listas grandes de dados crus ou gastar múltiplas rodadas e tokens desnecessários. Escolher sempre o menor modelo/fluxo que atende à tarefa.
- **Orçamento explícito:** controle por função e por usuário (e global na chave da instalação), com reserva sob bloqueio antes da chamada e reconciliação após conclusão. Contagem/custo desconhecido aparece como desconhecido/estimado, nunca como zero.
- **Idempotência e dados sanitizados:** timeout, cancelamento e repetição respeitam chave idempotente; não guardar prompts completos por padrão quando bastarem hash, versão e resultado estruturado. Descrições, notas e textos externos são tratados como conteúdo não confiável contra *prompt injection*.
- **Preparação assistida de CSV:** continua como ajuda opcional (inclusive externa sobre cópia exportada), enviando o CSV para a IA propor ajustes como pendência aprovável antes da [importação genérica](doc:portabilidade-backup).
