<?php
session_start();
include("../db.php");

if (!isset($_SESSION["user_id"]) || $_SESSION["type"] != "user") {
    header("Location: ../login.php");
    exit;
}

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM Items WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($result);

if (!$item) {
    header("Location: index.php");
    exit;
}

$message = "";

if (isset($_POST["edit"])) {
    $title = $_POST["title"];
    $description = $_POST["description"];
    $location = $_POST["location"];
    $status = $_POST["status"];

    $sql = "UPDATE Items SET title=?, description=?,
            location=?, status=? WHERE id=? AND user_id=?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssii",
        $title, $description, $location, $status, $id, $user_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $message = "حدث خطأ أثناء التعديل";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>أثَر | تعديل الإعلان</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="add-page">

<nav class="student-nav">
    <a href="index.php" class="brand">أثَر<span>.</span></a>
    <a href="index.php" class="back-btn">العودة للإعلانات ←</a>
</nav>

<main class="add-container">

    <section class="add-intro">
        <span>تحديث معلوماتك</span>
        <h1>بعض التعديلات تصنع فرقاً.</h1>
        <p>عدّل تفاصيل إعلانك واحفظ التغييرات لتظهر المعلومات الجديدة.</p>
        <div class="add-decoration">✏️</div>
    </section>

    <section class="add-form-section">
        <div class="form-heading">
            <span>إدارة إعلانك</span>
            <h2>تعديل التفاصيل</h2>
            <p>حدّث المعلومات التي تريد تغييرها.</p>
        </div>

        <form method="POST" class="announcement-form">

            <label>عنوان الغرض</label>
            <input name="title" value="<?php echo htmlspecialchars($item['title']); ?>" required>

            <label>وصف الغرض</label>
            <textarea name="description" required><?php echo htmlspecialchars($item['description']); ?></textarea>

            <label>المكان</label>
            <input name="location" value="<?php echo htmlspecialchars($item['location']); ?>" required>

            <label>نوع الإعلان</label>
            <select name="status" required>
                <option value="lost" <?php if($item["status"]=="lost") echo "selected"; ?>>🔎 غرض مفقود</option>
                <option value="found" <?php if($item["status"]=="found") echo "selected"; ?>>🎁 غرض موجود</option>
            </select>

            <button type="submit" name="edit" class="publish-btn">حفظ التعديلات ↗</button>

            <p class="form-message"><?php echo $message; ?></p>

        </form>
    </section>

</main>
</body>
</html>