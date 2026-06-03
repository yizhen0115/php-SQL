<?php
session_start();
if (!isset($_SESSION["使用者編號"])) { header("Location: login.php"); exit; }

define("P_QUERY", 1);
define("P_ANNO", 2);
define("P_IMG", 4);
define("P_PROJ", 8);
define("P_USER", 16);

$遮罩 = (int)$_SESSION["權限遮罩"];
function can($bit) { global $遮罩; return ($遮罩 & $bit) === $bit; }

$角色名稱 = ["1"=>"系統管理員 Admin","2"=>"管理者 Super User","3"=>"操作員 User"];
$role = $角色名稱[$_SESSION["角色"]] ?? "使用者";
?>
<!DOCTYPE html><html lang="zh-Hant"><head><meta charset="utf-8"><title>主控台 - 圖庫管理系統</title>
<style>
body{font-family:"微軟正黑體",sans-serif;margin:0;background:#eaf2f6}
header{background:#0e2a47;color:#fff;padding:18px 40px;display:flex;justify-content:space-between;align-items:center}
header h1{font-size:20px;margin:0}.user{font-size:14px;color:#b8d4e0}
header a{color:#fff;text-decoration:none;background:#1c7293;padding:6px 14px;border-radius:6px;font-size:13px;margin-left:12px}
.wrap{max-width:900px;margin:40px auto;padding:0 20px}
.greeting{color:#0e2a47;font-size:16px;margin-bottom:6px}
.perm{color:#1c7293;font-size:13px;margin-bottom:24px}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.card{background:#fff;border:1px solid #d6e4ec;border-radius:10px;padding:22px;text-decoration:none;box-shadow:0 2px 8px rgba(0,0,0,.06)}
.card:hover{border-color:#1c7293}.card h3{color:#1c7293;margin:0 0 8px;font-size:17px}.card p{color:#44586b;margin:0;font-size:13px}
.section{color:#0e2a47;font-weight:bold;margin:28px 0 12px;font-size:15px;border-left:4px solid #1c7293;padding-left:10px}
.locked{color:#9aa;font-size:13px;padding:8px 0}
</style></head><body>
<header><h1>圖庫管理系統</h1>
<div><span class="user">歡迎，<?=htmlspecialchars($_SESSION["帳號名稱"])?>（<?=$role?>）</span><a href="logout.php">登出</a></div>
</header>
<div class="wrap">
<div class="greeting">請選擇要使用的功能：</div>
<div class="perm">您的權限遮罩：<?=$遮罩?>（<?=str_pad(decbin($遮罩),8,"0",STR_PAD_LEFT)?>）</div>

<div class="section">資料輸入</div>
<div class="grid">
<?php if(can(P_USER)):?><a class="card" href="add_user.php"><h3>新增使用者</h3><p>建立帳號、設定角色與群組</p></a><?php endif;?>
<?php if(can(P_PROJ)):?><a class="card" href="add_project.php"><h3>新增專案</h3><p>建立專案並指定群組、負責人</p></a><?php endif;?>
<?php if(can(P_IMG)):?><a class="card" href="add_image.php"><h3>上傳圖資檔案</h3><p>登錄圖檔名稱與儲存路徑</p></a><?php endif;?>
<?php if(can(P_ANNO)):?><a class="card" href="add_annotation.php"><h3>新增標註</h3><p>為圖檔加上標籤與邊界框</p></a><?php endif;?>
</div>

<div class="section">資料查詢</div>
<?php if(can(P_QUERY)):?>
<div class="grid">
<a class="card" href="query_group_users.php"><h3>群組使用者查詢</h3><p>一對多：各群組的使用者清單</p></a>
<a class="card" href="query_user_projects.php"><h3>使用者專案查詢</h3><p>多對多：使用者參與的專案</p></a>
<a class="card" href="query_user_detail.php"><h3>使用者詳細資料</h3><p>一對一：帳號對應個人資訊</p></a>
<a class="card" href="query_image_annotations.php"><h3>圖檔標註查詢</h3><p>一對多：各圖檔的標註清單</p></a>
</div>
<?php else:?><div class="locked">（您沒有查詢權限）</div><?php endif;?>
</div></body></html>