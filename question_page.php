<?php require_once('auth.php'); ?>
<!DOCTYPE html>
<html lang = "ja">
    <head>
        <meta charset = "utf-8">
        <title>発破技師過去問道場</title>
        <style>
            .okini{
                color : yellow;
            }     
            .hidden {
                display: none;
            }
        </style>
    </head>
    <body>
        <section>
        <H2>IDリスト</H2>
        <?php
        //DBと接続
        require_once('db.php');
        try{
            $conn = connectQuestionDb();
        }catch(Exception $e){
            die($e->getMessage());
        }


        $sql = "SELECT ID FROM TestQuestion";

        $id_list = [];
        
        $result = $conn->query($sql);

        if(!$result){
            die("クエリエラー".$conn->error);
        }

        while ($row = $result->fetch_assoc()) {
            $id_list[] = $row['ID'];
        }

        shuffle($id_list);

        foreach ($id_list as $id) {
            echo $id." ";
        }

        //分野別の出題数を格納する
        $questions_number = [2,2,1];

        //idリストをセッションで共有
        $_SESSION['id_list'] = $id_list;

        $result -> free();
        $conn -> close();
        ?>
        </section>

        <div>
        <H2>進行</H2>
        <div id="progress"></div>
        <H2>正答率</H2>
        <div id="correct-rate-area"></div>
        </div>


        <section>

        <H2>問題</H2>
        <div style='border:1px solid #3300ff; padding:15px; margin:30px 60px; border-radius:8px; box-shadow:5px 5px 5px #999999;'>
        <p id='statement'>ここに問題文が入る</p>
        </div>

        <H2>以下の選択肢から１つ選択</H2>
        <ul id='choices'>ここに選択肢が入る</ul>
        <div id="bunya">ここに分野が入る</div>

        <H2>回答</H2>
        <div style="border:1px solid #3300ff; padding:15px; margin:30px 60px; border-radius:8px; box-shadow:5px 5px 5px #999999;">
            <p id="correct-c">ここに答えの番号が入る</p>
            <p id="answer">ここに回答が入る</p>
        </div>

        </section>

        <div>
        <div id="star-area">
        <label for="star-button">お気に入り登録</label>
        <input type="button" value="☆" id="star-button">
        </div>
        <p id="no-star-regist">ログインすると問題をお気に入りに登録できます</p>
        </div>
        <div>
        <input type="button" value="中断する" id="quit-button">
        </div>
        <div>
        <input type="button" value="次へ" id="next">
        </div>

        <script>
        const questionsNumber = <?php echo json_encode($questions_number);?>;
        const idList = <?php echo json_encode($id_list);?>;
        //jsファイルが読み込まれた時点ではlistCursor=0
        let listCursor = 0;
        </script>
        <script src="question_script.js"></script>
    </body>
</html>