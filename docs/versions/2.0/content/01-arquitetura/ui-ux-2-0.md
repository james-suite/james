---
id: ui-ux-2-0
title: UI e UX — componentes e jornadas
description: Flux UI como padrão visual do James, com referências adaptadas de outros produtos.
type: planning
status: proposed
visibility: public
tags: james/2.0, planejamento
related: tags, cartoes, acertos, notificacoes, veiculos, produtos-precos, componentes-tecnicos, chat-central, assistente-pessoal-rag
source_refs: https://tuffui.com/components, https://github.com/last-refuge/overlook, https://easyui.site/components, https://github.com/sge-suite/sge/blob/master/resources/views/components/sector/%E2%9A%A1command-palette.blade.php, https://github.com/sge-suite/sge/blob/master/app/Support/SectorCommandPaletteItems.php, https://github.com/sge-suite/sge/blob/master/app/Support/SectorCommandPaletteSearch.php, https://github.com/sge-suite/sge/blob/master/resources/js/keyboard-navigation.js, https://github.com/sge-suite/sge/blob/master/resources/views/components/keyboard-shortcuts-modal.blade.php, https://stitch.google.com/projects/4366870569694186776
updated: 2026-12-29
---

## Linguagem do produto

Manter nomes e caminhos reconhecíveis: contatos, finanças, cartões, acertos e histórico. Melhorias devem reduzir trabalho para registrar a vida; não tornar cada cadastro uma ficha obrigatória extensa. Desktop é o foco de gestão; celular deve servir bem para captura, check-in, diário, recibo, gasto e consulta rápida.

Usar o starter kit disponível em 2027. Flux UI, na edição gratuita, é o padrão de design do sistema: componentes, tokens, tipografia, cores, espaçamentos, superfícies, bordas, estados e movimentos definem a aparência final das telas. Preferir seus componentes; quando faltar um comportamento necessário, criar componente próprio do James usando o mesmo padrão visual e de acessibilidade.

Outros produtos, inclusive SGE e TuffUI, podem inspirar organização, hierarquia, visualização de dados e comportamento de interação. Adaptar essas ideias para o estilo Flux UI; não importar a aparência visual de outra biblioteca. Do SGE podem ser reaproveitados os padrões de select pesquisável/creatable, upload, loading, confirmação e auditoria. O combobox do James será implementação própria inspirada no SGE, composta e estilizada conforme Flux UI; não pressupor licença Pro.

Form Objects, validação, uploads temporários, propriedades computadas, paginação e estados de carregamento usam os recursos do Livewire descritos em [Ecossistema Laravel](doc:ecossistema-laravel). Avaliar lazy loading e navegação aprimorada por tela, com ciclo de vida explícito dos widgets JavaScript e preservação dos rascunhos.

O histórico oferece reversão seletiva por campo ou seleção de campos de uma edição, com prévia de valores atuais/anteriores, conflitos e confirmação. Elegibilidade e correções de domínio seguem [Auditoria e histórico](doc:auditoria-2-0).

## Operação completa por teclado

O James 2.0 no desktop deve ser integralmente operável somente via teclado — navegação entre módulos, filtros, tabelas, formulários densos, seletores, modais e ações rápidas não podem exigir mouse. O padrão adotado é o modelo **híbrido** (Command Palette + sequências `G` + inicial + teclas contextuais) apoiado sobre a base de acessibilidade WAI-ARIA.

| Camada | Padrão | Comportamento |
| --- | --- | --- |
| Base acessível (WAI-ARIA) | `Tab`, `Shift+Tab`, setas, `Enter`, `Space`, `Esc` | Ordem lógica de foco, foco sempre visível, focus trap em modais/drawers com retorno ao elemento de origem e navegação por setas em tabelas, abas, menus e seletores (`PartyPicker`, `TagPicker`, `CategoryPicker`). |
| Atalhos globais | `Ctrl/Cmd+K`, `Esc`, `Ctrl/Cmd+Enter`, `Ctrl/Cmd+Shift+Enter` | Funcionam em qualquer contexto, inclusive com o cursor em campos de texto: `Ctrl/Cmd+K` abre a Command Palette (busca global via Scout/Meilisearch, troca de módulo e ações rápidas); `Esc` fecha overlays, limpa seleção ou tira foco do campo; `Ctrl/Cmd+Enter` envia o formulário ativo; `Ctrl/Cmd+Shift+Enter` salva e abre novo registro quando a tela suportar lançamento em sequência. |
| Navegação entre telas ("Go to") | `G` + inicial do nome exibido na interface | Sequência de duas teclas sem modificadores, usando a inicial do rótulo visível da tela (por exemplo, `G D` para Dashboard, `G F` para Finanças, `G C` para Cartões, `G A` para Acertos). Conflitos de inicial são resolvidos explicitamente no registro central ou delegados à Command Palette. |
| Ações contextuais da tela | `/`, `N` ou `C`, `J`/`K`, `Enter`, `E`, `?` | Disparam somente fora de `input`, `textarea`, `select` ou áreas editáveis: `/` foca busca/filtro da tela; `N`/`C` cria novo registro no módulo atual; `J`/`K` (espelhando `↓`/`↑`) percorre listas e tabelas; `Enter` abre e `E` edita o item focado; `?` abre o mapa de atalhos da tela atual. |

