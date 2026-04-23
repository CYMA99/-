<?php
    require_once('auth.php');


    //未ログインはアクセス不可
    go_top();
    $tmp_user = get_username();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>発破技師過去問道場</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .section {
            margin-bottom: 40px;
        }
        .title {
            font-size: 1.4em;
            margin-bottom: 10px;
            font-weight: bold;
        }

        /* 成績エリア */
        .score-container {
            border: 1px solid #ccc;
            padding: 15px;
            width: 700px;
            position: relative;
        }
        .score-buttons {
            margin-bottom: 10px;
        }
        .score-buttons button {
            margin-right: 8px;
        }
        .score-table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border: 1px solid #ccc;
        }
        .snap-area {
            width: 100%;
            height: 380px;
            overflow: hidden;
            position: relative;
            scroll-snap-type: both mandatory;
        }
        .snap-content {
            width: 100%;
            height: 100%;
            scroll-snap-align: start;
        }

        .chart-area {
            width: 100%;
            height: 350px;
            border: 1px solid #ddd;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fafafa;
        }

        /* 設定エリア */
        .settings-list div {
            padding: 10px 0;
            border-bottom: 1px solid #ccc;
            cursor: pointer;
        }

        /* モーダル */
        .modal-bg {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            width: 420px;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            max-height: 85vh;
            overflow-y: auto;
            position: relative;
        }
        .close-btn {
            position: absolute;
            top: 8px;
            right: 10px;
        }
    </style>
</head>
<body>
    
    <!-- ユーザ名領域 -->
    <div class="section">
        <div class="title">ユーザ名</div>
        <div id="username-area"><?php echo $tmp_user; ?></div>
    </div>

    <!-- 成績表示領域 -->
    <div class="section">
        <div class="title">成績</div>
        <div class="score-container">
            <div class="score-buttons">
                <button id="btn-line">折れ線グラフ</button>
                <button id="btn-bar">棒グラフ</button>
            </div>

            <div class="snap-area">
                <div class="snap-content" id="score-content">
                    <table class="score-table">
                        <tr>
                            <td>
                                <div class="chart-area" id="chart-area">
                                    <!-- グラフ表示領域（中身はJSで差し替え） -->
                                    グラフがここに表示されます
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- 設定領域 -->
    <div class="section">
        <div class="title">設定</div>
        <div class="settings-list">
            <div data-modal="pw-modal">パスワード変更</div>
            <div data-modal="delete-modal">アカウント削除</div>
            <div data-modal="reset-modal">学習記録のリセット</div>
            <div data-modal="fav-modal">お気に入り一覧</div>
            <div data-modal="logout-modal">ログアウト</div>
        </div>
    </div>

    <!-- モーダル -->
    <div class="modal-bg" id="pw-modal">
        <div class="modal-content">
            <div class="close-btn" modal-name="pw-modal">×</div>
            <h3>パスワード変更</h3>
            <form id="pw-form" >
                <label>現在のパスワード</label><br>
                <input type="password" name="old-password" style="width:100%; margin-bottom:10px;" required/><br>

                <label>新しいパスワード</label><br>
                <input type="password" name="new-password" style="width:100%; margin-bottom:10px;" required/><br>

                <label>新しいパスワード（確認）</label><br>
                <input type="password" name="new-password-confirm" style="width:100%; margin-bottom:15px;" required/><br>

                <div id="pw-modal-message"></div>
                <button type="submit">変更する</button>
            </form>
        </div>
    </div>

    <div class="modal-bg" id="delete-modal">
        <div class="modal-content">
            <div class="close-btn" modal-name="delete-modal">×</div>
            <h3>アカウント削除</h3>
            <form id="delete-form">
                <p>確認のためパスワードを入力してください。</p>
                <input type="password" name="delete-password" style="width:100%; margin-bottom:15px;" />

                <p style="color:#b00; font-weight:bold; margin-top:10px;">
                    本当にアカウントを削除しますか？<br>
                    削除されたアカウント情報、学習記録は復元されません。
                </p>

                <div id="delete-modal-message"></div>
                <button type="submit" style="width:100%; margin-top:15px; background:#c00; color:#fff; padding:10px; border:none; border-radius:5px;">
                    アカウントを削除する
                </button>
            </form>
        </div>
    </div>

    <div class="modal-bg" id="reset-modal">
        <div class="modal-content">
            <div class="close-btn" modal-name="reset-modal">×</div>
            <h3>学習記録のリセット</h3>

            <form id="reset-form">
                <p>現在のパスワードを入力してください。</p>
                <input type="password" name="delete-password" style="width:100%; margin-bottom:15px;" />

                <p style="color:#b00; font-weight:bold; margin-top:10px;">
                    一度削除された学習記録は復元できません。<br>
                    本当に削除しますか？
                </p>
                <div id="reset-modal-message"></div>
                <button type="submit" style="width:100%; margin-top:15px; background:#c00; color:#fff; padding:10px; border:none; border-radius:5px;">
                    学習記録を削除する
                </button>
            </form>
        </div>
    </div>

    <div class="modal-bg" id="fav-modal">
        <div class="modal-content">
            <div class="close-btn" modal-name="fav-modal">×</div>
            <h3>お気に入り一覧</h3>

            <div id="fav-contents" style="border:1px solid #ccc; height:300px; overflow-y:scroll; scroll-snap-type:y mandatory; padding:10px; margin-top:10px;">
                
            </div>
        </div>
    </div>

    <div class="modal-bg" id="logout-modal">
        <div class="modal-content">
            <div class="close-btn" modal-name="logout-modal">×</div>
            <h3>ログアウト</h3>
            <p>ログアウトしますか？</p>
            <button type="button" id="logout-btn" style="width:100%; margin-top:15px; background:#444; color:#fff; padding:10px; border:none; border-radius:5px;">ログアウト</button>
        </div>
    </div>

<footer>
      <nav>
        <li><a href="index.php">トップページへ戻る</a></li>
        <li><a href="#">利用規約</a></li>
        <li><a href="#">著者に関する情報</a></li>
        <li><a href="#">プライバシーポリシー</a></li>
      </nav>
      <p><small>© 2025 過去問道場. All Rights Reserved.</small></p>
</footer>

<script src="js/user_page.js"></script>
    
</body>
</html>
