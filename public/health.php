<?php
require dirname(__DIR__).'/app/bootstrap.php';header('Content-Type: application/json');try{db()->query('SELECT 1');echo json_encode(['status'=>'ok','database'=>'connected']);}catch(Throwable $e){http_response_code(503);echo json_encode(['status'=>'error','database'=>'unavailable']);}
