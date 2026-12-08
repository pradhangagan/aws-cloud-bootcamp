# AWS Cloud Bootcamp: From Static to Dynamic

Build your first full website on AWS. You start with a **monolith** (web server, app and database on one EC2 instance), then move the database to **Amazon RDS**, a managed database, without changing a single line of app code.

![Architecture: static site on S3, monolith on EC2, then EC2 + Amazon RDS](images/architecture.svg)

## Before you begin: service quotas

AWS limits how much each account can run **at the same time, per Region** (for example, a number of EC2 vCPUs). In a classroom everyone does every lab on their own, but the whole class shares one account's quota: launch **one** instance, **once**, and if a launch fails with a vCPU-limit error, tell the instructor instead of retrying. Read [Additional info A: Service Quotas](docs/extra-a-service-quotas.md) to understand why, and how to check and raise them.

**Doing this lab on your own, in your personal AWS account?** Start with [Additional info C: Run this lab in your own account](docs/extra-c-run-in-your-own-account.md).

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

## Slides

The session slides as a PDF: [slides/AWS-Cloud-Bootcamp-Slides.pdf](slides/AWS-Cloud-Bootcamp-Slides.pdf)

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

## Additional info

| | Guide | For |
| --- | --- | --- |
| A | [Service Quotas: limits, how to check and raise them, planning a class](docs/extra-a-service-quotas.md) | Instructors, and anyone whose launch fails with a vCPU error |
| B | [How the user data works, and why part of it looks scrambled](docs/extra-b-how-the-user-data-works.md) | The curious, and anyone changing the app |
| C | [Run this lab in your own AWS account](docs/extra-c-run-in-your-own-account.md) | Self-learners: setup, cost, cleanup |
| D | [The lab IAM policy, explained](docs/extra-d-iam-policy-explained.md) | Instructors setting up a class; anyone learning least privilege |

## Repository layout

```
user-data/bootcamp-userdata.sh   ← paste this into EC2 "User data" (installs everything)
app/website/                 ← the PHP website (index.php, lib.php, config.php, health.php)
app/tools/                   ← the move-to-RDS tool (migrate-to-rds.sh, migrate.php, schema.sql)
docs/                        ← the tutorials
instructor/                  ← for instructors: IAM policy, user setup script, 16-pair load test
images/                      ← diagram and screenshots
```

`bootcamp-userdata.sh` contains the same files as `app/`, compressed into one block so the script fits EC2's 16 KB user-data limit (it is not encrypted: see [Additional info B](docs/extra-b-how-the-user-data-works.md)). Read the code in `app/`; paste the script from `user-data/`.

## Your sign-in details

In a class, your instructor gives you the **sign-in link**, **username** and **password**. They are not in this repository. On your own, use your own account ([Additional info C](docs/extra-c-run-in-your-own-account.md)).

> This lab uses small, short-lived resources for learning. Never reuse lab passwords anywhere else, and always do the [cleanup](docs/04-cleanup.md) at the end.

## About

Created by **Gagan Pradhan**, AWS Community Builder. Questions or want to connect? Find me on [LinkedIn](https://www.linkedin.com/in/gaganpradhan/).
