---
id: cartoes
title: Cartões, faturas e parcelamentos
description: Ciclos históricos, limite, vários pagamentos de fatura e estornos.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio
related: planejamento-2-0, modelo-de-dados, financas, migracao-2-0, compatibilidade-legado, migrations, enums
source_refs: https://github.com/james-suite/james-legacy/blob/master/app/Models/FinancialCreditCardInvoice.php, https://github.com/james-suite/james-legacy/blob/master/app/Models/FinancialCreditCard.php
updated: 2026-12-25
---

## Melhorias propostas

Cartão tem instituição emissora opcional, nome, últimos dígitos opcionais, limite, moeda e regras de fechamento/vencimento. Não guardar PAN completo, CVV ou credenciais bancárias. A conta padrão de pagamento é uma sugestão; uma fatura poderá ser paga por várias contas e em várias datas.

**Cartão de terceiro (21/12/2026):** um cartão pode pertencer a outra pessoa (`Party`, ex.: cartão do pai usado em caronas). Ele mantém datas de fechamento e vencimento da fatura (alimentando a previsão de saldo de 90 dias), não polui o limite próprio do usuário e gera automaticamente acerto a pagar para o dono do cartão (além de acertos a receber nos splits com amigos).

A fatura congela suas datas efetivas e sua competência de referência. Alterar as regras do cartão só afeta ciclos futuros ainda não consolidados. Manter a convenção atual de compra no próprio dia do fechamento pertencer à fatura que fecha naquele dia, com possibilidade explícita de ajustar o ciclo real.

## Estados independentes

O estado do ciclo é aberto, fechado ou cancelado. A situação de quitação (sem pagamento, parcial, quitada, crédito) e o atraso são derivados de valores e datas. Assim, uma fatura pode estar fechada, parcialmente paga e atrasada simultaneamente sem um enum contraditório.

Fechamento guarda o total consolidado e a revisão utilizada. Ajustes posteriores exigem lançamento identificado ou reabertura explícita; não mudar silenciosamente um demonstrativo já conferido.

## Pagamento de faturas

Cada pagamento é uma operação própria com data, conta de origem, valor e alocação à fatura. Um Pix de R$ 300 e outro de R$ 200 preservam as duas datas. Quitar não deve reescrever a conta e o status de todas as compras para simular movimento bancário.

**Pagamento excedente (Decisão fechada — 25/12/2026):** pagamento acima do valor da fatura vira **crédito do cartão** (saldo credor abatido automaticamente na próxima fatura), sem gerar receita nem erro. Juros, multa e tarifa são transações separadas e vinculadas à fatura; não confundir principal pago com encargo. Estornar pagamento cria operação inversa auditada.

## Parcelamentos e limite

Modelar plano de parcelas, número, valor, datas previstas e vínculo de cada parcela à fatura. Valor total e soma das parcelas devem coincidir; o arredondamento usa regra determinística. Distinguir compra parcelada de parcelamento/financiamento da fatura, que cria obrigação e encargos próprios.

**Limite comprometido (21/12/2026):** soma todas as parcelas futuras não pagas e **exclui** assinaturas/recorrências futuras, espelhando o limite real do banco. O critério fica visível na tela do cartão. Uma compra parcelada não pode ser contada novamente toda vez que uma parcela entra na fatura. Estornos parciais mantêm referência à compra e à parcela; uma devolução comercial posterior ao fechamento pode aparecer em outro ciclo sem apagar o histórico.

**Compra parcelada dividida (21/12/2026):** sem padrão fixo; sempre perguntar no lançamento se o acerto com o amigo nasce como obrigação única ou parcelado mês a mês.

## Entrega em etapas

Primeiro: ciclos corretos, várias contas/pagamentos, arquivamento, parcelas, estornos básicos e exportação da fatura em PDF compartilhável (mantendo a experiência introduzida no 1.x com logo do James, resumo e lançamentos, já refletindo parcelas, encargos, créditos e múltiplos pagamentos). Depois: conferência/importação de demonstrativos, cartões adicionais, limites compartilhados entre instrumentos e financiamento de fatura. Não prometer sincronização bancária ou cálculo de juros contratuais sem requisitos próprios.

## Migração e validação

O James atual possui `amount_paid`, `paid_at`, `payment_transaction_id` e `interest_transaction_id`. Um pagamento parcial agregado não contém necessariamente as datas individuais originais. Importar o agregado como pagamento legado, declarar a precisão disponível e não inventar histórico.

Quando a fatura foi integralmente paga, o 1.x pode ter efetivado suas compras na conta pagadora. A conversão precisa remover a dupla representação do caixa ao criar os pagamentos de fatura; reconciliar o total debitado antigo com o novo livro antes de confirmar. Inconsistências vão para relatório e não são compensadas silenciosamente com um ajuste de saldo.

## Compra mista e detalhamento

Uma transação de R$ 300 pode financiar somente R$ 180 neste cartão. A linha da tela do cartão mostra R$ 180 financiados, o total de R$ 300 da compra e acesso aos itens e outros pagamentos. Dois cartões na compra produzem duas linhas de pagamento e dois CardCharges com seus planos de parcelas.

Parcelas pertencem ao financiamento e conservam vínculo à compra original. Edição de itens ou classificação usa a transação de origem. Fatura apresenta parcelas, encargos, créditos e pagamentos separados, com consulta ao fato que originou cada linha.

## Arquivamento

O diálogo mostra dívida atual, parcelas futuras, crédito disponível, pagamentos e recorrências pendentes. A ficha arquivada mantém faturas, parcelas e ações de pagar/estornar fatos existentes. Novas compras exigem reativação ou fluxo histórico explícito para fatos anteriores ao arquivamento. Exportações mantêm o instrumento e archived_at.

## Preparação de compras antigas

A preparação pode reconstruir uma compra a partir de parcelas antigas e reorganizar os vínculos de fatura antes da importação. Conferir quantidade/ordem de parcelas, valores, datas, pagamentos e dívida, com as origens disponíveis na prévia. A pessoa pode complementar datas a partir de extratos ou informação própria, mantendo origem e precisão declaradas.