### Regras de implementação e descoberta

- **Registro central de atalhos:** manter um mapa único em JavaScript/Alpine para declarar escopos (global, tela, modal) e impedir colisões entre módulos.
- **Respeito ao navegador e ao sistema operacional:** evitar atalhos que colidam com ações nativas do navegador (`Ctrl+T/W/N/R/L/F`) ou com acentuação e gerenciadores de janela (`Alt + letra`).
- **Descoberta progressiva:** exibir dicas discretas de tecla (*Key Hints*) em botões, menus e na Command Palette, além da ajuda contextual em `?`.

### Modal de busca rápida (Command Palette) e atalhos — referência SGE

O SGE implementa um modal de busca rápida ([`command-palette.blade.php`](https://github.com/sge-suite/sge/blob/master/resources/views/components/sector/%E2%9A%A1command-palette.blade.php)) integrado à navegação por teclado ([`keyboard-navigation.js`](https://github.com/sge-suite/sge/blob/master/resources/js/keyboard-navigation.js)) e ao modal de atalhos ([`keyboard-shortcuts-modal.blade.php`](https://github.com/sge-suite/sge/blob/master/resources/views/components/keyboard-shortcuts-modal.blade.php)), servindo de referência direta para unificar busca global, navegação entre módulos e ações rápidas no James 2.0.

| Peça no SGE | Comportamento a adotar no James | Adaptação para o James 2.0 |
| --- | --- | --- |
| Modal em `Ctrl/Cmd+K` ([`command-palette.blade.php`](https://github.com/sge-suite/sge/blob/master/resources/views/components/sector/%E2%9A%A1command-palette.blade.php)) | Abre no desktop (`>= 1024px`), foca e seleciona o campo de busca ao abrir, navega por `Livewire.navigate`, suporta `↑`/`↓` entre itens, `Tab`/`Shift+Tab` para pular entre grupos, `Enter` para abrir/baixar e `Esc` para fechar devolvendo o foco ao elemento anterior. | Estilizar com Flux UI gratuito e expor atalho visual na barra lateral para acionar o mesmo evento. |
| Catálogo local de páginas e ações ([`SectorCommandPaletteItems`](https://github.com/sge-suite/sge/blob/master/app/Support/SectorCommandPaletteItems.php)) | Lista páginas e ações rápidas com palavras-chave, filtrada localmente com normalização de acentos (`NFD`), múltiplos tokens e tolerância a pequenos erros de digitação (*fuzzy* por distância de edição). Prefixo `>` restringe a busca a páginas e ações sem consultar o servidor. | Substituir rotas e permissões acadêmicas pelas telas e ações dos módulos do James (finanças, cartões, acertos, contatos, tags, veículos, documentos, diário, agenda/tarefas). |
| Busca remota multi-índice ([`SectorCommandPaletteSearch`](https://github.com/sge-suite/sge/blob/master/app/Support/SectorCommandPaletteSearch.php)) | Dispara `multiSearch` no Meilisearch com *debounce* (~280 ms) a partir de 2 caracteres, descarta respostas antigas por sequência (`searchSeq`), hidrata os registros encontrados no banco e mantém páginas/ações locais funcionando se a busca estiver indisponível. | Aplicar filtro obrigatório de `user_id` e Policies do usuário no servidor em todos os índices pesquisáveis (transações, contatos/empresas, tags, documentos, veículos, entradas de diário, tarefas). |
| Acessibilidade WAI-ARIA | Campo com `role="combobox"`, `aria-controls` e `aria-activedescendant` sincronizado com `role="listbox"` / `role="option"`, além de rodapé com dicas de teclas (`↑↓`, `Tab`, `↵`, `>`, `?`). | Manter o mesmo contrato semântico e o gerenciamento de foco de diálogos em JavaScript. |
| Modal de atalhos em `?` ([`keyboard-shortcuts-modal.blade.php`](https://github.com/sge-suite/sge/blob/master/resources/views/components/keyboard-shortcuts-modal.blade.php)) | Exibe atalhos globais e da tela com detecção de plataforma (`macOS` vs `Windows / Linux`) e inclui painel expansível e filtrável com todas as páginas, ações e palavras-chave indexadas na busca rápida. | Integrar ao mapa central de atalhos da tela atual (incluindo sequências `G` + inicial e teclas contextuais) para servir como índice vivo de descoberta. |

## Referências visuais

As referências abaixo servem para explorar hierarquia, composição, visualização de dados e interação. Não definem requisitos, textos, métricas, identidade visual nem dependências do James. A identidade visual continua sendo Flux UI; cada padrão deve ser refeito nesse estilo e validado nas jornadas dos módulos.

### Overlook — referência para e-mails

[Overlook](https://github.com/last-refuge/overlook), consultado em 15 de novembro de 2026, é um cliente Linux em Rust/GPUI com licença MIT. Seu README descreve uma experiência Gmail com três painéis, rascunhos persistentes e fila de saída durável. Os padrões abaixo podem orientar o futuro módulo de e-mails do James.

- Navegação por pastas/marcadores, lista de conversas e leitura lado a lado, adaptadas ao celular e ao estilo Flux UI.
- Editor com salvamento de rascunho, destinatários sugeridos, anexos, assinaturas e prévia. A assistência de escrita usa os controles de fontes dos diários já planejados.
- Estados visíveis de envio e reconciliação de resultado incerto antes de tentar novamente, com atenção à duplicidade de mensagens.
- Leitura de HTML isolada, com conteúdo remoto condicionado à autorização e anexos consultáveis.
- Organização de mensagens por prioridade com regras explicáveis e reversíveis.

Avaliar esses comportamentos no contexto do servidor Laravel, incluindo persistência, concorrência entre dispositivos e sincronização com Gmail. A referência mantém Flux UI como padrão visual. O contrato de escrita assistida está em [Assistente pessoal e RAG](doc:assistente-pessoal-rag).

### EasyUI — referência de componentes e interações

[EasyUI](https://easyui.site/components), consultado em 15 de novembro de 2026, apresenta componentes React com Tailwind, exemplos interativos e código TypeScript. A página inicial também destaca interações com Framer Motion. O catálogo inclui formulários, navegação, botões, feedback, overlays e autenticação, além de componentes para dados.

Avaliar como inspiração Data Table, Stat Card, gráficos de barras, rosca, área e linha, Activity Heatmap e os padrões de paginação, menus e accordion. Esses exemplos podem apoiar tabelas de gestão, resumos financeiros, histórico de atividades e formulários do James. Prompt Input pode orientar a entrada de pedidos para a escrita assistida.

Adaptar hierarquia, comportamento e movimento aos componentes e tokens Flux UI. Priorizar legibilidade dos dados, teclado, foco, estados de carregamento e preferência por movimento reduzido. A implementação do James segue Livewire/Blade e seus componentes existentes, com interação adicional quando houver benefício concreto na jornada.

### TuffUI

[TuffUI](https://tuffui.com/components) é uma referência ampla de interface: o catálogo reúne 82 componentes React em oito grupos, incluindo fundamentos visuais, telas completas, tabelas, gráficos, formulários, conversa e fluxos de aprovação. A lista abaixo registra o escopo consultado; ela não significa que o James precise reproduzir ou adotar cada padrão.

| Grupo do catálogo | Componentes | Possível leitura para o James |
| --- | --- | --- |
| Foundations (24) | Surface, Action Button, Choice Controls, Status Pill, Segmented Control, Progress Bar, Rolling Number, Text Field, Tooltip, Action Menu, Popover Panel, Modal Sheet, Toast Stack, Select Field, Tab Panels, Disclosure, Agent Avatar, Loading Skeleton, Range Slider, Key Hint, Loader, Empty State, Date Field e Drop Zone | Vocabulário para superfícies, navegação, formulários, feedback e estados vazios/carregando; comparar com Flux e os componentes próprios do James antes de criar algo. |
| Screens (7) | AI Chat, Coding Agent, Data Answer, Booking Assistant, Agent Console, Support Widget e Handoff Inbox | Composições de página prontas. Data Answer pode inspirar análises; Booking Assistant pode inspirar a criação assistida de evento; os demais dependem de uma necessidade própria do produto. |
| Conversation (13) | Streaming Message, Agent Status, Message Branches, Response Feedback, Agent Composer, Agent Question, Chat Thread, User Message, Conversation List, Prompt Suggestions, Attachment Preview, Code Block e Source List | Padrões para um futuro assistente, incluindo conversa, seleção de respostas, anexos e fontes que levam aos registros usados. |
| Tools & Approvals (5) | Tool Approval Queue, Tool Call Block, File Changes, Terminal Output e MCP Servers | Referência para explicar uma ação proposta, seus dados e seu estado. A fila de aprovação pode inspirar a revisão de propostas do assistente; terminal, alterações de código e administração de servidores não são requisitos dos módulos pessoais. |
| Interactive Answers (19) | Chart Card, Dot Histogram, Tick Gauge, Mirror Strips, Radial Dots, Match Field, Radar Chart, Diverging Bars, Blast Radius, Iso Bars, Hex Density, Data Table, Stat Grid, Form Card, Result Carousel, Slot Picker, Confirmation Card, JSON Viewer e Artifact Panel | Reúne cartões e indicadores, visualizações especializadas, tabela, formulário, seleção de horário, confirmação e painel de conteúdo. É a principal referência do catálogo para dashboards e resultados interativos. |
| Planning & Execution (2) | Background Agents Panel e Checkpoint Timeline | Podem inspirar a apresentação de uma tarefa longa e de suas etapas, caso alguma operação futura precise disso. Não implicam execução autônoma contínua. |
| Observability (8) | Run Trace, Eval Results, Lap Timer, Eval Race, Tool Call Graph, Deploy Timeline, Delivery Heatmap e Message Log | São visualizações voltadas principalmente a execuções e avaliação de agentes/sistemas. Podem servir como referência interna pontual para depurar uma execução de IA; não definem uma plataforma de monitoramento em produção para o James. |
| Settings & Usage (4) | Context Window Meter, Memory Panel, Usage Summary e Rate Limits | Memory Panel pode inspirar a tela em que a pessoa consulta, corrige ou apaga o que o assistente lembra. Uso, contexto e limites só devem aparecer se ajudarem a pessoa a entender configuração ou custo da IA. |

#### Aplicações possíveis no James

- **Início e finanças:** Chart Card, Stat Grid e Data Table podem inspirar resumos de entradas/saídas, balanço, faturas e comparações por período. A mesma linguagem pode ser avaliada para histórico de preços, metas, veículos e saúde, sem obrigar todos esses módulos a usar gráficos.
- **Leitura correta dos dados:** todo cartão ou gráfico precisa dizer período, unidade, moeda e critério do total. Consumo, caixa, saldo de acertos e dívida de cartão continuam medidas distintas. Não copiar pontuação financeira ou indicador da captura/TuffUI sem uma definição de domínio própria.
- **Filtros e formulários:** Select Field, Choice Controls, Date Field, Tab Panels, Disclosure, Modal Sheet, Empty State e Drop Zone são referências para interação recorrente. Reusar Flux, o combobox do SGE e componentes existentes quando cobrirem a necessidade; criar componente do James quando faltar comportamento ou regra de domínio.
- **Assistente:** Data Answer, Source List, Attachment Preview, Agent Question e Confirmation Card podem inspirar respostas com fontes e propostas de alteração. A proposta deve mostrar os registros e os campos afetados, permitir editar/cancelar e só gravar após confirmação no módulo dono do dado.
- **Agenda:** Slot Picker e Booking Assistant podem inspirar a apresentação de data, horário, fuso e confirmação quando o assistente sugerir um evento. Eles não escolhem integração de calendário nem autorizam gravação sem revisão.
- **Memória do James:** Memory Panel é uma referência para transparência sobre informações lembradas, sua origem/escopo e ações de corrigir ou esquecer, conforme [Assistente pessoal e RAG](doc:assistente-pessoal-rag).
- **Visualizações especializadas:** histogramas, radial dots, radar, mapas de densidade e gráficos de comparação só entram quando uma pergunta real do módulo se beneficia deles e há dados suficientes. Dar preferência a tabela ou gráfico simples quando transmitir o mesmo resultado com menos interpretação.

O catálogo documenta componentes React instaláveis via shadcn e informa licença MIT. Para o James, a referência atual é de organização, visualização e interação: os componentes equivalentes devem manter a aparência Flux UI. Isso não adiciona React/shadcn como dependência nem altera a direção prevista de Laravel, Livewire e Flux. Qualquer decisão futura de reutilizar código deve conferir a versão e a licença do componente específico no momento da implementação.

## Jornadas prioritárias

| Jornada | Comportamento proposto |
| --- | --- |
| Registrar compra | Descrição e valor primeiro; itens e vários pagamentos em painéis progressivos; mostrar valor pago e restante. |
| Escolher tags | Busca + múltiplas seleções + criar no próprio formulário; salvar nomes pendentes transacionalmente. Catálogo de conta nova começa vazio, sem lista padrão; tags descrevem o registro com precisão e evitam rótulos vagos. |
| Classificar com IA | Classificar separadamente as tags do cabeçalho e dos itens; aplicar ou descartar o conjunto no modo Suggest. Tags específicas ausentes são criadas junto com a aplicação, sem confirmação individual. Preservar escolhas manuais; falha da IA não bloqueia o formulário. Fallback fiscal também exige revisão dos campos extraídos. |
| Associar veículo | Vincular o veículo ao registro financeiro inteiro ou a itens determinados; exibir chip e filtro de veículo na área de tags, mantendo um vínculo tipado separado das tags. |
| Usar o chat central | Conversa contínua com streaming, histórico persistente, citações clicáveis para os registros usados e propostas de ação com confirmar/editar/descartar, respeitando a camada de aprovação/confiança por ferramenta e destinatário. Desligar a IA oculta ou desativa o chat sem afetar nenhuma tela manual. |
| Pagar fatura | Histórico de pagamentos e contas de origem; distinguir fechamento, dívida, atraso e quitação. |
| Dividir despesa | Perguntar quem consumiu e quem pagou; “eu” opcional, parcela zero permitida. |
| Registrar acerto | Mostrar contato/empresa, valor em aberto, pagamento parcial e conta usada quando acompanhada; a liquidação atualiza o saldo sem criar receita/despesa nem uma tag de reembolso. |
| Analisar gastos por pessoa | Escolher a medida: consumo, valor adiantado, saldo a receber/pagar ou caixa recebido/pago. O contato/empresa é dimensão de relatório derivada dos vínculos; não precisa virar tag. |
| Marcar despesa para alguém | Associar a transação ou rateio à Party e definir consumo/pagador; um vínculo não presume dívida, e uma dívida não presume que houve movimentação na minha conta. |
| Arquivar instrumento | Mostrar saldo, faturas e recorrências afetadas; ocultar seletores usuais, manter histórico e quitações antigas. |
| Notificações | Pendências acionáveis e resumos; ler, arquivar ou adiar sem confundir com status de transporte. |
| Importar arquivo | Upload no navegador, progresso, prévia e confirmação para a própria conta, sem seletor de proprietário. |
| Serviço de veículo | Vários itens feitos, peças e mão de obra; tarefa pendente/checklist separado do serviço realizado. |
| Registrar odômetro | Ação curta na ficha do veículo, com valor, data/unidade e origem; não obriga criar abastecimento, serviço ou lançamento financeiro. |
| Ler nota em mercado/posto | Mostrar empresa, possível filial/endereço, itens, produtos sugeridos e confiança; pedir confirmação do lugar/produto quando houver homônimos ou campos incompletos. |
| Conferir preços | No detalhe do produto, mostrar preço por embalagem e por unidade-base, data e lugar; permitir montar uma cesta pessoal e explicar sua cobertura. |
| Diário/check-in | Formulário responsivo no próprio site, com seleção de lugar e botão opcional para usar a localização atual após permissão do navegador. |
| Histórico no mapa | Abrir eventos auditados num mapa privado, com filtro por módulo/período, agrupamento de pontos próximos e link para o registro. Atribuição OpenStreetMap permanece visível; mapa indisponível não afeta o histórico textual. |
| Localização ao salvar | Preferência por usuário, desligada inicialmente; com ela ativa e permissão do navegador, tentar capturar uma posição por submissão manual no site. Mostrar precisão, permitir “salvar sem localização” e nunca bloquear o registro por recusa, demora ou falha. A posição da importação, se capturada, pertence somente à ação de importar, não aos dados históricos importados. |

## Componentes próprios

CommandPalette, KeyboardShortcutsModal, TagPicker, CategoryPicker, AiTagClassifier, VehicleFinancialLinkPicker, PaymentEditor, SplitEditor, SettlementPaymentEditor, PartySettlementSummary, InvoicePaymentsHistory, ArchiveInstrumentDialog, NotificationInbox, ImportWizard, VehicleServiceEditor, ChecklistEditor, PrivateFileUpload e AuditHistory. Reusar componentes reais existentes antes de criar wrappers que apenas mudam nome de um componente Flux.

Todos têm teclado, foco visível, erro por campo, loading por ação e prevenção funcional de duplicatas no servidor. Seletores pesquisam somente dados da pessoa. Filtros e paginação sobrevivem à visita ao detalhe e retorno. Tabelas de gestão recebem versão móvel útil; o check-in funciona no navegador do celular sem aplicativo ou configuração externa.

## Seleção de contatos com Livewire

O PartyPicker é um componente próprio sobre a base gratuita escolhida em 2027 e o combobox do SGE. Compartilha busca, lista de resultados, teclado, seleção e criação rápida entre os módulos. Cada uso define o papel da Party, a cardinalidade e os tipos aceitos. A apresentação identifica pessoa/empresa, nome e detalhe de desambiguação disponível, como apelido ou identificação parcial permitida.

| Contexto | Seleção e retorno |
| --- | --- |
| Fornecedor de transação ou serviço | Uma pessoa/empresa e retorno à transação com dados preservados |
| Consumidores do rateio | Vários contatos com chips removíveis e tabela de cotas |
| Pagadores ao fornecedor | Seleção independente dos consumidores com valor por contribuição |
| Pagador de uma liquidação | Uma identidade, podendo diferir das contrapartes das obrigações |
| Titular/emissor de documento | Papel explicitado junto ao campo |
| Filtro de relatório | Referência tipada Party + papel + medida, com URL restaurável |

### Busca, criação e acessibilidade

Abrir o seletor mostra recentes da própria conta e a busca. Resultados limitados podem carregar mais, com busca digitada, atualização após pequena pausa e loading restrito ao componente. Preservar selecionados visíveis mesmo fora da página atual. Marcar arquivados nos vínculos históricos e oferecer filtro explícito quando a operação permitir usá-los.

A pessoa pode criar contato com nome e tipo no próprio fluxo. Campos adicionais ficam recolhidos. O novo contato aparece selecionado como pendente e é persistido junto ao formulário principal. Cancelamento descarta o rascunho. Usar identificador temporário estável para manter cotas e foco durante a criação. Homônimos legítimos devem poder coexistir e a tela deve permitir escolher após comparar os detalhes disponíveis.

Planejar navegação por setas, Enter, Escape e remoção de chip pelo teclado, com rótulo acessível e anúncio de carregamento/quantidade de resultados. No celular, o mesmo contrato pode abrir painel de seleção com busca focada e lista legível. Fechar devolve o foco ao campo de origem e mantém o rascunho completo.

As consultas Livewire recebem termo, papel e filtros permitidos. O servidor resolve espaço e autorização. Respostas de buscas anteriores devem ser descartadas quando o termo mudou. IDs selecionados e estado atual são revalidados no salvamento. Usar chaves estáveis por identidade, validação contextual, erro próximo da linha e bloqueio de envio duplicado durante a submissão. Alpine pode cuidar de abrir/fechar e teclado local conforme o componente escolhido.

### Rateio

O formulário exibe total da despesa, consumidores e contribuições de pagamento em seções próximas. A opção Eu pertence à identidade do espaço e pode ser marcada em cada papel. Consumir e pagar têm controles independentes. O total e o saldo a distribuir ficam visíveis enquanto as cotas são editadas.

Cada participante tem uma linha estável com identidade, participação no consumo, cota e contribuições. Após escolher contatos, permitir divisão igual entre consumidores selecionados ou edição exata dos valores. Preservar valores já digitados ao pesquisar ou adicionar outro contato. Alterar o grupo de consumidores recalcula somente após ação explícita de recalcular, com diferença visível antes de aplicar.

Antes de salvar, mostrar resumo por pessoa com cota, valor pago e saldo resultante. Para exemplo de R$ 120 pagos por mim para três contatos, mostrar Eu com consumo zero e adiantamento R$ 120, e três cotas de R$ 40. A criação de cotas e obrigações usa o plano de domínio revisado pelo servidor.

Remover uma pessoa com valores ou liquidações associadas exige apresentar as dependências e ação de correção. Reordenar linhas conserva identidades e quantias. Antes de salvar, divergências de soma aparecem junto ao total e às linhas envolvidas.

### Liquidar acertos

Escolher a contraparte mostra obrigações abertas, direção, moeda e saldos. Selecionar uma ou mais obrigações preenche o total sugerido e permite pagamento parcial. Um campo separado identifica quem efetivamente pagou. O resumo mostra destino de cada valor e saldo futuro. A confirmação persiste liquidação, alocações e pagamento financeiro opcional numa operação idempotente.

## Seletores de instrumentos e classificação

PaymentEditor mantém linhas independentes de valor, data, pagador e instrumento. Adicionar um segundo pagamento conserva o primeiro. Mostrar pago, agendado e saldo a pagar separados. A seleção de conta oferece o meio opcional em campo secundário. A seleção de cartão abre parcelas e primeira fatura prevista. Contas/cartões arquivados permanecem identificados em registros existentes, com seleção histórica acessível no fluxo apropriado.

CategoryPicker mostra o caminho Alimentação > Mercado. TagPicker aceita várias tags específicas. O seletor de filtros pode agrupar categorias, tags e relações a pessoas/veículos, com tipo e papel visíveis em cada chip.

FiscalAdjustmentEditor mostra desconto global, valor já atribuído e saldo restante. Escolher item e valor atualiza líquido conhecido e preço por unidade/peso. Distribuir o restante e desfazer uma atribuição são ações explícitas. O painel preserva os valores originais da nota para conferência.

DocumentPicker e seletores de veículos/produtos/lugares reutilizam comportamento de busca, seleção, estado vazio, criação e foco quando os contratos coincidirem. Cada domínio mantém suas regras e confirmação de dados específicos.

Na persistência de contato pendente, mapear seu identificador temporário ao Party criado pela operação idempotente. Repetir a mesma submissão reutiliza o mapeamento e os vínculos. A busca por nome oferece possíveis correspondências sem fundir homônimos automaticamente.

## Revisões compartilhadas

A prévia de correção mostra documentos, pagamentos, rateios, veículos e preços afetados antes de aplicar mudanças financeiras. Distinguir a versão de comprovante usada e a versão mais recente da biblioteca.

Na revisão de rateio parcialmente pago, mostrar consumo total, valor já financiado por pessoa e saldo do fornecedor. Ao selecionar pagamento em dinheiro, valor entregue e troco podem ajudar a calcular o líquido efetivo. Em cadastro manual usual, a opção de consumo pessoal aparece como sugestão visível e pode ser alterada. A importação usa a atribuição demonstrável ou identifica consumo desconhecido.

## Preparação da migração

ImportWizard oferece conversão inicial e envio opcional de arquivo preparado por ferramenta externa. A revisão compara origem e destino com agrupamentos de contatos, tags/categorias, compras/parcelas, acertos e documentos. A pessoa pode filtrar alterações, aceitar grupos, corrigir exceções e confirmar o plano completo em lote.

Mostrar dados financeiros originais, resultado esperado e diferenças justificadas em painéis próprios. A troca de arquivo ou edição do plano atualiza sua revisão, revalida dependências e pede novo aceite. Durante a publicação, o progresso acompanha somente a revisão já confirmada.

## Prototipação

O protótipo de design do James 2.0 é mantido no Google Stitch: [projeto 4366870569694186776](https://stitch.google.com/projects/4366870569694186776). Ele é a referência visual e de navegação para telas, componentes e jornadas durante a prototipação; onde houver conflito de estilo, o padrão Flux UI e as regras de teclado e acessibilidade descritas neste documento prevalecem.

Antes de congelar o schema, prototipar compra mista, fatura parcial, rateio sem parcela própria e importação com divergência. A interface deve explicar a diferença entre gasto, caixa, passivo e crédito de terceiros sem exigir conhecimento contábil.

## Decisões fechadas de design, UX e PDF (21/12/2026)

- **Paleta, tema escuro e tema claro (calibrado em 29/12/2026):** paleta aprovada `#171716`, `#262624`, `#ecece8` com acento laranja `#F58216`. No tema escuro: fundo grafite (nunca preto puro), degraus fundo/card/borda visíveis também no monitor (um pouco mais abertos que no James 1), texto principal quase branco, texto secundário legível (um tom acima do cinza do James 1) e peso mínimo 400/500 no corpo. Desktop com fonte base maior e largura de conteúdo contida, sem espalhar pela tela inteira. Tela só é aprovada depois de julgada no celular e no monitor. Tema claro fica como opção seguindo o sistema, suavizando fundo e superfícies com o laranja como acento pontual.
- **Ícones (29/12/2026):** estilo de referência `bulk` (preenchido com detalhe interno), desenhado pelo Arthur — não copiar SVG de biblioteca paga. Pacote separado na organização sob licença MIT, contendo só os ícones realmente usados, instalável via Composer como componentes Blade. Cuidado com tamanho mínimo: abaixo de ~18px o detalhe interno fecha; em lista densa, variante mais simples respira melhor.
- **Contraste WCAG AA preservando `#F58216`:** texto escuro sobre fundo `#F58216` em botões e badges, mais um token derivado de laranja mais escuro para texto e links sobre fundo claro no tema claro.
- **Raio proporcional (sem pill):** raio proporcional ao tamanho do elemento, com teto de `12px` e piso de `4px`, nunca pill. Pill fica apenas onde a forma é significado (avatar, ponto de status, progresso).
- **Shell flutuante e navegação em camadas:** no desktop, shell flutuante leve (sem `backdrop-blur`) com sidebar limpa mostrando módulos no primeiro nível e sub-navegação dentro de cada módulo.
- **Navbar inferior mobile:** destinos personalizáveis nas configurações; padrão `Início`, `Chat`, `+` (centro, ação rápida), `Agenda` e `Mais`. Tanto `+` quanto `Mais` abrem dropdown.
- **Telas de erro personalizadas:** toda tela de erro traz animação específica do mascote, layout tela cheia 16:9 e mobile, cenário além do personagem, texto na voz do James e saída útil na tela. Nunca cai em página padrão do framework. Funciona sem animação e respeita `prefers-reduced-motion`.
- **Microcopy:** aplicar `minha-cara` e `humanizer` em mensagens da IA e texto de interface (código não se humaniza). Interface em pt-BR mantendo termos técnicos consagrados em inglês quando traduzir soa estranho (`thread`, `deploy`, `backup`, `token`, `prompt`).
- **PDF e fontes:** exportação via **Typst** (binário único leve) num padrão único e legível, com campos ocultáveis configuráveis e padrão seguro; sem link somente leitura, só PDF. Números em fonte mono/tabular na UI e no PDF. Apenas fontes abertas: `Bricolage Grotesque`, `Instrument Sans` e `JetBrains Mono`.
- **Componentes, comportamentos desejados e acessibilidade (Decisão fechada — 25/12/2026):** Flux UI gratuito autorizado para GPL-3.0 (condição: não commitar o código do Flux no repo) e TallStackUI (MIT) como referência de acessibilidade. A documentação de planejamento registra **comportamentos desejados** (transição numérica animada, toast com desfazer, command palette operável por teclado e seletor de data pt-BR próprio — nunca controle nativo do navegador) sem amarrar nomes de bibliotecas de terceiros. Critério de aceitação: **Blade + Alpine primeiro**; **web component vanilla** apenas quando tiver zero runtime pesado, sem build React, acessível WAI-ARIA, tematizável pelos tokens do James, licença compatível com AGPL-3.0 e sem rede/telemetria. Acessibilidade e leitor de tela são requisito do site inteiro.

## Mascote (estado atual e pendência visual)

Criatura de sombra pixel art: cabeça escura com 7 pétalas laranja abertas, olhos quadrados laranja brilhantes, gravata borboleta legível no pescoço e corpo grafite atarracado. São 9 estados: `idle`, `pensando`, `trabalhando`, `esperando aprovação`, `falando`, `ouvindo`, `comemorando`, `reação` e `dormindo`.

Régua visual: pixel perfect de verdade, frame único com duração própria (sem frame repetido), pétala no tamanho aprovado, `idle` fecha no mesmo botão do `dormindo`, em `dormindo` só o Z se mexe, movimento orgânico discreto e mão original na altura do tronco. Frame estático e `reduced-motion` mostram o James normal reconhecível. Na implementação: atlas único com `steps()` ou canvas leve, escala inteira sem borrar, peso mínimo e carregamento preguiçoso.

**Pendência aberta (não trava schema):** o estado *Ouvindo* refeito aguarda reação e aprovação visual final. Não registrar como aprovado até a confirmação do Arthur.

## Interação, formulários e WCAG 2.2

- Campo de dinheiro formata no `blur`, nunca a cada tecla, enviando centavos inteiros ao servidor.
- Validação pune tarde e recompensa cedo; seletor é uma parada de `Tab` só; *safe triangle* só onde existe submenu real.
- Loading usa atraso e permanência mínima; refiltro mantém as linhas anteriores esmaecidas.
- Classificar `undo` vs. confirmação em tabela explícita.
- Tabelas restauram posição e foco ao voltar do detalhe; `wire:key` estável evita pular texto ou foco ao editar ou remover linhas acima.
- WCAG 2.2: foco nunca escondido atrás de shell ou toast, alvo de toque mínimo e alternativa sem arrastar.
