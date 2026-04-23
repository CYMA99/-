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
$user_name = $_POST['username'] ?? null;
$user_pass = $_POST['password'] ?? null;

//DBと接続
require_once('db.php');
try{
    $conn = connectUsersDb();
}catch(Exception $e){
    json_response(false,$e->getMessage());
}


//登録を通すかどうかのフラッグ
$go_flag = true;


//ユーザー名取得用SQLの準備
$sql = "SELECT NAME FROM UserInfo WHERE NAME = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s",$user_name);
$stmt->execute();
$result = $stmt->get_result();

//結果が正常に取得されなかった場合
if(!$result){
    die("クエリエラー".$conn->error);
}

//名前、パスワの長さ確認
if(mb_strlen($user_name) > 12){
    echo "ユーザー名は12文字までです。";
}else if(mb_strlen($user_pass) < 6 || mb_strlen($user_pass) > 12){
    echo "パスワードは6文字以上12文字以下です。";
}else if($result->num_rows !== 0){
    echo "この名前は既に使用されています。";
}else{
    register($conn,$user_name,$user_pass);
}

//DBに登録する関数
function register($conn,$user_name,$user_pass){
    $insert_sql = "INSERT INTO UserInfo (NAME, PASSWORD) VALUES (?,?)";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("ss",$user_name,$user_pass);
    $stmt->execute();
    $_SESSION['user_name'] = $user_name;
    $stmt->close();
    echo "会員登録が完了しました。";
}

$stmt->close();
$conn->close();
?>
