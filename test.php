<?php
require_once('auth.php');


header('Content-Type: application/json; charset=utf-8');

//レスポンス用jsonを生成する関数
function json_response($message,$data){
    echo json_encode([
        'message'=> $message,
        'data' => $data
    ]);
    exit;
}

//ログインしているユーザー名
$tmp_user = get_username();


//DBと接続
try{
    $conn = connectQuestionDb();
}catch(Exception $e){
    json_response($e->getMessage(),null);
}


//id_listの共有
$id_list = $_SESSION['id_list'] ?? [];
//listのカーソルはquestion_scriptから受け取る
$list_cursor = $_POST['list_cursor'] ?? 0;
//今読み込む問題のID
$tmp_id = $id_list[$list_cursor];

//DBから問題を受け取る
$question_sql = "SELECT 問題文,分野,選択1,選択2,選択3,選択4,選択5,回答 FROM TestQuestion WHERE id = {$tmp_id}";
$result = $conn->query($question_sql);

if(!$result){
    json_response("クエリエラー",null);
}

$row = $result->fetch_assoc();

$result->free();
$conn->close();

//選択肢をシャッフル
$choices = [];
$i = 1;
while ($i <= 5) {
    $choices[] = $row["選択{$i}"];
    $i++;
}
shuffle($choices);

//正解の選択肢の番号を特定
$correctC = null;
$j = 0;
$labels = ['A', 'B', 'C', 'D', 'E'];
foreach ($choices as $choice) {
    if($choice === $row["回答"]){
        $correctC = $labels[$j];
    }
    $j++;
}


//ログインしていなければokini_state=1
if (is_null($tmp_user)) {
    $res_array = [
        "statement" => $row['問題文'],
        "bunya" => $row['分野'],
        "answer" => $row['回答'],
        "choices" => $choices,
        "correctC" => $correctC,
        "okini_state" => 1
    ];
    json_response("",$res_array);
}

//DBと接続
try{
    $conn = connectUsersDb();
}catch(Exception $e){
    json_response($e->getMessage(),null);
}


$okini_sql = "SELECT QuestionID FROM StarQuestions WHERE ID = ?";
$stmt = $conn->prepare($okini_sql);
$stmt->bind_param('s',$tmp_user);
$stmt->execute();
$result = $stmt->get_result();

if(!$result){
    json_response("クエリエラー",null);
}

$okini_list = [];
while($row2 = $result->fetch_assoc()){
    $okini_list[] = $row2['QuestionID'];
}

//番兵法 
//現在の問題がお気に入りに登録されているか判定
$okini_list[] = $tmp_id;
$k = 0;
while($okini_list[$k] != $tmp_id){
    $k++;
}

//お気に入りに入っていなければokini_state=3
if($k === (count($okini_list)-1)){
    $res_array = [
        "statement" => $row['問題文'],
        "bunya" => $row['分野'],
        "answer" => $row['回答'],
        "choices" => $choices,
        "correctC" => $correctC,
        "okini_state" => 3
    ];
    json_response("",$res_array);
}else{
    //お気に入り登録済みならokini_state=2
    $res_array = [
        "statement" => $row['問題文'],
        "bunya" => $row['分野'],
        "answer" => $row['回答'],
        "choices" => $choices,
        "correctC" => $correctC,
        "okini_state" => 2
    ];
    json_response("",$res_array);
}

$result->free();
$stmt->close();
$conn->close();

?>