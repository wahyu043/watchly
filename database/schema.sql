CREATE TABLE domains (
    id               INTEGER PRIMARY KEY,
    name             TEXT    NOT NULL,
    url              TEXT    NOT NULL UNIQUE,
    category         TEXT    NOT NULL CHECK (category IN ('kantor', 'pribadi', 'klien', 'tools')),
    is_active        INTEGER NOT NULL DEFAULT 1,
    last_http_code   INTEGER,
    last_response_ms INTEGER,
    last_error       TEXT,
    last_checked_at  TEXT,
    fail_count       INTEGER NOT NULL DEFAULT 0,
    is_down          INTEGER NOT NULL DEFAULT 0,
    down_since       TEXT,
    last_notified_at TEXT,
    created_at       TEXT    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE checks (
    id          INTEGER PRIMARY KEY,
    domain_id   INTEGER NOT NULL REFERENCES domains(id) ON DELETE CASCADE,
    http_code   INTEGER,
    response_ms INTEGER,
    error       TEXT,
    checked_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_checks_domain_time ON checks (domain_id, checked_at);

CREATE TABLE users (
    id            INTEGER PRIMARY KEY,
    username      TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL
);