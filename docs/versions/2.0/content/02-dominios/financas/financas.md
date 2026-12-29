---
id: financas
title: Finanças — transações e múltiplos pagamentos
description: Fatos econômicos, itens extraídos de notas, vários pagadores, pagamentos e movimentações de saldo.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio
related: planejamento-2-0, modelo-de-dados, cartoes, acertos, tags, ia-e-memoria, produtos-precos, migrations, enums, veiculos, migration-06-transactions, migration-07-payments, enum-payment-payer-type
source_refs: https://github.com/james-suite/james-legacy/blob/master/app/Models/FinancialTransaction.php, https://github.com/james-suite/james-legacy/blob/master/app/Models/FinancialAccount.php, https://brasilapi.com.br/docs
updated: 2026-12-25
---

## Proposta central

Manter a experiência de registrar uma transação com descrição, data, valor, itens, tags e anexos. Internamente, separar três conceitos: o que aconteceu (`financial_transactions`), como o valor se divide (`financial_transaction_items`) e como foi pago (`financial_payments` e alocações). Uma compra poderá receber vários pagamentos, de várias contas ou instrumentos, em datas diferentes.

O item é a unidade de split e o acerto é derivado. Tag e pessoa são dimensões independentes do mesmo item, sem split de tag por item. Em uma transação com vários itens, o usuário pode **dividir um item** entre pessoas ou **passar um item inteiramente (100%) para outra pessoa**. Exemplo: 2 salsichão R$ 36 (tag mercado) e 1 Coca R$ 12 (tag bebidas) divididos por 3 geram R$ 16 de consumo próprio, R$ 32 a receber em acertos e R$ 48 pagos na transação.

Tags podem ser associadas ao cabeçalho da transação e, separadamente, aos itens. Transações simples sem itens continuam classificáveis no cabeçalho; em compras detalhadas, tags dos itens descrevem cada linha e as do cabeçalho descrevem a compra como um todo. A interface pode exibir o contexto combinado, mas não copia tags do cabeçalho para linhas nem duplica valores em relatórios.

Exemplo: uma compra de R$ 150 tem um pagamento de R$ 50 por Pix e outro de R$ 100 no cartão. Continua sendo uma compra de R$ 150, com duas alocações. Pagar depois a fatura de R$ 100 movimenta banco e dívida do cartão; não cria outra despesa de R$ 100.

## Repetir transações e estilo pessoal da IA

O usuário conta com um facilitador para repetir lançamentos anteriores ou recorrentes com ajuste rápido de data, valor e participantes. Quando a IA ajuda a lançar ou sugerir, ela consulta o histórico do próprio dono para manter nomes, tags e padrões habituais dele, em vez de usar rótulos genéricos.

## Decisões fechadas (grill-me 21/12/2026)

- **Open Finance / Meu Pluggy fora:** nem como conector opcional. Entrada apenas manual ou por importação de arquivo (OFX, CSV, NFC-e). Sem "Pix detectado".
- **Classificação manual no lançamento:** acerto com os 4 tipos fechados do James 1; presente é receita comum com tag, sem tocar saldo de pessoa.
- **Cartão de terceiro:** ligado a uma pessoa, com fechamento e vencimento de fatura (alimenta a previsão de 90 dias), sem poluir o limite próprio e gerando automaticamente acerto a pagar ao dono do cartão (e a receber nos splits com amigos).
- **Rateio de desconto global:** por padrão, o desconto global é compartilhado proporcionalmente entre os itens (sem manter campo solto de desconto na transação). Quando o dono tem a nota fiscal física com o desconto por item, pode remover o item de desconto e editar cada preço manualmente para o valor real pago (refinamento opcional). Na consulta da NFC-e no site, o desconto por item não vem discriminado; sem a nota física, fica o rateio automático.
- **Compra parcelada dividida:** sem padrão fixo; sempre perguntar no lançamento se o acerto é obrigação única ou parcelado mês a mês.
- **Empréstimos e financiamentos (SAC e Price):** entram no schema 2.0 separando juros, amortização, saldo devedor e amortização antecipada.
- **Multi-moeda:** focado em contas em outras moedas (`currency` por conta, padrão `BRL`); compras fora do país seguem podendo ser anotadas já convertidas.
- **Sugestão-e-confirmação em importados:** na triagem OFX/CSV, sugerir vínculo com acerto em aberto quando houver match, sempre exigindo confirmação humana (nunca baixa automática).
- **Assinaturas e Doações:** Assinaturas é uma visão sobre recorrências de Finanças (total mensal/anual e alertas de renovação); Doações fica como tag normal.
- **Objetivos financeiros (25/12/2026):** entidade enxuta em Finanças separada da Lista de Desejos (que mora em [Produtos e preços](doc:produtos-precos)), guardando meta com valor e prazo **derivada de uma conta ou reserva vinculada**, sem duplicar saldo nem criar movimentação paralela.

