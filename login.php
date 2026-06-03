<?php
session_start();
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $account = $_POST["account"] ?? "";
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT 使用者編號, 帳號名稱, 角色, 權限遮罩 FROM 使用者 WHERE 帳號名稱=? AND 密碼=?");
    $stmt->bind_param("ss", $account, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $_SESSION["使用者編號"] = $row["使用者編號"];
        $_SESSION["帳號名稱"] = $row["帳號名稱"];
        $_SESSION["角色"] = $row["角色"];
        $_SESSION["權限遮罩"] = $row["權限遮罩"];
        header("Location: index.php");
        exit;
    } else {
        $error = "帳號或密碼錯誤";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
<meta charset="utf-8">
<title>登入 - 圖庫管理系統</title>
<style>
  body { font-family: "微軟正黑體", sans-serif; background:#0e2a47; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
  .box { background:#fff; padding:40px; border-radius:10px; width:320px; box-shadow:0 4px 20px rgba(0,0,0,.3); }
  h1 { color:#0e2a47; font-size:22px; text-align:center; margin-bottom:6px; }
  p.sub { color:#1c7293; text-align:center; margin-top:0; font-size:13px; }
  label { display:block; margin:14px 0 4px; color:#44586b; font-size:14px; }
  input { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; box-sizing:border-box; }
  button { width:100%; margin-top:20px; padding:11px; background:#1c7293; color:#fff; border:none; border-radius:6px; font-size:15px; cursor:pointer; }
  button:hover { background:#155b76; }
  .err { color:#c0392b; text-align:center; margin-top:12px; font-size:14px; }
</style>
</head>
<body>
  <div class="box">
    <h1>圖庫管理系統</h1>
    <p class="sub">Image Library Management System</p>
    <form method="post">
      <label>帳號名稱</label>
      <input type="text" name="account" required>
      <label>密碼</label>
      <input type="password" name="password" required>
      <button type="submit">登入</button>
    </form>
    <?php if ($error): ?>
      <div class="err"><?= $error ?></div>
    <?php endif; ?>
  </div>
</body>
</html>