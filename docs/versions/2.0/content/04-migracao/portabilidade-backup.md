---
id: portabilidade-backup
title: Exportação completa, relatórios e backup
description: Portabilidade contínua de todos os módulos e recuperação integral da instalação pessoal.
type: planning
status: proposed
visibility: public
tags: james/2.0, planejamento, exportação
related: migration-20-imports, documentos-arquivos, tags, financas, seguranca-backup-whatsapp-propostas
source_refs:
updated: 2026-12-29
---

## Escopos e entrega

| Operação | Conteúdo | Destinatário e uso |
| --- | --- | --- |
| Exportação completa da conta | Todos os dados pessoais retidos de todos os módulos, versões e vínculos, com arquivos originais e metadados | Própria conta autenticada, portabilidade pelo navegador |
| Exportação de relatório | Resultado filtrado, medida, dimensões, regras de agregação e cobertura | Própria conta autenticada, análise em planilha e outros sistemas |
| Documentos PDF compartilháveis | Demonstrativos formatados com identidade visual do James: faturas de cartão de crédito, extratos de transações filtradas, relatórios e resumos de acertos | Própria conta ou compartilhamento externo (envio de fatura, acerto ou comprovante) |
| Backup integral da instalação | Banco completo, armazenamento privado, configurações necessárias, versões e segredos de recuperação protegidos | Operador autorizado da instalação, restauração do serviço pessoal |

A exportação continua disponível no James 2.0 ao longo do uso. Cada módulo precisa ter um contrato de exportação antes da entrega.

## Importação genérica com mapeamento de colunas

Trazer dados do James 1 (ou de qualquer outro sistema) é trabalho externo ao James 2 — feito por skill/agente fora do repositório, por outra LLM, ou enviando o CSV no chat da IA do próprio James para ela propor ajustes como pendência aprovável. O James 2 conhece apenas a importação genérica:

- **Formato padrão do James:** importa direto, sem perguntas.
- **CSV de fora:** tela para mapear coluna do arquivo → campo do app, com prévia antes de gravar, validação e relatório detalhado do que entrou, do que foi recusado e por quê.
- **Deduplicação:** mesma assinatura (`conta + valor + data ±2 dias + descrição normalizada`) marca **provável duplicata** para confirmação humana, nunca descarte silencioso. Identificador único do arquivo (ex.: `FITID`) na mesma conta é duplicata certa: pula e conta no relatório.
- **Mapeamento salvo:** pode ser reaproveitado em importações seguintes da mesma origem.

## Pacote completo da conta

Gerar ZIP em fila com manifesto, JSON estruturado e originais privados. Incluir transações, itens, valores originais, ajustes globais e alocações parciais, pagamentos, contas/cartões ativos e arquivados, faturas/parcelas, categorias e hierarquia, tags/aliases/assignments, pessoas e papéis nos vínculos, acertos e suas alocações. Preservar moeda, precisão, datas, fuso e proveniência.

Incluir também produtos/preços, veículos, bens, documentos e todas as versões preservadas, diário/revisões, agenda, tarefas, lugares/check-ins e contexto geográfico ainda retido. Abranger preferências pessoais, notificações/histórico de entrega sanitizado, regras, dados de IA retidos, conversas e fontes/derivados pessoais quando existentes. Identificar arquivados e lixeira. Arquivos expirados ou já eliminados seguem indicados como indisponíveis com a justificativa conhecida.

Identidades estáveis e relações exportadas permitem reconstruir a estrutura. Separar configurações de conexão dos segredos. Senhas, API keys e tokens precisam ser configurados novamente numa importação pessoal. O manifesto enumera todos os grupos incluídos, contagens, bytes/hashes, restrições e exclusões técnicas. Dados de outros usuários mantêm seu isolamento.

Um catálogo de exportadores classifica cada tabela/coleção como dado pessoal exportável, infraestrutura, derivado reconstruível ou segredo operacional. A revisão de uma nova migration exige declarar esse tratamento. Uma tabela pessoal sem exportador impede marcar o pacote completo como concluído.

Capturar snapshot coerente de banco e versões de arquivos. Falha de integridade interrompe a finalização e disponibiliza diagnóstico. Link de download privado e temporário, reautenticação para dados sensíveis e expiração do artefato fazem parte do fluxo. Conservar o original ao lado dos derivados exportados permite reprocessamento posterior.

## Relatórios reproduzíveis

Oferecer CSV por conjunto com relações normalizadas e JSON/manifesto acompanhante. Registrar versão, instante do snapshot, filtros, medida, moeda, período, semântica de datas e política de agregação. IDs de categorias/tags/contatos e seus rótulos/caminhos permitem interpretar a planilha mesmo após renomeações futuras.

Exportar transações e itens em conjuntos separados. Pagamentos, parcelas e liquidações têm suas próprias linhas e chaves de ligação. Uma visão achatada deve declarar sua granularidade para que várias tags ou pagamentos associados preservem o total correto.

