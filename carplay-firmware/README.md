# BimmerTech CarPlay Firmware Download App

A self-contained Symfony web application that replicates the firmware update checker at
`https://www.bimmer-tech.net/carplay/software-download`, with an admin panel to manage
software versions without touching any code.

---

## System Requirements

- **PHP 8.1 or newer** with the following extensions: `pdo`, `pdo_sqlite`, `sqlite3`, `json`, `mbstring`, `xml`, `ctype`, `tokenizer`
- **Composer** (PHP package manager) — https://getcomposer.org
- **SQLite 3** command-line tool (for seeding the database)

To check what you have:

```bash
php -v
composer -V
sqlite3 --version
```

---

## Installation

### 1. Install PHP dependencies

```bash
cd carplay-firmware
composer install --no-dev --optimize-autoloader
```

### 2. Configure the application

Copy the example environment file and edit it:

```bash
cp .env .env.local
```

Open `.env.local` and set:

```
APP_SECRET=<any random 32-character string>
ADMIN_USERNAME=admin
ADMIN_PASSWORD_HASHED=<see step 3 below>
```

### 3. Generate the admin password hash

Replace `yourpassword` with the password you want to use:

```bash
php bin/console security:hash-password yourpassword
```

Copy the output hash (starting with `$2y$`) and paste it as `ADMIN_PASSWORD_HASHED` in `.env.local`.

### 4. Create and migrate the database

```bash
php bin/console doctrine:migrations:migrate --no-interaction
```

This creates `var/data.db` (a SQLite file — no database server needed).

### 5. Seed the database with existing firmware versions

```bash
sqlite3 var/data.db < data/seed.sql
```

### 6. Set folder permissions

```bash
chmod -R 775 var/
```

---

## Running the App

### Quick local server (development/testing)

```bash
php -S 0.0.0.0:8000 -t public/
```

Then open http://localhost:8000 in your browser.

### Production (Apache/Nginx)

Point your web server's document root to the `public/` directory.

**Apache example** (`/etc/apache2/sites-available/carplay.conf`):

```apache
<VirtualHost *:80>
    DocumentRoot /path/to/carplay-firmware/public
    <Directory /path/to/carplay-firmware/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Make sure `mod_rewrite` is enabled: `sudo a2enmod rewrite`

**Nginx example:**

```nginx
server {
    listen 80;
    root /path/to/carplay-firmware/public;
    index index.php;

    location / {
        try_files $uri /index.php$is_args$args;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

---

## Pages

| URL | Description |
|-----|-------------|
| `/` | Customer-facing firmware check page |
| `/admin` | Admin panel — manage software versions |
| `/admin/login` | Admin login |
| `/api/carplay/software/version` | POST API endpoint (same as the original) |

---

## Managing Software Versions (Admin Panel)

1. Go to `/admin/login` and sign in with your admin credentials.
2. The main admin page lists all software versions grouped by product name.
3. Use **Add Version** to add a new firmware version.
4. Use **Edit** or **Delete** on any existing row.

### Tips for adding a new version

| Field | What to enter |
|-------|--------------|
| **Product Name** | Select from the dropdown — this automatically determines LCI status and hardware type |
| **System Version** | Enter the version string **without** the leading `v`, e.g. `3.3.8.mmipri.c` |
| **Latest?** | Tick this for the newest version. Leave download links empty when ticked. |
| **General Download Link** | The Google Drive folder link for the upgrade package |
| **ST Chip Link** | The ST-chip specific download link (used for CIC hardware) |
| **GD Chip Link** | The GD-chip specific download link (used for NBT/EVO hardware) |

### When releasing a new firmware version

1. Find the **current latest** entry for that product (shown with a green ✓ badge) and **edit** it:
   - Untick "Latest"
   - Add the ST and/or GD download links
   - Save
2. Click **Add Version** and add the new version with "Latest" ticked and no download links.

---

## How the Firmware Matching Works

When a customer submits the form:

1. Their **HW Version** is matched against known patterns to identify the hardware family:
   - `CPAA_YYYY.MM.DD` → Standard hardware, ST chip
   - `CPAA_G_YYYY.MM.DD` → Standard hardware, GD chip
   - `B_C_YYYY.MM.DD` → LCI CIC (ST chip)
   - `B_N_G_YYYY.MM.DD` → LCI NBT (GD chip)
   - `B_E_G_YYYY.MM.DD` → LCI EVO (GD chip)

2. Their **Software Version** is looked up in the database, filtered to the correct LCI/non-LCI group and hardware type.

3. The response:
   - If the version is marked **Latest** → "Your system is up to date!"
   - If found but not latest → download link(s) for the correct chip type are shown
   - If not found → error message asking them to contact support

---

## File Structure

```
carplay-firmware/
├── config/              Symfony configuration
├── data/
│   └── seed.sql         SQL to populate all existing firmware versions
├── migrations/          Database schema migration
├── public/
│   └── index.php        Web entry point
├── src/
│   ├── Controller/
│   │   ├── DownloadController.php        Customer page + API
│   │   └── Admin/
│   │       ├── SecurityController.php    Login/logout
│   │       └── SoftwareVersionController.php  Admin CRUD
│   ├── Entity/
│   │   └── SoftwareVersion.php
│   ├── Form/
│   │   └── SoftwareVersionType.php
│   └── Repository/
│       └── SoftwareVersionRepository.php
├── templates/           Twig HTML templates
├── var/                 Cache, logs, and the SQLite database
├── .env                 Default environment variables
└── composer.json        PHP dependencies
```
