---
id: migration-20-imports
title: Migration 20 — Exportação, portabilidade e importação genérica
description: Contrato lógico de tabelas, FKs, índices e regras para exportação do 2.0 e importação genérica com mapeamento de colunas.
type: migration-reference
status: proposed
visibility: public
tags: james/2.0, planejamento, dados
related: planejamento-2-0, migrations, modelo-de-dados, enums, portabilidade-backup, documentos-arquivos, migration-22-documents, componentes-tecnicos
source_refs:
updated: 2026-12-29
---

## `import_runs`

| Campo ou grupo | Contrato |
| --- | --- |
| `user_id` | Destino fixado no servidor pela conta autenticada; imutável. |
| `source_format, format_version, package_sha256` | Formato (padrão do James ou CSV externo), versão e hash verificável do arquivo. |
| `mapping_id` | FK opcional para `import_mappings` quando um mapeamento salvo for reaproveitado. |
| `status, manifest, validation_report, summary_report` | ImportStatus, prévia, validação e relatório final do que entrou, foi pulado ou recusado e por quê. |
| `uploaded_media_id, expires_at, confirmed_at, completed_at` | Arquivo privado temporário em staging e marcos de execução. |
| `preview_hash, destination_revision` | Identificam exatamente a prévia aprovada antes de gravar. |

## `import_items`

| Campo ou grupo | Contrato |
| --- | --- |
| `run_id, row_index, status` | Linha do arquivo importado; `UNIQUE(run_id, row_index)`. |
| `raw_payload, normalized_payload, failure_code, failure_reason` | Snapshot em staging privado, valores normalizados e motivo de recusa quando inválido. |
| `dedup_signature, external_id, duplicate_kind` | Assinatura (`conta + valor + data ±2 dias + descrição normalizada`) para provável duplicata humana ou identificador único do arquivo (ex.: `FITID`) na mesma conta para duplicata certa. |

## `import_mappings`

| Campo ou grupo | Contrato |
| --- | --- |
| `user_id, name, source_origin, format_version` | Mapeamento salvo reutilizável para importações seguintes da mesma origem. |
| `column_map, defaults, date_format, decimal_separator` | Relação coluna do arquivo → campo do app e regras de normalização. |
| `last_used_at` | Atualizado a cada importação confirmada usando o mapeamento. |

## `data_exports`

| Campo ou grupo | Contrato |
| --- | --- |
| `requested_by_user_id, export_id, format_version` | Solicitação da própria conta via navegador no James 2.0. |
| `private_path, package_sha256, status, expires_at` | ExportStatus, geração em fila, download autenticado e expiração. |
| `scope, snapshot_at, manifest, completed_at` | Pacote pessoal completo ou relatório filtrado, snapshot consistente, cobertura e conclusão verificada. |

## Integridade, índices e comportamento

- **Formato padrão do James:** importa direto, sem perguntas de mapeamento.
- **CSV externo:** tela para mapear coluna do arquivo → campo do app, com prévia antes de gravar, validação e relatório do que entrou, do que foi recusado e por quê.
- **Deduplicação:** mesma assinatura (`conta + valor + data ±2 dias + descrição normalizada`) marca **provável duplicata** para confirmação humana, nunca descarte silencioso. Mesmo identificador único do arquivo (ex.: `FITID`) na mesma conta é duplicata certa: pula e conta no relatório.
- **Mapeamento salvo:** pode ser reaproveitado em importações seguintes da mesma origem.
- **Origem externa:** trazer dados do James 1 ou de qualquer outro sistema é trabalho externo ao repositório; o James 2 conhece apenas a importação genérica.
- Validar arquivos (incluindo ZIP de pacote pessoal) sem caminhos absolutos/`../`, symlinks ou extração ilimitada; limites de tamanho e contagem declarados antes do upload.
- Validar em staging privado e publicar em transação após prévia aprovada. Falha reverte o banco e limpa arquivos órfãos.
- Anexos são tratados conforme a Migration 22; o staging mantém os bytes originais e o relatório de inconsistências durante a revisão. Exportação é portabilidade, não um restore direto do banco.

## Exportação contínua no 2.0

O catálogo de exportadores cobre todos os módulos e suas relações, incluindo arquivados, lixeira e versões ainda retidas. A especificação em [Portabilidade e backup](doc:portabilidade-backup) define a fronteira entre pacote pessoal, relatório e recuperação administrativa da instalação.

## Componentes previstos

`CreateDataExport`; `InspectImportFile`; `SaveImportMapping`; `PreviewImport`; `ConfirmImport`; `CleanupImportFiles`; Policies do run, mapeamento, download e relatório.
