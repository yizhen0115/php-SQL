<?php
session_start();
if (!isset($_SESSION["使用者編號"])) { header("Location: login.php"); exit; }
require "db.php";

$msg = "";
// 表單送出，新增使用者
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $帳號 = $_POST["帳號名稱"];
    $密碼 = $_POST["密碼"];
    $角色 = $_POST["角色"];
    $群組 = $_POST["群組編號"];

    $stmt = $conn->prepare("INSERT INTO 使用者 (帳號名稱, 密碼, 角色, 權限遮罩, 群組編號, 啟用狀態) VALUES (?, ?, ?, 0, ?, 1)");
    $stmt->bind_param("ssii", $帳號, $密碼, $角色, $群組);
    if ($stmt->execute()) {
        $msg = "✓ 新增成功：" . htmlspecialchars($帳號);
    } else {
        $msg = "✗ 新增失敗：" . $conn->error;
    }
}

// 取得群組清單（給下拉選單用）
$群組清單 = $conn->query("SELECT 群組編號, 群組名稱 FROM 群組");
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
<meta charset="utf-8">
<title>新增使用者</title>
<style>
  body { font-family:"微軟正黑體",sans-serif; margin:0; background:#eaf2f6; }
  header { background:#0e2a47; color:#fff; padding:16px 40px; }
  header a { color:#b8d4e0; text-decoration:none; font-size:14px; }
  .wrap { max-width:520px; margin:36px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,.08); }
  h2 { color:#0e2a47; margin-top:0; }
  label { display:block; margin:14px 0 4px; color:#44586b; font-size:14px; }
  input, select { width:100%; padding:9px; border:1px solid #ccc; border-radius:6px; box-sizing:border-box; }
  button { margin-top:20px; padding:10px 24px; background:#1c7293; color:#fff; border:none; border-radius:6px; cursor:pointer; font-size:15px; }
  .msg { margin-top:16px; padding:10px; border-radius:6px; background:#e6f4ea; color:#1c7293; font-size:14px; }
</style>
</head>
<body>
  <header><a href="index.php">← 回主控台</a></header>
  <div class="wrap">
    <h2>新增使用者</h2>
    <form method="post">
      <label>帳號名稱</label>
      <input type="text" name="帳號名稱" required>
      <label>密碼</label>
      <input type="text" name="密碼" required>
      <label>角色</label>
      <select name="角色">
        <option value="1">1 - 系統管理員 Admin</option>
        <option value="2">2 - 管理者 Super User</option>
        <option value="3" selected>3 - 操作員 User</option>
      </select>
      <label>所屬群組</label>
      <select name="群組編號">
        <?php while ($g = $群組清單->fetch_assoc()): ?>
          <option value="<?= $g["群組編號"] ?>"><?= htmlspecialchars($g["群組名稱"]) ?></option>
        <?php endwhile; ?>
      </select>
      <button type="submit">新增</button>
    </form>
    <?php if ($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>
  </div>
</body>
</html>