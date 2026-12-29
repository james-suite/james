---
id: processo-desenvolvimento
title: Processo de desenvolvimento e GitHub
description: Regras operacionais gratuitas, templates locais, labels, segurança e estrutura da organização no GitHub.
type: planning
status: proposed
visibility: public
tags: james/2.0, processo, github
related: fases-2-0, decisoes-e-pendencias
source_refs:
updated: 2026-12-29
---

## Custos e infraestrutura

- Só ferramentas e recursos gratuitos: repositório público, runners padrão do GitHub Actions e nenhuma dependência paga obrigatória.
- Se um serviço ou ferramenta gratuita virar paga, sai ou é substituída.

## Fluxo de branches e PRs

- Sem regras rígidas de branch que bloqueiem push direto ou rollback do dono.
- PR é seletivo (revisão de trabalho de agente e mudança arriscada); ajuste pequeno e fundação própria vão direto na `master`.
- Padrões de código e contribuição são recomendações em markdown (`STANDARDS.md`), não travas de repositório.

## Templates locais e convenções

- Templates vivem dentro de cada repositório (issue, PR, `CONTRIBUTING.md`, `SECURITY.md`, `SUPPORT.md`, `STANDARDS.md`), porque templates padrão de organização só aparecem na web e agentes via CLI não enxergam.
- O `AGENTS.md` de cada repositório instrui a ler o template local, preencher as seções e enviar como corpo do PR ou issue, com título em *conventional commits* e label correspondente.
- Labels, descrições, topics e templates ficam em inglês; o `README.md` fica em português.

### Conjunto padrão de 12 labels

`accessibility`, `bug`, `ci`, `dependencies`, `documentation`, `enhancement`, `good first issue`, `help wanted`, `performance`, `refactor`, `security`, `UI/UX` — todas com descrição preenchida em inglês.

## Segurança dos repositórios

- Alertas e atualizações de dependência agrupadas (Dependabot semanal com cooldown).
- Secret scanning com *push protection*.
- Private vulnerability reporting habilitado.
- CodeQL onde a linguagem é suportada (não cobre PHP).
- Token de workflow somente leitura por padrão; Actions não aprova PR; workflows de PR de fork exigem aprovação.
- **Empacotamento de release (futuro):** ao montar o tarball de produção do James 2 para hospedar o Laravel, não baixar nada do Aurelius nem incluir a documentação — a release deve ignorar/excluir a pasta `docs/` e as dependências de docs.

## Estrutura da organização `james-suite`

| Repositório | Papel |
| --- | --- |
| `james` | James 2 (planejamento em `docs/versions/2.0/` e, depois, código). |
| `james-legacy` | James 1 (legado). |
| `prototype` | Protótipo temporário; será apagado depois do James 2. |
| `james-suite.github.io` | Site institucional (separado da documentação; polimento visual só depois do software pronto). |

A ideia antiga de branch órfã no repositório do James 1 está superada.
