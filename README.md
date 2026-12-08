# AWS Cloud Bootcamp – Day 3: From Static to Dynamic

Build your first full website on AWS. You start with a **monolith** (web server, app and database on one EC2 instance), then move the database to **Amazon RDS**, a managed database, without changing a single line of app code.

![Architecture: static site on S3, monolith on EC2, then EC2 + Amazon RDS](images/architecture.svg)

## First, understand Service Quotas (why we share instances)

Every AWS account has **service quotas**: limits on how much of a resource you can use **at the same time, in one Region**. They protect you from surprise bills and protect AWS capacity. Today's lab runs in one shared account, so the whole class shares its quotas.

The two quotas that matter today:

| Quota | What it counts | What it means for the lab |
| --- | --- | --- |
| **EC2: Running On-Demand Standard (A, C, D, H, I, M, R, T, Z) instances** | **vCPUs** of all running instances added together, not the number of instances | A `t2.micro` uses **1 vCPU**, a `t3.micro` uses **2**. That is why we use `t2.micro`: twice as many instances fit |
| **RDS: DB instances** | Number of databases | Each team creates one database |

Key facts:

- **New accounts start low.** AWS's default for the EC2 quota above is only **5 vCPUs**, and a brand-new account may get even less until AWS has verified it.
- **Quotas are per Region.** The limit in N. Virginia says nothing about Mumbai.
- **Stopped and terminated instances don't count.** Only running ones do, so terminating an instance frees its vCPU immediately.
- **You can ask for more.** In the console: **Service Quotas → AWS services → Amazon EC2 → search "Running On-Demand Standard" → Request increase at account level**. Small increases are often approved automatically; bigger ones open a support case and can take hours or days.
- **When you hit a quota**, the launch fails with an error like *"You have requested more vCPU capacity than your current limit allows"*. Nothing is broken: someone needs to terminate an instance, or the quota needs raising.

**So, in this lab:** your instructor will tell you whether you work alone, in pairs or in teams, depending on the account's current quota. Launch **one** instance per team, and terminate before you relaunch, so every team gets a turn.

## What you will learn

- Why a **static** website can live on Amazon S3, but a **dynamic** one needs compute (EC2) and a database
- How to launch an EC2 instance that installs a full app by itself with **user data**
- What a **monolith** is, and why keeping the database on the web server is risky
- What a **managed database** (Amazon RDS) does for you, and the shared responsibility model
- How to move an app's data to RDS by changing **configuration, not code**

## The app: Cloud Bootcamp Wall

A small PHP message board. Every post is processed by code on EC2 and saved in a database. The page shows which EC2 instance served it and where the database lives, so you can watch the architecture change.

| Before (monolith) | After (EC2 + Amazon RDS) |
| --- | --- |
| ![Monolith](images/app-monolith.png) | ![EC2 + RDS](images/app-rds.png) |

## Tutorials (follow in order)

| # | Tutorial | Time |
| --- | --- | --- |
| 0 | [Before you start](docs/00-before-you-start.md) | 5 min |
| 1 | [Concepts: static vs dynamic, monolith, managed database](docs/01-concepts.md) | 15 min |
| 2 | [Lab 1: Launch the monolith on EC2](docs/02-lab1-monolith-on-ec2.md) | 25 min |
| 3 | [Lab 2: Move the database to Amazon RDS](docs/03-lab2-move-to-rds.md) | 35 min |
| 4 | [Cleanup: delete what you created](docs/04-cleanup.md) | 5 min |
| 5 | [Troubleshooting](docs/05-troubleshooting.md) | as needed |
| 6 | [What's next, and a 5-question quiz](docs/06-whats-next-and-quiz.md) | 10 min |

## Repository layout

```
user-data/day3-userdata.sh   ← paste this into EC2 "User data" (installs everything)
app/website/                 ← the PHP website (index.php, lib.php, config.php, health.php)
app/tools/                   ← the move-to-RDS tool (migrate-to-rds.sh, migrate.php, schema.sql)
docs/                        ← the tutorials
images/                      ← diagram and screenshots
```

`day3-userdata.sh` contains the same files as `app/`, compressed into one block so the script fits EC2's 16 KB user-data limit. Read the code in `app/`; paste the script from `user-data/`.

## Your sign-in details

Your instructor gives you the **sign-in link**, **username** and **password** in class. They are not in this repository.

> This lab uses small, short-lived resources for learning. Never reuse lab passwords anywhere else, and always do the [cleanup](docs/04-cleanup.md) at the end.
