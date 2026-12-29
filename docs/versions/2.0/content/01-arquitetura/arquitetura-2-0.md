---
id: arquitetura-2-0
title: Arquitetura do James
description: Aplicação modular com isolamento pessoal, operações explícitas e base para memória futura.
type: planning
status: proposed
visibility: public
tags: james/2.0, planejamento
related: modelo-de-dados, componentes-tecnicos, enums, migrations, ui-ux-2-0, ia-e-memoria, chat-central, assistente-pessoal-rag, decisoes-e-pendencias
source_refs:
updated: 2026-12-25
---

## Direção confirmada

Laravel com Livewire, Blade, Flux 2 gratuito e o starter kit oficial disponível quando o desenvolvimento começar em 2027. Versões de PHP, Laravel, Livewire e pacotes serão verificadas naquele momento. Flux Pro não faz parte do requisito.

O produto mantém os módulos reconhecíveis do James atual e reorganiza a persistência que limita múltiplos pagamentos, cartões e histórico. Código de domínio validado pode inspirar a implementação; a reescrita não é motivo para abandonar regras úteis.

## Implantação, instalação, atualização e ciclo de vida

O James 2.0 roda em servidor dedicado com HTTPS obrigatório (Caddy padrão: Let's Encrypt automático para domínio público; `tls internal` ou Tailscale HTTPS para rede local).

- **Instalação oficial (21–25/12/2026):** 100% self-hosted pessoal (hospedagem gerenciada para terceiros descartada em 25/12/2026). Instalador bare-metal em um comando focado em **Debian e Ubuntu LTS** distribuindo **tarball de release pré-buildado** (`vendor` + assets compilados) com **verificação de checksum SHA-256** (build apenas no CI com Actions pinadas por SHA, sem rodar Composer/Node no servidor), mais **Docker Compose oficial** para qualquer outro sistema, com volumes documentados para arquivos e modelos. Desinstalação limpa remove o que foi instalado sem deixar lixo no host.
- **Update em dois canais e rollback (21–25/12/2026):** `release` (estável, padrão) e `master` (early), com aviso discreto na interface. No bare-metal (sem Docker), o update usa release imutável com symlink, nunca extraindo por cima da versão ativa; rollback volta o symlink para o release anterior e bloqueia/avisa se houve migration irreversível. Upgrade major fica fora do update normal.
- **Gates de invariante no CI (25/12/2026):** aritmética exata em centavos, isolamento por `user_id`, teste de restore de backup com canário e validação da documentação (`aurelius check`).
- **Primeiro uso estilo FitFolio:** uma pergunta por tela, progresso fino, conta e senha depois da prévia e sem tour de coach-mark. Dado pessoal é opcional e pulável; dado sensível (CPF, RG, Pix) fica em tela própria opcional depois da privacidade, com motivo por campo e acesso da IA desligado por padrão. Pix reaproveita o perfil com vários identificadores; perfil e pessoas aceitam vários telefones e e-mails. Animação pixel/dither só entra em login, primeiro uso e empty state, respeitando `prefers-reduced-motion`.
- **Proteção do primeiro acesso:** token descartável de bootstrap impresso no terminal ao fim da instalação (expira após uso ou tempo; renovável via CLI), liberando o onboarding web com segurança.
- **Autenticação e recuperação (25/12/2026):** **Passkey como login principal** com suporte a múltiplas passkeys cadastradas (ex.: iPhone + notebook), acompanhada de **senha de reserva longa gerada pelo sistema**, **trava progressiva de tentativas**, **aviso explícito em login por senha** e recuperação offline via CLI/SSH no próprio servidor (`php artisan james:recover`).
- **Tokens MCP por faixa de risco (25/12/2026):** tokens Sanctum do `/mcp` têm expiração obrigatória por faixa — leitura até 90d, escrita/propostas até 30d, sensível até 7d — com renovação fácil na UI.
- **Módulos e integrações:** esconder módulo é diferente de desativar e diferente de apagar (`esconder ≠ desativar ≠ apagar`); módulos não-core ocultáveis somem da navegação, feed e ferramentas da IA sem apagar dado. Evitar FK obrigatória entre módulos opcionais. Offline serve para captura, não offline-first.
- **Conta Google institucional e GPS:** testar e tratar conta Google institucional além do Gmail pessoal (BYO OAuth documentado + degradação limpa se o admin bloquear algum escopo, ex.: `.ics`). GPS é coletado apenas sob demanda em módulos/ações explícitas (Lugares/check-in, Viagens, abastecimento/oficina), nunca em segundo plano, retido junto ao registro e apagável quando o usuário quiser.
- **Imposto de integração:** toda integração externa apodrece com o tempo; o desenho sempre degrada para o uso manual sem perder dado.

Manter código, configuração e dados persistentes identificados para atualização e backup. O procedimento de atualização prevê dependências, migrations, caches e reinício dos processos persistentes.

## Instalação pessoal

A instalação opera com um único usuário proprietário. A tabela `users` permanece convencional e permite múltiplos registros estruturalmente. O fluxo de instalação cria uma conta via `/setup`, e o produto oferece login e manutenção do próprio perfil. Cadastro público, convites, gestão de outras contas e compartilhamento ficam fora do escopo atual. **Sem tabela `spaces` nem `space_id`** (decisão de 19/12/2026): a propriedade fica diretamente ligada ao usuário dono (`user_id` / `owner_user_id`), com preferências em `user_preferences`. A autenticação, as Policies e o escopo persistido continuam aplicados a todas as entradas.

Contato, empresa e participante de rateio pertencem ao catálogo do próprio usuário. Não vincular contas reais automaticamente por e-mail/documento. Dividir despesas com parcela própria zero funciona dentro do próprio histórico.

## Conta inicial, primeiro acesso e perfil pessoal

O sistema inicia com o banco **vazio (`users = 0`)**, sem seeder prévio de usuário:

- **Token de bootstrap e setup único (`/setup`):** ao fim da instalação, um token descartável é impresso no terminal (expira após uso ou tempo; renovável via CLI) para liberar o onboarding web. Enquanto não existir conta, `/setup` roda em transação com lock atômico (`Cache::lock` + `User::count() === 0`) e **se desabilita permanentemente** após criar o usuário proprietário; a partir daí existe apenas `/login`.
- **Perfil pessoal completo nas Configurações:** o usuário pode preencher e manter dados pessoais relevantes (como **CPF, RG, data de nascimento, telefone, endereço, chave Pix** e identificadores úteis) em seu perfil. Campos sensíveis usam criptografia em repouso e contam com chave explícita de permissão para decidir se o [Chat central](doc:chat-central) pode consultá-los.

O mecanismo de bootstrap mantém a cardinalidade inicial na aplicação. O banco conserva PKs e FKs convencionais, permitindo várias linhas em `users` e espaços pessoais independentes. Nunca inferir propriedade por `users.first()` ou por um ID fixo.

## Organização modular

Usar monólito Laravel modular por responsabilidades, mantendo transações locais para operações que precisam de atomicidade. Não introduzir microserviços ou motor universal de workflows. CRUD simples segue convenções do projeto; pagamentos, rateios, importações, classificações e notificações justificam Actions/Services específicas.

Fundação comum: identidade/escopo, arquivos privados, auditoria, tags, unidades/moedas, notificações, filas e portabilidade. Módulos mantêm suas tabelas e regras; relacionamentos explícitos conectam financeiro, pessoas, empresas, veículos, diário e lugares.

## Fronteiras propostas

- Documento financeiro descreve o fato; pagamento/alocação descreve a quitação; saldo não depende de tag especial.
- Cartão representa passivo com ciclos/parcelas; pagar fatura não é outra despesa.
- Rateio distingue consumidores e pagadores; nenhum acesso a outra conta é necessário.
- Catálogo de pessoas e organizações oferece identidade reutilizável para fornecedor, prestador, contato e lugar.
- Notificações têm outbox e tentativas; leitura interna não se mistura com transporte externo.
- IA e [Chat central](doc:chat-central) fazem parte da fundação arquitetural (contratos de fontes autorizadas, propostas tipadas, confirmação proporcional, idempotência, desfazer, auditoria, retenção, revogação, três camadas de memória e controle explícito de contexto), mas são **opcionais por desenho**: todo módulo, formulário e fluxo manual funciona integralmente sem IA, sem chave e sem conexão externa.
- Princípio de fronteira da IA: o modelo nunca escreve direto no banco, nunca soma valores financeiros, nunca executa SQL e nunca chama ferramentas fora da allowlist da tarefa. Ele só propõe; o domínio valida e executa via Actions e Policies. Provedor padrão local via Ollama (endpoint compatível com OpenAI), com BYOK pessoal e chave da instalação opcionais, sempre sem fallback silencioso.
- O [Assistente pessoal e RAG](doc:assistente-pessoal-rag) evolui sobre os mesmos contratos e ferramentas do chat central: busca híbrida somente leitura e depois expansão progressiva de ferramentas de escrita por módulo, sem alterar a fonte factual nem o gate do primeiro lançamento migrável.
- Diário e check-ins enriquecem a memória pessoal por registros no site; a localização é capturada somente em ações iniciadas pela pessoa, conforme a preferência e a permissão do navegador. Não há check-in automático ou monitoramento contínuo.
- **Fronteira Servidor (James) vs. PC local:** o James concentra o ERP pessoal, agenda, e-mail relevante (como avisos da faculdade) e rotinas 24/7 no servidor. Tarefas locais de código, terminal, arquivos do computador e notificações de desenvolvimento (como GitHub) permanecem no PC do usuário (ex.: [OpenBot](https://github.com/nightly-labs/openbot)), conectando-se ao James por um **endpoint MCP Streamable HTTP (`/mcp`) autenticado via Bearer Token (Laravel Sanctum por escopo)** — dispensando a criação e manutenção de uma API REST paralela.

## Segurança, Hardening e Criptografia Pós-Quântica (PQC)

A segurança do James 2.0 segue postura *security-first* com **defesa em profundidade** desde a fundação, assumindo operação contínua em servidor Linux auto-hospedado acessado remotamente:

### Criptografia e proteção em trânsito/repouso
- **Dados em repouso (banco e backups):** campos sensíveis do perfil (CPF, RG), chaves BYOK, tokens OAuth, credenciais opacas e arquivos/backups criptografados adotam cifras autenticadas (AEAD) de **256 bits** (`AES-256-GCM` ou `XChaCha20-Poly1305`) com derivação `Argon2id` / `HKDF-SHA-512` — padrão considerado resistente a ataques quânticos (segurança efetiva de ~128 bits contra o algoritmo de Grover).
- **Em trânsito (TLS):** exigir **TLS 1.3 com troca de chaves híbrida pós-quântica (`X25519MLKEM768` — NIST FIPS 203)** no proxy reverso do servidor (Nginx/Caddy com OpenSSL 3.5+) e no túnel de acesso, mitigando captura antecipada (*harvest now, decrypt later*).
- **Envelope e assinaturas assimétricas:** quando houver encapsulamento de chaves de backup ou assinaturas verificáveis, adotar esquema híbrido (**ML-KEM-768 + X25519** e **ML-DSA** — FIPS 203/204), validando em 2027 o suporte nativo do PHP/OpenSSL ou uso de utilitário/FFI dedicado.

### Hardening do servidor Linux, segredos e rede
- **Menor privilégio e unidades `systemd` endurecidas:** serviços (PHP-FPM/HTTP, queue workers, scheduler, PostgreSQL, Meilisearch, Ollama) executam com usuários dedicados sem privilégios de `root`, `umask 0077`, `NoNewPrivileges=yes`, `PrivateTmp=yes`, `ProtectSystem=strict`, `ProtectHome=yes`, `ProtectKernelTunables=yes` e `LimitCORE=0` (impedindo *core dumps* com chaves em memória). Nenhum processo da aplicação ou da IA recebe acesso a sockets privilegiados do host.
- **Gestão de segredos sem exposição em `/proc`:** proteger chaves mestras da instalação via `systemd-creds` (com selo de hardware TPM 2.0 quando disponível no servidor e chave de recuperação offline). Ao invocar processos auxiliares (como automação web ou utilitários criptográficos), **nunca** passar senhas ou tokens por `argv` nem variáveis de ambiente (expostos em `/proc/<pid>/cmdline` e `/proc/<pid>/environ`); entregar segredos exclusivamente por **pipe anônimo / stdin (FD)** com leitura única e fechamento imediato.
- **Superfície de rede mínima:** PostgreSQL, Meilisearch, Ollama e workers internos escutam exclusivamente em `127.0.0.1` ou sockets Unix locais. Apenas o proxy reverso expõe a interface de acesso autorizado, com firewall restritivo (política padrão `drop`), headers de segurança, *rate limiting* rigoroso em `/login`, `/setup` e `/mcp`, e proteção sistemática contra falhas clássicas (OWASP Top 10, BOLA/IDOR e sanitização de uploads).

### Isolamento em dois estágios para automação web e parsers
- **Estágio 1 — Coleta/navegador em sandbox (`bwrap` + `tmpfs` + *Egress Pinning*):** automações web (ex.: Playwright/Chromium em background) rodam em sandbox (`bubblewrap`) com home efêmero em RAM (`tmpfs`, sem acesso a `.env`, banco, mídia privada ou chaves do servidor, mantendo o sandbox interno do Chromium ativo e sem porta CDP exposta). A saída de rede usa **egress pinning** (proxy/firewall por UID liberando somente os domínios e IPs públicos cadastrados na credencial, bloqueando loopback, faixas RFC 1918, link-local, metadata `169.254.169.254` e *DNS rebinding*).
- **Estágio 2 — Parsers de arquivos externos sem rede (`bwrap --unshare-net` + `prlimit`):** parsing e OCR de artefatos externos não confiáveis (PDFs, imagens de notas fiscais, XMLs, `.ics`, planilhas e exportações externas) executam em processo isolado **totalmente sem interface de rede**, com diretório de entrada somente leitura (`--ro-bind`) e limites rígidos de memória, CPU, descritores de arquivo e processos (`prlimit`), devolvendo ao Laravel apenas JSON estritamente tipado e validado — mitigando *zip bombs* e vulnerabilidades em bibliotecas de parsing.

### *Supply chain*, IA e gestão contínua de riscos
- **Skills e dependências auditadas:** arquivos `SKILL.md` e regras declarativas do agente são versionados no próprio repositório e revisados como código; nunca importar *skills* de terceiros sem auditoria (prevenindo *prompt injection* voluntário). Todo texto recuperado de fontes externas (e-mails, páginas web, notas, PDFs) é tratado estritamente como dado não confiável.
- **Auditoria em *staging* isolado e riscos residuais:** revisões de segurança e varreduras automatizadas executam apenas em ambiente de *staging* isolado com dados sintéticos (nunca contra produção). O projeto mantém registrados explicitamente os riscos residuais aceitos no modelo de ameaça, tratando segurança como processo contínuo e não binário.

## Gates de modelagem

O [modelo de dados](doc:modelo-de-dados) propõe um registro de entidades vinculáveis e um livro financeiro interno. Validar ambos em um protótipo pequeno de pagamento misto, fatura parcial, rateio sem parcela própria e importação. Se não passarem pelo critério de simplicidade e reconciliação, simplificar antes de criar o banco definitivo.

## Contratos transversais

Servidor determina proprietário; Models, consultas, Livewire, filas, auditoria, anexos, busca e importações respeitam o mesmo escopo. Revalidar IDs e estado dentro das transações críticas. Banco garante unicidade e FKs; cache e interface são auxiliares.

Dinheiro e quantidades usam aritmética exata. Datas de negócio e instantes de captura são diferentes. Arquivamento preserva histórico; exclusão de rascunho é diferente de estorno de operação efetivada.

Number padroniza a apresentação numérica e monetária. Carbon atende datas e cálculos temporais. Locale, moeda e fuso são resolvidos pelo contexto comum, com fontes e precedência definidas em [Componentes técnicos](doc:componentes-tecnicos). Todos os módulos reutilizam esse contrato.

## Reuso entre projetos

A matriz em [Componentes técnicos](doc:componentes-tecnicos) registra os candidatos concretos do SGE e do James atual, o modo de reaproveitamento e os limites de cada peça. A regra geral é portar comportamentos com contrato útil e adaptar ao domínio pessoal do James; não importar regras acadêmicas do SGE nem carregar limitações do modelo 1.x. Só extrair uma biblioteca compartilhada quando dois projetos precisarem do mesmo contrato estável e a dependência puder ser mantida e testada sem acoplamento aos domínios.

**Meilisearch desde a fundação (21/12/2026):** busca textual e semântica usam Meilisearch desde o início do James 2.0. Consultas estruturadas, integridade e cálculos continuam no PostgreSQL/Eloquent. O contrato de escopo e indexação está em [Componentes técnicos](doc:componentes-tecnicos). Os contratos de memória em três camadas (fonte factual, índice derivado e memória confirmada) e o roteador de contexto também entram desde a fundação.

## Contratos compartilhados de integração

Donos dos fatos, publicação recuperável, revisões, idempotência, limites de somas e propagação de correções estão centralizados em [Integrações e consistência](doc:integracoes-e-consistencia). As notas de cada módulo definem somente os efeitos específicos. Módulos de agenda, tarefas e patrimônio recebem conexões opcionais por extensões, conforme a matriz de dependências.
