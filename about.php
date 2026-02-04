<?php
// About page
include_once 'config.php';
include_once 'functions/func.php';

$content_sv = "SmickraUF är en webshop för handgjorda smycken. Vi erbjuder högkvalitativa örhängen, armband och halsband.";
$content_en = "SmickraUF is a webshop for handcrafted jewelry. We offer high-quality earrings, bracelets, and necklaces.";
?>

<h2><?php echo t('about'); ?></h2>
<p><?php echo $_SESSION['language'] === 'en' ? $content_en : $content_sv; ?></p>
