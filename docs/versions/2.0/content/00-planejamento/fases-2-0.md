---
id: fases-2-0
title: Fases de desenvolvimento
description: Ordem de construção em fatias verticais visíveis, com checklists e critérios de aceite.
type: planning
status: proposed
visibility: public
tags: james/2.0, planejamento
related: modelo-de-dados, migrations, enums, componentes-tecnicos, decisoes-e-pendencias, processo-desenvolvimento, chat-central, assistente-pessoal-rag, saude-treinos, migration-19-health
source_refs:
updated: 2026-12-29
---

## Ordem proposta (fatias verticais visíveis)

Princípio: cada passo termina com uma tela que pode ser aberta no navegador e julgada; nada de construir o backend inteiro antes da tela. PR é seletivo (revisão de trabalho de agente e mudança arriscada); ajuste pequeno e fundação própria vão direto na `master`. IA continua opcional por desenho; a implementação entra no passo 9.

- [ ] **01 — Esqueleto mínimo:** **Laravel Starter Kit** (Livewire) podado — sem registro público —, **Fortify básico** para login e visual James aplicado. Login funcionando.
- [ ] **02 — Onboarding bem feito:** primeiro acesso, criar dono, passkey principal, senha reserva longa gerada pelo sistema, recuperação offline, destino de backup, ligar/desligar módulos (busca/IA em conversa, e-mail e saúde com opt-in por módulo, desligado por padrão). Termina numa home vazia, mas real.
- [ ] **03 — Shell e configurações:** navegação, home, ajustes de conta e instância. [UI e UX](doc:ui-ux-2-0).
- [ ] **04 — Finanças núcleo:** contas, categorias, lançar e listar transação. [Finanças](doc:financas).
- [ ] **05 — Importação genérica:** formato padrão direto e CSV externo com mapeamento de colunas, prévia, validação, deduplicação e mapeamentos salvos, para o uso real migrar cedo com CSV preparado por fora. [Portabilidade e importação](doc:portabilidade-backup).
- [ ] **06 — Agenda e tarefas:** calendário do James como fonte, tarefas e briefing da manhã. [Agenda e tarefas](doc:agenda-tarefas).
- [ ] **07 — Contatos e acertos:** pessoa, chave Pix com lugar próprio e boa UX, divisão por item somando 100%, desconto global rateado proporcional. [Pessoas](doc:pessoas-empresas) e [Acertos](doc:acertos).
- [ ] **08 — Documentos e busca:** upload, busca com opt-in por módulo, segredos e identificadores sensíveis nunca no índice. [Documentos](doc:documentos-arquivos).
- [ ] **09 — IA e MCP:** chat, propostas pendentes aprovadas pelo dono, tokenização reversível de dados sensíveis e MCP com token por faixa de risco. [IA e provedores](doc:ia-e-memoria) e [Chat central](doc:chat-central).
- [ ] **10 — WhatsApp e automações:** conversa/inbox completa do WhatsApp (com driver em quarentena local e regras de cobrança), receitas nativas (gatilho → condição → ação) e conexão opcional com n8n via MCP. [Segurança e WhatsApp](doc:seguranca-backup-whatsapp-propostas).
- [ ] **11 — Módulos de borda:** veículos, consumíveis, desejos/objetivos e o restante do planejamento ([Patrimônio](doc:patrimonio), [Saúde](doc:saude-treinos), [Diário](doc:diario), [Lugares](doc:lugares-checkins), [Produtos e preços](doc:produtos-precos), [Cartões](doc:cartoes)).
- [ ] **12 — Endurecimento e release:** instalador, backup com restauração testada e tarball de release com checksum e assinatura (excluindo `docs/` e dependências do Aurelius do pacote de produção). [Portabilidade e backup](doc:portabilidade-backup) e [Processo](doc:processo-desenvolvimento).

## Checklist por funcionalidade, inspirado no SGE

- [ ] Problema, regra, estados e critérios de aceite descritos.
- [ ] Recursos nativos do [ecossistema Laravel](doc:ecossistema-laravel) avaliados antes de uma implementação própria; ferramentas opcionais têm decisão registrada.
- [ ] Enum/catálogo escolhido com motivo; migrations e FKs revisadas.
- [ ] Propriedade pessoal validada em consultas, seletores, Action, Policy, arquivo e Job.
- [ ] Transação, concorrência e idempotência definidas onde houver efeitos financeiros/externos.
- [ ] Histórico, exclusão, arquivamento, notificações e IA avaliados sem copiar segredos.
- [ ] UI com estados de erro/vazio/carregamento e captura móvel útil.
- [ ] Formatação e entrada usam o contexto regional comum; dados persistidos e exportados conservam precisão e formato canônico. Busca aplica escopo pessoal e declara quais campos serão indexados.
- [ ] Tela julgada no celular e no monitor antes de considerar pronta.
- [ ] Testes de comportamento, autorização e invariantes; formatação e build pertinentes.
- [ ] Notas Aurelius e catálogos técnicos coerentes com o que realmente foi implementado.

## Exemplos de aceite

Usar os [cenários de validação](doc:cenarios-de-validacao) para avaliar o schema, os protótipos e os fluxos antes da liberação. São critérios planejados, não resultados de testes executados.

## Gates adicionais da revisão integrada

O protótipo do núcleo inclui pagamento anterior ao rateio, compra parcialmente paga ao fornecedor, devolução em instrumento diferente, estorno de liquidação e descontos parciais. O plano documental inclui evidência fixada por versão e falhas entre armazenamento e banco.

A entrega de portabilidade inclui importação do pacote pessoal 2.0 em destino vazio e a conferência de todos os módulos habilitados. Agenda manual e tarefas genéricas precisam ser verificadas também com IA/veículos desabilitados. Os casos completos estão em [Cenários de validação](doc:cenarios-de-validacao) e [Integrações e consistência](doc:integracoes-e-consistencia).