## Previsão de saldo em 90 dias (Decisão fechada — 25/12/2026)

A previsão de 90 dias funciona em **duas camadas visuais separadas**:
- **Camada determinística (linha/barra sólida):** soma exata em código do que já está comprometido (recorrências, parcelas e faturas).
- **Camada estimada (faixa sombreada min–máx):** estimativa variável sobre os últimos 3–6 meses (média/mediana ou IA), sempre exibida com **selo "estimativa"** e **toggle para esconder**, nunca misturada num número único vendido como conta exata.

## Regras operacionais fechadas (25/12/2026)

- **Teto de rotina automática:** rotina lançando sozinha nasce **desligada por padrão**, com teto sugerido de **R$ 100** (editável) e auditoria completa.
- **Deduplicação OFX/CSV:** assinatura determinística (`conta + valor + data ±2 dias + descrição normalizada`) sinaliza **"provável duplicata"** na triagem para confirmação humana (nunca descarta silenciosamente). Exceção: **mesmo `FITID` do OFX na mesma conta** é tratado como duplicata certa — pula na reimportação, mas entra contado no relatório da importação.
- **NFC-e e foto de recibo:** leitura de QR + scraper da UF com **allowlist estrita de domínios oficiais SEFAZ** (`*.sefaz.*.gov.br`, `*.fazenda.*.gov.br`). Para foto de recibo sem QR/XML, extrair cabeçalho (data, loja, total) + itens opcionais via fallback LLM revisável (nunca confirma sozinho).

## Correções técnicas brasileiras

- CNPJ alfanumérico em produção (não validar como apenas dígitos).
- Fator de vencimento do boleto reiniciado (usar regra vigente da Febraban).
- NFC-e QR v3 conforme NT 2025.001 e Pix BR Code (EMVCo).
- Viés de centavos no split por item é matemático: registrar regra determinística de arredondamento e quem absorve o centavo residual.
- Anedotas não comprovadas (como FITID duplicado em banco brasileiro) não viram premissa de arquitetura.

## Organização da compra e dos instrumentos

Uma compra possui descrição, contraparte, data, valor e itens opcionais. A interface agrupa Itens, Pagamentos e Vínculos sob a mesma transação. Cada pagamento identifica valor, pagador, data e conta ou cartão. A tela de cartão consulta as compras financiadas por aquele cartão, suas parcelas e faturas.

Compra de R$ 300 com R$ 50 em dinheiro físico, R$ 70 por Pix e R$ 180 no crédito gera três pagamentos. Os R$ 180 podem virar três parcelas de R$ 60. O consumo total é R$ 300 na data econômica, o caixa sai R$ 50 da conta Dinheiro físico e R$ 70 da conta corrente, e a dívida do cartão cresce R$ 180. Cada parcela aparece na respectiva fatura e sua quitação reduz caixa e dívida.

O meio Pix/débito/boleto pode ser informado como detalhe opcional do pagamento. A proposta usa enum simples e dispensa cadastro de meios por conta. Crédito exige identificar o cartão. Dinheiro físico identifica a conta do tipo Wallet, cujo rótulo muda e mantém o valor persistido wallet.

## Invariantes

- Dinheiro usa unidades mínimas inteiras (`amount_minor`): R$ 10,25 vira `1025`. Não usar `float` em somas, rateios, juros ou conciliação. Quantidades e preços unitários podem ter precisão maior; o total é arredondado uma vez conforme a moeda.
- Cada operação financeira pertence ao espaço pessoal da conta autenticada. Contas, cartões, categorias, participantes e pagamentos relacionados devem pertencer ao mesmo espaço.
- O total concilia itens líquidos e o saldo de ajustes globais ainda sem atribuição. Arredondamento tem destino determinístico e visível, preservado em centavos.
- `occurred_on` representa o fato econômico; `due_on`, o vencimento; `posted_at`, a efetivação do movimento. Não reunir tudo em um campo de data.
- O ciclo do documento (rascunho, confirmado, cancelado) é separado de sua situação de pagamento, calculada pelas alocações válidas.
- Pagamentos efetivados são corrigidos por operação inversa e substituição rastreável. Não editar silenciosamente um pagamento antigo para acumular pagamentos novos.
- Pagamentos programados não alteram o saldo. A efetivação, a alocação, os lançamentos internos e a auditoria são confirmados juntos e com chave de idempotência.

