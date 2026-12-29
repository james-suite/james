---
id: seguranca-backup-whatsapp-propostas
title: Segurança, backup, WhatsApp e decisões técnicas (propostas)
description: Defaults recomendados após confronto das pesquisas externas, todos pendentes de validação do Arthur.
type: planning
status: proposed
visibility: public
tags: james/2.0, planejamento, segurança, backup, whatsapp
related: arquitetura-2-0, portabilidade-backup, notificacoes, agenda-tarefas, decisoes-e-pendencias
source_refs:
updated: 2026-12-29
---

> **Status geral:** os itens marcados com **(Decisão fechada — 25/12/2026)** foram aprovados pelo Arthur no `/grill-me` de 25/12/2026. Os demais itens permanecem como **propostas aguardando validação do Arthur**.

## Backup

- **Motor de backup (Decisão fechada — 25/12/2026):** **`restic`** (binário único em Go, criptografia no cliente, deduplicação, suporte nativo a S3/SFTP/rclone). *Alternativas descartadas:* `borg` + `borgmatic` (sem S3/Drive nativo), `spatie/laravel-backup` + GPG (sem deduplicação real).
- **Kit offline e senha do repositório (Decisão fechada — 25/12/2026):** kit de recuperação offline gerado no onboarding em **PDF (Typst) + QR/texto** contendo `APP_KEY` + senha do repositório (sempre fora do backup). No servidor, a senha do repositório fica protegida em `systemd-creds` (ou `.env` `0600`) apenas para **append**, com **`prune` rodando fora de produção** para impedir que um servidor comprometido apague histórico remoto. *Alternativas descartadas:* `prune` local no servidor ou sem kit gerado pelo app.
- **Destinos (Decisão fechada — 25/12/2026):** **S3 compatível** (com suporte a Object Lock/append-only) + **SFTP/rsync** + **Google Drive**. O Google Drive permanece como destino opcional explicitamente marcado na UI como **conveniência / sem proteção append-only**, com aviso recomendando S3/B2/R2 ou SFTP para proteção contra ransomware. *Alternativa descartada:* remover Google Drive ou tratá-lo como equivalente a destinos imutáveis.
- **Exclusões, retenção e teste de restore (Decisão fechada — 25/12/2026):** ficam fora do backup o **índice do Meilisearch** (reconstruível do banco), a **sessão do WhatsApp** (evita revogação/dupla sessão), caches e modelos Ollama. Retenção padrão **7 diários / 4 semanais / 12 mensais**. Teste automatizado de restauração roda **1× por semana** em diretório temporário isolado com arquivo canário. *Alternativas descartadas:* incluir índice/sessão no backup, testar apenas mensalmente ou rodar apenas verificação parcial sem restore completo.

## Segurança

Todas as medidas abaixo são **Decisões fechadas (25/12/2026)**:

- **Autenticação e recuperação:** **Passkey como login principal** com suporte a **múltiplas passkeys cadastradas** (ex.: iPhone + notebook) + **senha de reserva longa gerada pelo sistema** + **trava progressiva de tentativas** + **aviso explícito quando houver login por senha** + recuperação offline via CLI/SSH no próprio servidor (`php artisan james:recover`). *Alternativas descartadas:* passkey-only sem reserva ou senha + TOTP como padrão.
- **Sessão em banco revogável, cookie `__Host-` e `remember-me` condicional:** sessões persistidas em banco (revogáveis individualmente em tela de sessões ativas) com cookie `__Host-`. **`remember-me` longo no iPhone/PWA é permitido apenas sob condições estritas:** emitido somente após login por **passkey** (login por senha de reserva nunca gera `remember-me`), token rotativo e revogável por dispositivo, e **ações sensíveis exigem reautenticação por passkey** mesmo com sessão válida. *Alternativas descartadas:* sessão stateless em cookie ou `remember-me` irrestrito.
- **Sem E2EE de cliente:** o servidor precisa ler os dados para agregações, alertas, busca interna e contexto controlado da IA. *Alternativa descartada:* E2EE ponta-a-ponta no cliente.
- **Criptografia em repouso (AES-256-GCM desde o dia 1):** usar apenas `encryptString` / casts do Laravel para campos sensíveis. *Alternativa descartada:* `Crypt::encrypt` com serialização PHP (`serialize`) ou adiar criptografia.
- **Envelope por arquivo (`FILE_KEK` + `DEK` por documento):** cada documento privado tem sua chave de dados envolvida pela `FILE_KEK`, facilitando rotação e isolamento. *Alternativa descartada:* chave única global para todo o storage.
- **Tokens MCP por faixa de risco:** tokens Sanctum do `/mcp` têm escopo mínimo e **expiração obrigatória por faixa de risco** — leitura até **90 dias**, escrita/propostas até **30 dias**, escopo sensível até **7 dias** — com renovação simplificada pela interface. *Alternativas descartadas:* expiração única ou tokens sem expiração.
- **Chat sem imagem externa + CSP `img-src` restrita (anti-EchoLeak):** impede exfiltração silenciosa de dados via markdown/imagem gerada em resposta de IA. *Alternativa descartada:* permitir imagens remotas arbitrárias no chat.
- **SSRF com allowlist e validação de IP:** toda busca externa resolve e valida o IP antes da conexão (bloqueando loopback, link-local e faixas privadas). *Alternativa descartada:* blocklist por hostname.
- **Caddy com `admin off`:** fecha a API administrativa local desnecessária em produção. *Alternativa descartada:* deixar admin endpoint ativo.
- **Supply chain do instalador bare-metal:** distribuição por **tarball de release pré-buildado** (`vendor` + assets compilados) com **checksum SHA-256** verificado pelo instalador; build gerado apenas no CI com GitHub Actions pinadas por SHA e cooldown de pacotes. *Alternativa descartada:* `git clone` + `composer install` + `npm run build` diretamente no servidor de produção.

