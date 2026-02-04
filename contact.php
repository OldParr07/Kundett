<?php
// Contact / Customer Service page
include_once 'config.php';
include_once 'functions/func.php';

$contact_sv = "Kontakta oss för frågor om produkter eller beställningar.";
$contact_en = "Contact us for questions about products or orders.";
?>

<h2><?php echo t('customer_service'); ?></h2>
<p><?php echo $_SESSION['language'] === 'en' ? $contact_en : $contact_sv; ?></p>
