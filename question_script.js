//正解フラグ　未回答０　正解１　不正解２
let correct_flag;
//問題の分野番号
let bunyaNumber;
//分野別の点数
let bunyaScore = [0,0,0];
//出題数
let allQuestionsNumber = questionsNumber.reduce((pre,i) => pre + i,0);


// === 回答の正誤を表示しcorrect_flagを変更する関数 ===

function correctAction(marubatsu){
    if(marubatsu == "true"){
        if(correct_flag != 2){ correct_flag = 1; }
        alert("正解");
    }else{
        if(correct_flag != 1){ correct_flag = 2; }
        alert("不正解");
    }
}


// === 問題の分野を取得する関数 ===

function getBunya(){
    //問題の分野を取得する
    let bunya = document.getElementById("bunya");
    //分野番号を取得する
    if(bunya == '発破の方法'){
        bunyaNumber = 0;}else if(bunya == '火薬類の取り扱い'){
            bunyaNumber = 1;
    }else{
            bunyaNumber = 2; 
    }
    console.log(bunya);
    console.log(`分野番号：${bunyaNumber}`);
}


// === 正答率の計算をする関数 ===

function calcScore(){
    let allScore = bunyaScore.reduce((pre,i) => pre + i,0);

    console.log(`合計点数：${allScore}`);

    document.getElementById("progress").innerText = (listCursor + 1) + "/" + allQuestionsNumber;
    let correctRate = parseFloat((allScore/(listCursor + 1)).toFixed(1))*100;
    document.getElementById("correct-rate-area").innerText = correctRate.toString() + "%";
}


// === ページ更新要素取得 ===
let statement = document.getElementById("statement");
let bunya = document.getElementById("bunya");
let choices = document.getElementById("choices");
let correctC = document.getElementById("correct-c");
let answer = document.getElementById("answer");
let starArea = document.getElementById("star-area");
let starButton = document.getElementById("star-button");
let noStarRegist = document.getElementById("no-star-regist");



// === 次の問題に移る関数 ===

function reloadPage(){
    //スコアの更新
    if(correct_flag == 1){
        bunyaScore[bunyaNumber] += 1;
        console.log(bunyaScore[bunyaNumber]);
    } 

    //結果ページに飛ぶ
    if(listCursor > 4){
        console.log(bunyaScore[0]);
        console.log(bunyaScore[1]);
        console.log(bunyaScore[2]);
        
        alert("問題は以上です。お疲れ様でした。");
        
        let jsonResponse;

        fetch('save_score.php',{
            method: "POST",
            headers:{
                "Content-Type":"application/json"
            },
            body: JSON.stringify({
                questions_number : questionsNumber,
                scores : bunyaScore
            })
        })
        .then(res => res.json())
        .then(jres => {
            jsonResponse = jres;
            sessionStorage.setItem('saveResult',JSON.stringify(jsonResponse));
            sessionStorage.setItem('testScore',JSON.stringify({
            questionsNumber: questionsNumber,
            scores: bunyaScore
            }));
            window.location.href ="score_view.php";
        })
        .catch(error => {
            jsonResponse = {success:false, message:error};
            sessionStorage.setItem('saveResult',JSON.stringify(jsonResponse));
            sessionStorage.setItem('testScore',JSON.stringify({
            questionsNumber: questionsNumber,
            scores: bunyaScore
            }));

            window.location.href = "score_view.php";
        })
        return;
    } 

    //正解不正解のフラグを初期化
    correct_flag = 0; 
    //選択肢のリスト削除
    choices.innerHTML = "";

    //問題を更新
    fetch("test.php",{ 
        method : "POST",
        credentials: "include", 
        headers : {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body : `list_cursor=${encodeURIComponent(listCursor)}`
    })
        .then (res => res.json())
        .then (jdata => {
            if(jdata.data === null){
                console.log(jdata.message);
                return;
            }
            statement.innerText = jdata.data.statement;
            bunya.innerText = `分野：${jdata.data.bunya}`;

            const labels = ['A', 'B', 'C', 'D', 'E'];
            for(var k=0;k < 5;k++){
                let is_correct = (jdata.data.correctC === labels[k]);
                
                let li = document.createElement('li'); 
                li.innerHTML = 
                `<input type='button' value='${labels[k]}' data-correct='${is_correct}' id='question${k}' class='question'>
                <label for="question${k}">${jdata.data.choices[k]}</label>`;
                choices.appendChild(li);
                
            }

            let questionButtons = document.getElementsByClassName("question");
            // 選択肢ボタン
            for (let k=0; k < questionButtons.length; k++) {
                questionButtons[k].addEventListener('click', function(){
                    let dataCorrect = this.getAttribute("data-correct");
                    correctAction(dataCorrect);
                });
            }

            correctC.innerText = jdata.data.correctC;
            answer.innerText = jdata.data.answer;

            if(jdata.data.okini_state === 1){
                starArea.classList.add("hidden");
                noStarRegist.classList.remove("hidden");
            }else if(jdata.data.okini_state === 2){
                starArea.classList.remove("hidden");
                noStarRegist.classList.add("hidden");
                starButton.classList.add("okini");
            }else{
                starArea.classList.remove("hidden");
                noStarRegist.classList.add("hidden");
                starButton.classList.remove("okini");
            }

            getBunya()
            calcScore()
        })
        .catch(error => console.error(error));
}


// === 一問目のページ更新 ===
reloadPage();


// === ボタンの要素取得2 ===

let nextButton = document.getElementById("next");
let quitButton = document.getElementById("quit-button");
    

// === 取得したボタンにイベントリスナー追加 ===

//　次へボタン
nextButton.addEventListener('click', function(){
    listCursor++; 
    alert(`次は${listCursor + 1}問目です。`);
    reloadPage();
});

//　お気に入り登録ボタン
starButton.addEventListener('click',function(){
    let dataSave;
    let tmpId = idList[listCursor];
    
    if(starButton.classList.contains('okini')){
        starButton.classList.remove('okini');
        dataSave = false;
    }else{
        starButton.classList.add('okini');
        dataSave = true;
    }
    
    fetch('okini_register.php',{
        method : 'POST',
        headers : {
                "Content-Type":"application/json"
        },
        body : 
            JSON.stringify({
                dataSave : dataSave,
                tmpId : tmpId
            })
    })
    .then(res => res.json())
    .then(jres => {
        console.log(jres);
    })
    .catch(error => console.error(error))
})

// 中断ボタン
quitButton.addEventListener('click',function(){
    let ok = confirm("クイズを中断すると結果は保存されません。よろしいですか？");
    if(ok){
        window.location.href = "index.php";
        return;
    }
})