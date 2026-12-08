# Additional info A: Service Quotas

Service quotas are the reason a classroom shares instances, and the first thing to check before running this lab for a group. This page explains them for instructors (to teach) and for anyone running the lab in their own account.

## What a service quota is

Every AWS account has **service quotas**: the maximum amount of a resource you can use **at the same time, in one Region**. They protect you from accidental large bills, and protect AWS capacity from misuse.

Three things to remember:

1. **Per Region.** The limit in US East (N. Virginia) is separate from the limit in Asia Pacific (Mumbai).
2. **Running total, not a lifetime count.** Terminate something and its share is free again immediately.
3. **Adjustable (most of them).** You can ask AWS to raise them.

## The quotas this lab touches

| Quota | Service | Counts | AWS default* | Used by this lab |
| --- | --- | --- | --- | --- |
| Running On-Demand Standard (A, C, D, H, I, M, R, T, Z) instances | EC2 | **vCPUs** of all running instances added together | 5 vCPUs | 1 per `t2.micro`, 2 per `t3.micro` |
| DB instances | RDS | Number of databases | 40 (20 in ap-south-1, Mumbai) | 1 per learner |
| VPCs per Region | VPC | Number of VPCs | 5 | 0 (the lab uses the default VPC) |
| Elastic IP addresses | EC2 | Number of Elastic IPs | 5 | 0 |

\* Defaults change over time and some accounts are set lower or higher. Always check your **Applied** value.

### The EC2 vCPU quota is the one that bites

It counts **vCPUs**, not instances:

| Instance type | vCPUs | Instances that fit in 16 vCPUs |
| --- | --- | --- |
| `t2.micro` | 1 | 16 |
| `t3.micro` | 2 | 8 |
| `t3.small` | 2 | 8 |

That is why a classroom version of this lab uses `t2.micro`.

## Check your quotas

**Console:** Service Quotas → **AWS services** → **Amazon Elastic Compute Cloud (Amazon EC2)** → search `Running On-Demand Standard` → read **Applied account-level quota value** and **Utilization**. Do the same for **Amazon Relational Database Service (Amazon RDS)** → `DB instances`.

**CloudShell / AWS CLI:**

```bash
# EC2 vCPU quota (code L-1216C47A) in N. Virginia
aws service-quotas get-service-quota --service-code ec2 --quota-code L-1216C47A \
  --region us-east-1 --query 'Quota.Value'

# RDS DB instances quota
aws service-quotas list-service-quotas --service-code rds --region us-east-1 \
  --query "Quotas[?QuotaName=='DB instances'].Value"
```

## Plan a class from the quota

1. **Count what you need:** instances × vCPUs per instance, plus 1–2 spare and 1 for the instructor's demo.
2. **Compare with the applied quota.**
3. **Plan how many can run at once.** Each learner does every lab on their own, so each needs one instance for the length of the lab:

| Applied EC2 quota (vCPUs) | 40 learners on `t2.micro` |
| --- | --- |
| 5–8 | Run in waves of 4–6; others follow on screen, then take their turn |
| 16 | About 15 at once, 1 for the instructor demo: run in waves (finish, clean up, next group) |
| 24 | About 22 at once: two waves |
| 41 or more | Everyone at once, plus a demo |

## Ask for more

Console: Service Quotas → the quota → **Request increase at account level** → enter the **total** you want (not the extra amount) → **Request**.

- **Small increases** are often approved automatically within minutes.
- **Larger ones** open a support case and can take hours or days. AWS may approve part of it.
- **One open request at a time** per quota: a second request is refused until the first is closed.
- **Ask at least a week before a class.** Mention in the case that it is for a training session and how many learners will use it.

## New accounts: verification

Brand-new AWS accounts go through **verification** before some services work fully. Typical signs:

- CloudShell says *"Unable to create the environment. Your account verification is in progress."*
- EC2 quota is very low (1–5 vCPUs), and launches may fail with a validation message.

What helps: make sure the **payment method** is valid and verified (Billing → Payment preferences; the bank must allow international online payments). If it stays stuck after 24–48 hours, open a support case under **Account and billing**.

## What the learner sees at the limit

```
You have requested more vCPU capacity than your current limit of 16 of Running On-Demand Standard
(A, C, D, H, I, M, R, T, Z) instances allows for the instance bucket that the specified instance type belongs to.
```

Nothing is broken. Someone terminates an instance, or the quota is raised.

## Talking points for class (5 minutes)

- "AWS limits how much you can run at once, per Region. That protects you from a surprise bill."
- "The limit counts **vCPUs**, so the instance size matters: a `t2.micro` is 1, a `t3.micro` is 2."
- "Our shared account allows N vCPUs at once, so launch one instance, once, and tell the instructor if a launch fails."
- "Stopped or terminated instances don't count. Clean up and the capacity comes back."
- "In a real job you plan quotas before a launch, like booking a venue before an event."

Back to the [README](../README.md)
