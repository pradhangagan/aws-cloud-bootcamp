# 3. Lab 2: Move the database to Amazon RDS (35 minutes)

You create a small **RDS for MySQL** database, connect it to your EC2 instance, and run a tool that copies your messages to RDS and points the app at it.

> In a team, the **DB builder** does this lab. Start step A first: the database takes 5–10 minutes to be ready.

## A. Create the database

1. Search **RDS** → **Databases** → orange **Create database**.
2. **Choose a database creation method:** ● **Standard create**.
3. **Engine options:** ● **MySQL**. Leave **Engine version** as it is.
4. **Templates:** ● **Free tier**. If it is not shown, choose **Dev/Test**.
5. **Availability and durability:** ● **Single-AZ DB instance deployment (1 instance)**. Multi-AZ is blocked in the lab account.
6. **Settings:**
   - **DB instance identifier:** `db-N` (N = your student number)
   - **Master username:** `admin`
   - **Credentials management:** ● **Self managed**
   - **Master password** and **Confirm master password:** in class, the password your instructor tells you; on your own, choose one (8+ characters, no `/`, `"`, `@` or spaces). Remember it.
7. **Instance configuration:** ● **Burstable classes** → **db.t3.micro** (or **db.t4g.micro** if that is what the Free tier template offers).
8. **Storage:** leave the defaults.
9. **Connectivity** (the important part):
   - ● **Connect to an EC2 compute resource**
   - **EC2 instance:** choose **your** `web-N`
   - Leave the rest as it is (public access stays **No**).

   AWS now creates two security groups so that **only your EC2 instance** can reach the database on port **3306**.
10. **Monitoring:** if **Enhanced Monitoring** is ticked, **untick it** (it needs a permission lab users don't have).
11. **Additional configuration:** leave **Initial database name** empty. The migration tool creates it.
12. Click **Create database**. Close any pop-up offering add-ons.
13. Wait for **Status = Available**.

While you wait: re-read the [managed database](01-concepts.md#managed-database-amazon-rds) section and discuss what AWS now does for you.

## B. Copy the endpoint

Click your `db-N` → **Connectivity & security** tab → copy the **Endpoint**. It looks like:

```
db-N.xxxxxxxxxxxx.us-east-1.rds.amazonaws.com
```

## C. Run the migration tool on EC2

The tool was installed on your instance by the user data, in `/opt/bootcamp/`. Nothing to download.

1. **EC2 → Instances** → select your `web-N` → **Connect** → **EC2 Instance Connect** tab → **Connect**.
2. In the terminal, run:

   ```bash
   sudo bash /opt/bootcamp/migrate-to-rds.sh
   ```

3. Answer the four questions:

   | Question | Answer |
   | --- | --- |
   | RDS endpoint | paste it (`Ctrl + Shift + V`, or right-click → Paste) → Enter |
   | RDS master username [admin] | just press **Enter** |
   | RDS master password | type it → Enter (nothing shows while you type: that is normal) |
   | Copy the existing messages to RDS? [Y/n] | type **Y** or just press **Enter** |

4. Expected output:

   ```
   1/4 Testing connection to RDS (encrypted)...
       Connected to 8.4.x
   2/4 Creating database 'bootcamp' and table on RDS...
   3/4 Copying messages from the local database...
       Copied 4 messages.
   4/4 Pointing the app at RDS (old settings saved as config.php.local)...
   Done! Refresh your website: the banner should now say 'EC2 + Amazon RDS'.
   ```

> **Important:** run the tool **before** you stop MariaDB. If you stop it first, there is nothing to copy from.

### What the tool does

1. Connects to RDS over an **encrypted (TLS)** connection.
2. Creates the `bootcamp` database and the `messages` table on RDS.
3. Copies your existing posts from the local MariaDB.
4. Backs up `config.php` as `config.php.local` and writes the RDS endpoint into `config.php`.

The app code does not change. Only its configuration does. You can read the tool in [`app/tools/`](../app/tools/).

## D. Check the result

1. Refresh your website:
   - The banner is now **green: "Architecture: EC2 + Amazon RDS"**.
   - **Database host** shows your RDS endpoint.
   - **Database engine** shows a MySQL 8 version (before, it was MariaDB).
   - Your old messages are still there, because they were copied.

   ![Cloud Bootcamp Wall on EC2 + Amazon RDS](../images/app-rds.png)

2. **The proof:** in the EC2 terminal, run:

   ```bash
   sudo systemctl stop mariadb
   ```

   Refresh the site and post a new message. **It still works**, because the data now lives in RDS, not on the server.

3. In the RDS console, open your database → **Monitoring**: the connections graph shows your app talking to RDS (graphs can take a few minutes to appear).

## How does the page know?

`lib.php` checks one setting:

```php
function is_monolith() {
    global $DB_HOST;
    return in_array($DB_HOST, ['localhost', '127.0.0.1'], true);
}
```

`localhost` means the database is on the same server (orange banner). Anything else is a remote database (green banner).

## Undo (go back to the local database)

```bash
sudo cp /var/www/html/config.php.local /var/www/html/config.php
sudo systemctl start mariadb
```

## Stretch: two web servers, one database

Only if your instructor says there is spare capacity.

1. Launch a second instance `web-N-2` exactly as in Lab 1.
2. Select it → **Actions → Security → Change security groups** → add the `ec2-rds-…` group that RDS created for your first instance.
3. Connect to it, run the migration tool, and answer **n** to "Copy the existing messages".
4. Open both public IPs: different instance IDs, **the same messages**. Two servers, one database: exactly what a load balancer needs.

Next: [4. Cleanup](04-cleanup.md)
