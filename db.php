<?php

function connectUsersDb(): mysqli
{
    $host = 'localhost';
    $user = 'ss826551_shima';
    $passw = 'person0601';
    $dbname = 'ss826551_users';

    $conn = new mysqli($host,$user,$passw,$dbname);

    if ($conn->connect_error) {
        throw new Exception('データベースへの接続に失敗しました: ' . $conn->connect_error);
    }

    $conn->set_charset('utf8mb4');

    return $conn;
}

function connectQuestionDb(): mysqli
{
    $host = 'localhost';
    $user = 'ss826551_shima';
    $passw = 'person0601';
    $dbname = 'ss826551_questiontable';

    $conn = new mysqli($host,$user,$passw,$dbname);

    if ($conn->connect_error) {
        throw new Exception('データベースへの接続に失敗しました: ' . $conn->connect_error);
    }

    $conn->set_charset('utf8mb4');

    return $conn;
}
?>