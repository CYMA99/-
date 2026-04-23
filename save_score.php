
        <?php
        require_once('auth.php');


        header('Content-Type: application/json; charset=utf-8');

        //レスポンス用jsonを生成する関数
        function json_response($success,$message){
            echo json_encode(array('success'=>$success,'message'=>$message));
            exit;
        }

        //このページはPOSTメソッド以外のリクエストはアクセス不可
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            json_response(false,"POSTリクエストのみ受け取れます");
        }

        //ユーザーがログインしていなければデータは保存しない
        if(!check_login()){
            json_response(false,"ログインしていないので結果は保存されません");
        }

        //現在のユーザー
        $tmp_user = get_username();

        //DBと接続
        require_once('db.php');
        try{
            $conn = connectUsersDb();
        }catch(Exception $e){
            json_response(false,$e->getMessage());
        }
        

        //ユーザーのIDがついたデータの中から最大のdataIDを取得
        $sql = "SELECT MAX(dataID) AS maxid FROM BunyaScore WHERE ID = ?";
        $id_stmt = $conn->prepare($sql);
        $id_stmt->bind_param("s",$tmp_user);
        $id_stmt->execute();
        $result = $id_stmt->get_result();

        if(!$result){
            json_response(false,"クエリエラー");
        } //データ取得に失敗したらエラー

        $data_id = 1;
        $num = $result->fetch_assoc();
        if($num && $num['maxid'] !== null){
            $data_id = $num['maxid'] + 1;
        } //データが0個ならID=1,既にデータがあるならそのdataID+1が今回のdataIDになる

        $id_stmt->close(); //dataID取得用のstmtを閉じる

        //JSから問題の出題数と正解数を受け取る
        $data = json_decode(file_get_contents("php://input"),true);
        if(!$data){
            json_response(false,"jsonデータ解析エラー");
        }
        $questions_number = $data['questions_number'] ?? [];
        $scores = $data['scores'] ?? [];

        $bunya_name = ["発破の方法","火薬類の取り扱い","火薬類の知識"]; //分野名

         //DB保存用の処理
        function saveDB($conn,$user_id,$id,$bunya,$num,$score){
            $sql = "INSERT INTO BunyaScore(ID,dataID,日付,分野,出題数,正解数) VALUES(?,?,now(),?,?,?)";
            $score_stmt = $conn->prepare($sql);
            if(!$score_stmt){
                json_response(false,"SQL準備エラー:".$conn->error);
            }
            $score_stmt->bind_param("sisii",$user_id,$id,$bunya,$num,$score);
            $ok = $score_stmt->execute();
            $score_stmt->close();
            return $ok;
        }

        //分野ごとにDBを保存
        for($i=0;$i<3;$i++){
            //出題数0なら保存しない
            if($questions_number[$i] === 0) continue;

            //データにdataIDをつけて保存し、次のためにdataIDを大きくする
            $ok = saveDB($conn,$tmp_user,$data_id,$bunya_name[$i],$questions_number[$i],$scores[$i]);
            if(!$ok){
                $conn -> close();
                json_response(false,"保存エラー");
            }
            $data_id++;
        }
        

        //サーバーとの接続を切る
        $conn->close();

        //保存完了
        json_response(true,"データの保存が完了しました");

        ?>