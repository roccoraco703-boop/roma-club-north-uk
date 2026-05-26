<?php

declare(strict_types=1);

namespace ForumCMS\Controllers;

use ForumCMS\Core\Controller;
use ForumCMS\Core\Database;
use ForumCMS\Models\Forum;

final class AdminController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $stats = [
            'users' => Database::connection()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
            'topics' => Database::connection()->query('SELECT COUNT(*) FROM topics')->fetchColumn(),
            'posts' => Database::connection()->query('SELECT COUNT(*) FROM posts')->fetchColumn(),
        ];
        $this->view('admin/index', ['categories' => Forum::categories(), 'stats' => $stats]);
    }

    public function storeCategory(): void
    {
        $this->requireAdmin();
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if ($title !== '' && $description !== '') {
            Database::connection()->prepare('INSERT INTO categories (title, description, position, created_at) VALUES (?, ?, ?, ?)')
                ->execute([$title, $description, (int) ($_POST['position'] ?? 99), date('c')]);
        }
        $this->redirect('/admin');
    }


    public function users(): void
    {
        $this->requireAdmin();
        $users = Database::connection()->query('SELECT id, username, email, role, created_at FROM users ORDER BY id DESC')->fetchAll();
        $this->view('admin/users', ['users'=>$users]);
    }

    public function settings(): void
    {
        $this->requireAdmin();
        $settings = Database::connection()->query('SELECT key,value FROM settings')->fetchAll();
        $map=[]; foreach($settings as $s){$map[$s['key']]=$s['value'];}
        $this->view('admin/settings', ['settings'=>$map]);
    }

    public function saveSettings(): void
    {
        $this->requireAdmin();
        foreach(['forum_name','forum_description'] as $key){
            $val=trim($_POST[$key] ?? '');
            Database::connection()->prepare('INSERT INTO settings (key,value) VALUES (?,?) ON CONFLICT(key) DO UPDATE SET value=excluded.value')->execute([$key,$val]);
        }
        $this->redirect('/admin/settings');
    }

    public function toggleTopicLock(): void
    {
        $this->requireAdmin();
        $topicId = (int) ($_POST['topic_id'] ?? 0);
        Database::connection()->prepare('UPDATE topics SET locked = CASE locked WHEN 1 THEN 0 ELSE 1 END WHERE id = ?')->execute([$topicId]);
        $this->redirect('/topic?id=' . $topicId);
    }
}
