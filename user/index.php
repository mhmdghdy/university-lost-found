<?php
session_start();
require_once("../db.php");

if (!isset($_SESSION["user_id"]) || $_SESSION["type"] != "user") {
    header("Location: ../login.php");
    exit;
}

$sql = "SELECT Items.*, Users.username, Users.phone
        FROM Items
        JOIN Users ON Items.user_id = Users.id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>أثَر | مساحة الطالب</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="student-page">

<nav class="student-nav">
    <a href="index.php" class="brand">أثَر<span>.</span></a>
    <div>
        <span class="student-name">
            أهلاً، <?php echo htmlspecialchars($_SESSION["username"]); ?>
        </span>
        <a href="../logout.php" class="logout-btn">تسجيل الخروج</a>
    </div>
</nav>

<main class="student-container">

    <section class="student-welcome">
        <div>
            <span class="welcome-label">مساحتك الجامعية</span>
            <h1>مرحباً بعودتك 👋</h1>
            <p>هنا تلتقي الأشياء المفقودة بمن يبحث عنها.</p>
            <a href="add.php" class="add-btn">＋ أضف إعلاناً جديداً</a>
        </div>
        <div class="welcome-art">🎒</div>
    </section>

    <section class="items-section">
        <div class="items-heading">
            <div>
                <span>مجتمع أثَر</span>
                <h2>أحدث الإعلانات</h2>
            </div>
            <p>المفقودات والموجودات الجامعية</p>
        </div>

        <div class="items-grid">

        <?php if (mysqli_num_rows($result) > 0) { ?>
            <?php while ($item = mysqli_fetch_assoc($result)) { ?>

            <article class="item-card">

                <div class="item-card-top">
                    <span class="item-symbol">
                        <?php echo $item["status"] == "lost" ? "🔎" : "🎁"; ?>
                    </span>
                    <span class="status-label <?php echo $item["status"] == "lost" ? "lost" : "found"; ?>">
                        <?php echo $item["status"] == "lost" ? "مفقود" : "موجود"; ?>
                    </span>
                </div>

                <h3><?php echo htmlspecialchars($item["title"]); ?></h3>

                <p class="item-description">
                    <?php echo htmlspecialchars($item["description"]); ?>
                </p>

                <div class="item-details">
                    <p>📍 المكان: <?php echo htmlspecialchars($item["location"]); ?></p>
                    <p>👤 صاحب الإعلان: <?php echo htmlspecialchars($item["username"]); ?></p>
                    <p>📞 التواصل: <?php echo htmlspecialchars($item["phone"]); ?></p>
                </div>

                <?php if ($item["user_id"] == $_SESSION["user_id"]) { ?>
                    <a class="edit-btn" href="edit.php?id=<?php echo $item["id"]; ?>">
                        تعديل إعلاني ↗
                    </a>
                <?php } ?>

            </article>

            <?php } ?>
        <?php } else { ?>

            <div class="empty-items">
                <span>📦</span>
                <h3>لا توجد إعلانات حالياً</h3>
                <p>كن أول من يضيف إعلاناً ويساهم في مساعدة الآخرين.</p>
                <a href="add.php" class="add-btn">أضف أول إعلان</a>
            </div>

        <?php } ?>

        </div>
    </section>

</main>

<footer class="student-footer">
    أثَر. — كل غرض مفقود يستحق فرصة للعودة.
</footer>

</body>
</html>