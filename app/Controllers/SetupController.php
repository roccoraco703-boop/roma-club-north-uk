<?php
namespace ForumCMS\Controllers; use ForumCMS\Core\Controller; use ForumCMS\Core\Database; use PDO;
class SetupController extends Controller {
 private function lock(){return dirname(__DIR__,2).'/storage/installed.lock';}
 public function index(){ if(file_exists($this->lock())){ echo 'Forum already installed'; return;} $checks=\ForumCMS\Setup\Checks::all(); include dirname(__DIR__).'/Views/setup/index.php'; }
 public function install(){ if(file_exists($this->lock())){ echo 'Forum already installed'; return;} Database::boot(); $db=Database::connection(); @$db->exec('CREATE TABLE IF NOT EXISTS settings (k TEXT PRIMARY KEY,v TEXT NOT NULL)'); $u=$_POST['username']??'admin'; $e=$_POST['email']??'admin@example.test'; $p=$_POST['password']??'admin123'; $name=$_POST['forum_name']??'My Forum'; $stmt=$db->prepare('UPDATE users SET username=?,email=?,password=?,role=? WHERE id=1'); $stmt->execute([$u,$e,password_hash($p,PASSWORD_DEFAULT),'admin']); $s=$db->prepare('INSERT OR REPLACE INTO settings (k,v) VALUES (?,?)'); $s->execute(['forum_name',$name]); file_put_contents($this->lock(), date('c')); echo 'Installazione completata'; }
}
