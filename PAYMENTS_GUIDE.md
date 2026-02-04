Swish betalningsintegration - snabbguide
=====================================

1) Placera QR-bilden
- Lägg den medföljande Swish-QR-bilden i `assets/swish_qr.png` (skapa mappen `assets` om den inte finns).

2) Databas
- Kör `setup_checkout.php` (t.ex. öppna i webbläsaren) för att skapa `orders`, `order_items` och `payments` tabeller.

3) Flöde i kassan
- När användaren väljer Swish skapas en order med `status = 'pending_payment'` och orderrader sparas.
- Sidan visar en QR och pollar `check_payment.php?order_id=...` var 5:e sekund.

4) Verifiera betalning (två alternativ)
- Automatisk (rekommenderat): konfigurera din Swish-mottagare/bank så att den POSTar en callback till din server när betalningen är genomförd. I callback skapar du en rad i `payments` med `order_id`, `swish_id`, `amount` och `status = 'paid'`.

- Manuell (test): kör en SQL-insert i databasen för att markera betalningen som betald, t.ex:

```sql
INSERT INTO payments (order_id, swish_id, amount, status) VALUES (123, 'TEST-SWISH-1', 499.00, 'paid');
```

5) Vad händer när betalning upptäcks
- `check_payment.php` ser raden i `payments` med `status = 'paid'` och kontrollerar belopp. Om betalningen är giltig sätts `orders.status = 'paid'` och kundvagnen rensas för den inloggade sessionen. Användaren blir vidarebefordrad till `order_success.php`.

Webhook (automatisk)
---------------------

Vi har lagt till en mall för en Swish-webhook i `swish_webhook.php`.

- Webhookens förväntade payload (justera efter leverantör):
	- `order_id` (int) — vilket order-id callbacken hör till
	- `swish_id` (string) — transaktions-id från Swish
	- `amount` (decimal) — betalt belopp

- Mallens beteende:
	- Gör en idempotenskontroll (ignorerar dubbla `swish_id`).
	- Skapar en rad i `payments` med `status = 'paid'`.
	- Sätter `orders.status = 'paid'` om beloppet matchar orderns totalsumma.

- Viktigt: i produktion MÅSTE du verifiera webhookens äkthet. Exempel:
	- TLS klientcertifikat från Swish (mest korrekt för Swish integrations)
	- Signaturheader som verifieras med bankens publika nyckel

Exempel på enkel webhook-test (curl) för att simulera bankens POST:

```bash
curl -X POST "http://localhost/Kundett/swish_webhook.php" \
	-H "Content-Type: application/json" \
	-d '{"order_id":123, "swish_id":"TEST-ABC-123", "amount":499.00}'
```

Efter att webhooken har skrivit `payments` med `status = 'paid'` kommer `check_payment.php` att hitta betalningen och markera ordern som `paid` vid nästa poll.

Serverkonfiguration (Apache) – klientcertifikat
------------------------------------------------

För att använda TLS-klientcertifikat måste din webserver kräva klientcertifikat för webhook-endpointen. Ett exempel för Apache (vhost):

```apache
<Location "/Kundett/swish_webhook.php">
	SSLVerifyClient require
	SSLVerifyDepth 2
	SSLCACertificateFile /path/to/swish-ca-chain.pem
</Location>
```

När Apache konfigurerats kommer klientcertifikatet att finnas tillgängligt i PHP via `$_SERVER['SSL_CLIENT_CERT']`. Kopiera SHA1-fingerprint (DER) från Swish leverantörens certifikat och lägg in i `config.php` under `allowed_client_fingerprints`.

Signaturheader
--------------

Alternativt kan leverantören skicka en `X-Swish-Signature` header (Base64). Se till att ange sökvägen till leverantörens publika PEM-fil i `SWISH_CONFIG` (`public_key_path`). `swish_webhook.php` försöker verifiera signaturen med OpenSSL (SHA256).

Konfigurationssteg (sammanfattning):
1. Ange leverantörens publika PEM i `swish_public_key.pem` eller uppdatera `SWISH_CONFIG` i `config.php` med rätt sökväg.
2. Fyll i `allowed_client_fingerprints` med SHA1 fingerprint (DER) eller ange `allowed_ips` om leverantören använder fasta IP-adresser.
3. Konfigurera Apache/nginx för att skicka klientcertifikat till PHP och/eller tillåta webhooks från betrodda IP.

6) Säkerhet & produktion
- I produktion måste du verifiera Swish-webhookens signatur och säkerställa att `swish_id` är unik.
- Ta bort eller säkra manuella SQL-inserts i produktion.
