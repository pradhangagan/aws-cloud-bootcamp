# 2. Lab 1: Launch the monolith on EC2 (25 minutes)

You launch **one** EC2 instance. Its **user data** script installs Apache, PHP, MariaDB and the Cloud Bootcamp Wall app by itself in about 3 minutes.

> In a team, only the **Launcher** does steps A and B. Everyone else watches, then does step C.

## A. Copy the user data

1. Open [`user-data/bootcamp-userdata.sh`](../user-data/bootcamp-userdata.sh) in this repository and click **Raw** (or the copy button).
2. Copy **all** of it. The first line must be `#!/bin/bash`.

If you downloaded the file, open it in **Notepad** (Windows) or **TextEdit** (Mac), never in Word, then `Ctrl + A`, `Ctrl + C`.

## B. Launch the instance

1. Check the region (top right) says **N. Virginia**.
2. Search **EC2** → open it → orange **Launch instance** button.
3. **Name and tags:** `web-N` (N = your student number).
4. **Application and OS Images:** **Amazon Linux**, AMI **Amazon Linux 2023** (64-bit x86).
5. **Instance type:** **t2.micro**. In the classroom account other types are blocked. In your own account, `t3.micro` is fine too.
6. **Key pair (login):** **Proceed without a key pair**. You will connect from the browser with EC2 Instance Connect instead.
7. **Network settings:** keep *Create security group* and tick:
   - ✅ **Allow SSH traffic from** → **Anywhere 0.0.0.0/0** (needed for EC2 Instance Connect in Lab 2; lab only)
   - ✅ **Allow HTTP traffic from the internet**
   - Check **Auto-assign public IP** = **Enable** (click **Edit** if you can't see it).
8. **Configure storage:** leave the default (8 GiB).
9. **Advanced details** (bottom of the page) → expand → scroll to the last box, **User data** → paste the whole script.
10. Click **Launch instance** → **View all instances**.

## C. Open your website

1. Wait until **Instance state = Running** and **Status check = 2/2 checks passed** (2–3 minutes; refresh now and then).
2. Wait **one more minute**: the app is still installing.
3. Select your instance → copy the **Public IPv4 address** from the details below.
4. In a new tab, type `http://` + the IP, for example `http://3.91.20.15`. Do **not** click the "open address" link (it uses https).

**You should see:**

- The title **Cloud Bootcamp Wall**
- An **orange banner: "Architecture: MONOLITH"**
- Cards with your **EC2 instance ID**, **Availability Zone**, **private IP** and **Database host = localhost**

![Cloud Bootcamp Wall as a monolith](../images/app-monolith.png)

## D. Use it

1. Post two or three messages with your name and student/team number.
2. Share your IP with the class and post on other walls. Compare instance IDs and Availability Zones.
3. Open `http://<public-ip>/health.php`. It returns JSON. A **load balancer** calls a URL like this to check that a server is healthy.

## E. Look inside (optional, 5 minutes)

Select your instance → **Connect** → **EC2 Instance Connect** tab → **Connect**. A terminal opens. Run:

```bash
sudo tail -5 /var/log/bootcamp-setup.log                          # ends with BOOTCAMP SETUP COMPLETE
sudo mysql bootcamp -e "SELECT name, team, message FROM messages"  # your posts, stored on THIS server
cat /var/www/html/config.php                                       # DB_HOST = localhost
ls /opt/bootcamp                                                   # the move-to-RDS tool, ready for Lab 2
```

## What just happened?

When the instance booted for the first time, EC2 ran your user data **once, as root**:

1. Installed Apache (web server), PHP (app runtime) and MariaDB (database).
2. Unpacked the app into `/var/www/html/` and the RDS tool into `/opt/bootcamp/`.
3. Created the `bootcamp` database, an app user and the `messages` table.
4. Started everything.

Web server, app and database all live on **one** instance. That is the monolith.

## Discussion: the weakness

Your instructor stops one instance in front of the class. The site disappears.

- **Stop** keeps the disk: start it again and the data is back (with a new public IP).
- **Terminate** deletes the disk, and every message with it.

That is why the database should live somewhere safer.

Next: [3. Lab 2: Move the database to Amazon RDS](03-lab2-move-to-rds.md)