## Classificação de dados e Meilisearch

**Decisão fechada (25/12/2026):**

- **Nunca entram no índice do Meilisearch (nem em `failed_jobs`, logs, snapshots Livewire ou headers MCP):** segredos, credenciais, CPF, chave Pix e dados de conta — inclusive quando aparecerem no meio de uma conversa ou e-mail (campos sensíveis são sanitizados/removidos antes de indexar).
- **Opt-in por módulo (desligado por padrão):** **conversa, e-mail e saúde** só entram no Meilisearch com opt-in explícito por módulo. No onboarding, o James pergunta se o dono deseja ativar esses três módulos, explicando em uma linha o que cada um expõe.
- **Efeito do opt-in:** busca global (`Ctrl+K`) e busca da IA só enxergam módulos com opt-in ligado. Com opt-in desligado, o módulo continua achável por filtro, data e busca exata dentro da própria tela. Ligar o opt-in indexa retroativamente; desligar apaga imediatamente os documentos daquele módulo do índice; apagar um registro remove também do índice.
- **Isolamento e reconstrução:** o índice roda apenas em `127.0.0.1`, fica **fora do backup externo** e é totalmente reconstruível a partir do banco. A chave do Meilisearch nunca vai para o frontend. Todo retorno de busca entregue à IA passa pela mesma sanitização e checagem de permissão por módulo antes de chegar ao modelo.

*Alternativas descartadas:* proibição rígida permanente (inviabilizando busca/RAG nesses módulos mesmo com consentimento) ou indexação irrestrita por padrão.

## WhatsApp

**Decisões fechadas (25/12/2026):**

- **Driver e isolamento:** manter o número pessoal fora da API oficial e usar **`WuzAPI` (`whatsmeow`, MIT)** em quarentena local apenas em `127.0.0.1`, com **sessão fora do backup**, **webhook assinado** e **versão pinada** com atualização deliberada (nunca automática). O James fala com o sidecar exclusivamente atrás de uma **abstração própria mínima** (`parear`, `enviar`, `receber`, `status`), sem vazar chamadas do WuzAPI pelo domínio — permitindo trocar o driver no futuro (ex.: `whatsapp-rust`) sem alterar o restante da aplicação. *Alternativas descartadas:* API oficial, Evolution (telemetria), WAHA (recursos atrás de paywall) e Baileys (Node.js mais pesado e sensível a quebras).
- **Regras de cobrança automatizada:** envios em lote sempre exigem **revisão e confirmação prévia**, respeitam **janela de horário (09h–20h)**, **espaçamento aleatório (30–90s)**, **texto variado** e **teto diário** (ex.: 10 mensagens). Quando o contato responde, a mensagem entra na caixa de entrada do James/Chat como contexto para revisão humana — o sistema **nunca auto-responde nem dá baixa automaticamente**. WhatsApp **nunca** é canal de notificação ou briefing para o Arthur (apenas tela inicial + Push). *Alternativas descartadas:* auto-resposta da IA sobre valores ou limitar apenas a envio unitário sem lote.
- **Conversa e inbox completa (inspiração ZapFlow, sem CRM comercial):**
  - **Debounce:** esperar a pessoa parar de mandar mensagens seguidas e responder à sequência inteira uma única vez.
  - **Controle de pausa:** pausa automática quando o Arthur responde pelo celular; botão de pausar/devolver para a IA por conversa.
  - **Filtros de ruído:** ignorar grupos, status e o próprio número; conversa pessoal fora dos contatos não vira registro.
  - **Normalização de telefone:** tratar com/sem `55` e com/sem `9` sem duplicar contato.
  - **Rascunho e follow-up:** rascunho guardado por conversa; follow-up cai no campo de escrita para revisão antes de enviar.
  - **Mídia nos dois sentidos:** foto, vídeo, documento e áudio (com transcrição quando configurada), sempre validando o arquivo pelos bytes, não pela extensão.
  - **Interações e estado:** reação, citar/responder, editar e apagar a própria mensagem com auditoria, foto de perfil do contato e status de mensagem não enviada.
  - **Pix na conversa:** copia-e-cola gerado localmente, vinculado ao acerto, com QR Code na conversa.
  - **Painel lateral de contexto:** acertos abertos, última conversa e próximo passo do contato.

