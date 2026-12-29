---
id: pessoas-empresas
title: Pessoas, empresas e relacionamentos
description: Contatos pessoais e organizações ligados a compras, serviços, lugares e interações.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio
related: planejamento-2-0, modelo-de-dados, tags, financas, lugares-checkins, veiculos, migrations
source_refs: https://github.com/james-suite/james-legacy/blob/master/app/Models/Contact.php, https://brasilapi.com.br/docs
updated: 2026-12-25
---

## Base proposta

Preservar o módulo de contatos e evoluir seu núcleo para uma entidade de parte (`Party`) com tipo pessoa ou organização. Uma empresa pode ter nome conhecido, razão social opcional, documentos, telefones, e-mails, sites e estabelecimentos/lugares. Uma empresa pode operar muitos lugares/filiais; cada lugar mantém endereço e identificadores da unidade, como o CNPJ completo de uma filial. Um contato continua simples de cadastrar: nome primeiro, demais dados opcionais.

Não usar CNPJ/CPF como chave primária, nem unir cadastros de usuários diferentes por documento. Uma empresa pode ter várias filiais e marcas; a descrição no extrato pode ser um alias, não uma organização nova. Identificadores têm esquema e país; não inferir identidade apenas por nome parecido.

## Relacionamentos úteis

Vincular pessoa a empresa com tipo e vigência (ex.: prestador, funcionário ou contato comercial), empresa a estabelecimento e transação ao fornecedor. Tipos de relacionamento são catálogo configurável; podem incluir filial de, marca de, parte do grupo e fornecedora de. Não criar um enum gigante de atividades humanas.

Relações vindas de consulta pública ou base auxiliar guardam fonte, referência, data e estado de confirmação. O James pode sugerir um vínculo, mas nomes parecidos, CNPJ de matriz ou domínio de site não justificam fusão automática. Uma associação externa aceita continua distinguível da informação digitada pela pessoa e pode ser corrigida sem alterar compras históricas.

Interações registram encontro, ligação, serviço ou observação com data e vínculos. Compras e serviços de veículo já fornecem eventos concretos; não duplicar esses eventos como interações manuais obrigatórias. Vínculos permitem encontrá-los pelo contato/empresa.

Identidade de canal (telefone, e-mail, handle) fica separada do cadastro principal da Party. Fusão de contatos deixa tombstone com opção de desfazer. Conversas entram como objeto com estado de espera e outbox durável. Exportação e troca de contatos priorizam vCard antes de considerar CardDAV.

## Party como dimensão de consulta

Usar o mesmo `party_id` local quando uma pessoa ou empresa aparecer como fornecedor, prestador, participante de rateio, contraparte de obrigação ou pagador externo. O papel vem do relacionamento tipado, não de uma tag. Uma pessoa pode aparecer em mais de um papel sem duplicar seu cadastro.

A ficha da Party pode reunir transações, serviços, consumo dividido, obrigações e liquidações, mantendo essas medidas separadas e com links para seus módulos. Relatórios podem filtrar por Party e cruzar a seleção com período, categoria, tags específicas, veículo ou produto. Um pagamento feito por alguém ou uma compra ligada a uma pessoa não cria, por si só, uma obrigação; saldos só mudam por operação explícita de acerto.

Arquivar uma Party remove opções dos novos formulários, mas preserva nomes históricos e vínculos financeiros. Uma correspondência de nome não funde dois cadastros automaticamente; fusão precisa revalidar IDs, aliases e histórico de obrigações.

## Busca e aprendizado local

Aliases de empresa facilitam reconhecer lançamentos de cartão e NFC-e. Uma regra de categorização pode apontar para empresa confirmada. O emitente fiscal e a filial são identificações distintas; quando os dados do QR/XML contêm identificador e endereço, o James tenta resolver o lugar exato. Se só houver nome da rede, não adivinhar qual loja ou posto foi visitado. O sistema sugere correspondências, mas uma fusão de partes exige revisão, mantém os IDs de origem e pode ser desfeita quando tecnicamente seguro.

### Consulta de CNPJ

Ao informar um CNPJ, oferecer uma ação para consultar a BrasilAPI e sugerir razão social, nome de uso e dados cadastrais básicos do estabelecimento. Preencher os campos como candidatos editáveis; mostrar a origem e a data da consulta. A filial identificada pelo CNPJ não deve ser fundida automaticamente com uma matriz ou outro cadastro, e dados de sócios não são necessários para esse fluxo. Se a consulta falhar ou estiver indisponível, o cadastro manual continua completo.

## Contato enxuto, relações e *keep-in-touch* (21/12/2026; refinado como default delegado em 25/12/2026, reversível)

O cadastro de contatos permanece **enxuto** — nome, chaves Pix, notas e campos opcionais abaixo — **sem virar CRM completo**:
- **Relações opcionais entre contatos**, datas importantes e lista/histórico de presentes. As notas datadas ligadas a cada pessoa reaproveitam a primitiva polimórfica geral (a mesma do diário do veículo).
- ***Keep-in-touch* opcional por contato *(default delegado em 25/12/2026, reversível)*:** cadência configurável (*"falar com X a cada N dias"*) que gera apenas **lembrete interno** na central/Hoje, **nunca** dispara mensagem automática.

## Chaves Pix de contatos (Decisão fechada — 25/12/2026)

- **Modelagem:** entidade própria ligada à `Party` (ex.: `party_pix_keys`), fora das notas livres, suportando **múltiplas chaves por contato** com indicação de **1 chave principal** e rótulo opcional (ex.: banco).
- **Detecção e validação:** o tipo é detectado automaticamente ao digitar (**CPF, CNPJ, e-mail, telefone ou chave aleatória/EVP**) com validação determinística de formato e dígito verificador.
- **UX e integração com Finanças:** botão de **copiar em 1 clique** na ficha do contato e preenchimento/exibição direta nas telas de **Acertos e cobrança** (inclusive prévia de mensagem de cobrança). Chaves Pix são tratadas como dado sensível (nunca indexadas no Meilisearch e sempre tokenizadas antes de ir para a IA).

## Limites

Dados continuam pessoais e isolados por conta. Não relacionar automaticamente um contato com a conta de outro usuário por e-mail ou documento. Bases auxiliares de dados empresariais ficam para decisão futura sobre fontes, licença, cobertura, qualidade, atualização e custo. O modelo local já comporta referências e relações com proveniência; eventual cache compartilhado da instalação contém somente dados externos autorizados, separado dos contatos e compras privados. Nunca enriquecer uma base compartilhada com notas fiscais pessoais.

## Migração

A preparação permite converter contatos em pessoas/organizações, fundir duplicatas e organizar filiais antes da importação. A conversão direta usa pessoa como proposta inicial quando faltar identificação melhor. A pessoa revisa o tipo e as fusões, com grupos, notas, imagens e acertos vinculados ao destino aprovado. Não inventar vínculos societários ou filiais usando somente o texto do contato.
