<!DOCTYPE html>
<html lang = "ja">
    <head>
        <meta charset = "utf-8">
        <title>発破技師過去問道場</title>
    </head>
    <body>
        <?php
        require_once('auth.php');

        //未ログインはアクセス不可
        go_top();
        $tmp_user = get_username();

        //DBと接続
        require_once('db.php');
        try{
            $conn = connectUsersDb();
        }catch(Exception $e){
            die($e->getMessage());
        }

        $sql = "SELECT QuestionID FROM StarQuestions WHERE ID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s",$tmp_user);
        $stmt->execute();
        $result = $stmt->get_result();

        if(!$result){
            die("クエリエラー".$conn->error);
        }

        $question_ids = [];
        while($row = $result->fetch_assoc()){
            $question_ids[] = $row['QuestionID'];
        }

        sort($question_ids, SORT_NUMERIC); // 数値としてソート


        foreach ($question_ids as $id) {
            echo "<div>$id</div>";
        }

        
        $stmt->close();
        $conn->close();
        ?>
    </body>
</html>