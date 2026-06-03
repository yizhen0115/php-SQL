<?php
session_start();
if (!isset($_SESSION["使用者編號"])) { header("Location: login.php"); exit; }
require "db.php";
$sql = "SELECT 使用者.帳號名稱, 專案.專案名稱
        FROM 專案成員
        INNER JOIN 使用者 ON 專案成員.使用者編號 = 使用者.使用者編號
        INNER JOIN 專案 ON 專案成員.專案編號 = 專案.專案編號
        ORDER BY 專案.專案名稱";
$result = $conn->query($sql);
?>
<!DOCTYPE html><html lang="zh-Hant"><head><meta charset="utf-8"><title>使用者專案查詢</title>
<style>body{font-family:"微軟正黑體",sans-serif;margin:0;background:#eaf2f6}header{background:#0e2a47;color:#fff;padding:16px 40px}header a{color:#b8d4e0;text-decoration:none;font-size:14px}.wrap{max-width:760px;margin:36px auto;background:#fff;padding:30px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.08)}h2{color:#0e2a47;margin-top:0}.tag{display:inline-block;background:#1c7293;color:#fff;font-size:12px;padding:3px 10px;border-radius:12px;margin-bottom:14px}table{width:100%;border-collapse:collapse}th{background:#0e2a47;color:#fff;padding:10px;text-align:left;font-size:14px}td{padding:10px;border-bottom:1px solid #e0e8ee;font-size:14px;color:#44586b}tr:nth-child(even) td{background:#f5f9fb}</style></head><body>
<header><a href="index.php">← 回主控台</a></header>
<div class="wrap"><h2>使用者專案查詢</h2><span class="tag">多對多　使用者 ↔ 專案（經專案成員）</span>
<table><tr><th>帳號名稱</th><th>參與專案</th></tr>
<?php while($r=$result->fetch_assoc()):?>
<tr><td><?=htmlspecialchars($r["帳號名稱"])?></td><td><?=htmlspecialchars($r["專案名稱"])?></td></tr>
<?php endwhile;?></table></div></body></html>