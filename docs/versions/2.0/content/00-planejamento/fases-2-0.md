---
id: fases-2-0
title: Fases de desenvolvimento
description: Marcos executáveis com dependências, validação de schema e critérios de migração.
type: planning
status: proposed
visibility: public
tags: james/2.0, planejamento
related: modelo-de-dados, migrations, enums, componentes-tecnicos, compatibilidade-legado, decisoes-e-pendencias, chat-central, assistente-pessoal-rag, saude-treinos, migration-19-health
source_refs:
updated: 2026-12-25
---

## Ordem proposta

- [ ] **00 — Descoberta e decisões:** inventário 1.x e regras de relatórios; aprovar categorias/tags, recorte do lançamento e decisões em [Pendências](doc:decisoes-e-pendencias).
- [ ] **01 — Provas de modelagem:** validar documento/pagamento/alocação, livro interno e records com compra mista, fatura parcial, liquidação de acerto, devolução comercial e rateio sem parcela própria. Definir fonte única dos saldos antes de escrever todas as migrations.
- [ ] **02 — Fundação com contratos de IA e contexto:** starter kit de 2027, Flux 2 gratuito (com TallStackUI MIT como referência de acessibilidade), Blaze, banco iniciando vazio (`users = 0`) com `/setup` protegido por token descartável de bootstrap, login por múltiplas passkeys + senha longa de reserva, e FKs de propriedade (`user_id` / `owner_user_id`, sem espaços separados) preservadas. Inclui ambiente em servidor dedicado com HTTPS (Caddy), Reverb/Echo, Policies, tipos monetários, contexto regional compartilhado (Number/Carbon), **Meilisearch desde a fundação** (textual e semântica, com classificação de dados e opt-in por módulo), mídia privada e auditoria (4 causadores + sub-identidade). Também define os contratos-base de IA e contexto: fontes autorizadas por módulo, tokenização reversível de dados sensíveis, propostas tipadas (expiração 72h), confirmação proporcional ao efeito, idempotência, desfazer, auditoria, retenção, revogação, três camadas de memória, roteador de contexto, orçamento em três moedas e provedor local opcional (Ollama/OpenAI-compatible) com BYOK. O sistema opera sem IA configurada. [Pacotes 00–02](doc:migrations), [IA e provedores](doc:ia-e-memoria) e [contratos compartilhados](doc:componentes-tecnicos).
- [ ] **03 — Pessoas e classificação:** contatos/empresas/grupos, tags/categorias, aliases, combobox com criação e regras locais. [Pessoas](doc:pessoas-empresas) e [tags](doc:tags).
- [ ] **04 — Financeiro:** documentos/itens e uploads pelo registro documental compartilhado, leitura revisável de XML/QR/imagem, adaptadores fiscais por UF (avaliar o scraper existente do RS), pagador explícito, múltiplos pagamentos, transferências, estornos, relatórios e arquivamento. Comprovantes enviados aqui também aparecem na biblioteca, e os demais módulos seguem a mesma regra. Provar idempotência e somas sob concorrência. [Finanças](doc:financas) e [documentos](doc:documentos-arquivos).
- [ ] **05 — Cartões e recorrências:** ciclos congelados, parcelas, várias contas por fatura, limite e ocorrências sem duplicatas. [Cartões](doc:cartoes).
- [ ] **06 — Acertos:** participantes/pagadores distintos, parcela própria zero, obrigações e liquidações com integração financeira. [Acertos](doc:acertos).
- [ ] **07 — Agenda local, `.ics` e chat central mínimo:** agenda local (início/fim, fuso original, dia inteiro, recorrência, ID estável e revisão), importação `.ics`, camada financeira opcional com toggle (só interna), feed `.ics` somente leitura por calendário (URL rotacionável + opção "só ocupado") e Google Calendar OAuth opcional (CalDAV `sabre/dav` adiado como evolução futura). Em paralelo, **chat central mínimo** na web: conversa contínua com histórico persistente, streaming, ditado local opcional no composer, ferramentas de leitura dos módulos prontos (finanças, cartões, acertos, agenda) e propostas revisáveis (confirmar/editar/descartar) via Actions/Policies. Tudo funciona sem integrações externas e sem IA. [Agenda](doc:agenda-tarefas) e [Chat central](doc:chat-central).
- [ ] **08 — Comunicação:** central de atenção, preferências individuais, outbox e tentativas, Web Push (PWA iOS/Android e desktop), e-mail, resumos e lembretes que acompanham o domínio (sem canais dedicados como Telegram/ntfy). [Notificações](doc:notificacoes).
- [ ] **09 — Migração real:** backport do exportador por navegador no 1.x, pacote consistente, upload no 2.0, prévia para a própria conta e reconciliação. Automatizar os cenários de [compatibilidade](doc:compatibilidade-legado). Cumpre integralmente o gate do primeiro lançamento migrável.
- [ ] **10 — IA inicial completa:** classificação de transações e itens com tags específicas (criando tags ausentes na mesma operação autorizada, com proveniência, auditoria e desfazer), fallback `FiscalExtraction` só quando XML/QR/leitor determinístico da UF não atender, `CalendarCommand` e `TransactionDraft` (sempre Draft, sem efetivar pagamento). Inclui camada de aprovação/confiança por ferramenta e destinatário, registrada e revogável. Sem classificação automática de categorias nem acesso direto do modelo ao banco. [IA e provedores](doc:ia-e-memoria) e [Chat central](doc:chat-central).
- [ ] **11 — Veículos e organização:** cadastro independente de bem patrimonial, abastecimento preenchido pela nota e ligado ao item financeiro, pagador explícito, serviços com datas reais, diário genérico, odômetro, checklists, tarefas e **listas de compras (principal e separadas)**. Inclui projeções de manutenção na agenda sem avisos duplicados e ferramentas de leitura/proposta de veículos e documentos no chat central, com **acesso contínuo** às listas de compras. [Veículos](doc:veiculos), [agenda e tarefas](doc:agenda-tarefas) e [Chat central](doc:chat-central).
- [ ] **12 — Diário e lugares:** vários diários com notas/revisões, cadastro de lugares e check-in responsivo no próprio site (localização opcional solicitada pela pessoa); acoplar ferramentas de leitura/proposta de diário e lugares ao chat central. [Diário](doc:diario) e [lugares](doc:lugares-checkins).
- [ ] **13 — Patrimônio e saúde/treinos:** valores e unidades reproduzíveis, sem duplicação financeira; módulos podem ter releases próprios. Começar com registros manuais e a estrutura local de treinos. [Patrimônio](doc:patrimonio) e [saúde](doc:saude-treinos).
- [ ] **13A — Importação manual do Apple Saúde, se validada:** inspecionar um arquivo XML real, confirmar cobertura e tamanho e, se útil, implementar importação pelo navegador com prévia, deduplicação e exclusão segura do arquivo. Sem app iOS, HealthKit, endpoint móvel ou sincronização. [Contrato de saúde](doc:migration-19-health).
- [ ] **14 — Produtos e preços:** códigos, catálogo pessoal, unidade normalizada, lugares de compra, histórico e cesta pessoal quando houver cobertura suficiente. [Produtos e preços](doc:produtos-precos).
- [ ] **15 — Busca fundamentada (RAG), somente leitura e conectores adicionais:** consolidar busca híbrida (SQL/Actions e **Meilisearch desde a fundação** para busca textual e semântica) com citações validadas, filtros por usuário/fonte, memória confirmada e abstenção sem evidência. Na mesma etapa ou em paralelo após o CalDAV, avaliar e entregar conectores OAuth gratuitos com classes próprias determinísticas: **Google Calendar** (várias contas, exclusividade Google ou CalDAV por calendário, IDs estáveis, revisão, idempotência, exclusões, conflitos e revogação) e **Gmail** (leitura, resumo e rascunho com revisão e confirmação de envio).
- [ ] **16 — Ferramentas de escrita do assistente:** expandir propostas de escrita revisáveis por módulo no chat central (web), uma ferramenta de cada vez, com Policies, camada de aprovação/confiança por ferramenta e destinatário, aprovação em lote por faixa de risco (dinheiro saindo/exclusão sempre individual), confirmação proporcional ao efeito, idempotência, desfazer e auditoria. *(Ditado local no composer entra no chat; WhatsApp entra como integração própria via WuzAPI, nunca via `/mcp` nem como canal de alerta; TTS fica fora de escopo.)*
- [ ] **17 — Preparação de produção:** revisão de segurança (hardening `systemd`, `systemd-creds`, superfície de rede mínima e sandbox `bwrap`/`prlimit` para parsers e automação web com *egress pinning*), auditoria automatizada em *staging* isolado com dados sintéticos e registro formal de riscos residuais. Também cobre performance, acessibilidade, backup autenticado com teste automático de restauração, exclusão, atualização, documentação, plano de suporte e aprovação do recorte final do primeiro lançamento.

