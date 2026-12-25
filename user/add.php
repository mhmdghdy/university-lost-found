<?php
session_start();
include("../db.php");

if (!isset($_SESSION["user_id"]) || $_SESSION["type"] != "user") {
    header("Location: ../login.php");
    exit;
}

$message = "";

if (isset($_POST["add"])) {
    $title = $_POST["title"];
    $description = $_POST["description"];
    $location = $_POST["location"];
    $status = $_POST["status"];
    $user_id = $_SESSION["user_id"];

    $sql = "INSERT INTO Items (title, description, location, status, user_id)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $title, $description, $location, $status, $user_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $message = "حدث خطأ أثناء نشر الإعلان";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>أثَر | إضافة إعلان</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="add-page">

<nav class="student-nav">
    <a href="index.php" class="brand">أثَر<span>.</span></a>
    <a href="index.php" class="back-btn">العودة للإعلانات ←</a>
</nav>

<main class="add-container">

    <section class="add-intro">
        <span>خطوة صغيرة تصنع فرقاً</span>
        <h1>دع الغرض يجد طريقه. ✨</h1>
        <p>أخبرنا عن الغرض الذي فقدته أو وجدته، وساعدنا في إعادته إلى صاحبه.</p>
        <div class="add-decoration">📦</div>
    </section>

    <section class="add-form-section">
        <div class="form-heading">
            <span>نشر إعلان جديد</span>
            <h2>تفاصيل الغرض</h2>
            <p>املأ المعلومات التالية بدقة.</p>
        </div>

        <form method="POST" class="announcement-form">

            <label>عنوان الغرض</label>
            <input name="title" placeholder="مثلاً: حقيبة جامعية سوداء" required>

            <label>وصف الغرض</label>
            <textarea name="description" placeholder="اكتب تفاصيل تساعد في التعرف على الغرض..." required></textarea>

            <label>المكان</label>
            <input name="location" placeholder="مثلاً: مبنى الهندسة - الطابق الثاني" required>

            <label>نوع الإعلان</label>
            <select name="status" required>
                <option value="lost">🔎 غرض مفقود</option>
                <option value="found">🎁 غرض موجود</option>
            </select>

            <button type="submit" name="add" class="publish-btn">
                نشر الإعلان ↗
            </button>

            <p class="form-message"><?php echo $message; ?></p>

        </form>
    </section>

</main>

</body>
</html>