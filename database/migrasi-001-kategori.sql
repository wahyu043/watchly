PRAGMA foreign_keys = OFF;
BEGIN;

CREATE TABLE domains_new (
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

INSERT INTO domains_new SELECT * FROM domains;
DROP TABLE domains;
ALTER TABLE domains_new RENAME TO domains;

PRAGMA foreign_key_check;
COMMIT;
PRAGMA foreign_keys = ON;