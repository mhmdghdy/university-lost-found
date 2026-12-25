<?php
include("db.php");

$message = "";

if (isset($_POST["register"])) {
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $phone = $_POST["phone"];
    $type = "user";

    $sql = "INSERT INTO Users (username, password, type, phone)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss",
        $username, $password, $type, $phone);

    if (mysqli_stmt_execute($stmt)) {
        $message = "تم إنشاء الحساب بنجاح";
    } else {
        $message = "اسم المستخدم مستخدم مسبقاً أو حدث خطأ";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إنشاء حساب</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>إنشاء حساب طالب</h2>

<form method="POST">
<input name="username" placeholder="اسم المستخدم" required>
<input type="password" name="password" placeholder="كلمة المرور" required>
<input name="phone" placeholder="رقم الهاتف" required>
<button name="register">إنشاء الحساب</button>
<p><?php echo $message; ?></p>
</form>

</body>
</html>