---
id: escopo-2-0
title: Módulos do James
description: Módulos do James preservados e evoluções planejadas com profundidade progressiva.
type: planning
status: proposed
visibility: public
tags: james/2.0, planejamento
related: financas, tags, veiculos, diario, documentos-arquivos, migrations, enums, decisoes-e-pendencias, chat-central, assistente-pessoal-rag, modulos-e-integracoes, saude-treinos
source_refs:
updated: 2026-12-21
---

## Núcleo que deve migrar

[Finanças](doc:financas), [cartões](doc:cartoes), [tags](doc:tags), [acertos](doc:acertos), [pessoas/contatos](doc:pessoas-empresas), [documentos e arquivos](doc:documentos-arquivos), [notificações](doc:notificacoes) e [auditoria](doc:auditoria-2-0). Preservar funcionalidades e dados úteis do 1.x, registrando mudanças que alterem relatórios ou regras. A biblioteca visual completa pode vir depois, mas os anexos e vínculos entram na migração do núcleo.

Melhorias centrais: vários pagamentos por transação, pagamentos de fatura independentes, arquivamento de instrumentos, tags específicas em transações e itens com criação automática pela IA quando necessário, vínculos financeiros com veículos e central de atenção útil.

## Módulos planejados

| Área | Primeira fatia e vínculos |
| --- | --- |
| [Veículos](doc:veiculos) | Cadastro independente de patrimônio, abastecimento preenchido por nota fiscal, custos ligados a itens financeiros, serviço com data real, diário genérico, odômetro e checklist. |
| [Produtos e preços](doc:produtos-precos) | Catálogo pessoal por código/apresentação, preços normalizados vindos de compras e comparação por lugar; cesta “Minha inflação” como evolução posterior. |
| [Agenda e tarefas](doc:agenda-tarefas) | Compromissos, checklists, **listas de compras (lista principal e listas separadas)**, pendências, lembretes, importação `.ics`, feriados opcionais via BrasilAPI e projeções ligadas à origem (sem avisos duplicados). Sincronização bidirecional por conta **CalDAV** hospedada pelo James desde cedo (adicionável no iPhone); feed `.ics` somente leitura como fallback; Google Calendar por OAuth gratuito como segunda integração bidirecional depois do CalDAV. Funciona integralmente sem conectores. |
| [Diário](doc:diario) | Texto, revisões, anexos e contexto da vida; conecta fatos reais e preserva narrativa original. |
| [Documentos e arquivos](doc:documentos-arquivos) | Biblioteca pessoal sobre o mesmo documento usado como anexo em transações, acertos, bens, veículos e diário; versões e prazos, com OCR em fase posterior. |
| [Lugares e check-ins](doc:lugares-checkins) | Check-in manual no site, com posição opcional obtida pelo navegador após ação e permissão. |
| [Patrimônio](doc:patrimonio) | Bens, avaliações e documentos sem duplicar ativos financeiros ou veículos. |
| [Saúde e treinos](doc:saude-treinos) | Rotinas, sessões, medições tipadas e medicamentos (com recorrência pós-execução). Importação manual de XML do Apple Saúde pelo navegador é opcional e sujeita à validação do arquivo. |
| [Mídia e jogos](doc:midia-jogos) | Filmes (nota e resenha), séries por temporada, livros com progresso e jogos no mesmo módulo. Metadado por API opcional; cadastro manual sempre funciona. |
| [Cozinha e despensa](doc:cozinha-despensa) | Receita viva com histórico de versões, plano de refeições, lista de compras e despensa frouxa (`tenho`, `acabando`, `acabou`). |
| [Viagens e reservas](doc:viagens-reservas) | Contêiner flexível unificando carona/bate-volta (modo leve) e viagem longa, com roteiro dia a dia opcional e entidade Reservas enxuta. |
| [Links e ler depois](doc:links-ler-depois) | Lista enxuta com URL, título, tags, nota e status lido/arquivado. |
| [Assinaturas](doc:assinaturas) | Visão sobre recorrências de [Finanças](doc:financas) (totais mensal/anual e alertas de renovação). Doações fica só como tag normal. |
| [Janela de aviso e procedimento burocrático](doc:procedimentos-burocraticos) | Objetos de primeira classe no 2.0 para prazos de cancelamento e processos em etapas (ex.: CNH, transferência), sem workflow engine. |
| [Hoje e revisão guiada](doc:hoje-revisao-guiada) | Feed do dia unificado (consulta agregada) e revisão periódica opcional, sob demanda e sem streak. |
| [Casa](doc:casa) | Tela própria sobre Patrimônio, sem duplicar modelo: lista de imóveis (suporta mais de uma casa), cômodos navegáveis em árvore, notas datadas e tarefas ligadas ao cômodo ou ao imóvel. |
| [Garantias e "emprestei"](doc:garantias-emprestei) | Extensão de [Patrimônio](doc:patrimonio) com data livre de garantia (sem presets CDC), empréstimo a pessoas e localização física em árvore. |
| [IA e provedores](doc:ia-e-memoria) | Contratos de fontes autorizadas, propostas tipadas, confirmação proporcional, idempotência, desfazer, auditoria, retenção e revogação desde a fundação. Padrão self-hosted gratuito via Ollama (endpoint compatível com OpenAI); BYOK pessoal e chave da instalação opcionais. Classificação de tags específicas (criando tags ausentes quando autorizado), fallback fiscal, comandos de agenda e rascunhos por texto. Funciona integralmente sem IA. |
| [Chat central](doc:chat-central) | Conversa contínua no navegador com histórico persistente, streaming via Reverb, ditado por voz local opcional (cai no composer, nunca envia sozinho; sem TTS), propostas revisáveis (confirmar/editar/descartar) e camada de aprovação/confiança por ferramenta e destinatário. Usa as mesmas ferramentas dos módulos, sem acesso direto ao banco. WhatsApp entra como integração própria (nunca via `/mcp`), com driver técnico em aberto para a implementação. Evolui para busca fundamentada em [Assistente pessoal e RAG](doc:assistente-pessoal-rag). |

