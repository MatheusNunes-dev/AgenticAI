-- Casa em Ordem — esquema SQLite base
-- Datas e horários são armazenados em ISO 8601 (UTC), por exemplo:
-- 2026-11-15T18:00:00Z

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS familias (
    id              INTEGER PRIMARY KEY,
    nome            TEXT NOT NULL,
    criado_em       TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em   TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS usuarios (
    id              INTEGER PRIMARY KEY,
    familia_id      INTEGER NOT NULL,
    nome            TEXT NOT NULL,
    identificador   TEXT NOT NULL,
    senha_hash      TEXT NOT NULL,
    papel           TEXT NOT NULL CHECK (papel IN ('administrador', 'filho')),
    avatar_path     TEXT,
    ativo           INTEGER NOT NULL DEFAULT 1 CHECK (ativo IN (0, 1)),
    criado_em       TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em   TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (familia_id) REFERENCES familias(id) ON DELETE CASCADE,
    UNIQUE (familia_id, identificador)
);

CREATE TABLE IF NOT EXISTS comodos (
    id              INTEGER PRIMARY KEY,
    familia_id      INTEGER NOT NULL,
    nome            TEXT NOT NULL,
    descricao       TEXT,
    icone           TEXT,
    ativo           INTEGER NOT NULL DEFAULT 1 CHECK (ativo IN (0, 1)),
    criado_em       TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em   TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (familia_id) REFERENCES familias(id) ON DELETE CASCADE,
    UNIQUE (familia_id, nome)
);

CREATE TABLE IF NOT EXISTS tarefas (
    id                  INTEGER PRIMARY KEY,
    familia_id          INTEGER NOT NULL,
    comodo_id           INTEGER,
    criada_por_id       INTEGER NOT NULL,
    titulo              TEXT NOT NULL,
    descricao           TEXT,
    icone               TEXT,
    ativa               INTEGER NOT NULL DEFAULT 1 CHECK (ativa IN (0, 1)),
    criada_em           TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizada_em       TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (familia_id) REFERENCES familias(id) ON DELETE CASCADE,
    FOREIGN KEY (comodo_id) REFERENCES comodos(id) ON DELETE SET NULL,
    FOREIGN KEY (criada_por_id) REFERENCES usuarios(id) ON DELETE RESTRICT
);

-- Mantém as instruções ordenadas que aparecem nos detalhes de uma tarefa.
CREATE TABLE IF NOT EXISTS tarefa_passos (
    id              INTEGER PRIMARY KEY,
    tarefa_id       INTEGER NOT NULL,
    ordem           INTEGER NOT NULL CHECK (ordem >= 1),
    descricao       TEXT NOT NULL,
    FOREIGN KEY (tarefa_id) REFERENCES tarefas(id) ON DELETE CASCADE,
    UNIQUE (tarefa_id, ordem)
);

-- Cada atribuição representa uma ocorrência agendada. Assim a mesma tarefa
-- pode ser reutilizada e seu histórico não é perdido.
CREATE TABLE IF NOT EXISTS atribuicoes_tarefa (
    id                  INTEGER PRIMARY KEY,
    tarefa_id           INTEGER NOT NULL,
    responsavel_id      INTEGER NOT NULL,
    atribuida_por_id    INTEGER NOT NULL,
    prazo_em            TEXT,
    status              TEXT NOT NULL DEFAULT 'pendente'
                            CHECK (status IN ('pendente', 'aguardando_aprovacao', 'concluida', 'rejeitada')),
    criada_em           TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizada_em       TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    concluida_em        TEXT,
    FOREIGN KEY (tarefa_id) REFERENCES tarefas(id) ON DELETE CASCADE,
    FOREIGN KEY (responsavel_id) REFERENCES usuarios(id) ON DELETE RESTRICT,
    FOREIGN KEY (atribuida_por_id) REFERENCES usuarios(id) ON DELETE RESTRICT
);

-- Arquivos ficam fora do banco; apenas o caminho/identificador seguro é salvo.
CREATE TABLE IF NOT EXISTS comprovacoes_tarefa (
    id                  INTEGER PRIMARY KEY,
    atribuicao_id       INTEGER NOT NULL,
    enviada_por_id      INTEGER NOT NULL,
    arquivo_path        TEXT NOT NULL,
    nome_arquivo        TEXT NOT NULL,
    mime_type           TEXT NOT NULL,
    tamanho_bytes       INTEGER NOT NULL CHECK (tamanho_bytes > 0),
    enviada_em          TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (atribuicao_id) REFERENCES atribuicoes_tarefa(id) ON DELETE CASCADE,
    FOREIGN KEY (enviada_por_id) REFERENCES usuarios(id) ON DELETE RESTRICT
);

-- Registra cada aprovação ou rejeição e preserva o motivo para o novo envio.
CREATE TABLE IF NOT EXISTS revisoes_tarefa (
    id                  INTEGER PRIMARY KEY,
    atribuicao_id       INTEGER NOT NULL,
    comprovacao_id      INTEGER NOT NULL,
    revisada_por_id     INTEGER NOT NULL,
    decisao             TEXT NOT NULL CHECK (decisao IN ('aprovada', 'rejeitada')),
    motivo_rejeicao     TEXT,
    revisada_em         TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (atribuicao_id) REFERENCES atribuicoes_tarefa(id) ON DELETE CASCADE,
    FOREIGN KEY (comprovacao_id) REFERENCES comprovacoes_tarefa(id) ON DELETE CASCADE,
    FOREIGN KEY (revisada_por_id) REFERENCES usuarios(id) ON DELETE RESTRICT,
    CHECK (
        (decisao = 'aprovada' AND motivo_rejeicao IS NULL)
        OR (decisao = 'rejeitada' AND length(trim(motivo_rejeicao)) > 0)
    )
);

CREATE TABLE IF NOT EXISTS lembretes_tarefa (
    id                  INTEGER PRIMARY KEY,
    atribuicao_id       INTEGER NOT NULL,
    agendado_para       TEXT NOT NULL,
    enviado_em          TEXT,
    tipo                TEXT NOT NULL DEFAULT 'prazo_proximo'
                            CHECK (tipo IN ('prazo_proximo', 'atrasada', 'manual')),
    criado_em           TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (atribuicao_id) REFERENCES atribuicoes_tarefa(id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_usuarios_familia_papel
    ON usuarios (familia_id, papel, ativo);
CREATE INDEX IF NOT EXISTS idx_comodos_familia
    ON comodos (familia_id, ativo);
CREATE INDEX IF NOT EXISTS idx_tarefas_familia_comodo
    ON tarefas (familia_id, comodo_id, ativa);
CREATE INDEX IF NOT EXISTS idx_atribuicoes_responsavel_status_prazo
    ON atribuicoes_tarefa (responsavel_id, status, prazo_em);
CREATE INDEX IF NOT EXISTS idx_atribuicoes_tarefa
    ON atribuicoes_tarefa (tarefa_id);
CREATE INDEX IF NOT EXISTS idx_comprovacoes_atribuicao
    ON comprovacoes_tarefa (atribuicao_id, enviada_em);
CREATE INDEX IF NOT EXISTS idx_revisoes_atribuicao
    ON revisoes_tarefa (atribuicao_id, revisada_em);
CREATE INDEX IF NOT EXISTS idx_lembretes_pendentes
    ON lembretes_tarefa (enviado_em, agendado_para);
