<?php
requiere_once('auth.php');


//レスポンス用jsonを生成する関数
function json_response($success,$message){
    echo json_encode(array('success'=>$success,'message'=>$message));
    exit;
}

//このページはPOSTメソッド以外のリクエストは受け付けない
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    json_response(false,"POSTリクエストのみ受け取れます");
}


//フォームでポストされた名前とパスワを取得
$user_name = $_POST['username'] ?? '';
$user_pass = $_POST['password'] ?? '';


//DBと接続
require_once('db.php');
try{
    $conn = connectUsersDb();
}catch(Exception $e){
    json_response(false,$e->getMessage());
}

//ユーザー名、パスワ取得用SQLの準備
$sql = "SELECT NAME,PASSWORD FROM UserInfo WHERE NAME = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s",$user_name);
$stmt->execute();
$result = $stmt->get_result();

//結果が正常に取得されなかった場合
if(!$result){
    die("クエリエラー".$conn->error);
}

if($result->num_rows === 0){
    die("登録されていないユーザーです。");
    
}

//受け取ったユーザー名があったら変数に格納
$row = $result->fetch_assoc();

//パスワードが合っていればログイン成功
if($user_pass === $row['PASSWORD']){
    echo "ログイン成功";
    $_SESSION['user_name'] = $user_name;
}else {
    echo "パスワードが正しくありません";
}

$stmt->close();
$conn->close();
?>