## Leitura de nota fiscal e pagador

O usuário pode capturar uma NFC-e/XML ou imagem e revisar os campos extraídos antes de salvar. A leitura preenche contraparte, data e linhas com descrição, quantidade, preço, desconto e total; o arquivo original fica como Document e FiscalDocument guarda a extração identificada por versão. O registro começa como rascunho. Uma nota não deve efetivar sozinha um pagamento, escolher uma conta bancária ou inferir um veículo.

> **Referência validada do James 1.x (`V1.7.0` / `69c614c`):** reaproveitar o leitor de QR Code com **`zxing-wasm`** (ZXing-C++ em WebAssembly servido localmente via Vite, sem CDN), opções `tryHarder`/`tryRotate`/`tryInvert`/`tryDownscale`, preview ao vivo em `<canvas>` via `requestAnimationFrame` (compatível com modais no iOS Safari), fallback por foto nativa (`capture="environment"` com redimensionamento via `createImageBitmap` até `1600px`) e atalho rápido **Importar NFC-e** no menu `+` mobile.

Cada pagamento declara quem pagou: usuário, contato ou desconhecido. Quando o usuário pagou, o instrumento pessoal é obrigatório e o efeito segue a conta ou o cartão selecionado. Quando um contato pagou, o custo pode ficar registrado sem criar débito pessoal; eventual obrigação nasce somente de uma decisão explícita no módulo de [acertos](doc:acertos). Custo do bem, consumo do usuário, contraparte e fluxo da conta são dimensões diferentes.

## Descontos gerais na importação de NFC-e (exemplo fictício)

Por padrão, o desconto global é compartilhado entre os itens e rateado proporcionalmente, sem manter campo solto de desconto na transação. O ajuste de centavos segue regra determinística visível. Quando houver informação de como o desconto foi dado (por exemplo, na nota fiscal física), o dono pode remover o item de desconto e editar o preço de cada item para o valor real pago; esse refinamento é manual e opcional. Na consulta da NFC-e pelo site, o desconto por item não vem discriminado, então sem a nota física vale o rateio automático.

Exemplo fictício de NFC-e (nenhum dado real de nota, chave, link ou comerciante): "Mercado Exemplo", 3 itens somando R$ 100,00 brutos (Arroz R$ 30,00, Café R$ 50,00, Sabão R$ 20,00), desconto global de R$ 10,00 e múltiplos pagamentos (R$ 40,00 em Pix e R$ 50,00 no cartão). Os R$ 10,00 de desconto são rateados proporcionalmente nos itens (Arroz R$ 27,00, Café R$ 45,00, Sabão R$ 18,00), totalizando R$ 90,00 líquidos, conciliados com os dois pagamentos.

O desconto original discriminado na própria linha da nota entra uma única vez. O valor histórico do produto usa o preço líquido do item já rateado.

## Entrada simples sem documento fiscal

Uma compra ou despesa pode ser registrada sem nota, com descrição, data e valor no cabeçalho e itens opcionais. A proposta é aceitar uma frase natural e transformá-la em rascunho revisável; a pessoa confirma o lançamento pelo fluxo financeiro existente. Não criar nota fiscal ou itemização fictícia. Pagamentos continuam independentes: escolher “paguei” no texto não autoriza a IA a escolher conta/cartão nem a efetivar movimentação de saldo.

Se a pessoa informar produtos, relacionar as linhas a um produto de catálogo somente após correspondência confiável ou confirmação. O estabelecimento/filial faz parte do contexto de reconhecimento: um apelido ou código local de uma loja não deve identificar automaticamente produto de mesmo nome em outro lugar. Itens manuais confirmados podem alimentar o histórico de preços se produto, valor, quantidade/unidade e origem forem conhecidos.

Para abastecimento, a linha fiscal de combustível pode alimentar o histórico do [veículo](doc:veiculos) pelo seu vínculo de item. Se a nota tiver um único item total de combustível e desconto identificável, o valor líquido pode determinar o preço por litro. Em nota com vários produtos, o desconto geral entra rateado proporcionalmente por padrão; quando o dono tem a nota física com o desconto por item, pode remover o item de desconto e editar o preço de cada item para o valor real pago.

