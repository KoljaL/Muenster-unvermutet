<?php
declare(strict_types=1);

function station_drafts_ready(PDO $pdo): bool
{
    return in_array('suggestion_id', $pdo->query('PRAGMA table_info(stations)')->fetchAll(PDO::FETCH_COLUMN, 1), true);
}

function migrate_station_drafts(PDO $pdo): bool
{
    $columns = $pdo->query('PRAGMA table_info(stations)')->fetchAll(PDO::FETCH_COLUMN, 1);
    if (in_array('suggestion_id', $columns, true)) {
        return false;
    }
    $expected = ['id', 'number', 'title', 'teaser_text', 'hint', 'lat', 'lon', 'correct_option_index',
        'solution_title', 'solution_caption', 'info', 'task_image', 'solution_image', 'category', 'status', 'created_at', 'updated_at'];
    if (array_diff($columns, $expected) || array_diff($expected, $columns)) {
        throw new RuntimeException('Das Stationsschema ist unerwartet; die Migration wurde nicht durchgeführt.');
    }
    $objects = $pdo->query("SELECT sql FROM sqlite_master WHERE tbl_name = 'stations' AND type IN ('index', 'trigger') AND sql IS NOT NULL ORDER BY type")->fetchAll(PDO::FETCH_COLUMN);
    $pdo->exec('PRAGMA foreign_keys = OFF');
    try {
        $pdo->beginTransaction();
        $pdo->exec("CREATE TABLE stations_new (
            id TEXT PRIMARY KEY, number INTEGER NOT NULL, title TEXT NOT NULL, teaser_text TEXT,
            hint TEXT NOT NULL, lat NUMERIC, lon NUMERIC, correct_option_index INTEGER,
            solution_title TEXT NOT NULL, solution_caption TEXT, info TEXT NOT NULL, task_image TEXT NOT NULL,
            solution_image TEXT, category TEXT NOT NULL, status TEXT NOT NULL DEFAULT 'published'
                CHECK (status IN ('published', 'archived', 'draft')),
            created_at TEXT NOT NULL, updated_at TEXT NOT NULL, suggestion_id INTEGER UNIQUE
        )");
        $names = implode(', ', $expected);
        $pdo->exec("INSERT INTO stations_new ($names) SELECT $names FROM stations");
        $pdo->exec('DROP TABLE stations');
        $pdo->exec('ALTER TABLE stations_new RENAME TO stations');
        foreach ($objects as $sql) {
            $pdo->exec($sql);
        }
        if ($pdo->query('PRAGMA foreign_key_check')->fetch()) {
            throw new RuntimeException('Fremdschlüsselprüfung nach der Migration fehlgeschlagen.');
        }
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    } finally {
        $pdo->exec('PRAGMA foreign_keys = ON');
    }
    return true;
}
