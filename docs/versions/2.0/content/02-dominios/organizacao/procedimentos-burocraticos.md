---
id: procedimentos-burocraticos
title: Janela de aviso e procedimentos burocráticos
description: Campo leve de antecedência em vencimentos/assinaturas e processos em passos ordenados, sem workflow engine.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio
related: planejamento-2-0, agenda-tarefas, notificacoes, assinaturas, documentos-arquivos, migration-24-procedures, enum-procedure-step-status, modulos-e-integracoes
source_refs:
updated: 2026-12-21
---

## Contrato

Dois objetos de primeira classe definidos em 21/12/2026 para prazos e rotinas com várias etapas:

- **Janela de aviso:** campo leve (`notice_window_days`) em vencimentos, recorrências/[Assinaturas](doc:assinaturas) e garantias. Define quantos dias antes da data-limite o James deve alertar (por exemplo, antes do prazo de cancelamento). Usa a entrega normal de [Notificações](doc:notificacoes).
- **Procedimento burocrático:** lista simples de passos ordenados para processos como renovação de CNH ou transferência de veículo. Cada passo guarda título, ordem, estado ([ProcedureStepStatus](doc:enum-procedure-step-status)), data opcional, documento opcional ([Documentos e arquivos](doc:documentos-arquivos)) e vínculo opcional com a [Agenda e tarefas](doc:agenda-tarefas).

## Banco de dados

As tabelas `procedures` e `procedure_steps`, além do campo leve `notice_window_days`, estão na [Migration 24 — Procedimentos burocráticos e janela de aviso](doc:migration-24-procedures).

## Regras e limites

- **Sem workflow engine:** não há regras condicionais, ramificações, automação de estado nem execução dinâmica. Os passos são apenas uma sequência ordenada marcada manualmente pela pessoa.
- Concluir um passo atualiza apenas o procedimento; não efetiva pagamento, protocolo externo nem alteração em veículo ou documento.
- A janela de aviso gera lembrete na central interna e nos canais ativos do usuário, sem disparar cancelamento ou renovação automática.
- Procedimento concluído ou arquivado preserva datas, estados e links para documentos.
