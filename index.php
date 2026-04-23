<?php
  require_once('auth.php');
  

  if(isset($_GET["logout"])){
    $_SESSION = [];
    session_destroy();

    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
  }
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>発破技師過去問道場</title>
    <link href="https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c&display=swap" rel="stylesheet">
    <link href="style.css" rel ="stylesheet">
</head>

<body>
    <header>
    <div class="logo">
    <img src="6weze.png" alt="サイトのロゴ">
    </div>
    </header>

    <!-- ポップアップを開くボタン -->
    <button id="openModal">ログイン / 新規登録</button>

    <!-- ===== モーダル全体 ===== -->
    <div class="modal-bg" id="modalBg">
      <div class="modal">

        <!-- ×ボタン -->
        <span class="close-btn" id="closeModal">×</span>

        <!-- ===== ログインフォーム ===== -->
        <div id="loginForm">
        <h2>ログイン</h2>

        <form id="loginFormBody">
          <div>
            <label for="username">ユーザー名:</label>
            <input type="text" id="username" name="username" required>
          </div>
          <div>
            <label for="password">パスワード:</label>
            <input type="password" id="password" name="password" required>
          </div>
          <div id="loginMessage"></div>
          <div>
            <button type="submit">ログイン</button>
          </div>
        </form>

        <p>
          アカウントをお持ちでない方は
          <a href="#" id="toRegister">新規登録</a>
        </p>
      </div>

      <!-- ===== 新規登録フォーム ===== -->
      <div id="registerForm" class="hidden">
        <h2>新規登録</h2>

        <form id="registerFormBody">
          <div>
            <label for="new_username">ユーザー名:</label>
            <input type="text" id="new_username" name="username" required>
          </div>
          <div>
            <label for="new_password">パスワード:</label>
            <input type="password" id="new_password" name="password" required>
          </div>
          <div id="registerMessage"></div>
          <div>
            <button type="submit">登録する</button>
          </div>
        </form>

        <p>
          すでに登録済みの方は
          <a href="#" id="toLogin">ログイン</a>
        </p>
      </div>
    </div>
  </div>

    <img src="1h2mv.png">

    <P>「発破技師過去問道場」は、発破技師免許試験過去問題の中からランダムに</br>
        出題する完全解説付きのWeb問題集です。スキマ時間を活用して過去問題に</br>
        取り組むことができ、学習履歴を管理することも可能です。試験対策にご活</br>
        用ください。</p>


        <form>
        <h3><u>分野1</u></h3>
        <label>
            <input type="checkbox" name="option1" value="A"> オプションA
        </label><br>
        <label>
            <input type="checkbox" name="option2" value="B"> オプションB
        </label><br>
        <label>
            <input type="checkbox" name="option3" value="C"> オプションC
        </label><br>

        <h3><u>分野2</u></h3>
        <label>
            <input type="checkbox" name="option1" value="A"> オプションA
        </label><br>
        <label>
            <input type="checkbox" name="option2" value="B"> オプションB
        </label><br>
        <label>
            <input type="checkbox" name="option3" value="C"> オプションC
        </label><br>

        <button type="submit">開始</button>
    </form>

    <section id="news">
    <h2>お知らせ</h2>
    <ul>
        <li><strong>2025/10/10：</strong> ログイン機能を追加しました。</li>
        <li><strong>2025/09/28：</strong> 分野選択機能を改善しました。</li>
        <li><strong>2025/09/15：</strong> サイトのデザインを更新しました。</li>
    </ul>
    </section>

    <footer>
      <nav>
        <li><a href="#">トップページへ戻る</a></li>
        <li><a href="#">利用規約</a></li>
        <li><a href="#">著者に関する情報</a></li>
        <li><a href="#">プライバシーポリシー</a></li>
      </nav>
      <p><small>© 2025 過去問道場. All Rights Reserved.</small></p>
    </footer>

    <script>
    // === 要素取得 ===
    const openModal = document.getElementById("openModal");
    const modalBg = document.getElementById("modalBg");
    const closeModal = document.getElementById("closeModal");

    const loginForm = document.getElementById("loginForm");
    const loginFormBody = document.getElementById("loginFormBody");
    const registerForm = document.getElementById("registerForm");
    const registerFormBody = document.getElementById("registerFormBody");
    const toRegister = document.getElementById("toRegister");
    const toLogin = document.getElementById("toLogin");



    // === モーダル開く ===
    openModal.addEventListener("click", () => {
      modalBg.style.display = "flex";
    });

    // === モーダル閉じる ===
    closeModal.addEventListener("click", () => {
      modalBg.style.display = "none";
    });

    // === 背景クリックでも閉じる ===
    modalBg.addEventListener("click", (e) => {
      if (e.target === modalBg) {
        modalBg.style.display = "none";
      }
    });

    // === フォーム切り替え ===
    toRegister.addEventListener("click", (e) => {
      e.preventDefault(); //hrefでの画面遷移を防ぐ
      loginForm.classList.add("hidden");
      registerForm.classList.remove("hidden");
    });

    toLogin.addEventListener("click", (e) => {
      e.preventDefault(); 
      registerForm.classList.add("hidden");
      loginForm.classList.remove("hidden");
    });

    // === ページ遷移を防ぎつつログイン ===
    loginFormBody.addEventListener("submit", (e) => {
        e.preventDefault();

        //ログインフォームのデータをfetchでlogin.phpに送信
        const userData = new FormData(loginFormBody);

        fetch("login.php",{
            method:"POST",
            body: userData
        })
        .then((tres) => {
            if(!tres.ok){
                throw new Error(`HTTPエラー : ${tres.status}`);   
            }
            return tres.text();
        })
        .then(response => {
            document.getElementById("loginMessage").innerText = response;
            console.log(response);
        })
        .catch(error => {
            document.getElementById("loginMessage").innerText = "通信エラー、時間をおいて再度実行してください";
            console.error(error);
        })
    });

    // === ページ遷移を防ぎつつ新規登録 ===
    registerFormBody.addEventListener("submit",(e) => {
        e.preventDefault();

        const userData = new FormData(registerFormBody);

        fetch("register.php",{
            method : "POST",
            body : userData
        })
        .then((tres) => {
            if(!tres.ok){
                throw new Error(`HTTPエラー : ${tres.status}`);   
            }
            return tres.text();
        })
        .then(response => {
            document.getElementById("registerMessage").innerText = response;
            console.log(response);
        })
        .catch(error => {
            document.getElementById("registerMessage").innerText = "通信エラー、時間をおいて再度実行してください";
            console.error(error);
        })
    })

  </script>

</body>
</html>