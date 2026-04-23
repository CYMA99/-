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

//ユーザーがログインしていなければデータは保存しない
if(!check_login()){
    json_response(false,"ログインしていないので結果は保存されません");
}


//現在のユーザー
$tmp_user = get_username();


//POSTされたデータを読み込む
$data = json_decode(file_get_contents("php://input"),true);
if(!$data){
    json_response(false,"jsonデータ解析エラー");
}

$data_save = $data['dataSave'];
$tmp_id = $data['tmpId'];

//DBと接続
require_once('db.php');
try{
    $conn = connectUsersDb();
}catch(Exception $e){
    json_response(false,$e->getMessage());
}


if($data_save === true){
    savedata($conn,$tmp_user,$tmp_id);
}else{
    deletedata($conn,$tmp_user,$tmp_id);
}

function savedata($conn,$user,$id){
    $sql = "INSERT INTO StarQuestions (ID,QuestionID) VALUES (?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('si',$user,$id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    json_response(true,"お気に入りに追加しました");
}

function deletedata($conn,$user,$id){
    $sql = "DELETE FROM StarQuestions WHERE ID = ? AND QuestionID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('si',$user,$id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    json_response(true,"お気に入りを削除しました");
}
?>