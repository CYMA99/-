<?php
requiere_once('auth.php');


header('Content-Type: application/json; charset=utf-8');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

//レスポンス用jsonを生成する関数
function json_response($success,$message){
    echo json_encode(array('success'=>$success,'message'=>$message));
    exit;
}

//このページはPOSTメソッド以外のリクエストはアクセス不可
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    json_response(false,"POSTリクエストのみ受け取れます");
}


//未ログインはアクセス不可
if(!check_login()){
    json_response(false,"ログインしてください");
}
$tmp_user = get_username();


//フォームデータの受け取り
$user_pw = $_POST["delete-password"];
$command = $_POST["command"];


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

if(!$result || $result->num_rows === 0){
    json_response(false,"クエリエラー; 現在のパスワード");
}


//入力された現在のパスワードを比較

$row = $result->fetch_assoc();
$tmp_pw = $row["PASSWORD"];

if($user_pw !== $tmp_pw){
    json_response(false,"パスワードが間違っています");
}


//コマンドによる条件分岐

if($command === "account"){
    delete_account($conn,$tmp_user);
}elseif($command === "studydata"){
    delete_study_data($conn,$tmp_user);
}else{
    json_response(false,"不正なコマンドです");
}


//アカウント削除関数
function delete_account($conn,$tmp_user){
    $res = "";
    $delete_sqls = [
        "DELETE FROM BunyaScore WHERE ID = ?",
        "DELETE FROM NendoScore WHERE ID = ?",
        "DELETE FROM StarQuestions WHERE ID = ?",
        "DELETE FROM UserInfo WHERE NAME = ?",
    ];

    foreach ($delete_sqls as $sql) {
        try{
            $delete_stmt = $conn->prepare($sql);
            $delete_stmt->bind_param("s",$tmp_user);
            $delete_result = $delete_stmt->execute();
            $delete_stmt->close();
            
            if(!$delete_result){
                $res .= $sql.":正常に削除されませんでした\n";
            }else{
                $res .= $sql.":正常に削除されました\n";
            }
        }catch(Exception $e){
            $res .= $sql.":".$e->get_Message();
        }
        
    }

    json_response(true,$res);
}


//学習データ削除関数

function delete_study_data($conn,$tmp_user){
    $res = "";
    $delete_study_sqls = [
        "DELETE FROM BunyaScore WHERE ID = ?",
        "DELETE FROM NendoScore WHERE ID = ?",
        "DELETE FROM StarQuestions WHERE ID = ?"
    ];

    foreach ($delete_study_sqls as $sql) {
        try{
            $studydata_stmt = $conn->prepare($sql);
            $studydata_stmt->bind_param("s",$tmp_user);
            $studydata_result = $studydata_stmt->execute();
            $studydata_stmt->close();

            if(!$studydata_result){
                $res .= $sql.":正常に削除されませんでした\n";
            }else{
                $res .= $sql.":正常に削除されました\n";
            }
        }catch(Exception $e){
            $res .= $sql.":".$e->get_Message();
        }
    }

    json_response(true,$res);
}

json_response(false,"不明なエラーが発生しました");  

?>