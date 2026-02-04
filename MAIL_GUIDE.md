# Mail-Integration för SmickraUF Webbshop

## 🚀 Alternativ för att skicka mail

### ✅ **Alternativ 1: Gmail SMTP (Enklaste - Rekommenderat)**

Perfekt för utveckling och små webbshopar.

**Steg 1: Aktivera 2-faktor-autentisering på Gmail**
1. Gå till https://myaccount.google.com/
2. Välj "Säkerhet" i vänstermenyn
3. Aktivera "Tvåstegsverifiering"

**Steg 2: Skapa ett app-lösenord**
1. Gå till https://myaccount.google.com/apppasswords
2. Välj "Mail" och "Windows Computer"
3. Kopiera det 16-siffriga lösenordet

**Steg 3: Installera PHPMailer**
```bash
# Via Composer (om du har det installerat):
composer require phpmailer/phpmailer

# Eller ladda ned manuellt från:
https://github.com/PHPMailer/PHPMailer/releases
```

**Steg 4: Uppdatera mail_config.php**
```php
$mail->Username   = 'din.gmail@gmail.com';      // Din Gmail-adress
$mail->Password   = 'din_app_password';         // 16-siffrigt lösenord från steg 2
$mail->setFrom('din.gmail@gmail.com', 'SmickraUF Butik');
```

**Steg 5: Aktivera i checkout.php**
```php
// I checkout.php, runt rad 73, uncomment:
require_once 'mail_config.php';
sendOrderConfirmationEmail($order_id, $email, $_SESSION['username'], $cart_total, $cart_items);
sendAdminNotificationEmail($order_id, $email, $cart_total);
```

---

### 📧 **Alternativ 2: Mailtrap.io (Gratis tjänst)**

Perfekt för testning -mail sparas på hemsidan istället för att skickas.

1. Gå till https://mailtrap.io
2. Skapa gratis konto
3. Kopiera SMTP-inställningarna
4. Uppdatera mail_config.php med Mailtrap-värdena

---

### 📮 **Alternativ 3: Lokala Mailserver (För XAMPP)**

**MailHog (Rekommenderat för lokal utveckling)**
```bash
# Ladda ned från: https://github.com/mailhog/MailHog/releases
# Kör: MailHog.exe
# Öppna: http://localhost:1025 (SMTP)
# Webb: http://localhost:8025 (se alla mail)
```

I mail_config.php:
```php
$mail->Host = 'localhost';
$mail->Port = 1025;
```

---

## 🔧 **Så här integrerar du mails i checkout**

### För orderbekräftelser till kund:
```php
require_once 'mail_config.php';
sendOrderConfirmationEmail(
    $order_id,
    $email,
    $_SESSION['username'],
    $cart_total,
    $cart_items
);
```

### För adminnotifikation:
```php
sendAdminNotificationEmail($order_id, $email, $cart_total);
```

---

## 🐛 **Felsökning**

**"SMTP connect() failed"**
- Kontrollera att SMTP-server är tillgänglig
- Kontrollera port (587 för Gmail)
- Kontrollera användarnamn/lösenord

**"Authentication failed"**
- Gmail: Dubbelkolla app-lösenordet (16 siffror)
- Mailtrap: Kopiera rätt SMTP-data
- Kontrollera att 2FA är aktiverad på Gmail

**Mail skickas inte från localhost**
- Använd Mailtrap.io eller MailHog istället
- Den vanliga mail()-funktionen fungerar inte utan mailserver

---

## 📋 **Filer som är redo**

✅ `mail_config.php` - Mail-funktioner (redan skapade)
✅ `checkout.php` - Uppdaterad med mail-integration
✅ `setup_checkout.php` - Databastabeller för orders

**Nästa steg:** Installera PHPMailer och uppdatera inloggningsuppgifterna!
