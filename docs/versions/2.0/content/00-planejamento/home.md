---
id: home
title: James
description: Planejamento de produto e desenvolvimento dos módulos do James.
type: overview
status: proposed
visibility: public
tags: james/2.0, planejamento
related: planejamento-2-0, modelo-de-dados, migrations, enums, fases-2-0, processo-desenvolvimento, chat-central, assistente-pessoal-rag, modulos-e-integracoes
source_refs:
updated: 2026-12-29
---

## Comece pelo plano

O planejamento preserva a experiência dos módulos atuais e os conecta melhor: finanças com vários pagamentos, cartões, tags assistidas, empresas, veículos, agenda com CalDAV, diário, histórico de lugares e um chat central de IA — self-hosted, gratuito e sempre opcional por desenho (todo fluxo manual continua funcionando sem IA, sem chave e sem conexão externa).

- [Planejamento completo](doc:planejamento-2-0), [escopo](doc:escopo-2-0) e [decisões](doc:decisoes-e-pendencias).
- [Modelo de dados](doc:modelo-de-dados), [migrations](doc:migrations), [enums](doc:enums) e [componentes técnicos](doc:componentes-tecnicos).
- [Exportação, portabilidade e importação genérica](doc:portabilidade-backup).
- [Processo de desenvolvimento e GitHub](doc:processo-desenvolvimento).
- [Fases de desenvolvimento](doc:fases-2-0).
- [Integrações entre módulos e módulos candidatos para depois](doc:modulos-e-integracoes).

O desenvolvimento dos módulos planejados começa em 2027, com o starter kit disponível naquele momento e Flux 2 gratuito. O plano ainda contém propostas a revisar; nenhum schema planejado foi aplicado à versão atual do James.

## Mapa do planejamento

O conteúdo está dividido por assunto, tanto nas fontes quanto na navegação lateral:

| Pasta | O que fica nela |
| --- | --- |
| `00-planejamento/` | Visão geral, escopo, fases e decisões abertas. |
| `01-arquitetura/` | Arquitetura, modelo de dados, UI/UX, auditoria e componentes técnicos. |
| `02-dominios/financas/` | Finanças, cartões, acertos, produtos/preços e assinaturas. |
| `02-dominios/organizacao/` | Tags, pessoas/empresas, notificações, agenda/tarefas, documentos, viagens/reservas, janela de aviso/procedimentos e hoje/revisão guiada. |
| `02-dominios/memoria-e-contexto/` | Diário, lugares/check-ins, links/ler depois, mídia/jogos, IA, chat central (com modo código) e RAG. |
| `02-dominios/bens-e-saude/` | Veículos, patrimônio, casa, garantias/emprestei, cozinha/despensa e saúde/treinos. |
| `03-dados/` | Catálogos e especificações detalhadas de enums e migrations. |
| `04-migracao/` | Portabilidade permanente, backup e importação genérica. |

### Módulos financeiros

[Finanças](doc:financas) · [Cartões](doc:cartoes) · [Acertos](doc:acertos) · [Produtos/preços](doc:produtos-precos) · [Assinaturas](doc:assinaturas).

### Organização pessoal

[Documentos](doc:documentos-arquivos) · [Tags](doc:tags) · [Pessoas/empresas](doc:pessoas-empresas) · [Notificações](doc:notificacoes) · [Agenda/tarefas](doc:agenda-tarefas) · [Viagens e reservas](doc:viagens-reservas) · [Janela de aviso e procedimentos](doc:procedimentos-burocraticos) · [Hoje e revisão guiada](doc:hoje-revisao-guiada).

### Memória e contexto

[Diário](doc:diario) · [Lugares/check-ins](doc:lugares-checkins) · [Links e ler depois](doc:links-ler-depois) · [Mídia e jogos](doc:midia-jogos) · [IA e provedores](doc:ia-e-memoria) · [Chat central (com modo código)](doc:chat-central) · [Assistente pessoal e RAG](doc:assistente-pessoal-rag).

### Bens e saúde

[Veículos](doc:veiculos) · [Patrimônio](doc:patrimonio) · [Casa](doc:casa) · [Garantias e "emprestei"](doc:garantias-emprestei) · [Cozinha e despensa](doc:cozinha-despensa) · [Saúde/treinos](doc:saude-treinos).

[Documentação e código do James 1.x no repositório james-legacy](https://github.com/james-suite/james-legacy).

[Integrações e consistência entre módulos](doc:integracoes-e-consistencia) e [portabilidade completa](doc:portabilidade-backup) reúnem os contratos transversais.
