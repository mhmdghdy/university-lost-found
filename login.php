php
<?php
session_start();
include("db.php");

$message = "";

if (isset($_POST["login"])) {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["type"] = $user["type"];

            if ($user["type"] === "admin") {
                header("Location: admin/index.php");
            } else {
                header("Location: user/index.php");
            }
            exit;
        } else {
            $message = "اسم المستخدم أو كلمة المرور غير صحيحة";
        }
    } else {
        $message = "تعذر تجهيز استعلام الدخول";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>تسجيل الدخول</h2>

<form method="POST">
    <input type="text" name="username" placeholder="اسم المستخدم" required>
    <input type="password" name="password" placeholder="كلمة المرور" required>
    <button type="submit" name="login">دخول</button>
</form>

<p><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>

</body>
</html>