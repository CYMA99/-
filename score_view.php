<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <title>発破技師過去問道場</title>
    </head>
    <body>
        <H2>結果発表</H2>
        <div>
            <p>総合得点</p>
            <p id="all-score">(総合)得点ロード中</p>
            <p>分野別得点</p>
            <p id="part-0">(発破の方法)得点ロード中</p>
            <p id="part-1">(火薬類の取り扱い)得点ロード中</p>
            <p id="part-2">(火薬類の知識)得点ロード中</p>
        </div>
        <div>よくできました。<br /><a href="index.php">トップページに戻る</a></div>

        
        <script>
            //sessionStrageから分野別正解数を受け取る
            const saveResult = JSON.parse(sessionStorage.getItem("saveResult"));
            const testScore = JSON.parse(sessionStorage.getItem("testScore"));

            console.log(saveResult);

            //出題数の合計
            let allQuestionsNumber = 0;
            testScore.questionsNumber.forEach((number)=>{
                allQuestionsNumber += number;
            })
            //正解数の合計
            let allScore = 0;
            testScore.scores.forEach((value)=>{
                allScore += value;
            })

            //全分野の総合得点をid="all-score"内にhtmlとして表示
           document.getElementById("all-score").textContent = `${allScore}/${allQuestionsNumber}`;
           console.log(`${allScore}/${allQuestionsNumber}`);

           //分野別の得点をid="part0-2"内にhtmlとして表示
           const bunyaName = ["発破の方法","火薬類の取り扱い","火薬類の知識"];
           for(let i=0;i<3;i++){
                document.getElementById(`part-${i}`).textContent = `${bunyaName[i]}：${testScore.scores[i]}/${testScore.questionsNumber[i]}`;
           }
        </script>

    </body>
</html>