<?php
declare(strict_types=1);
require dirname(__DIR__).'/vendor/autoload.php';
use Dotenv\Dotenv;
$base=dirname(__DIR__); if(is_file($base.'/.env')) Dotenv::createImmutable($base)->safeLoad();
if(session_status()!==PHP_SESSION_ACTIVE){session_name('videohub_session');session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true,'cookie_secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off']);}
date_default_timezone_set('UTC');
function envv(string $k,?string $d=null):?string{return $_ENV[$k]??$_SERVER[$k]??$d;}
function db():PDO{static $p=null;if($p instanceof PDO)return $p;$h=envv('DB_HOST');$n=envv('DB_NAME');$u=envv('DB_USER');$pw=envv('DB_PASS');if(!$h||!$n||!$u)throw new RuntimeException('Database configuration incomplete');$dsn='mysql:host='.$h.';port='.envv('DB_PORT','4000').';dbname='.$n.';charset=utf8mb4';$o=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false];$ca=envv('DB_SSL_CA');if($ca&&defined('PDO::MYSQL_ATTR_SSL_CA')&&is_file($ca))$o[PDO::MYSQL_ATTR_SSL_CA]=$ca;$p=new PDO($dsn,$u,$pw,$o);return $p;}
function e(?string $s):string{return htmlspecialchars($s??'',ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function redirect(string $p):never{header('Location: '.$p);exit;}
function csrf_token():string{return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function csrf_check():void{if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals(csrf_token(),(string)($_POST['csrf']??''))){http_response_code(419);exit('Invalid request token');}}
function current_user():?array{return $_SESSION['user']??null;}
function require_login():array{$u=current_user();if(!$u)redirect('/login.php');return $u;}
function flash(string $m):void{$_SESSION['flash']=$m;}
function take_flash():?string{$m=$_SESSION['flash']??null;unset($_SESSION['flash']);return $m;}
