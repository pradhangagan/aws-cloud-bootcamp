# Additional info B: How the user data works (and why part of it looks scrambled)

Open [`user-data/bootcamp-userdata.sh`](../user-data/bootcamp-userdata.sh) and you'll see a big block of random-looking characters. It is **not encrypted** and hides nothing. It is the app, **compressed** and written as text, so the whole script fits EC2's size limit.

## What user data is

**User data** is a script you give EC2 when you launch an instance. On the **first boot**, EC2 runs it **once, as root**, before anyone logs in. It is the standard way to make a new server set itself up.

On Amazon Linux 2023 you can find what ran, and its output:

```bash
sudo cat /var/lib/cloud/instance/user-data.txt   # the script EC2 received
sudo tail -20 /var/log/bootcamp-setup.log         # this lab's own log
```

## Why it is compressed

EC2 accepts at most **16 KB** of user data. The full app (website, migration tool, table definition) plus the install commands is about **17.4 KB** as plain text: too big. Compressed, the script is about **10.5 KB**.

## What is in the script, step by step

| Part | Readable? | What it does |
| --- | --- | --- |
| 1. Install | Yes | `dnf install` Apache (web server), PHP and MariaDB (database), then starts them |
| 2. Unpack the app | Encoded block | Turns the text block back into a `.tar.gz` archive (`base64 -d`), unpacks it (`tar -xzf`), copies the files into place |
| 3. Database setup | Yes | Creates the `bootcamp` database, an `app` user and the `messages` table, adds a welcome message |
| 4. Start | Yes | Sets file permissions, restarts PHP and Apache, writes `BOOTCAMP SETUP COMPLETE` to the log |

The encoded block holds 7 files:

| In the block | Installed to | Readable copy in this repo |
| --- | --- | --- |
| `www/index.php`, `lib.php`, `config.php`, `health.php` | `/var/www/html/` | [`app/website/`](../app/website/) |
| `opt/migrate-to-rds.sh`, `migrate.php`, `schema.sql` | `/opt/bootcamp/` | [`app/tools/`](../app/tools/) |

## Two encodings, in plain words

- **tar + gzip (`.tar.gz`)**: packs several files into one and shrinks them, like a `.zip`.
- **base64**: writes any file using only letters, digits, `+` and `/`, so it can sit inside a text script.

Neither is encryption. Anyone can reverse both.

## See it for yourself

On Linux, macOS or CloudShell, in the folder with the script:

```bash
# list the files inside the block
sed -n "/<<'APP_EOF'/,/^APP_EOF$/p" bootcamp-userdata.sh | sed '1d;$d' | base64 -d | tar -tzvf -

# print one of them, e.g. the migration tool
sed -n "/<<'APP_EOF'/,/^APP_EOF$/p" bootcamp-userdata.sh | sed '1d;$d' | base64 -d | tar -xzOf - opt/migrate-to-rds.sh
```

## Rebuild it after changing the app

If you edit files in `app/`, rebuild the block so the script installs your version:

```bash
mkdir -p /tmp/b/www /tmp/b/opt
cp app/website/*.php /tmp/b/www/
cp app/tools/* /tmp/b/opt/
tar -C /tmp/b -czf /tmp/app.tgz www opt
base64 -w 76 /tmp/app.tgz > /tmp/app.b64     # on macOS: base64 -b 76 -i /tmp/app.tgz -o /tmp/app.b64
```

Then replace everything between the line `base64 -d > /tmp/app.tgz <<'APP_EOF'` and the line `APP_EOF` with the contents of `/tmp/app.b64`. Keep the script under 16 KB (`wc -c bootcamp-userdata.sh`).

## A simpler alternative for your own projects

Instead of embedding files, user data can **download** them at boot:

```bash
#!/bin/bash
dnf install -y httpd php php-mysqli mariadb105-server git
git clone https://github.com/<you>/<your-app>.git /tmp/app
cp -r /tmp/app/website/* /var/www/html/
```

Shorter and readable, but every launch then depends on GitHub (or S3) being reachable. This lab embeds the files so it works even if downloads are blocked.

Back to the [README](../README.md)
