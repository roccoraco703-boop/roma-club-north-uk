<?php
declare(strict_types=1);
namespace ForumCMS\Models;
use ForumCMS\Core\Database;
final class Forum {
 public static function renderBBCode(string $t): string {
  $t=htmlspecialchars($t,ENT_QUOTES,'UTF-8');
  $r=[
   '/\[b\](.*?)\[\/b\]/si'=>'<strong>$1</strong>',
   '/\[i\](.*?)\[\/i\]/si'=>'<em>$1</em>',
   '/\[quote(?:=(.*?))?\](.*?)\[\/quote\]/si'=>'<blockquote><cite>$1</cite>$2</blockquote>',
   '/\[code\](.*?)\[\/code\]/si'=>'<pre><code>$1</code></pre>'
  ];
  foreach($r as $k=>$v){ $t=preg_replace($k,$v,$t); }
  return nl2br($t);
 }
 public static function unreadTopics(int $userId): array {
  $read=$_SESSION["read_topics"]??[];
  $s=Database::connection()->query('SELECT t.*, c.title as category_title FROM topics t JOIN categories c ON c.id=t.category_id ORDER BY updated_at DESC LIMIT 15');
  $rows=$s->fetchAll();
  return array_values(array_filter($rows,function($t) use($read){ return ($read[$t["id"]]??0) < strtotime($t["updated_at"]); }));
 }
public static function searchTopics(string $q): array { $s=Database::connection()->prepare('SELECT t.*, c.title as category_title FROM topics t JOIN categories c ON c.id=t.category_id WHERE t.title LIKE ? ORDER BY updated_at DESC LIMIT 25'); $s->execute(["%".$q."%"]); return $s->fetchAll(); }
 public static function categories(): array {
  return Database::connection()->query('SELECT c.*, (SELECT COUNT(*) FROM topics t WHERE t.category_id=c.id) AS topics_count,(SELECT COUNT(*) FROM posts p JOIN topics t ON t.id=p.topic_id WHERE t.category_id=c.id) AS posts_count FROM categories c ORDER BY c.position,c.title')->fetchAll();
 }
 public static function user(int $id): array|false {
  $s=Database::connection()->prepare('SELECT u.*, (SELECT COUNT(*) FROM posts p WHERE p.user_id=u.id) AS posts_count FROM users u WHERE id=?');$s->execute([$id]);return $s->fetch();
 }
 public static function category(int $id): ?array { $s=Database::connection()->prepare('SELECT * FROM categories WHERE id=?');$s->execute([$id]); return $s->fetch()?:null; }
 public static function topics(int $categoryId): array {
  $s=Database::connection()->prepare('SELECT t.*, u.username,(SELECT COUNT(*) FROM posts p WHERE p.topic_id=t.id)-1 AS replies FROM topics t JOIN users u ON u.id=t.user_id WHERE t.category_id=? ORDER BY COALESCE(t.sticky,0) DESC, t.updated_at DESC');$s->execute([$categoryId]); return $s->fetchAll();
 }
 public static function topic(int $id): ?array { $s=Database::connection()->prepare('SELECT t.*, c.title AS category_title, u.username FROM topics t JOIN categories c ON c.id=t.category_id JOIN users u ON u.id=t.user_id WHERE t.id=?');$s->execute([$id]); return $s->fetch()?:null; }
 public static function posts(int $topicId,int $page=1,int $per=10): array { $off=max(0,($page-1)*$per); $s=Database::connection()->prepare('SELECT p.*, u.username, u.role, u.avatar, u.created_at as user_created FROM posts p JOIN users u ON u.id=p.user_id WHERE p.topic_id=? ORDER BY p.created_at LIMIT ? OFFSET ?');$s->bindValue(1,$topicId);$s->bindValue(2,$per,\PDO::PARAM_INT);$s->bindValue(3,$off,\PDO::PARAM_INT);$s->execute(); return $s->fetchAll(); }
 public static function postsCount(int $topicId): int { $s=Database::connection()->prepare('SELECT COUNT(*) FROM posts WHERE topic_id=?');$s->execute([$topicId]); return (int)$s->fetchColumn(); }
 public static function post(int $id): array|false { $s=Database::connection()->prepare('SELECT * FROM posts WHERE id=?');$s->execute([$id]); return $s->fetch(); }
}