Consultas opcionais da BrasilAPI complementam os formulários de empresa, endereço, instituição financeira, item fiscal, veículo e agenda (incluindo feriados como camada visual). Outras integrações gratuitas seguem o mesmo padrão de conexão explícita, escopo mínimo, credenciais seguras e revogação: Gmail por OAuth (leitura, resumo e rascunho com revisão e confirmação de envio) e entrega de notificações por Web Push e e-mail (sem canais dedicados como Telegram ou ntfy). Nenhuma integração paga ou externa é requisito para o James funcionar; usos e limites estão nos [componentes técnicos](doc:componentes-tecnicos).

As conexões entre os módulos existentes e as ideias de novas áreas — manutenção da casa, viagens e projetos pessoais — estão em [Módulos candidatos e integrações](doc:modulos-e-integracoes). Documentos e arquivos formam um módulo planejado, com sua base de anexos no núcleo; a biblioteca completa e OCR ainda exigem priorização.

## Recorte do 2.0

Por decisão de 21/12/2026, o marco 2.0 engloba **todos os módulos aprovados juntos** (sem recortar apenas a Camada 1). Cada módulo avança para implementação com campos, estados, ações, autorização, arquivos, auditoria, casos de erro e critérios de aceite definidos. As notas de [migrations](doc:migrations) e [enums](doc:enums) já iniciam esses contratos.

## Fora de escopo

Ficam fora de escopo: **app iOS nativo/xtool**, **Open Finance/Meu Pluggy** (nem opcional), **espaços separados (`space_id`)**, **colaboração entre usuários**, **conta conjunta**, **TTS/leitura em voz alta**, **GitHub**, **Instagram**, **redação de relatório de bolsista**, **hábitos**, **freelas**, **estudos**, **pets**, **plantas**, **motor próprio de feriados** e **compras automáticas ou navegação para compra pela IA**. Qualquer importação opcional do Apple Saúde depende de arquivo exportado pela pessoa e enviado no navegador, após validação do formato.

Os contratos de IA, o chat central (web), Meilisearch desde a fundação e o CalDAV entram no 2.0, mas todo cadastro manual segue funcionando sem IA e sem conectores externos. Site de marketing fica como direção futura, apenas depois do software pronto.

## Portabilidade permanente

Cada módulo entrega exportação completa dos dados pessoais e relações ainda retidos. O usuário também pode exportar relatórios filtrados com medida e critérios declarados. A operação da instalação prevê backup integral e restauração de banco, arquivos e configuração de recuperação. O contrato está em [Portabilidade e backup](doc:portabilidade-backup).

## Evolução dos dados na migração

A migração pode reorganizar os dados antigos para aproveitar o schema do 2.0. O usuário pode preparar os dados manualmente, por conversores ou com ajuda opcional de agente de IA, revisar as transformações e importar o resultado. Preservar a proveniência e explicar diferenças financeiras permite superar limitações de estrutura e classificação do 1.x.