As linhas de mercado também podem ser relacionadas a um produto do catálogo pessoal para guardar código, marca, apresentação e unidade normalizada. A partir de compras confirmadas, [produtos e preços](doc:produtos-precos) mostram evolução do preço, comparação entre lugares e uma cesta pessoal “Minha inflação”. Isso consulta observações ligadas às linhas financeiras; não cria despesas duplicadas e não confunde o indicador pessoal com um índice oficial.

## Estratégia de leitura fiscal por estado

Manter uma fronteira de adaptadores por UF, com versão do leitor, jurisdição e campos reconhecidos registrados em cada tentativa. O scraper de RS existente deve ser inspecionado para reaproveitamento. Para outras UFs, começar por XML/dados estruturados e consultas fiscais suportadas, adicionando leitor determinístico quando houver documentos de exemplo para validar a cobertura.

Se não houver adaptador compatível ou ele falhar/incompletar os campos, oferecer extração por LLM como fallback explícito, usando a conexão de IA escolhida e a permissão específica para documentos fiscais. Enviar apenas o necessário, controlar custo/quota e identificar o processador. A extração do modelo é sempre candidata, exibe confiança por campo quando disponível e exige revisão humana. Sem consentimento, conexão ou saldo, permitir leitura manual; nunca trocar provedor silenciosamente, efetivar pagamento ou confirmar a transação.

## Associações com bens e serviços

Uma transação financeira pode ser associada a um veículo mesmo sem ter itens ou evento de serviço. A interface mostra o veículo como chip contextual e permite filtrar as finanças por veículo, para funcionar visualmente como uma tag; no modelo continua sendo uma relação tipada em `vehicle_financial_links`, não uma tag do catálogo. Para uma compra inteira destinada a um veículo, vincular a transação; para uma compra mista, vincular os itens correspondentes, inclusive a veículos diferentes. O vínculo não cria segundo documento ou pagamento nem transforma a compra em manutenção concluída. Ao trocar depois o óleo comprado, criar o evento com a data real e relacionar o item adquirido.

## Correção técnica e devolução comercial

Reverter um pagamento lançado errado pode reabrir saldo a pagar. Receber uma devolução de uma compra válida cria um documento relacionado e novo fluxo inverso, sem voltar a cobrar o fornecedor como se a compra estivesse impaga. Para pagamentos que cobrem vários documentos, o retorno identifica as alocações originais e respeita o limite cumulativo de cada uma.

Um documento confirmado só é cancelado sem pagamentos efetivos; se estava pago, a reversão técnica deve ser concluída antes. Compras pagas e depois devolvidas continuam no histórico com sua devolução vinculada.

## Integração financeira com acertos

A compra original continua sendo uma única `FinancialTransaction`. O rateio aponta para ela quando existe, distribui cotas de consumo e identifica quem pagou ao fornecedor. Minha parcela é consumo pessoal; o que adiantei por outras pessoas fica a receber, e o que outra pessoa pagou por mim fica a pagar. A relação com `Party` permite filtrar e gerar gráficos por contato ou empresa sem atribuir tag de pessoa.

Quando alguém paga uma obrigação, criar uma `SettlementPayment` e alocá-la à obrigação. Se o valor passar por uma conta pessoal acompanhada, ligar um `FinancialPayment` do tipo `Settlement`; esse pagamento lança caixa contra receber/pagar. Ele não recebe alocação à transação original e não altera a situação de quitação da compra. Liquidação registrada em dinheiro ou fora das contas acompanhadas pode ficar sem `FinancialPayment` e sem posting pessoal.

Gráficos de acertos devem oferecer medidas separadas: consumo por participante, valores adiantados, saldo aberto por contraparte, pagamentos recebidos e pagos. O filtro por pessoa pode cruzar essas medidas com transações, produtos e veículos relacionados, mas o relatório deve deixar claro se mostra consumo, dívida ou caixa. Não somar os três como “gasto por pessoa”.

## Controle de saldo proposto

Adotar um livro interno simplificado de lançamentos balanceados, com contas de ativo, passivo e contrapartidas técnicas. O usuário continua vendo contas, cartões e transações; não precisa operar um plano contábil na interface. Cada lote efetivado deve ter débitos e créditos iguais por moeda. Esse desenho é uma proposta técnica a validar com um protótipo de pagamentos e importação antes de fechar o schema.

