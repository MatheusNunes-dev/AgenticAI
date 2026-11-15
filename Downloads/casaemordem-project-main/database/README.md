# Banco de dados — Casa em Ordem

O banco SQLite é criado vazio e não está conectado às páginas demonstrativas.

## Criar o banco

Na raiz do projeto, execute:

```bash
php database/init.php
```

Isso gera `database/casaemordem.sqlite`. O arquivo é ignorado pelo Git; o esquema versionado está em `schema.sql`.

## Cobertura do esquema

- `familias` e `usuarios`: autenticação, perfis e papéis de administrador/filho.
- `comodos`, `tarefas` e `tarefa_passos`: cadastro e instruções das tarefas.
- `atribuicoes_tarefa`: responsável, agendamento, prazo e os quatro estados definidos no contexto.
- `comprovacoes_tarefa` e `revisoes_tarefa`: fotos, aprovações, rejeições e motivos, preservando histórico.
- `lembretes_tarefa`: agendamento e registro de notificações futuras.

Ative `PRAGMA foreign_keys = ON` em toda conexão SQLite da aplicação.