## Automação: receitas nativas + n8n opcional via MCP

- **Receitas nativas:** automação do dia a dia é receita simples no formato `gatilho → condição → ação`, usando apenas peças do James.
  - **Gatilhos:** agendamento, evento interno, webhook, manual.
  - **Ações:** criar tarefa, rascunho de transação, tag, push, preparar cobrança, chamar ferramenta MCP.
  - **Bloco de IA opcional:** apenas classifica/resume e cai em pendência ou aprovação.
- **Segurança das receitas:** toda automação nasce **desligada**, com teste em dados de exemplo antes de ligar, histórico de execução, teto, *kill switch*, idempotência e auditoria com causador (usuário, IA do James, sistema determinístico, MCP externo). Dinheiro saindo, exclusão e envio a terceiro exigem aprovação. Sem bloco de código arbitrário nem HTTP livre no início.
- **n8n opcional via MCP:** o n8n é vizinho opcional instalado à parte (fora do instalador, não é dependência do núcleo; sem ele o James funciona inteiro). Conexão somente via `/mcp`, com token por escopo e expiração por faixa de risco.
- **Trava no servidor do James:** o n8n pede; o James executa, pede aprovação ou recusa por teto/escopo/regra. Workflow externo não fura aprovação, não envia cobrança sozinho e não recebe dado sensível claro além do mínimo do escopo. Evento que sai para o n8n leva apenas o mínimo necessário, tokenizado quando for identificador sensível.

## Push iOS

**Decisão fechada (25/12/2026):** adotar **Declarative Web Push** em modelo *pull-first*, com briefing pré-computado. O payload não carrega dados sensíveis — apenas **categoria e TTL curto**; o conteúdo é buscado no servidor ao acordar, com notificação genérica de reserva se a busca falhar. Push dispara apenas para **briefing das ~07h** (horário configurável), **vencimento/prazo crítico**, **aprovação pendente** esperando pelo dono e **evento próximo** (antecedência configurável); o restante fica na tela inicial/central. Cada categoria é ligável/desligável nas configurações, com **janela de silêncio noturna configurável** (crítico fura o silêncio apenas se explicitamente marcado). Notificações da mesma categoria agrupam em vez de empilhar, e item já resolvido não gera push atrasado. As chaves **VAPID** entram no backup criptografado para a assinatura sobreviver a restore.

**Alternativas descartadas:** enviar corpo completo/dados sensíveis no payload do push ou disparar push para todas as notificações sem curadoria.

## Calendário

**Decisão fechada (25/12/2026):** começar com **feed `.ics` somente leitura por calendário**, com **URL secreta rotacionável e revogável** nas configurações e opção de **ocultar detalhes (exibir apenas "ocupado")** por calendário. **Google Calendar OAuth** segue como espelho bidirecional opcional. **CalDAV editável (`sabre/dav` embutido)** fica como evolução futura, apenas se o uso real mostrar falta de editar pelo app nativo — mantendo o modelo de dados sem atalho que impeça isso depois (UID estável, recorrência e timezone modelados corretamente desde a fundação).

Regras fechadas de espelhamento: **exclusividade Google OU CalDAV por calendário** (nunca ambos); **tarefas ficam fora do VTODO**; **projeção financeira fica apenas dentro do James** (não sai para calendário externo por privacidade); **exclusão usa tombstone**; **conflito de edição simultânea preserva ambos e avisa o dono** (nunca sobrescreve silenciosamente).

**Alternativas descartadas:** implementar CalDAV editável completo logo na primeira versão, exportar projeção financeira para calendários externos ou usar *last-write-wins* silencioso em conflitos.

## WASM e binários compilados

**Decisão fechada (25/12/2026):** PHP continua orquestrando e guardando regras de negócio e bibliotecas. A documentação registra os caminhos quentes por **função** (ferramenta concreta decidida e validada na implementação/protótipo):
- **Cliente (WASM):** leitura de QR Code e compressão/redimensionamento de imagem pré-upload.
- **Servidor (binários compilados):** busca textual/semântica, geração de PDF, motor de backup e sidecar do WhatsApp.

**Alternativa descartada:** reescrever regras de negócio em Rust/Go por princípio ou rodar processamento pesado de PDF/imagem dentro do request PHP.
