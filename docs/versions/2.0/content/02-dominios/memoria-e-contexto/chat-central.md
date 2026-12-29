---
id: chat-central
title: Chat central de IA
description: Conversa contínua exclusivamente na web com ferramentas dos módulos, propostas revisáveis e camada de aprovação/confiança no mesmo backend.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio, IA
related: ia-e-memoria, assistente-pessoal-rag, arquitetura-2-0, componentes-tecnicos, referencias-open-source, fases-2-0, decisoes-e-pendencias, financas, cartoes, acertos, produtos-precos, agenda-tarefas, veiculos, diario, lugares-checkins, documentos-arquivos, notificacoes
source_refs: https://github.com/CopilotKit/OpenBot, https://laravel.com/docs/13.x/ai-sdk
updated: 2026-12-25
---

## Papel no produto

O chat central é uma peça central da experiência do James 2.0 desde as fases iniciais (protótipo mínimo junto à agenda/CalDAV na Fase 07), mantendo o produto completo, self-hosted e gratuito — mas **nunca obrigatório**. Desligar a IA, não configurar provedor/chave ou operar sem conexão externa oculta ou desativa o chat sem afetar nenhum cadastro manual, formulário, relatório ou fluxo dos módulos.

O desenho combina duas referências técnicas principais:

- **[OpenBot](https://github.com/CopilotKit/OpenBot) (MIT, self-hosted):** referência de UX e segurança para conversa com streaming, protocolo orientado a eventos/UI (AG-UI) e um **gateway explícito de aprovação e auditoria** antes de qualquer ação com efeito.
- **[Laravel AI SDK](https://laravel.com/docs/13.x/ai-sdk) (MIT, em avaliação):** candidato a harness do agente dentro do próprio monólito Laravel, modelando agentes e ferramentas como classes PHP (`description`, `schema`, `handle`) com loop de ferramentas gerenciado pelo SDK, saída estruturada e streaming.

## Experiência de conversa, Side Chats e propostas

- **Chat Central único e contínuo:** histórico persistente por usuário/espaço (`ai_conversations` e `ai_messages`), sem lista descartável de "novas conversas". O fio principal acompanha o dia a dia com retenção própria (separada da auditoria vitalícia).
- **Side Chats como preset funcional sem persona:** o usuário pode abrir Side Chats dedicados a tópicos com começo, meio e fim (ex.: `# Viagem Serra 2026`, `# Revisão 60 mil km`, `# IR 2026`), definindo nome, cor/ícone, módulos/ferramentas permitidos, orçamento, aprovações (`Sempre` / `Só arriscado` / `Nunca`), memória de escopo e rotina opcional. Não há persona separada: o assistente mantém sempre a mesma voz do James. O chat principal orquestra e recebe resumos.
- **Duas mensagens seguidas:** quando o usuário envia outra mensagem durante uma tarefa em andamento, a interface oferece escolha visível entre interromper, enfileirar ou complementar, sem interrupção acidental por padrão.
- **Origem visível e templates:** cada mensagem indica se veio de código determinístico ou de IA. Templates de prompt servem apenas para prompts.
- **Card único de interrupção e ação:** toda decisão humana (aprovação de IA, retomada de rotina, erro ambíguo, memória candidata) usa o mesmo componente padrão de card.
- **Fila FIFO persistente por fio:** inspirado no [OpenBot (Nightly Labs)](https://github.com/nightly-labs/openbot), mensagens e rotinas disparadas em sequência entram numa fila persistida por fio (`queued`, `running`, `paused`, `cancelled`), permitindo **pausar, retomar ou cancelar** execuções em andamento e sobreviver a reinícios do worker sem conflito de concorrência.
- **Manejo de contexto e proteção contra amnésia:** janela deslizante para mensagens recentes com monitor de uso da janela e compactação progressiva do histórico antigo em bloco recolhível revisável. Antes de compactar ou arquivar um Side Chat, roda uma etapa de **extração (`retain`)** de fatos/preferências candidatas para a memória confirmada, evitando que decisões importantes se percam no resumo.
- **Streaming e transparência:** respostas exibidas progressivamente, com indicação clara das ferramentas consultadas, fontes clicáveis (validando existência e permissão antes de renderizar) e abstenção explícita quando não houver evidência suficiente.
- **Propostas de ação revisáveis:** toda escrita sugerida pelo modelo gera uma proposta tipada exibida no fluxo da conversa com ações diretas de **confirmar**, **editar** (inclusive abrindo o formulário do módulo quando necessário) ou **descartar**.
- **Entrada rápida determinística primeiro *(default delegado em 25/12/2026, reversível)*:** frases curtas e recorrentes (ex.: *"gastei 42 padaria"*) passam primeiro por um **parser local determinístico** (`0` tokens), gravando/preparando com **desfazer visível** sem acionar modelo. O LLM só é chamado quando o parser local não tiver confiança suficiente, e nesse caso devolve proposta tipada para o dono confirmar.
- **Aprovação vinculada aos argumentos exatos *(default delegado em 25/12/2026, reversível)*:** toda aprovação humana trava o hash canônico dos argumentos aprovados (além da revisão do alvo). Se qualquer argumento mudar após a prévia, a aprovação é invalidada e o sistema pede nova confirmação.
- **Conteúdo externo e manifestos MCP *(default delegado em 25/12/2026, reversível)*:** e-mail, página web, documento e mensagem de terceiro são sempre tratados como dados não confiáveis, nunca como instruções. Manifestos de servidores MCP externos exigem aprovação explícita do dono, e qualquer mudança de manifesto (ferramenta nova ou alterada) dispara nova aprovação antes do uso.
- **Standing Intents *(default delegado em 25/12/2026, reversível)*:** intenções permanentes ligadas a eventos do sistema (*"quando X acontecer, me avisa/prepara Y"*), avaliadas por **casamento determinístico sem modelo**, com **cooldown**, **expiração** e **teto de disparos**. Nascem desligadas por padrão e são criadas explicitamente pelo dono.
- **Mesmo backend dos módulos:** o chat nunca mantém regras paralelas nem acessa o banco diretamente. Cada leitura consulta serviços/queries autorizados do domínio, e cada escrita executa exclusivamente as Actions e Policies do módulo dono do dado, com idempotência, verificação de revisão e desfazer quando aplicável.

## Ferramentas iniciais por módulo (proposta)

As ferramentas entram de forma incremental: **leitura primeiro** (cálculos determinísticos, busca e resumos); **escrita somente via proposta tipada** validada pelo domínio. O modelo nunca recebe SQL, nome de tabela ou acesso fora da allowlist da tarefa atual.

**Princípio de economia de tokens (código primeiro):** oferecer o **máximo de ferramentas prontas, específicas e bem recortadas** por domínio — já fazendo filtros, agregações, cálculos, ordenação e validações em código PHP/SQL — para que o agente receba apenas o resultado enxuto e não desperdice tokens lendo listas extensas de dados crus nem fazendo várias rodadas para montar o que o código resolve diretamente. Tudo o que puder ser automatizado apenas com código (regras locais, parsers, rotinas agendadas, validações e projeções) fica em código determinístico, reservando o LLM apenas para interpretação, síntese e interação em linguagem natural.

| Módulo | Ferramentas iniciais de leitura | Ferramentas de escrita (somente via proposta) |
| --- | --- | --- |
| [Finanças](doc:financas) | Consultar saldos de contas, resumo de gastos/receitas por período/categoria/tag/pessoa (calculado no domínio), listar transações recentes e detalhar transação. | Criar rascunho de transação sem nota (`TransactionDraft`, sempre `Draft`, sem efetivar pagamento), propor classificação de tags específicas (`TagClassification`). Nunca efetiva pagamento ou transferência sem fluxo financeiro explícito. |
| [Cartões](doc:cartoes) | Consultar fatura aberta/fechada, limite comprometido, parcelas futuras, resumo por cartão, alertas determinísticos de variação/duplicidade e **simulação "e se" de novas parcelas** sobre faturas futuras (somente leitura). | Sem escrita direta inicial; consultas apoiam lembretes, simulações e revisão no editor financeiro. |
| [Acertos](doc:acertos) | Consultar obrigações abertas por pessoa (*"quanto X me deve e do que é?"*) e origem das despesas compartilhadas, sem misturar consumo com fluxo de caixa. | Preparar `TransactionDraft` já com rateio pré-preenchido por participantes para revisão explícita; nunca efetiva liquidação ou movimentação de caixa automaticamente. |
| [Produtos e preços](doc:produtos-precos) | Consultar histórico de preço por produto/estabelecimento, melhor lugar recente, estimativa de custo de uma lista de compras e cadência observada de reposição de itens recorrentes. | Sem escrita direta no catálogo; apoia sugestões de reposição na lista de compras e baixa assistida de itens após conferência de NFC-e. |
| [Agenda e tarefas](doc:agenda-tarefas) | Buscar compromissos por período/termo, listar tarefas pendentes, verificar disponibilidade e **consultar listas de compras (padrão e separadas) com itens pendentes**. | Criar, editar, cancelar ou excluir compromisso (`CalendarCommand`), criar/atualizar tarefa e **gerenciar listas de compras** (criar lista separada, adicionar/atualizar/marcar itens, arquivar lista), sempre com alvo validado, revisão e confirmação proporcional ao efeito. |
| [Veículos](doc:veiculos) | Consultar último odômetro, histórico de abastecimentos/serviços, consumo médio e manutenções previstas. | Propor lançamento de odômetro, tarefa de manutenção ou rascunho de evento de serviço para revisão. |
| [Diário](doc:diario) | Buscar entradas em diários explicitamente autorizados (por texto/período e, na Fase 15, busca híbrida) com citações. | Propor rascunho de entrada ou vínculo a registro existente; nunca reescreve uma entrada original já salva. |
| [Lugares e check-ins](doc:lugares-checkins) | Consultar lugares cadastrados e histórico de visitas/check-ins por período. | Propor cadastro de lugar ou rascunho de visita; nunca cria check-in automático nem captura localização em segundo plano. |
| [Documentos e arquivos](doc:documentos-arquivos) | Localizar documentos por título, tipo, emissor, validade, tags e registros vinculados. | Propor atualização de metadados, validade ou vínculo documental; nunca apaga arquivo nem envia documento sensível a provedor externo sem autorização explícita. |
| [Notificações](doc:notificacoes) | Listar pendências da central de atenção e lembretes próximos. | Propor criação/adiamento de lembrete ou rascunho de e-mail, sempre sujeito à aprovação/confiança por destinatário. |

### Acesso contínuo às listas de compras

As ferramentas de **listas de compras** (leitura de listas ativas e itens pendentes, criação de listas separadas, adição/edição/marcação de itens e arquivamento de lista concluída) integram o **conjunto base sempre ativo** do Chat Central (e dos Side Chats que compartilham o espaço), respeitando `user_id`, Policies e o desligamento opcional da IA:

- **Disponível em qualquer conversa:** o usuário não precisa trocar de tela nem ativar módulo especial para pedir *"coloca leite e café na lista de compras"*, *"cria uma lista separada pra farmácia com dipirona"*, *"o que falta comprar?"* ou *"marca o arroz como comprado"*.
- **Consulta enxuta:** as ferramentas devolvem apenas listas ativas (lista padrão + listas separadas não arquivadas) e contagens/itens pendentes em formato compacto, sem carregar histórico antigo nem catálogo completo de produtos.
- **Proporcionalidade e não duplicação financeira:** leitura é autorizada sem clique; inclusão/marcação de itens segue proposta tipada (elegível para **confiança delegada opt-in**, por ser reversível e sem impacto financeiro); exclusão definitiva de lista exige confirmação explícita. Marcar item como comprado nunca cria lançamento em [Finanças](doc:financas).

## Capacidades do assistente pessoal (fluxos compostos)

Sobre as ferramentas dos módulos — mantendo o princípio de **código determinístico primeiro** e **escrita apenas via propostas tipadas** — o Chat Central suporta fluxos práticos de assistente pessoal que cruzam domínios sem duplicar fatos:

1. **Captura única multi-módulo ("Inbox inteligente"):** uma única frase pode misturar assuntos (ex.: *"gastei 85 na farmácia, coloca sabão na lista de compras e amanhã às 14h tenho dentista"*) e gerar **múltiplas propostas tipadas independentes** na mesma resposta (`TransactionDraft` + item na lista de compras + `CalendarCommand`), cada uma com confirmação, edição ou descarte separados.
2. **Briefing do dia e fechamento da semana (0 tokens no cálculo):** consultas determinísticas agregam compromissos, tarefas vencendo, faturas/contas próximas, acertos abertos, manutenções de veículo por km/data e pendências da lista de compras; o LLM só entra se o usuário pedir síntese em linguagem natural ou plano de ação.
3. **Inteligência entre listas de compras e Produtos/Preços:**
   - *Estimativa e melhor lugar:* cruzar a lista de compras com [Produtos e preços](doc:produtos-precos) para estimar o total com base em compras recentes e indicar onde cada item esteve mais em conta.
   - *Baixa assistida após NFC-e:* ao revisar/importar uma nota fiscal em [Finanças](doc:financas), identificar itens pendentes na lista de compras e propor marcá-los como comprados com um clique.
   - *Reposição por cadência observada:* calcular em código o intervalo médio entre compras de itens recorrentes (ex.: café, ração, filtro) e sugerir inclusão na lista padrão quando estiver perto do prazo.
4. **Side Chats orientados a preparação:** ao abrir um Side Chat para um assunto com começo, meio e fim (ex.: `# Viagem Serra` ou `# Revisão 60 mil km`), propor de forma coordenada uma **lista de compras separada**, um **checklist** (de template ou baseado em histórico parecido) e **compromissos/lembretes** na agenda.
5. **Vigilância financeira e simulação rápida ("e se"):** código determinístico detecta variações relevantes em assinaturas/recorrências e cobranças potencialmente duplicadas, além de simular o impacto de novas compras parceladas nas faturas futuras dos [Cartões](doc:cartoes) sem alterar nenhum registro.
6. **Acertos em linguagem natural:** responder rapidamente *"quanto a Ana me deve hoje e do que é?"* consultando obrigações e origens em [Acertos](doc:acertos), e montar `TransactionDraft` com rateio pré-preenchido a partir de frases como *"paguei R$ 150 da pizza e divide igual comigo, Ana e Bruno"*.
7. **Guardião de documentos, garantias e vencimentos:** responder consultas como *"ainda está na garantia?"*, *"quando vence minha CNH/passaporte/seguro?"* ou *"qual foi o último comprovante do IPVA?"*, abrindo diretamente o documento vinculado em [Documentos e arquivos](doc:documentos-arquivos).
8. **Notas soltas → Diário + registro estruturado:** transformar relatos do chat (ex.: *"hoje troquei o óleo no posto Y com 62.400 km e o atendimento foi ótimo"*) em propostas combinadas — rascunho de entrada no [Diário](doc:diario) + atualização de odômetro/serviço em [Veículos](doc:veiculos) (ou vínculo com [Lugares e check-ins](doc:lugares-checkins)) — preservando a narrativa original e a fonte de verdade de cada módulo.

## Camada de aprovação e confiança — proposta

Em vez de exibir um cartão de aprovação genérico idêntico para toda e qualquer operação — o que gera fadiga e reduz atenção real — o chat usa uma **camada de aprovação e confiança por ferramenta e por destinatário**, registrada no banco, auditável e revogável a qualquer momento:

| Nível / política | Comportamento | Exemplos típicos |
| --- | --- | --- |
| **Leitura autorizada** | Executa dentro da allowlist da tarefa, filtrada por `user_id` e permissões de fonte; sem pedir clique prévio. | Consultar saldo, listar faturas, buscar compromissos ou entradas de diário liberadas. |
| **Escrita com confirmação obrigatória (padrão)** | Gera proposta tipada com prévia dos campos/alvos afetados e exige clique explícito em confirmar/editar/descartar. | Alterar/cancelar/excluir evento, salvar rascunho financeiro, criar/editar registros, enviar e-mail ou mensagem externa. |
| **Confiança delegada (opt-in revogável)** | Política explícita configurada pelo usuário para uma ferramenta específica (e, quando aplicável, para um destinatário/escopo específico), com registro da versão da política e desfazer disponível. | Exemplos em avaliação: criação inequívoca de evento na agenda pessoal, aplicação automática de tags específicas (`AutomaticTags`) ou **adicionar/marcar itens em listas de compras**. |
| **Bloqueado para execução automática** | Nunca elegível para confiança delegada: exige sempre ação explícita do usuário no domínio. | Efetivar pagamento/transferência, exclusão definitiva de dados/documentos, alteração de credenciais/permissões e envio de mensagens a destinatários não aprovados. |

Cada confirmação ou execução sob política de confiança registra no log de auditoria: usuário, `ai_run_id`, ferramenta, alvo e revisão esperada, política aplicada (confirmação humana vs. `policy_revision` delegada), destinatário quando houver, chave de idempotência e resultado sanitizado. Revogar uma confiança tem efeito imediato e invalida propostas pendentes incompatíveis.

## Rotinas agendadas: determinísticas vs. assistidas por IA

Inspirado em fluxos de automação pessoal (como Muse.ai), o James separa rotinas periódicas em duas categorias para economizar tokens e manter previsibilidade:

| Tipo de agendamento | Como executa | Exemplos no James |
| --- | --- | --- |
| **Determinístico (sem IA)** | 100% código PHP no Laravel Scheduler (`0` tokens), usando regras, datas, SQL e parsers locais. | Lembrete de fatura/vencimento, manutenção por km/data, sincronização CalDAV/Google Calendar, importação/conciliação por regra fixa. |
| **Híbrido / Assistido por IA** | Código filtra e reduz o lote primeiro (remetentes, labels, não lidos, período); o modelo só roda quando houver necessidade de classificar relevância ou sintetizar. | **Triagem periódica de Gmail** (ex.: verificar avisos importantes da **faculdade** e gerar alerta resumido), resumo semanal de gastos/pendências. |

- **Regras declarativas (JSON tipado, nunca PHP dinâmico):** quando o usuário pede um filtro específico em linguagem natural (ex.: *"todo dia às 8h, olha o Gmail não lido de `@ufsm.br` ou com 'prova'/'matrícula', ignora newsletters e só resume se achar algo"*), a IA gera uma **proposta de regra em JSON validado por schema** (`AND`/`OR`/`NOT`, remetente/domínio, regex segura, tags, valores, janela de tempo e deduplicação) — **nunca código PHP gerado ou executado via `eval()`**. Após aprovação do usuário, o motor fixo em PHP executa a regra com `0` tokens e só aciona IA nos itens filtrados quando o passo opcional de síntese/classificação estiver ativo; a rotina também fica listada e editável pela UI.
- **Skills modulares sob demanda (`managed-skills` / `SKILL.md`):** inspirado no padrão `resources/managed-skills/` do [OpenBot (Nightly Labs)](https://github.com/nightly-labs/openbot), instruções específicas de cada módulo e do motor de filtros ficam em arquivos `SKILL.md` curtos com metadados leves, carregados no contexto apenas quando o roteador identificar relação com a tarefa atual. Todos os arquivos `SKILL.md` são versionados e revisados como código próprio (nunca importados cegamente de terceiros), evitando *prompt injection* voluntário e ataques de *supply chain*.
- **Ponte com o PC via MCP (`/mcp`):** clientes no computador do usuário (como OpenBot, Claude ou Gemini) conectam-se diretamente ao endpoint **MCP Streamable HTTP** do James autenticado com Bearer Token (Sanctum) por escopo, usando as mesmas ferramentas allowlisted e Policies do domínio — sem exigir uma API REST paralela.
- **Orçamento em três moedas e modo código de conversa:** o controle de proatividade e uso soma teto de custo/tokens, limite de notificações proativas por dia e limite de execuções. O **modo código** (adendo 21/12/2026) é uma conversa separada do chat normal, sem virar módulo novo: a IA responde com código/diff e executa em sandbox, estilo Grok Bot. Rotinas agendadas em background continuam determinísticas ou revisadas, sem executar código gerado solto.
- **Agendador durável e rotina independente:** rotinas vivem num agendador persistido no Postgres com card de retomada se o servidor reiniciar ou pausar no meio. Cada rotina é independente do sidechat, funciona até sem IA (código puro) e só aponta onde entregar o resultado (notificação, chat principal ou sidechat).
- **Briefing matinal:** entregue apenas na tela inicial e via Push no celular (sem envio no WhatsApp), com horário padrão 07h00 configurável.
- **Perfis de vencimento:** criáveis pelo usuário, com os 4 perfis de fábrica como padrão editável e sobrescrevível por item.
- **Regras da frente 7 (fechadas em 21/12/2026):** harness de qualificação de modelo (suíte enxuta de casos reais antes de confiar num provedor em rotinas); limite de postagem do dono desligado por padrão (lançamento por rotina só abaixo de teto configurável com auditoria; dinheiro saindo, cancelamento e exclusão sempre pedem confirmação); `shadow-first` para rotina ou regra nova (dry-run até liberação); pergunta de triagem que vira regra determinística com reaplicação retroativa em preview/diff; ação externa ou mutável ambígua nunca retentada sozinha (pausa e pede decisão humana).
- **Limites de segurança:** toda rotina agendada possui frequência configurável, orçamento máximo, registro em auditoria e respeita a regra dura de que **o James nunca compra nem navega para comprar** (no máximo resume opções e entrega link direto).
- **O que fica fora:** notificações de código/repositórios (como **GitHub**) permanecem fora do James (no PC do usuário / OpenBot), salvo se chegarem indiretamente por regra de filtro no Gmail.

### Credenciais opacas para login em background (*Blind Credential Injection*) — proposta

Para permitir que o agente ou rotinas agendadas consultem portais externos em background (ex.: portal da faculdade, baixar 2ª via de fatura/boleto, portal de serviços/convênio) **sem jamais expor senhas ao LLM**:

- **Zero-knowledge para o modelo:** a credencial fica criptografada no servidor (fora de prompts, histórico, auditoria, logs e exportações; com opção futura de apontar para cofre externo como Vaultwarden/Bitwarden). O agente enxerga apenas um handle opaco (`credential_id`, rótulo e `allowed_domains`) e **não possui ferramenta para ler a senha**.
- **Injeção controlada pelo backend em sandbox (`bwrap` + *Egress Pinning*):** o agente chama uma ferramenta determinística de autenticação (ex.: `AuthenticateWithCredential(credential_id)`). O backend (cliente HTTP ou Playwright/Chromium em sandbox `bubblewrap` com `tmpfs` efêmero, sem `--no-sandbox` e sem acesso ao sistema de arquivos do servidor) valida *Policy*, aprovação/rotina autorizada e **egress pinning estrito** (só injeta usuário/senha e permite tráfego se a URL/IP público bater exatamente com `allowed_domains`, bloqueando loopback, RFC 1918, metadata `169.254.169.254` e *DNS rebinding*). O segredo é entregue ao processo auxiliar exclusivamente por **pipe/stdin (FD)** — nunca via `argv` ou variável de ambiente — evitando exposição em `/proc`.
- **Redaction automática e sessões efêmeras isoladas:** cookies, headers `Authorization`, campos `input[type="password"]` e ocorrências do segredo são removidos de qualquer texto, DOM, Accessibility Tree, screenshot ou log antes de voltar ao LLM. Por padrão, cada execução usa sessão efêmera em RAM (sem deixar cookies/perfis persistentes soltos no disco), e o parsing de arquivos baixados (PDF/HTML/XLSX) ocorre em segundo sandbox totalmente sem rede (`--unshare-net` + `prlimit`), conforme [Arquitetura](doc:arquitetura-2-0).
- **Pausa em 2FA/CAPTCHA, modo assistido e bloqueio de bancos:** se o portal exigir 2FA/OTP, CAPTCHA ou verificação humana, a execução em background **pausa** e notifica o usuário para concluir manualmente (ou operar em fluxo assistido sem salvar senha, onde o usuário autentica e delega apenas a leitura) — o agente nunca tenta burlar CAPTCHA ou proteções anti-bot. Credenciais bancárias ou ações financeiras/destrutivas ficam bloqueadas para automação em background.
- **Auditoria sem segredos:** todo uso registra `credential_id`, domínio de destino, rotina/`ai_run_id`, instante e resultado (`succeeded`, `blocked_domain_mismatch`, `paused_for_2fa_or_captcha`, `failed`) em `credential_usage_logs` ([Migration 12](doc:migration-12-ai)).

## Canais: navegador, ditado local, MCP e WhatsApp

O chat central roda na interface web (Livewire/Flux UI), com streaming via Reverb, histórico persistente, citações clicáveis, propostas interativas e painel de políticas de confiança.

- **Ditado por voz sim, TTS não:** modelo local baixado no primeiro uso com consentimento explícito; o texto cai no composer para revisão e nunca envia sozinho. Leitura em voz alta (TTS) fica fora de escopo.
- **MCP externo (`/mcp`):** clientes externos (ex.: `agy`) podem se conectar como clientes MCP do James. Conversas externas podem ser registradas no chat ou sidechat com proveniência marcada; fato extraído nasce candidato até confirmação; gravar conversa exige escopo de token separado. A autorização de ferramenta no `laravel/mcp` é manual (`shouldRegister()` por ferramenta), com *lethal trifecta* tratada como regra de sessão.
- **WhatsApp (integração própria, nunca via `/mcp` — Decisão fechada 25/12/2026):** número pessoal geral via **`WuzAPI` (`whatsmeow`, MIT)** em quarentena local (`127.0.0.1`), sessão fora do backup, webhook assinado, versão pinada e abstração própria mínima (`parear`, `enviar`, `receber`, `status`). Cobranças em lote exigem confirmação prévia, janela 09h–20h, espaçamento aleatório 30–90s, texto variado e teto diário; respostas vão para revisão no Chat (nunca auto-responde nem dá baixa).
- **Notificações independentes:** alertas seguem no módulo de [Notificações](doc:notificacoes) via central interna, Web Push e e-mail (briefing matinal apenas na tela inicial e Push).

## Navegador headless (Playwright) com cofre no 2.0

Por decisão de 21/12/2026, o navegador headless com Playwright e cofre de credenciais opacas entra no 2.0 para operar sites sem API. Vale a regra dura: **o James nunca compra nem navega para comprar**. No máximo resume opções e entrega link direto.

## Armadilhas e notas técnicas de IA

- Em provedores locais compatíveis, combinar `tools` e `format` estruturado na mesma requisição pode suprimir chamadas de ferramenta em silêncio — validar no adaptador.
- Busca textual usa **Meilisearch desde a fundação** (léxica primeiro); busca híbrida com vetor só entra sob gatilho do golden set (documento certo fora do top-10 léxico) dentro do próprio Meilisearch, sem banco vetorial separado *(default delegado em 25/12/2026, reversível)*.
- Chunking recursivo/estrutural por registro tipado, nunca por documento genérico sem fronteira.
- Classificação de transação pela IA escolhe apenas entre tags existentes, sem criar tag nova automaticamente.
- Rotina assistida pode ser promovida a rotina determinística em código revisado, sem executar código gerado em tempo de execução.
- Aplicar egress por tarefa (não só perfil de modelo por tarefa), manter loop curto com teto de passos/custo e exibir transparência de recuperação como recurso.

## Regras de aprovação, expiração e defaults de Side Chat (Decisão fechada — 25/12/2026)

- **Expiração de propostas pendentes:** propostas não confirmadas expiram automaticamente em **72 horas**, com botão de renovar/revalidar em 1 clique.
- **Aprovação em lote por faixa de risco:** múltiplas propostas na mesma rodada podem ser aprovadas em lote quando agrupadas na mesma faixa (leitura/rascunho/escrita). Ações envolvendo **dinheiro saindo ou exclusão** exigem sempre confirmação individual.
- **Defaults de Side Chat:** todo Side Chat nasce com **leitura liberada apenas nos módulos do preset** e **escrita sempre pedindo confirmação** até que o dono crie explicitamente uma regra de confiança (`tool_trust_policies`). Memória global é compartilhada por padrão, com opção de marcar o Side Chat como isolado ("sem memória global").
- **Conversas MCP e receitas aprendidas:** conversas iniciadas via cliente MCP externo podem ser gravadas no histórico do Chat com badge de proveniência (`mcp_client_id`); procedimentos recorrentes aprendidos nascem como rascunho de receita/regra reutilizável e só ativam após aprovação do dono.

## O que permanece em aberto

- Calibração fina da tabela de confiança (`tool_trust_policies`) e escolha do adaptador concreto de provedor/ditado na implementação após teste real (incluindo teste de ditado com a voz do Arthur em pt-BR).
