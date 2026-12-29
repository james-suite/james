---
id: modelo-de-dados
title: Modelo de dados e invariantes
description: Convenções de persistência, relações, dinheiro, exclusão e ordem dos contratos técnicos.
type: planning
status: proposed
visibility: public
tags: james/2.0, planejamento
related: migrations, enums, financas, acertos, pessoas-empresas, veiculos, produtos-precos, arquitetura-2-0, compatibilidade-legado, assistente-pessoal-rag, migration-19-health, saude-treinos
source_refs:
updated: 2026-12-25
---

## Estado do desenho

Schema proposto para a reescrita em 2027; ainda não há migrations PHP do 2.0. As [notas de migrations](doc:migrations) detalham campos e restrições por domínio, e os [enums](doc:enums) definem conjuntos fechados. Timestamps físicos e APIs de pacote serão escolhidos junto ao starter kit disponível.

Dois pontos pedem protótipo antes de fechar o schema: o livro financeiro interno balanceado e o registro comum `records`. A separação entre documento, pagamento e alocação já resolve o requisito funcional; o protótipo deve provar que as camadas adicionais valem seu custo e não duplicam a fonte de verdade.

## Limite pessoal

O uso previsto é de uma conta por instalação. A estrutura relacional mantém `users` com PK convencional, sem restrição de linha única. **Sem tabela `spaces` nem `space_id`** (decisão fechada de 19/12/2026): a propriedade fica diretamente ligada ao usuário dono (`user_id` / `owner_user_id`), com moeda padrão, fuso e locale em `user_preferences`. Contatos, empresas e participantes de rateio são dados privados do dono, sem vínculo automático com usuários reais do sistema.

Toda tabela de domínio contém `user_id` obrigatório. O servidor resolve esse valor por identidade autenticada; Jobs, arquivos, imports e respostas de IA não fornecem autoridade para mudá-lo. As relações entre dados escopados devem usar FKs compostas `(user_id, parent_id)` para pares `(user_id, id)` únicos, além das Policies. A PK continua `id` simples, compatível com Eloquent; não adotar PK composta no Model.

A cardinalidade de uso não elimina FKs de propriedade, autoria ou relações entre módulos. Preservar `user_preferences.user_id`, os `user_id` e as FKs de domínio já descritas. Policies, filas, busca e importação resolvem o proprietário explicitamente. Esses contratos preservam integridade mesmo com dados adicionais inseridos por manutenção ou testes.

## Campos e tipos comuns

| Campo / tipo | Convenção proposta |
| --- | --- |
| `id` | bigint interno, PK simples. |
| `public_id` | ULID único em `records` ou recursos sem record; endereçamento, sem dispensar autorização. |
| `user_id` | FK para espaço pessoal nas tabelas de domínio; infraestrutura/global usa proprietário explícito quando cabível. |
| `record_id` | FK única somente nas entidades registradas como vinculáveis; dados permanecem na tabela tipada. |
| `created_at`, `updated_at` | Instantes UTC; exibidos com fuso do usuário. Histórico imutável pode usar apenas criação/ocorrência. |
| `occurred_on`, `due_on` | Datas locais sem horário quando o fato só é conhecido por dia. `occurred_at` e `TimePrecision` guardam instante/fuso somente quando conhecidos. |
| `amount_minor`, `currency` | bigint e código de moeda; valores positivos com direção explícita, salvo campo de saldo calculado. Escala definida pelo catálogo da moeda; BRL usa 2 casas. |
| quantidade/preço unitário | Decimal exato com escala definida; Money/Quantity calcula sem float. Total arredondado conforme moeda. |
| `archived_at` | Ocultar de operações novas sem retirar do histórico ou zerar valores. |
| `deleted_at` | Lixeira para entidades mutáveis, respeitando referências. Não retira lançamento financeiro efetivado do cálculo. |
| `revision` | Controle de concorrência e invalidação de IA/índices; fonte alterada não aceita derivado antigo. |
| JSONB | Somente payload/snapshot com schema e versão, condições permitidas e limites. Não substituir FKs ou todas as entidades por JSON genérico. |

