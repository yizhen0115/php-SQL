<?php
session_start();
if (!isset($_SESSION["使用者編號"])) { header("Location: login.php"); exit; }
require "db.php";

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $專案 = $_POST["專案編號"]; $上傳者 = $_SESSION["使用者編號"];
    $檔名 = $_POST["檔案名稱"]; $路徑 = $_POST["儲存路徑"];
    $stmt = $conn->prepare("INSERT INTO 圖資檔案 (專案編號, 上傳者, 檔案名稱, 儲存路徑) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $專案, $上傳者, $檔名, $路徑);
    $msg = $stmt->execute() ? "✓ 新增成功：".htmlspecialchars($檔名) : "✗ 失敗：".$conn->error;
}
$專案清單 = $conn->query("SELECT 專案編號, 專案名稱 FROM 專案");
?>
<!DOCTYPE html><html lang="zh-Hant"><head><meta charset="utf-8"><title>上傳圖資檔案</title>
<style>body{font-family:"微軟正黑體",sans-serif;margin:0;background:#eaf2f6}header{background:#0e2a47;color:#fff;padding:16px 40px}header a{color:#b8d4e0;text-decoration:none;font-size:14px}.wrap{max-width:520px;margin:36px auto;background:#fff;padding:30px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.08)}h2{color:#0e2a47;margin-top:0}label{display:block;margin:14px 0 4px;color:#44586b;font-size:14px}input,select{width:100%;padding:9px;border:1px solid #ccc;border-radius:6px;box-sizing:border-box}button{margin-top:20px;padding:10px 24px;background:#1c7293;color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:15px}.msg{margin-top:16px;padding:10px;border-radius:6px;background:#e6f4ea;color:#1c7293;font-size:14px}</style></head><body>
<header><a href="index.php">← 回主控台</a></header>
<div class="wrap"><h2>上傳圖資檔案</h2><form method="post">
<label>所屬專案</label><select name="專案編號"><?php while($p=$專案清單->fetch_assoc()):?><option value="<?=$p["專案編號"]?>"><?=htmlspecialchars($p["專案名稱"])?></option><?php endwhile;?></select>
<label>檔案名稱</label><input type="text" name="檔案名稱" placeholder="例如 img_010.jpg" required>
<label>儲存路徑</label><input type="text" name="儲存路徑" placeholder="例如 /uploads/img_010.jpg" required>
<button type="submit">新增</button></form>
<?php if($msg):?><div class="msg"><?=$msg?></div><?php endif;?></div></body></html>