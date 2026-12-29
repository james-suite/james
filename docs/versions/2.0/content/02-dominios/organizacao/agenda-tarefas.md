---
id: agenda-tarefas
title: Agenda, tarefas e lembretes
description: Base compartilhada entre diário, veículos, finanças e compromissos pessoais.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio
related: planejamento-2-0, modelo-de-dados, notificacoes, veiculos, diario, migrations, ia-e-memoria, chat-central, modulos-e-integracoes
source_refs: https://support.apple.com/guide/iphone/iphc37be2016/27/ios, https://support.apple.com/guide/iphone/iph3d1110d4/27/ios, https://developers.google.com/workspace/calendar/api/v3/reference/events, https://sabre.io/dav/caldav/
updated: 2026-12-25
---

## Contrato

Compromissos guardam início/fim, fuso original, sinal de dia inteiro, recorrência, **ID estável** (`ics_uid`) e **revisão monotônica** por evento. Tarefas guardam estado, prazo opcional, prioridade opcional e vínculo a um registro. Checklist é uma sequência de itens com conclusão e autoria; não confundir tarefa concluída com um fato financeiro pago.

Lembretes pertencem a um alvo e têm ocorrência identificável. Na entrega inicial, suportar data/horário e regras simples de repetição. Regras de manutenção por km usam o domínio de veículos; agenda apenas apresenta o resultado.

## Recorrência, organização e UX

Preservar âncora e fuso da série. Editar uma ocorrência não modifica todas; oferecer “esta ocorrência” e “as próximas” com significado claro. Eventos de dia inteiro usam datas, não conversões UTC que mudem o dia.

Recorrência de tarefa funciona de um jeito diferente da recorrência de evento. Ela aceita repetição pós-execução (próxima data = conclusão + intervalo), skip de ocorrência e proteção contra pilha de atrasadas, que é o principal motivo de abandono. O sistema também oferece revisão guiada periódica opcional (semanal, mensal ou sob demanda, sem cobrança nem streak) para destravar pendências acumuladas, feed do dia unificado ("Hoje") juntando agenda, tarefas, contas vencendo e lembretes dos módulos ativos, e checagem de revisão ao salvar (`optimistic locking`) para evitar sobrescrita silenciosa entre abas, sync e IA.

Uma tarefa pode estar vinculada a diário, veículo, pessoa ou compra. O vínculo leva ao registro original. Mostrar pendências consolidadas na home sem exigir que cada módulo gere avisos idênticos.

## Comandos de agenda por linguagem natural e chat central

O usuário pode escrever “dia 2 de novembro às 14h tenho dentista” pelo formulário de agenda ou diretamente no [Chat central](doc:chat-central) para criar, editar, cancelar ou excluir um compromisso. A IA interpreta a solicitação e devolve uma proposta tipada para a agenda; ela nunca acessa o banco diretamente nem executa ações fora das ferramentas allowlisted do módulo.

Para criar, interpretar datas no fuso do espaço e resolver ano ausente pela próxima ocorrência futura; mostrar sempre a data completa. Não inventar duração ou local. Criação inequívoca pode usar política de confiança delegada (opt-in revogável), oferecendo desfazer e auditoria. Quando houver ambiguidade — como duas ocorrências de “dentista” — apresentar as opções e pedir que a pessoa escolha.

Para editar ou excluir, localizar apenas eventos do espaço autorizado, mostrar qual evento será alterado e apresentar as mudanças propostas. Exigir confirmação antes da gravação; usar exclusão reversível e registrar a ação na auditoria. Cancelar mantém o evento no histórico com estado `cancelled`; excluir o move para a lixeira. A proposta expira ou fica desatualizada se a revisão do evento mudar antes da confirmação.

Falha ou desativação da IA não bloqueia a agenda manual. Título, data, horário, fuso, duração, local e recorrência continuam editáveis no formulário convencional. Enviar ao provedor somente a solicitação e o contexto mínimo necessários, após autorização da função de agenda.

## Calendários externos: `.ics` primeiro, Google Calendar OAuth opcional e CalDAV como evolução futura (Decisão fechada — 25/12/2026)

O James mantém sua própria agenda como **fonte da verdade**, com início/fim, fuso original, dia inteiro, recorrência, ID estável (`ics_uid`) e revisão monotônica por evento. “Calendário do iPhone” é o aplicativo que exibe contas iCloud, Google e CalDAV; não existe uma API web do iOS que o site Laravel possa chamar diretamente, e o James não terá app iOS nem integração com EventKit.