Valores inteiros grandes devem ser serializados sem perda para JavaScript. Moedas diferentes não se somam nem são convertidas implicitamente. Um futuro câmbio exige taxa, fonte, data e arredondamento próprios.

## Relações principais

- User 1:1 Space; Space 1:N entidades de domínio.
- Party 1:N contatos/documentos e N:N grupos; relações dirigidas entre Parties e lugares da organização.
- Transação 1:N itens; transação N:N pagamentos por alocações; pagamento atribui usuário/contato/desconhecido como pagador.
- Documento fiscal 1:N tentativas de extração; leitura revisada preenche campos tipados da transação antes da confirmação.
- Cartão 1:N faturas e débitos; débito 1:N parcelas; fatura N:N pagamentos.
- Rateio 1:N participantes, cotas e contribuições; rateio pode apontar à transação de origem; obrigação N:N liquidações. `Party` associado à obrigação identifica contraparte para filtros/gráficos, sem tag de contato.
- Record 1:1 entidade vinculável; Record N:N tags e vínculos tipados com outros Records.
- Document 1:N versões imutáveis; cada versão tem um original privado em `media`. O Document é um Record e pode se relacionar com vários registros por `record_links`; um upload contextual cria o documento e o vínculo, enquanto selecionar outro já existente cria só o vínculo.
- Anexo removido de uma transação ou serviço significa desvincular. O arquivo/documento permanece na biblioteca até exclusão explícita, com aviso dos demais vínculos; dados da transação, contato ou bem não são apagados junto.
- Notificação 1:N intenções de entrega; intenção 1:N tentativas.
- Uma submissão humana pode gerar vários eventos de Activity Log e no máximo um `ActivityLocationContext` por `correlation_id`; coordenadas ficam fora do JSON de auditoria e expiram independentemente.
- Conexão de IA 1:N execuções; execução gera sugestões sujeitas à revisão da fonte.
- O futuro índice de memória da IA deriva trechos/embeddings dos Records escolhidos, sempre guarda espaço, record_id e revisão da fonte, e pode ser apagado/recriado sem alterar o registro de domínio.
- Veículo 1:N leituras, abastecimentos e eventos; finanças N:N por `vehicle_financial_links`, que pode ligar transação inteira ou item específico e aparece como chip/filtro semelhante a tag sem ser uma tag; evento real, despesa e compra destinada ao veículo não são o mesmo fato.
- Asset pode apontar para no máximo um veículo, mas veículo não depende de Asset; tarefa/checklist acompanha e não comprova serviço.
- Documento fiscal pode apontar à empresa emitente e à filial/lugar separadamente; identificadores da unidade ajudam a reconhecer posto e mercado sem inferir check-in.
- Leitura de odômetro é observação independente e pode existir sem abastecimento, serviço ou transação.
- Produto pessoal 1:N identificadores e observações de preço; cada observação liga uma linha financeira, produto e lugar opcional. Cestas calculam comparação usando quantidades fixas e observações reais, com cobertura explícita.
- Lote de importação manual de saúde 1:N observações/atividades com identificador e origem externos para idempotência e reconciliação. Sessões podem ter amostras de métricas e uma rota privada opcional; rota não é visita nem contexto de auditoria.
- Resumos de métricas e séries ponto a ponto são níveis distintos. Importar só a granularidade necessária; alterações/remoções da fonte não sobrescrevem observações manuais.
- Party 1:N referências externas versionadas; vínculos empresariais guardam origem e revisão. Catálogos auxiliares não recebem dados fiscais privados de outras contas.
- Arquivo e registro documental são conceitos distintos: o binário fica na Media Library, a versão preserva histórico/proveniência e `record_links` associa o documento às áreas. Não criar uma tabela de upload por domínio.
- Documentos sem outro registro (como certidão pessoal) são válidos; validade e titular/emissor são opcionais. Fotos entram como arquivo/anexo quando úteis, sem biblioteca fotográfica como objetivo.

