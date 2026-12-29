---
id: garantias-emprestei
title: Garantias e "emprestei"
description: Extensão de Patrimônio com data livre de garantia, empréstimo a pessoas e localização física em árvore.
type: domain-plan
status: proposed
visibility: public
tags: james/2.0, planejamento, domínio
related: planejamento-2-0, patrimonio, casa, pessoas-empresas, documentos-arquivos, notificacoes, migration-18-assets, migration-28-asset-extensions, modulos-e-integracoes
source_refs:
updated: 2026-12-21
---

## Contrato

Garantias e "emprestei" entram como **extensão de [Patrimônio](doc:patrimonio)**, reaproveitando `assets` como dono do bem:

- **Garantia com data livre:** usa campo livre de data final (`warranty_expires_on`), sem presets de CDC. Pode apontar para o comprovante ou nota fiscal em [Documentos e arquivos](doc:documentos-arquivos) e respeita [janela de aviso](doc:procedimentos-burocraticos) para alertar antes do vencimento.
- **"Emprestei para quem":** empréstimo é tratado como estado do bem, com vínculo para `party_id` ([Pessoas e empresas](doc:pessoas-empresas)), data de saída, previsão opcional de retorno e registro de devolução.
- **Localização física em árvore:** hierarquia simples com `parent_id` (ex.: Casa > Escritório > Gaveta 2) e QR opcional para localizar bens guardados. É a mesma árvore usada pela tela [Casa](doc:casa).
- **Ciclo de vida separado:** distingue garantia, devolução, manutenção e recall, com captura de baixa fricção, pacote de sinistro além do export padrão e separação entre valor fiscal, custo de aquisição e avaliação.
- **Notas datadas:** reaproveitam a primitiva polimórfica geral (a mesma do diário de [Veículos](doc:veiculos)).

## Banco de dados

Estende o pacote 18 de forma aditiva em [Migration 28 — Extensões de patrimônio](doc:migration-28-asset-extensions), sem renumerar a [Migration 18](doc:migration-18-assets): `asset_locations`, `asset_loans` e campos de garantia em `assets`.

## Regras e limites

- Emprestar um bem não cria obrigação financeira nem altera o valor patrimonial; eventual indenização ou venda passa por [Finanças](doc:financas) ou [Acertos](doc:acertos).
- Um bem emprestado continua pertencendo ao dono; o histórico de empréstimos e devoluções fica preservado após retorno ou arquivamento.
- A data de garantia pode ficar vazia quando desconhecida; o sistema não calcula prazo legal automático.