## Checklist por funcionalidade, inspirado no SGE

- [ ] Problema, regra, estados e critérios de aceite descritos.
- [ ] Recursos nativos do [ecossistema Laravel](doc:ecossistema-laravel) avaliados antes de uma implementação própria; ferramentas opcionais têm decisão registrada.
- [ ] Enum/catálogo escolhido com motivo; migrations e FKs revisadas.
- [ ] Propriedade pessoal validada em consultas, seletores, Action, Policy, arquivo e Job.
- [ ] Transação, concorrência e idempotência definidas onde houver efeitos financeiros/externos.
- [ ] Histórico, exclusão, arquivamento, notificações e IA avaliados sem copiar segredos.
- [ ] UI com estados de erro/vazio/carregamento e captura móvel útil.
- [ ] Formatação e entrada usam o contexto regional comum; dados persistidos e exportados conservam precisão e formato canônico. Busca aplica escopo pessoal e declara quais campos serão indexados.
- [ ] Mapeamento legado definido e perda/ambiguidade mostrada no relatório.
- [ ] Testes de comportamento, autorização e invariantes; formatação e build pertinentes.
- [ ] Notas Aurelius e catálogos técnicos coerentes com o que realmente foi implementado.

## Exemplos de aceite

Usar os [cenários de validação](doc:cenarios-de-validacao) para avaliar o schema, os protótipos e os fluxos antes da liberação. São critérios planejados, não resultados de testes executados.

## Gate do primeiro lançamento migrável

Conta nova recebe um export real do 1.x pelo navegador, com saldos, dívidas, acertos, tags e arquivos conferidos. Repetição de upload/requisição não duplica dados; usuário A não consulta dados de B por qualquer rota, arquivo, relatório, busca, Job ou resultado de IA. Canais externos ficam inativos até configuração explícita na nova conta.

Nenhuma fase está marcada como implementada apenas porque a documentação foi escrita.

## Gates adicionais da revisão integrada

O protótipo do núcleo inclui pagamento anterior ao rateio, compra parcialmente paga ao fornecedor, devolução em instrumento diferente, estorno de liquidação, descontos parciais e itens negativos do legado. O plano documental inclui evidência fixada por versão e falhas entre armazenamento e banco.

A entrega de portabilidade inclui importação do pacote pessoal 2.0 em destino vazio e a conferência de todos os módulos habilitados. Agenda manual e tarefas genéricas precisam ser verificadas também com IA/veículos desabilitados. Os casos completos estão em [Cenários de validação](doc:cenarios-de-validacao) e [Integrações e consistência](doc:integracoes-e-consistencia).