## Exclusão e histórico

A convenção atual de SoftDeletes continua para entidades mutáveis. Postings efetivados e tentativas históricas são imutáveis e precisam de exceção documentada no 2.0: correção por operação inversa, sem exclusão que reescreva saldo. Uma lixeira não equivale a arquivamento de conta/cartão.

Auditoria funcional conserva retenção vitalícia conforme a convenção atual. Segredos e texto íntimo completo não entram nesse histórico. Arquivos temporários, staging de importação, tentativas técnicas e derivados de IA recebem políticas próprias; não conservar tudo indefinidamente apenas para a ideia de “cérebro”. Exclusão definitiva de conta e tratamento dos eventos mínimos de auditoria precisam de decisão explícita antes do lançamento.

Posições ligadas a ações de auditoria são dados geográficos sensíveis com retenção separada e apagamento independente. O registro de auditoria pode continuar existindo após expirar a posição, sem coordenadas no diff ou snapshot vitalício.

## Índices e integridade

Priorizar índices compostos de espaço com data/status usados nas consultas. Unicidade de ocorrências, chaves de idempotência, nomes normalizados e mapas de importação pertence ao banco. Operações de soma entre linhas usam transação e bloqueio; um CHECK por linha não valida sozinho a soma de um pagamento ou lote.

Busca textual usa Scout com Meilisearch, com documentos derivados e filtrados por espaço. Índices relacionais do PostgreSQL atendem integridade, filtros e consultas de domínio. Escopo, atualização e reconstrução da busca seguem [Componentes técnicos](doc:componentes-tecnicos). PostGIS, particionamento e vetores são decisões posteriores motivadas por consultas reais e volume.

## Exemplos para revisar o schema

Os [cenários de validação](doc:cenarios-de-validacao) fixam resultados de pagamentos mistos, faturas, rateios sem parcela própria, tags, IA, importação e veículos. Eles são o gate dos protótipos e a base dos testes de comportamento futuros.

## Refinamentos de pagamento, ajustes e relatórios

FinancialPayment identifica conta de origem/destino conforme operação ou cartão por CardCharge. PaymentMethod é detalhe nullable. Compra mista tem pagamentos independentes, e o plano de parcelas pertence apenas à parcela financiada no cartão.

Ajustes globais usam financial_transaction_adjustments e financial_adjustment_allocations. Atribuições parciais conservam o total e deixam resíduo global explícito. Dados fiscais originais, alocações e preço analítico guardam suas revisões e podem ser exportados.

Categorias têm hierarquia, e itens usam categoria própria ou fallback do cabeçalho. Partes/veículos/lugares são dimensões tipadas com papel, resolvidas das relações existentes. Relatórios declaram granularidade, medida, cobertura e sobreposição de tags, com exportação reproduzível.

Todos os domínios precisam declarar os dados exportáveis, arquivos, versões, lixeira/arquivamento e relações necessárias no catálogo de portabilidade. A política de backup da instalação inclui os recursos necessários à restauração.

## Fonte canônica e identidade dos pais

Preferências gerais leem moeda e fuso de spaces, e locale de user_preferences. O contexto regional compartilhado resolve esses valores uma vez por execução e alimenta Number, Carbon e a apresentação dos componentes, conforme [Componentes técnicos](doc:componentes-tecnicos). A infraestrutura de catálogo global, como unidades físicas, e as conexões de IA da instalação têm escopo operacional explícito. Dados pessoais permanecem no espaço.

Além de validar o mesmo user_id, relações entre filhos precisam validar o mesmo pai. O item de uma alocação pertence à transação informada, a leitura pertence ao veículo do evento e a versão de evidência pertence ao documento do vínculo. Usar FKs compostas apropriadas e revalidação sob transação.

As regras de propagação e publicação ficam em [Integrações e consistência](doc:integracoes-e-consistencia), incluindo o tratamento de snapshots e efeitos derivados.
