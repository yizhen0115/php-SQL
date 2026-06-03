<?php
session_start();
if (!isset($_SESSION["使用者編號"])) { header("Location: login.php"); exit; }
require "db.php";

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $檔案 = $_POST["檔案編號"]; $標註者 = $_SESSION["使用者編號"];
    $標籤 = $_POST["標籤名稱"]; $框 = $_POST["邊界框"];
    $stmt = $conn->prepare("INSERT INTO 標註資料 (檔案編號, 標註者, 標籤名稱, 邊界框) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $檔案, $標註者, $標籤, $框);
    $msg = $stmt->execute() ? "✓ 新增成功：".htmlspecialchars($標籤) : "✗ 失敗：".$conn->error;
}
$圖檔清單 = $conn->query("SELECT 檔案編號, 檔案名稱 FROM 圖資檔案");
?>
<!DOCTYPE html><html lang="zh-Hant"><head><meta charset="utf-8"><title>新增標註</title>
<style>body{font-family:"微軟正黑體",sans-serif;margin:0;background:#eaf2f6}header{background:#0e2a47;color:#fff;padding:16px 40px}header a{color:#b8d4e0;text-decoration:none;font-size:14px}.wrap{max-width:520px;margin:36px auto;background:#fff;padding:30px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.08)}h2{color:#0e2a47;margin-top:0}label{display:block;margin:14px 0 4px;color:#44586b;font-size:14px}input,select{width:100%;padding:9px;border:1px solid #ccc;border-radius:6px;box-sizing:border-box}button{margin-top:20px;padding:10px 24px;background:#1c7293;color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:15px}.msg{margin-top:16px;padding:10px;border-radius:6px;background:#e6f4ea;color:#1c7293;font-size:14px}</style></head><body>
<header><a href="index.php">← 回主控台</a></header>
<div class="wrap"><h2>新增標註</h2><form method="post">
<label>選擇圖檔</label><select name="檔案編號"><?php while($f=$圖檔清單->fetch_assoc()):?><option value="<?=$f["檔案編號"]?>"><?=htmlspecialchars($f["檔案名稱"])?></option><?php endwhile;?></select>
<label>標籤名稱</label><input type="text" name="標籤名稱" placeholder="例如 建築物" required>
<label>邊界框</label><input type="text" name="邊界框" placeholder="例如 10,20,100,200">
<button type="submit">新增</button></form>
<?php if($msg):?><div class="msg"><?=$msg?></div><?php endif;?></div></body></html>