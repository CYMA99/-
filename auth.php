<?php

//セッション開始
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//ログイン中ならユーザー名を、未ログインはnullを返す
function get_username() {
    if(!isset($_SESSION['user_name']) || $_SESSION['user_name'] === ''){
        return null;
    }else{
        return $_SESSION['user_name'];
    }
}

//ログインチェック
function check_login() {
    return !is_null(get_username());
}

//未ログインユーザーをindex.phpに飛ばす
function go_top() {
    if (!check_login()) {
        header("Location: index.php");
        exit;
    }
}

?>