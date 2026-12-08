# 6. What's next, and a quiz

## The next step: many web servers, one database

Put two or more EC2 instances behind an **Application Load Balancer**, and let **Auto Scaling** replace any that fail. That only works because your data now lives in RDS: every web server reads and writes the same database. The `/health.php` page you saw is exactly what a load balancer checks.

## Keep learning for free

- **AWS Builder Center workshops** with a free sandbox: a temporary AWS account for a few hours, no credit card. Filter workshops by *Free sandbox environment*.
- **AWS Cloud Quest: Cloud Practitioner** on AWS Skill Builder (free): its *Auto-Healing and Scaling Applications* and *Highly Available Web Applications* assignments continue exactly where today ends.
- **AWS SimuLearn: Cloud Practitioner** (free): solve scenarios for an AI "customer" in a real console.
- **Student Rewards on AWS Builder Center:** verified university students can unlock Skill Builder access, AWS credits and a certification voucher by earning badges.

## Exit quiz

Try each one, then open the answer.

**1. Why can't a website with a contact form that saves messages run on S3 alone?**
<details><summary>Answer</summary>S3 only serves files. It cannot run code or write to a database, so nothing can process or store the form.</details>

**2. In Lab 1's monolith, which three parts run on the one EC2 instance?**
<details><summary>Answer</summary>The web server (Apache), the app code (PHP) and the database (MariaDB).</details>

**3. What happens to the messages if the monolith instance is terminated?**
<details><summary>Answer</summary>They are lost, because they are stored on the instance's own disk, which is deleted on termination.</details>

**4. Name two jobs RDS does for you that you would do yourself with MySQL on EC2.**
<details><summary>Answer</summary>Any two of: patching the OS and database software, automated backups and point-in-time restore, a Multi-AZ standby copy, growing storage.</details>

**5. After the migration, which single file changed on the EC2 instance, and why didn't the app code change?**
<details><summary>Answer</summary><code>config.php</code>. The app reads its database location from configuration, so changing <code>DB_HOST</code> is enough.</details>

## Bonus: read the code

- [`app/website/index.php`](../app/website/index.php): the page, the form and the message list
- [`app/website/lib.php`](../app/website/lib.php): database connection (TLS for RDS) and EC2 instance metadata
- [`app/tools/migrate-to-rds.sh`](../app/tools/migrate-to-rds.sh) and [`migrate.php`](../app/tools/migrate.php): the migration tool
- [`user-data/bootcamp-userdata.sh`](../user-data/bootcamp-userdata.sh): what runs on first boot

Back to the [README](../README.md)