Compra no cartão aumenta seu passivo; transferência entre bancos altera os dois saldos sem gerar receita/despesa; pagamento de fatura reduz o passivo e o saldo bancário. Juros e tarifas são fatos próprios. O diário financeiro interno é diferente do diário pessoal.

## Relatórios

Oferecer visões com nomes claros: consumo/despesas pessoais, fluxo de caixa, compromissos futuros, dívidas de cartão e valores de terceiros. Liquidação de acerto não é receita ou despesa; devolução comercial tem vínculo à compra original; pagamento de fatura não é uma segunda despesa. Cada indicador deve declarar sua base, contraparte e período.

Transações financeiras de terceiros podem ser acompanhadas nos acertos sem inflar o consumo pessoal. Um gasto de R$ 100 pago pelo usuário, com R$ 100 devidos por contatos, representa saída de caixa e crédito a receber; a despesa pessoal é zero.

## Consumo, devoluções e base dos gráficos

A transação e os itens identificam consumo próprio, de terceiros, misto ou desconhecido. O pagador é uma dimensão independente. Em rateio confirmado, cotas são a fonte dos valores de consumo. Até existir atribuição por item, o relatório detalhado apresenta a parte de consumo ainda sem categoria/item conhecida. A consulta pode oferecer distribuição proporcional explicitamente identificada como estimativa.

Uma devolução comercial preserva a compra e cria transação relacionada de propósito Refund, direção econômica oposta e valor positivo. O relatório de consumo apresenta o valor como redução da natureza original na data da devolução. A visão de receita ordinária separa essas devoluções. Reembolso parcial por produto mantém a referência aos itens envolvidos, com cobertura pendente quando o fornecedor informar só o total.

FinancialPayment de tipo Refund se aloca ao documento de devolução e referencia a alocação original da compra para controlar limites. Crédito no cartão reduz a dívida daquele cartão. Valores ainda sem devolução efetiva conservam a distinção entre redução econômica, recebimento pendente e caixa efetivo.

## Arquivamento e histórico de instrumentos

Antes de arquivar conta ou cartão, mostrar saldo, parcelas futuras, faturas abertas, pagamentos agendados e recorrências. A pessoa escolhe tratar as pendências ou preservar o instrumento arquivado com pendências visíveis. Arquivamento impede novas compras usuais e mantém operações de liquidação, reversão e conferência de fatos anteriores. Reativação restaura a seleção para novas operações.

Permitir registrar um fato histórico anterior ao arquivamento por uma ação específica com aviso e autorização, mantendo trilha da operação. Seletores padrão mostram ativos, e filtros de histórico oferecem ativos e arquivados. O valor patrimonial e as obrigações continuam calculados inclusive para instrumentos arquivados.


Conta bancária conjunta entre usuários não faz parte do escopo inicial. O caso confirmado de “conta compartilhada” é [divisão de despesas sem parcela própria](doc:acertos).

Ao cadastrar uma conta, a instituição brasileira pode ser pesquisada pelo catálogo de bancos da BrasilAPI e vinculada ao cadastro de instituição correspondente. É apenas preenchimento de referência; não autoriza conexão bancária, leitura de saldo ou movimentação externa. Se o catálogo não localizar a instituição, manter o nome digitável.

## Compatibilidade 1.x

Preservar descrição, datas, valores, itens, recorrências, anexos e IDs de origem. O status legado `draft` vira rascunho; `pending` vira documento confirmado com pagamento pendente; `posted` exige analisar se representa movimento de banco ou compra de cartão. Transferências pareadas devem virar uma operação única com duas pernas, sem duplicar valor.

A preparação pode reconstruir compras parceladas antes de importar, com agrupamento proposto por regras ou agente e revisão de valores, datas e faturas. Descrições semelhantes ajudam a localizar candidatos, e a pessoa confirma a interpretação. Tags e itens podem ser reorganizados no plano aprovado, com referências às classificações e linhas originais. O relatório de importação deve comparar os saldos e os relatórios antigos com os novos antes de liberar automações.

## Casos de aceite

- Compra com Pix e cartão, pagamento parcial em dias diferentes e um pagamento que quita várias compras.
- Transferência, estorno parcial, juros, desconto e cancelamento sem duplicar caixa ou despesa.
- Arquivar uma conta com saldo e um cartão com dívida sem perder histórico nem pendências.
- Repetir uma requisição ou job sem duplicar pagamentos ou lançamentos.
- Importar sem alteração silenciosa de saldo e sem disparar rotinas externas.
