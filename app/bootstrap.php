<?php

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'ForumCMS\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $path = __DIR__ . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) {
        require_once $path;
    }
});

$sessionDir = dirname(__DIR__) . '/storage/sessions';
if (!is_dir($sessionDir)) {
    mkdir($sessionDir, 0775, true);
}
session_save_path($sessionDir);
session_start();

use ForumCMS\Core\Database;

Database::boot();

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path): string
{
    return $path;
}

function bbcode(string $t): string { $t=e($t); $r=["/\[b\](.*?)\[\/b\]/s"=>"<strong>$1</strong>","/\[i\](.*?)\[\/i\]/s"=>"<em>$1</em>","/\[quote=(.*?)\](.*?)\[\/quote\]/s"=>"<blockquote><b>$1 ha scritto:</b><br>$2</blockquote>","/\[quote\](.*?)\[\/quote\]/s"=>"<blockquote>$1</blockquote>"]; foreach($r as $k=>$v){$t=preg_replace($k,$v,$t);} return nl2br($t); }

if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
