<?php
requiere_once('auth.php');


header('Content-Type: application/json; charset=utf-8');

//レスポンス用jsonを生成する関数
function json_response($success,$message){
    echo json_encode(array('success'=>$success,'message'=>$message));
    exit;
}

//このページはPOSTメソッド以外のリクエストは受け付けない
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    json_response(false,"POSTリクエストのみ受け取れます");
}


//未ログインはアクセス不可
if(!check_login()){
    json_response(false,"ログインしてください");
}
$tmp_user = get_username();


//フォームデータの受け取り
$old_pw = $_POST["old-password"] ?? null;
$new_pw = $_POST["new-password"] ?? null;


//DBと接続
require_once('db.php');
try{
    $conn = connectUsersDb();
}catch(Exception $e){
    json_response(false,$e->getMessage());
}


//現在のパスワードをDBから取得
$sql = "SELECT PASSWORD FROM UserInfo WHERE NAME = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s",$tmp_user);
$stmt->execute();

$result = $stmt->get_result();
$stmt->close();

if(!$result){
    json_response(false,"SQL取得エラー; 現在のパスワード");
}


//入力された現在のパスワードを比較
$row = $result->fetch_assoc();
$tmp_pw = $row["PASSWORD"];

if($old_pw !== $tmp_pw){
    json_response(false,"現在のパスワードが間違っています");
}


//新旧パスワードの比較
if($tmp_pw === $new_pw){
    json_response(false,"新旧のパスワードが同じです");
}


//パスワードの長さ確認
if(mb_strlen($new_pw) < 6 || mb_strlen($new_pw) > 12){
    json_response(false,"パスワードは6文字以上12文字以下です。");
}


//DBに登録する
$insert_sql = "UPDATE UserInfo SET PASSWORD = ? WHERE NAME = ?;";
$insert_stmt = $conn->prepare($insert_sql);
$insert_stmt->bind_param("ss",$new_pw,$tmp_user);
$insert_stmt->execute();
$insert_stmt->close();

json_response(true,"パスワードが変更されました");

?>