| Caminho | Papel no plano | O que oferece | Limite principal |
| --- | --- | --- | --- |
| **Feed `.ics` por URL secreta** | **Entrega inicial no 2.0 (somente leitura)** | Um feed por calendário com **URL secreta rotacionável e revogável** nas configurações e opção de **ocultar detalhes (só "ocupado")** por calendário. | Somente leitura: alterações feitas no iPhone não retornam ao James. |
| **Importação de `.ics`** | **Captura pontual (2.0)** | Importar eventos ou agendas `.ics` avulsos para o James com prévia e validação. | Importação pontual; sem sincronização contínua. |
| **Google Calendar (OAuth gratuito)** | **Espelho bidirecional opcional (várias contas, classes próprias determinísticas)** | Conectar calendários Google por OAuth gratuito com sincronização bidirecional. | Exclusividade por calendário: cada calendário é "só James", espelho Google ou (no futuro) CalDAV, nunca ambos. |
| **Conta CalDAV do James (`sabre/dav`)** | **Evolução futura (somente se houver falta real)** | Edição nativa via Ajustes > Calendário no iPhone. | Adiado para não carregar protocolo bidirecional complexo sem necessidade comprovada; o modelo de dados já nasce sem atalho que impeça ativar depois (`ics_uid`, recorrência e timezone corretos desde a fundação). |

**Regras fechadas de espelhamento (25/12/2026):**
- **Exclusividade:** Google OU CalDAV por calendário, nunca espelho duplo simultâneo (evita loop).
- **Tarefas fora do VTODO:** tarefas permanecem só no James.
- **Projeção financeira fica apenas no James:** vencimentos/parcelas nunca saem para calendário externo por privacidade.
- **Tombstone e conflitos:** exclusões usam tombstone explícito; conflito de edição simultânea **preserva ambas as versões e avisa o dono** (nunca sobrescreve silenciosamente).

A interface inclui view de calendário em grade (mês, semana e dia). O contrato CalDAV/VTODO prevê matriz de perda campo a campo, `merge-on-omit` (PUT omitindo propriedade não apaga valor interno), `RECURRENCE-ID` preservando `TZID`, fixtures de DST e token DAV escopado e revogável. Tombstone de exclusão, exceção de recorrência, round-trip de timezone e conflito de edição simultânea entram como casos de desenho a especificar.

O produto funciona integralmente sem nenhuma dessas integrações. Todas exigem ativação explícita, credenciais protegidas e revogação imediata.

Referências oficiais: [adicionar conta CalDAV no iPhone](https://support.apple.com/guide/iphone/iphc37be2016/27/ios), [assinar calendário `.ics` no iPhone](https://support.apple.com/guide/iphone/iph3d1110d4/27/ios), [sabre/dav CalDAV](https://sabre.io/dav/caldav/) e [operações de eventos da API Google Calendar](https://developers.google.com/workspace/calendar/api/v3/reference/events).

## Limites iniciais

Não planejar colaboração entre usuários, convites a terceiros ou app iOS próprio. O servidor CalDAV passa por protótipo na Fase 07 para validar concorrência, recorrências e exclusões em clientes reais (iPhone); o Google Calendar OAuth entra após o CalDAV, com regras de conflito e revogação fechadas antes da implementação.

## Listas de compras (lista principal e listas separadas)

O módulo inclui **listas de compras** integradas à organização pessoal, operando integralmente de forma manual no navegador (desktop e celular) mesmo sem IA:

- **Lista principal e listas separadas:** cada espaço possui uma **lista padrão** fixa para o dia a dia e pode criar **listas separadas** por loja, ocasião, projeto ou viagem (ex.: *Mercado*, *Farmácia*, *Casa/Ferragens*, *Churrasco*), com opção de arquivar listas pontuais após a conclusão.
- **Itens simples e vínculos opcionais:** um item aceita texto livre (sem obrigar cadastro prévio no catálogo), quantidade e unidade opcionais, observação, ordenação e estado (`pending`, `bought`, `cancelled`). Opcionalmente, pode referenciar um `Product` de [Produtos e preços](doc:produtos-precos) ou um estabelecimento (`Place`/`Party`).
- **Sem efeito financeiro automático:** marcar um item como comprado na lista apenas atualiza a organização da compra — **nunca** cria transação financeira, pagamento nem alteração de saldo. O registro financeiro continua vindo da nota fiscal ou lançamento em [Finanças](doc:financas).
- **Acesso contínuo no Chat central:** as ferramentas de listas de compras ficam sempre disponíveis no conjunto base do [Chat central](doc:chat-central), permitindo consultar o que falta comprar, adicionar itens na lista padrão ou gerenciar listas separadas por linguagem natural a qualquer momento.

Por decisão de 21/12/2026, o James não tem motor próprio de feriados. Use os feriados que já vêm dos calendários conectados do Google, ou importe e assine um `.ics` somente leitura se preferir. Eventos pessoais continuam funcionando normalmente sem isso.

## Datas, atualização e lembretes

Eventos avulsos guardam seu próprio fuso. Dia inteiro usa início inclusivo e fim exclusivo, com o último dia mostrado de forma natural na interface. Duração desconhecida fica identificada no formulário. Ocorrências mantêm identidade estável mesmo após mover data ou horário.

O feed precisa preservar identidade, revisão e cancelamentos suficientes para atualizar os clientes. O protótipo verifica o comportamento do iPhone ao editar, cancelar e excluir, inclusive quando o aparelho ficou offline. O contrato de serialização fica na Migration 17.

Vencimentos financeiros e de manutenção entram como projeções ligadas à origem. A preferência do usuário controla sua publicação no feed e o nível de detalhe. Cada projeção usa uma chave estável por fato/ocorrência e seu lembrete compartilha a origem, evitando avisos concorrentes para a mesma pendência.
