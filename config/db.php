<?php
date_default_timezone_set('Asia/Karachi');
function db(): PDO {
    static $pdo;
    if (!$pdo) {
        $port = getenv('DB_PORT') ?: '3306';
        $name = getenv('UE_DB') ?: 'university_event_booking';
        $pdo = new PDO("mysql:host=127.0.0.1;port=$port;dbname=$name;charset=utf8mb4",
            getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '', [
                PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES=>false
            ]);
        $pdo->exec("SET time_zone='+05:00'");
        $pdo->exec("SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED");
    }
    return $pdo;
}
function sql($statement,$args=[]) {
    $query=db()->prepare($statement);
    $query->execute($args);
    return $query;
}
