<?php

declare(strict_types=1);

namespace ForumCMS\Core;

use PDO;

final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $dir = dirname(__DIR__, 2) . '/storage';
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }

            self::$pdo = new PDO('sqlite:' . $dir . '/forum.sqlite');
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }

        return self::$pdo;
    }

    public static function boot(): void
    {
        $db = self::connection();
        $db->exec('CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT "member",
            created_at TEXT NOT NULL
        )');
        $db->exec('CREATE TABLE IF NOT EXISTS categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT NOT NULL,
            position INTEGER NOT NULL DEFAULT 0,
            created_at TEXT NOT NULL
        )');
        $db->exec('CREATE TABLE IF NOT EXISTS topics (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            category_id INTEGER NOT NULL,
            user_id INTEGER NOT NULL,
            title TEXT NOT NULL,
            slug TEXT NOT NULL,
            locked INTEGER NOT NULL DEFAULT 0,
            views INTEGER NOT NULL DEFAULT 0,
            created_at TEXT NOT NULL,
            updated_at TEXT NOT NULL,
            FOREIGN KEY(category_id) REFERENCES categories(id),
            FOREIGN KEY(user_id) REFERENCES users(id)
        )');
        $db->exec('CREATE TABLE IF NOT EXISTS posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            topic_id INTEGER NOT NULL,
            user_id INTEGER NOT NULL,
            body TEXT NOT NULL,
            created_at TEXT NOT NULL,
            FOREIGN KEY(topic_id) REFERENCES topics(id),
            FOREIGN KEY(user_id) REFERENCES users(id)
        )');


$cols = $db->query("PRAGMA table_info(users)")->fetchAll(PDO::FETCH_ASSOC);
$names = array_column($cols,'name');
if(!in_array('avatar',$names)){
    $db->exec("ALTER TABLE users ADD COLUMN avatar TEXT");
}
$cols = $db->query("PRAGMA table_info(topics)")->fetchAll(PDO::FETCH_ASSOC);
$names = array_column($cols,'name');
if(!in_array('sticky',$names)){
    $db->exec("ALTER TABLE topics ADD COLUMN sticky INTEGER NOT NULL DEFAULT 0");
}
$cols = $db->query("PRAGMA table_info(posts)")->fetchAll(PDO::FETCH_ASSOC);
$names = array_column($cols,'name');
if(!in_array('updated_at',$names)){
    $db->exec("ALTER TABLE posts ADD COLUMN updated_at TEXT");
}

        
        $db->exec('CREATE TABLE IF NOT EXISTS settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            key TEXT UNIQUE NOT NULL,
            value TEXT
        )');

        self::seed();
    }

    private static function seed(): void
    {
        $db = self::connection();
        if ((int) $db->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
            $stmt = $db->prepare('INSERT INTO users (username, email, password, role, created_at) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute(['admin', 'admin@example.test', password_hash('admin123', PASSWORD_DEFAULT), 'admin', date('c')]);
        }

        
        $db->prepare('INSERT OR IGNORE INTO settings (k, v) VALUES (?, ?)')->execute(['forum_name', 'Roma Club North UK']);
        $db->prepare('INSERT OR IGNORE INTO settings (k, v) VALUES (?, ?)')->execute(['forum_description', 'Roma Club North UK Community Forum']);

        if ((int) $db->query('SELECT COUNT(*) FROM categories')->fetchColumn() === 0) {
            $stmt = $db->prepare('INSERT INTO categories (title, description, position, created_at) VALUES (?, ?, ?, ?)');
            foreach ([
                ['Comunicazioni', 'Annunci ufficiali, regolamento e aggiornamenti della community.', 1],
                ['Supporto', 'Domande tecniche, richieste di aiuto e soluzioni condivise.', 2],
                ['Discussioni', 'Conversazioni libere, idee e confronti tra utenti.', 3],
            ] as $category) {
                $stmt->execute([$category[0], $category[1], $category[2], date('c')]);
            }
        }
    }
}
