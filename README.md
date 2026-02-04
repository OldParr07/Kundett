# SmickraUF Webbshop

En modern webbshop för handgjorda smycken byggd med PHP och MySQL.

## Funktionalitet

✅ **Webbshop**
- Rosa, lila, blå färgschema med rundade hörn
- Responsiv design (mobil, tablet, desktop)
- Direkt till webshop när man går in på länken

✅ **Produkthantering**
- Örhängen, armband, halsband
- Admin kan skapa, redigera, ta bort produkter
- Produktbilder och beskrivningar
- Produktdetaljsida

✅ **Användarkonton**
- Registrering och inloggning
- Användarinlogg via navbar och footer
- Olika användarinivåer (1, 2, 10, 100)

✅ **Admin Panel**
- Skapa produkter
- Redigera produkter
- Ta bort produkter
- Ändra kundtjänstinnehål

✅ **Spraksupport**
- Svenska och engelska
- Språkväljare i navbaren

✅ **Navigation & Design**
- Meny med örhängen, armband, halsband, kundtjänst, om smickra
- Gradient-effekter
- Responsiv design
- Instagram-länk i footer

## Installation

### 1. Öppna db_setup.php
Besök `http://localhost/Kundett/db_setup.php` för att skapa databasen

### 2. Skapa Admin-konto
Använd phpMyAdmin för att lägga till en admin-användare i `users`-tabellen med `user_level: 100`

### 3. Börja använda
Öppna `http://localhost/Kundett/` för att starta webshopen

## Filstruktur

```
Kundett/
├── index.php              # Huvudsida
├── login.php              # Login/register
├── admin.php              # Admin panel
├── config.php             # Databaskonfiguration
├── style.css              # Stilmallar
├── functions/
│   ├── header.php
│   ├── navbar.php
│   ├── footer.php
│   └── func.php
└── uploads/products/      # Produktbilder
```