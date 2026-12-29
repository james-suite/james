---
id: planejamento-2-0
title: Planejamento do James
description: Índice de produto, domínio, schema, enums, componentes, portabilidade e processo.
type: planning
status: proposed
visibility: public
tags: james/2.0, planejamento
related: home, modelo-de-dados, migrations, enums, escopo-2-0, fases-2-0, decisoes-e-pendencias, chat-central, assistente-pessoal-rag, modulos-e-integracoes
source_refs:
updated: 2026-12-03
---

## Direção

O planejamento preserva a experiência e os dados úteis do James, melhora o núcleo financeiro e prepara módulos pessoais mais conectados. Esta é a documentação principal do James 2; a documentação e o código da versão 1.x ficam no repositório [`james-legacy`](https://github.com/james-suite/james-legacy). Desenvolvimento em fatias verticais visíveis a partir de **Laravel Starter Kit** (Livewire) e **Fortify básico** para login.

A instalação opera com um único usuário proprietário. A tabela `users` permanece convencional e permite múltiplos registros estruturalmente. O fluxo de instalação cria uma conta, e o produto oferece login e manutenção do próprio perfil. Cadastro público, convites, gestão de outras contas e compartilhamento ficam fora do escopo atual. As FKs de propriedade e relações de domínio são preservadas. Rateios são registros pessoais com contatos. Dados externos (incluindo os do James 1) entram apenas pela importação genérica com CSV preparado por fora.

## Planejamento técnico

| Leitura | Responsabilidade |
| --- | --- |
| [Escopo](doc:escopo-2-0) | Núcleo migrável, módulos planejados e recorte de releases. |
| [Arquitetura](doc:arquitetura-2-0) | Limites do monólito e propriedade pessoal. |
| [Integrações e consistência](doc:integracoes-e-consistencia) | Donos dos fatos, revisões, correções e recuperação de falhas entre módulos. |
| [Modelo de dados](doc:modelo-de-dados) | Tipos, cardinalidades, dinheiro e invariantes. |
| [Migrations](doc:migrations) | Pacotes lógicos com tabelas, campos, FKs, índices e conversão, separados de suas dependências opcionais. |
| [Enums](doc:enums) | Estados/conjuntos fechados com valores persistidos e regras. |
| [Componentes técnicos](doc:componentes-tecnicos) | Models, Actions, Policies, casts, Jobs e componentes de interface. |
| [Bibliotecas candidatas](doc:bibliotecas-candidatas) | Pesquisa de soluções prontas, licenças, prioridades e integração ao código existente. |
| [Ecossistema Laravel](doc:ecossistema-laravel) | Recursos nativos aplicáveis aos módulos e opções adicionais aguardando decisão. |
| [UI e UX](doc:ui-ux-2-0) | Flux gratuito e padrões adaptados do SGE. |
| [Auditoria](doc:auditoria-2-0) | Autoria, escopo e histórico funcional. |
| [Portabilidade e backup](doc:portabilidade-backup) | Exportação de todos os módulos, importação genérica, relatórios reproduzíveis e recuperação integral da instalação. |
| [Processo de desenvolvimento](doc:processo-desenvolvimento) | Regras gratuitas, templates locais, labels, segurança e estrutura da organização no GitHub. |
| [Cenários de validação](doc:cenarios-de-validacao) | Exemplos numéricos e resultados que o desenho precisa suportar. |
| [Fases](doc:fases-2-0) | Sequência de protótipos, implementação e preparação do lançamento. |
| [Decisões e pendências](doc:decisoes-e-pendencias) | Confirmado, proposto e ainda em aberto. |
| [Módulos candidatos e integrações](doc:modulos-e-integracoes) | Oportunidades futuras e fluxos entre módulos sem duplicar dados. |

## Domínios detalhados

As notas de domínio seguem pastas por contexto: [finanças](doc:financas), [organização pessoal](doc:tags), [memória e contexto](doc:diario) e [bens e saúde](doc:veiculos). Os contratos de [IA e provedores](doc:ia-e-memoria) entram desde a fundação, com o [chat central](doc:chat-central) como peça central opcional da experiência (sem nunca ser obrigatório) e o [assistente pessoal e RAG](doc:assistente-pessoal-rag) evoluindo sobre a mesma arquitetura de ferramentas e memória em camadas. A página inicial lista os módulos e mostra o mapa completo das pastas.

## Princípios

Manter o produto reconhecível, completo, self-hosted e gratuito; separar fato econômico, pagamento e acerto; não contar fatura, liquidação ou devolução comercial duas vezes; permitir parcela própria zero; usar contatos e veículos como dimensões tipadas sem transformá-los em tags; preservar datas e procedência; não criar usuários a partir de contatos; manter IA e chat central opcionais, auditáveis e revisáveis; o modelo nunca escreve direto no banco, nunca soma valores financeiros nem executa SQL; não armazenar tudo em JSON nem copiar o banco inteiro para um modelo.

As notas de migrations e enums são contratos propostos. O livro interno e o registro comum de vínculos passam por protótipo antes de se tornarem decisões definitivas. O formato padrão de exportação e importação genérica deve ser estável desde a entrega de portabilidade.
