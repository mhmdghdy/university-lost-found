<?php
session_start();
include("../db.php");

if (!isset($_SESSION["user_id"]) || $_SESSION["type"] != "admin") {
    header("Location: ../login.php");
    exit;
}

// تعديل المستخدم
if (isset($_POST["update_user"])) {
    $id = (int)$_POST["id"];
    $username = $_POST["username"];
    $phone = $_POST["phone"];

    $sql = "UPDATE Users SET username=?, phone=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $username, $phone, $id);
    mysqli_stmt_execute($stmt);
}

// حذف المستخدم
if (isset($_POST["delete_user"])) {
    $id = (int)$_POST["id"];

    if ($id != $_SESSION["user_id"]) {
        $sql = "DELETE FROM Users WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }
}

// تعديل الإعلان
if (isset($_POST["update_item"])) {
    $id = (int)$_POST["id"];
    $title = $_POST["title"];
    $description = $_POST["description"];
    $location = $_POST["location"];
    $status = $_POST["status"];

    $sql = "UPDATE Items SET title=?, description=?,
            location=?, status=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi",
        $title, $description, $location, $status, $id);
    mysqli_stmt_execute($stmt);
}

// حذف الإعلان
if (isset($_POST["delete_item"])) {
    $id = (int)$_POST["id"];

    $sql = "DELETE FROM Items WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

$users = mysqli_query($conn, "SELECT * FROM Users");
$items = mysqli_query($conn, "SELECT Items.*, Users.username
FROM Items JOIN Users ON Items.user_id = Users.id");

$user_count = mysqli_num_rows($users);
$item_count = mysqli_num_rows($items);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>أثَر | لوحة المدير</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body class="admin-page">

<nav class="admin-nav">
    <a href="index.php" class="brand">أثَر<span>.</span></a>
    <div>
        <span class="admin-name">لوحة التحكم</span>
        <a href="../logout.php" class="logout-btn">تسجيل الخروج</a>
    </div>
</nav>

<main class="admin-container">

    <section class="admin-welcome">
        <span>إدارة المنصة</span>
        <h1>مرحباً بك في لوحة المدير.</h1>
        <p>من هنا يمكنك متابعة المستخدمين والإعلانات وإدارة محتوى المنصة.</p>
        <div class="admin-decoration">⚙️</div>
    </section>

    <section class="admin-stats">

        <div class="stat-card">
            <span>👥</span>
            <p>عدد المستخدمين</p>
            <h2><?php echo $user_count; ?></h2>
        </div>

        <div class="stat-card">
            <span>📦</span>
            <p>عدد الإعلانات</p>
            <h2><?php echo $item_count; ?></h2>
        </div>

    </section>

    <section class="admin-section">
        <div class="admin-heading">
            <div>
                <span>إدارة الحسابات</span>
                <h2>المستخدمون</h2>
            </div>
            <span class="section-number">01</span>
        </div>

        <div class="admin-grid">

        <?php while ($user = mysqli_fetch_assoc($users)) { ?>

            <div class="admin-card">
                <div class="admin-card-top">
                    <span class="admin-icon">👤</span>
                    <span class="account-type">
                        <?php echo $user["type"] == "admin" ? "مدير" : "طالب"; ?>
                    </span>
                </div>

                <form method="POST" class="admin-form">
                    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

                    <label>اسم المستخدم</label>
                    <input name="username"
                    value="<?php echo htmlspecialchars($user['username']); ?>" required>
                    <label>رقم الهاتف</label>
                    <input name="phone"
                    value="<?php echo htmlspecialchars($user['phone']); ?>">

                    <button type="submit" name="update_user" class="admin-save">
                        حفظ التعديل
                    </button>

                    <?php if ($user['id'] != $_SESSION["user_id"]) { ?>
                    <button type="submit" name="delete_user" class="admin-delete"
                    onclick="return confirm('هل تريد حذف المستخدم؟')">
                        حذف المستخدم
                    </button>
                    <?php } ?>
                </form>
            </div>

        <?php } ?>

        </div>
    </section>

    <section class="admin-section">
        <div class="admin-heading">
            <div>
                <span>متابعة المحتوى</span>
                <h2>إعلانات المنصة</h2>
            </div>
            <span class="section-number">02</span>
        </div>

        <div class="admin-grid">

        <?php while ($item = mysqli_fetch_assoc($items)) { ?>

            <div class="admin-card">
                <div class="admin-card-top">
                    <span class="admin-icon">📦</span>
                    <span class="account-type">
                        <?php echo $item["status"] == "lost" ? "مفقود" : "موجود"; ?>
                    </span>
                </div>

                <p class="item-owner">
                    صاحب الإعلان: <?php echo htmlspecialchars($item["username"]); ?>
                </p>

                <form method="POST" class="admin-form">
                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">

                    <label>عنوان الغرض</label>
                    <input name="title"
                    value="<?php echo htmlspecialchars($item['title']); ?>" required>

                    <label>الوصف</label>
                    <textarea name="description" required><?php
                    echo htmlspecialchars($item['description']);
                    ?></textarea>

                    <label>المكان</label>
                    <input name="location"
                    value="<?php echo htmlspecialchars($item['location']); ?>" required>

                    <label>حالة الإعلان</label>
                    <select name="status">
                        <option value="lost" <?php if($item["status"]=="lost") echo "selected"; ?>>مفقود</option>
                        <option value="found" <?php if($item["status"]=="found") echo "selected"; ?>>موجود</option>
                    </select>

                    <button type="submit" name="update_item" class="admin-save">
                        حفظ التعديل
                    </button>

                    <button type="submit" name="delete_item" class="admin-delete"
                    onclick="return confirm('هل تريد حذف الإعلان؟')">
                        حذف الإعلان
                    </button>
                </form>
            </div>

        <?php } ?>

        </div>
    </section>

</main>

<footer class="student-footer">
    أثَر. — إدارة أفضل لمجتمع جامعي متعاون.
</footer>

</body>
</html>