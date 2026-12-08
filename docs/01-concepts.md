# 1. Concepts

**The message of the day:** static sites go on S3, dynamic sites need compute plus a database, and AWS can manage the database for you.

## Static vs dynamic

A **static** website sends every visitor the same pre-made files. A **dynamic** website runs code for each request, reads and writes a database, and builds the page on the spot.

| | Static website | Dynamic website |
| --- | --- | --- |
| What the server does | Hands out files as they are | Runs code, talks to a database, builds the page |
| Same page for everyone? | Yes | No: depends on the visitor and the data |
| Examples | Portfolio, landing page, documentation | Login, shopping cart, comments, guestbook |
| Where it runs on AWS | Amazon S3 (Day 2) | Amazon EC2 + a database (today) |
| Servers to manage | None | At least one |

**Analogy:** S3 is a **notice board**, where everyone reads the same poster. EC2 is a **shop counter**, where someone takes your request, checks the stock book (the database) and serves you.

**Think about it:** your Day 2 portfolio on S3 has a contact form. When a visitor presses *Send*, where does the message go? Nowhere. S3 cannot run code, so it cannot process the form or save the message.

## The monolith

A **monolith** puts everything on one server. In Lab 1, one EC2 instance runs:

- the **web server** (Apache),
- the **app code** (PHP),
- the **database** (MariaDB).

| Good | Risky |
| --- | --- |
| Simple, cheap, fast to build. Many real projects start like this. | **Single point of failure:** if the instance is terminated, the website **and all its data** are gone. |
| | **You run the database:** backups, security patches, upgrades and recovery are your job. |
| | **Shared resources:** the web server and the database fight for the same CPU and memory. |
| | **Hard to scale:** a second web server cannot see the data locked inside the first one. |

## Managed database: Amazon RDS

**Amazon RDS** runs MySQL (and other engines) for you. You still design the tables and write the queries; AWS takes over the routine work.

| Task | MySQL/MariaDB on EC2 | Amazon RDS |
| --- | --- | --- |
| Install and patch the operating system | You | AWS |
| Install and patch the database software | You | AWS |
| Backups and point-in-time restore | You script them | Automated |
| Standby copy in another Availability Zone | You build it | Multi-AZ option |
| Grow storage | You resize disks | Change a setting |
| Tables, queries, users, who can connect | You | You |

This is the **shared responsibility model**: the more managed the service, the more AWS does, but your data and access rules always stay your responsibility.

## Why move the database out?

Once the data lives outside the web server, you can replace, restart or add web servers without losing anything. That is the first step to a **load balancer** and **Auto Scaling**.

## Configuration vs code

The app reads the database location from one file, `config.php`:

```php
$DB_HOST = 'localhost';   // monolith: database on this same server
```

Moving to RDS changes only that line:

```php
$DB_HOST = 'db-7.xxxxxxxx.us-east-1.rds.amazonaws.com';   // Amazon RDS
```

The app code never changes. Keeping configuration separate from code is a habit every cloud developer needs.

Next: [2. Lab 1: Launch the monolith on EC2](02-lab1-monolith-on-ec2.md)
