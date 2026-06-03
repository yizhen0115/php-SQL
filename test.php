<?php
require "db.php";
$result = $conn->query("SELECT 帳號名稱, 角色 FROM 使用者");
echo "<h2>使用者清單（連線測試）</h2>";
echo "<ul>";
while ($row = $result->fetch_assoc()) {
    echo "<li>" . $row["帳號名稱"] . "（角色 " . $row["角色"] . "）</li>";
}
echo "</ul>";
?>