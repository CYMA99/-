
// モーダル開閉
document.querySelectorAll(".settings-list div").forEach(item => {
    item.addEventListener("click", () => {
        const id = item.getAttribute("data-modal");
        document.getElementById(id).style.display = "flex";
    });
});

document.querySelectorAll(".modal-bg").forEach(item => {
    item.addEventListener("click", (e) =>{ if (e.target === item) { item.style.display = "none"; } });
});

document.querySelectorAll(".close-btn").forEach(item => {
    item.addEventListener("click",() => {
        const id = item.getAttribute("modal-name");
        document.getElementById(id).style.display = "none";
    })
})


// 成績切替（デモ）
document.getElementById("btn-line").onclick = () => {
    document.getElementById("chart-area").innerText = "折れ線グラフを表示";
};
document.getElementById("btn-bar").onclick = () => {
    document.getElementById("chart-area").innerText = "棒グラフを表示";
};



//モーダル内要素取得

let pwForm = document.getElementById("pw-form");
let deleteForm = document.getElementById("delete-form");
let resetForm = document.getElementById("reset-form");
let favContents = document.getElementById("fav-contents");
let logoutBtn = document.getElementById("logout-btn");


//パスワード変更フォーム

pwForm.addEventListener("submit",(e) => {
    e.preventDefault();

    let passData = new FormData(pwForm);

    if(passData.get("new-password") !== passData.get("new-password-confirm")){
        document.getElementById("pw-modal-message").innerText = "確認用パスワードが異なります";
    }else{
    
        fetch("../function/changePW.php",{
            method: "POST",
            body: passData
        })
        .then(res => res.json())
        .then(jres => {
            console.log(jres);
            document.getElementById("pw-modal-message").innerText = jres.message;
        })
        .catch(err => {
            document.getElementById("pw-modal-message").innerText = "fetchエラー";
            console.error(err);
        })
    }
})

deleteForm.addEventListener("submit",(e) => {
    e.preventDefault();

    let confirmPW = new FormData(deleteForm);
    confirmPW.append("command","account");

    fetch("../function/restore.php",{
        method: "POST",
        body: confirmPW
    })
    .then(res => res.json())
    .then(jres => {
        if(jres.success === false){
            document.getElementById("delete-modal-message").innerText = jres.message;
        }else{
            alert(jres.message);
            window.location.href = "http://ss826551.stars.ne.jp/index.php?logout=true";
        }
    })
    .catch(err => {
        document.getElementById("delete-modal-message").innerText = "fetchエラー";
        console.error(err);
    })
})

resetForm.addEventListener("submit",(e) => {
    e.preventDefault();

    let resetPW = new FormData(resetForm);
    resetPW.append("command","studydata");

    fetch("../function/restore.php",{
        method: "POST",
        body: resetPW
    })
    .then(res=>res.json())
    .then(jres=>{
        if(jres.success === false){
            document.getElementById("reset-modal-message").innerText = jres.message;
        }else{
            
        }
    })
    .catch(err => {
        document.getElementById("reset-modal-message").innerText = "fetchエラー";
        console.error(err);
    })
})



logoutBtn.addEventListener("click",()=> {
    window.location.href = "http://ss826551.stars.ne.jp/index.php?logout=true";
})