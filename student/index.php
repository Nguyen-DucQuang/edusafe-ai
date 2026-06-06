<?php
require_once __DIR__ . "/../includes/user-auth-check.php";
require_once __DIR__ . "/../includes/functions.php";

$page_title = "Khu vuc sinh vien - EduSafe AI";
include __DIR__ . "/../includes/header.php";
?>
<main class="container">
    <h1>Khu v&#7921;c sinh vi&ecirc;n</h1>
    <p>Ch&#7885;n ch&#7913;c n&#259;ng b&#7841;n mu&#7889;n s&#7917; d&#7909;ng trong EduSafe AI.</p>

    <div class="cards">
        <div class="card">
            <h3>Kh&#7843;o s&aacute;t</h3>
            <p>Xem c&aacute;c form kh&#7843;o s&aacute;t &#273;ang m&#7903; v&agrave; g&#7917;i ph&#7843;n h&#7891;i.</p>
            <a href="../surveys.php">M&#7903; kh&#7843;o s&aacute;t</a>
        </div>
        <div class="card">
            <h3>Chat với AI</h3>
            <p>Chia s&#7867; c&#7843;m x&uacute;c v&agrave; nh&#7853;n ph&#7843;n h&#7891;i ban &#273;&#7847;u.</p>
            <a href="chatbot.php">B&#7855;t &#273;&#7847;u chat</a>
        </div>
        <div class="card">
            <h3>Bản đồ an toàn</h3>
            <p>&#272;&aacute;nh d&#7845;u khu v&#7921;c b&#7841;n c&#7843;m th&#7845;y kh&ocirc;ng an to&agrave;n.</p>
            <a href="safety-map.php">M&#7903; b&#7843;n &#273;&#7891;</a>
        </div>
        <div class="card">
            <h3>Hỗ trợ bạn bè</h3>
            <p>G&#7917;i y&ecirc;u c&#7847;u h&#7895; tr&#7907; khi b&#7841;n c&#7847;n &#273;&#432;&#7907;c l&#7855;ng nghe.</p>
            <a href="peer-support.php">G&#7917;i y&ecirc;u c&#7847;u</a>
        </div>
        <div class="card">
            <h3>M&ocirc; ph&#7887;ng</h3>
            <p>Luy&#7879;n k&#7929; n&#259;ng nh&#7853;n di&#7879;n v&agrave; ph&#7843;n &#7913;ng v&#7899;i t&igrave;nh hu&#7889;ng.</p>
            <a href="../simulation.php">V&agrave;o m&ocirc; ph&#7887;ng</a>
        </div>
        <div class="card">
            <h3>Ph&#7843;n &aacute;nh</h3>
            <p>G&#7917;i ph&#7843;n &aacute;nh v&#7873; m&ocirc;i tr&#432;&#7901;ng h&#7885;c &#273;&#432;&#7901;ng.</p>
            <a href="../report.php">G&#7917;i ph&#7843;n &aacute;nh</a>
        </div>
    </div>

    <p><a href="../auth/logout.php">&#272;&#259;ng xu&#7845;t</a></p>
</main>
<?php include __DIR__ . "/../includes/footer.php"; ?>
