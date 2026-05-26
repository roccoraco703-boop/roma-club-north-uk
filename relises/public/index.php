<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

use ForumCMS\Core\Router;

$router = new Router();
$router->get('/setup', 'SetupController@index');
$router->post('/setup', 'SetupController@install');
$router->get('/', 'ForumController@index');
$router->get('/category', 'ForumController@category');
$router->get('/topic', 'ForumController@topic');
$router->get('/t', 'ForumController@topicBySlug');
$router->get('/topic/', 'ForumController@topic');
$router->get('/search', 'ForumController@search');
$router->get('/profile', 'ForumController@profile');
$router->get('/new-topic', 'ForumController@newTopic');
$router->post('/new-topic', 'ForumController@storeTopic');
$router->post('/reply', 'ForumController@reply');
$router->get('/post/edit', 'ForumController@editPost');
$router->post('/post/edit', 'ForumController@updatePost');
$router->post('/post/delete', 'ForumController@deletePost');
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@authenticate');
$router->get('/register', 'AuthController@register');
$router->post('/register', 'AuthController@store');
$router->post('/logout', 'AuthController@logout');
$router->get('/moderator', 'ForumController@moderator');
$router->post('/moderator/move', 'ForumController@moveTopic');
$router->get('/admin', 'AdminController@index');
$router->get('/admin/users', 'AdminController@users');
$router->get('/admin/settings', 'AdminController@settings');
$router->post('/admin/settings', 'AdminController@saveSettings');
$router->post('/admin/category', 'AdminController@storeCategory');
$router->post('/admin/topic-lock', 'AdminController@toggleTopicLock');
$router->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
