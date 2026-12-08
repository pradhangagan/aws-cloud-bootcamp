# Additional info C: Run this lab in your own AWS account

Not in a class? You can do the whole lab alone in your own AWS account in about 90 minutes, for well under 1 US dollar if you clean up straight away.

## 1. Account

- **New to AWS:** sign up at aws.amazon.com. New accounts choose a **Free plan** or a **Paid plan**; new customers get **Free Tier credits** that cover a lab like this many times over. A valid payment method is required either way.
- **Brand-new account?** Expect a short **verification** period (see [Service Quotas](extra-a-service-quotas.md#new-accounts-verification)). If CloudShell or EC2 complains, check that your payment method is verified.
- **Don't work as root.** Sign in as root once, create an IAM user (or IAM Identity Center user) with administrator access, enable MFA on root, then use that user.

## 2. Safety net: a budget alert (2 minutes)

Billing and Cost Management → **Budgets** → **Create budget** → **Use a template** → **Monthly cost budget** → amount **$5** → your email → **Create budget**. You'll get an email if anything is left running.

## 3. Choose a Region and check quotas

- Use **US East (N. Virginia) us-east-1** to match the screenshots, or any Region near you. Stay in the same Region for every step.
- You need **1 instance** and **1 database**, so the default quotas are enough. If a launch fails with a vCPU error, see [Service Quotas](extra-a-service-quotas.md).

## 4. Differences from the classroom version

| Classroom | Your own account |
| --- | --- |
| Instructor gives you a sign-in link and user | Use your own IAM admin user |
| Work in teams, one instance per team | Work alone: you are Launcher, DB builder and Tester |
| Instance type must be `t2.micro` | `t3.micro` is fine too. Pick one marked **Free tier eligible** |
| RDS class `db.t3.micro` | `db.t3.micro` or `db.t4g.micro`, whichever the **Free tier** template offers |
| Name `web-N` / `db-N` | Any name, e.g. `web-1` / `db-1` |
| RDS password from the instructor | Choose your own (8+ characters, no `/`, `"`, `@` or spaces) |
| Instructor checks the account afterwards | **You** must do the cleanup |

Then follow the tutorials in order: [Lab 1](02-lab1-monolith-on-ec2.md) → [Lab 2](03-lab2-move-to-rds.md) → [Cleanup](04-cleanup.md).

## 5. What it costs

Approximate on-demand prices in us-east-1 (check the AWS Pricing Calculator for your Region):

| Resource | Approx. price | 2 hours |
| --- | --- | --- |
| EC2 `t2.micro` / `t3.micro` | about $0.01 per hour | about $0.02 |
| Public IPv4 address on the instance | about $0.005 per hour | about $0.01 |
| RDS `db.t3.micro` + 20 GB storage | about $0.02 per hour | about $0.04 |
| **Total** | | **under $0.10** |

Free Tier credits usually cover this completely. Costs only become real if you **forget to delete** things: an RDS database left running is roughly $12–15 a month.

## 6. Clean up (do not skip)

Follow [Cleanup](04-cleanup.md), then double-check:

- [ ] **EC2 → Instances:** nothing *Running* or *Stopped*
- [ ] **RDS → Databases:** nothing listed (or only *Deleting*)
- [ ] **EC2 → Volumes:** nothing *Available*
- [ ] **RDS → Snapshots** and **EC2 → Snapshots:** no manual snapshots
- [ ] The next day: **Billing → Bills** shows no growing EC2 or RDS charges

## 7. Going further on your own

- Put two instances behind an **Application Load Balancer** pointing at the same RDS database.
- Turn the launch into an **Auto Scaling group** with a launch template that uses this user data.
- Store the database password in **AWS Secrets Manager** instead of `config.php`.
- Rebuild the whole lab as **CloudFormation** so one click creates it and one click deletes it.

Back to the [README](../README.md)
