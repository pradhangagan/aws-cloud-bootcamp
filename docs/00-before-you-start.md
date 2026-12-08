# 0. Before you start

## You need

- A laptop with **Chrome, Edge or Firefox**. Brave works too, but you must turn off Shields for your lab website (see below).
- In a class: your **sign-in link, username and password** from the instructor. On your own: see [Run this lab in your own account](extra-c-run-in-your-own-account.md).
- The file [`user-data/bootcamp-userdata.sh`](../user-data/bootcamp-userdata.sh) from this repository (open it, you will copy its text later).
- Helpful but not required: having launched an EC2 instance and hosted a static website on S3 before.

## Sign in

1. Open the **sign-in link** your instructor gives you. The account ID is already filled in.
2. Enter your **IAM username** (for example `studentN`) and **password** → **Sign in**.
3. Top-right corner: click the region name and choose **United States (N. Virginia) us-east-1**.

> **Always check the region.** The lab account only allows N. Virginia. In any other region you will see "You are not authorized" errors everywhere.

Some dashboard panels may say "You don't have permission". That is normal for a lab user; ignore it.

## You do every lab yourself

Every student does **every lab on their own**: you launch your own EC2 instance, create your own RDS database, and clean up both at the end.

The whole class shares one account, and the account can only run a limited number of EC2 vCPUs at once (the **service quota**). So:

- Launch **one** instance, **once**. If you need to relaunch, terminate the old one first.
- If a launch fails with a vCPU-limit error, **tell the instructor**: don't retry.

## Naming rules

Use **your own student number** as `N` in every name, so resources never clash:

| Resource | Name |
| --- | --- |
| EC2 instance | `web-N` (for example `web-7`) |
| RDS database | `db-N` (for example `db-7`) |
| RDS master username | `admin` |
| RDS master password | the password your instructor tells you |

## Two rules that save the whole class

1. **Launch only once.** The account can only run a limited number of instances at the same time. An extra instance can block another student.
2. **To relaunch, terminate first.** A terminated instance frees its place immediately.

## About the browser and `http://`

The lab website uses plain **HTTP** (not HTTPS). Always type the address yourself as `http://<public-ip>`.

- **Brave:** click the lion icon (Shields) next to the address bar → turn Shields **off** for the site → refresh.
- **Chrome** with "Always use secure connections" on: click "Continue to site" if asked, or use another browser.

Next: [1. Concepts](01-concepts.md)