Medidas de consumo, caixa, dívida e acerto trazem nomes e bases próprios. O relatório inclui valores sem categoria, resíduos de descontos/acréscimos, cobertura de preço unitário e sobreposição de tags. Um indicador pode ser reproduzido a partir dos fatos e metadados exportados.

## Documentos PDF compartilháveis

Exportar faturas de cartão de crédito em PDF e cobrir também extratos de transações (respeitando filtros ativos de período, conta, cartão, categoria e tags), relatórios analíticos e demonstrativos de acertos para envio a terceiros.

Todos os PDFs compartilham um layout editorial consistente com a marca e o logo do James, cabeçalho com período/escopo dos filtros aplicados, resumo de totais, listagem paginada sem quebra de linha no meio de registros e rodapé com carimbo de geração e paginação. A exportação de fatura de cartão permanece como caso prioritário, acompanhando o detalhamento de parcelas, créditos, encargos e pagamentos múltiplos do 2.0.

## Backup integral e restauração

Planejar cópia consistente de todo o banco e dos bytes de armazenamento, inclusive documentos, versões, avatares e demais coleções. Export é diferente de backup: o export canônico inclui regras, templates e consultas salvas versionados para restaurar o jeito de ler, não só os registros crus.

- **Motor e kit offline (25/12/2026):** motor oficial **`restic`** (binário único, criptografia no cliente, deduplicação). **`APP_KEY` e senha do repositório ficam sempre fora do backup:** no onboarding, o James gera um **kit de recuperação offline em PDF (Typst) + QR/texto** para guardar fora do servidor. No servidor, a senha do repositório mora em `systemd-creds` (ou `.env` `0600`) apenas para **append**, com **`prune` rodando fora de produção**.
- **Backup off-site (21–25/12/2026):** suportar **S3-compatível** (R2, B2, MinIO, S3 com suporte a *append-only*/Object Lock), **SFTP/rsync** e **Google Drive** — sempre criptografado antes de sair do servidor. O Google Drive fica como destino opcional marcado explicitamente na UI como **conveniência / sem proteção append-only**, recomendando S3/B2/R2 ou SFTP contra ransomware.
- **Exclusões, retenção e teste de restore (25/12/2026):** ficam fora do backup o índice do Meilisearch (reconstruível), sessão do WhatsApp, caches e modelos Ollama. Retenção padrão **7 diários / 4 semanais / 12 mensais**, com teste automatizado de restauração **1× por semana** em diretório temporário isolado com arquivo canário. Chaves **VAPID** entram no backup criptografado.
- **Restore e sanity checker:** restore é fluxo de primeira classe do produto, com sanity checker periódico comparando banco × arquivos em disco e alertas claros para falha silenciosa e falta de disco.

Cada pacote de backup inclui manifesto canônico, *logical fingerprint* (SHA-256 de schema e registros relevantes) e criptografia autenticada (AEAD/HMAC). **Backup não testado não é considerado concluído:** a própria rotina de backup deve verificar assinatura/integridade e executar teste periódico de restauração em ambiente temporário isolado, comparando o fingerprint antes de confirmar sucesso. Para defesa em profundidade, enviar cópias externas com dupla criptografia (ex.: repositório Restic/Borg criptografado em destino remoto ou NAS independente).

O procedimento é administrativo e recupera a instalação inteira. Antes de reabrir o serviço restaurado, validar contagens, hashes, relações, saldos, arquivos e escopo de usuários. Suspender entregas externas e automações durante a restauração, reconciliar tarefas já realizadas e invalidar sessões conforme a política de recuperação.

Definir destino, frequência, retenção, cópias independentes e exercícios periódicos de restauração antes de produção. Registrar resultados e tempo de recuperação. Um pacote pessoal é importado na própria conta, enquanto o backup integral é restaurado em ambiente operacional controlado.

## Publicação e recuperação do pacote

O manifesto mantém referência às versões originais fixadas no snapshot, com retenção temporária enquanto a geração estiver ativa. O pacote completo só recebe conclusão quando todos os grupos declarados e seus arquivos conferirem. Uma conta ainda pode receber dados novos durante exportação, e esses dados pertencem ao próximo snapshot.

O importador registra adaptadores suportados por formato e versão. A entrega de portabilidade do 2.0 inclui validação e importação de seu pacote pessoal em conta de destino vazia, remapeando IDs e preservando relações. Credenciais e associações com dispositivos/calendários exigem reconfiguração explícita.

Relatórios CSV escapam células que possam ser interpretadas como fórmula por planilhas e declaram o escape no manifesto. O JSON preserva valores originais, decimais como strings e unidades monetárias inteiras sem perda de precisão. Separadores, codificação e fuso ficam identificados.

## Pacotes preparados e histórico de transformação

O pacote exportável conserva as relações e proveniências das transformações aprovadas na própria importação genérica. Uma preparação externa pode reorganizar o conteúdo antes da entrada usando o formato padrão do importador.

As contagens e os relatórios comparativos distinguem dados recebidos e dados recusados ou confirmados manualmente.
