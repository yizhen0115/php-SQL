<?php
session_start();
if (!isset($_SESSION["使用者編號"])) { header("Location: login.php"); exit; }
require "db.php";
$sql = "SELECT 圖資檔案.檔案名稱, 標註資料.標籤名稱, 標註資料.邊界框
        FROM 圖資檔案 INNER JOIN 標註資料
        ON 圖資檔案.檔案編號 = 標註資料.檔案編號
        ORDER BY 圖資檔案.檔案名稱";
$result = $conn->query($sql);
?>
<!DOCTYPE html><html lang="zh-Hant"><head><meta charset="utf-8"><title>圖檔標註查詢</title>
<style>body{font-family:"微軟正黑體",sans-serif;margin:0;background:#eaf2f6}header{background:#0e2a47;color:#fff;padding:16px 40px}header a{color:#b8d4e0;text-decoration:none;font-size:14px}.wrap{max-width:760px;margin:36px auto;background:#fff;padding:30px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.08)}h2{color:#0e2a47;margin-top:0}.tag{display:inline-block;background:#1c7293;color:#fff;font-size:12px;padding:3px 10px;border-radius:12px;margin-bottom:14px}table{width:100%;border-collapse:collapse}th{background:#0e2a47;color:#fff;padding:10px;text-align:left;font-size:14px}td{padding:10px;border-bottom:1px solid #e0e8ee;font-size:14px;color:#44586b}tr:nth-child(even) td{background:#f5f9fb}</style></head><body>
<header><a href="index.php">← 回主控台</a></header>
<div class="wrap"><h2>圖檔標註查詢</h2><span class="tag">一對多　圖檔 → 標註</span>
<table><tr><th>檔案名稱</th><th>標籤名稱</th><th>邊界框</th></tr>
<?php while($r=$result->fetch_assoc()):?>
<tr><td><?=htmlspecialchars($r["檔案名稱"])?></td><td><?=htmlspecialchars($r["標籤名稱"])?></td><td><?=htmlspecialchars($r["邊界框"]??"")?></td></tr>
<?php endwhile;?></table></div></body></html>