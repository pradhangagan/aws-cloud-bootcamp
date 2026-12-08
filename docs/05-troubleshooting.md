# 5. Troubleshooting

Most problems come from the wrong region, the browser forcing HTTPS, or opening the site too early.

## Sign-in and permissions

| Symptom | Likely cause | Fix |
| --- | --- | --- |
| "You are not authorized" / access denied everywhere | Wrong region | Top-right region menu → **N. Virginia** |
| Launch fails: not authorized for this instance type | Type other than `t2.micro` | Choose **t2.micro** |
| Launch fails: "You have requested more vCPU capacity than your current limit allows" | The class has used the account's instance limit | Tell your instructor; don't retry. Someone may need to terminate an extra instance |
| Dashboard panels say "no permission" | Normal for lab users | Ignore |

## The website does not open

| Symptom | Likely cause | Fix |
| --- | --- | --- |
| Loads forever, then "took too long to respond" | HTTP rule missing, or `https://` used | Security group must allow **HTTP 80 from 0.0.0.0/0**; type `http://` yourself |
| Works on another device but not in your browser | Brave Shields or "Always use secure connections" | Turn off Brave Shields for the site, or use Chrome/Edge/Firefox |
| "Connection refused" or an Apache test page | Install still running | Wait 2 minutes, refresh |
| Instance has no Public IPv4 address | Auto-assign public IP was off | Terminate and relaunch with **Auto-assign public IP = Enable** |
| Opening `172.31.x.x` | That is the **private** IP | Use the **Public IPv4 address** |

Check the server itself (EC2 Instance Connect):

```bash
sudo tail -20 /var/log/bootcamp-setup.log   # must end with BOOTCAMP SETUP COMPLETE
systemctl is-active httpd mariadb           # both: active
curl -s localhost | head -5                 # shows the page's HTML
```

If all three look good, the server is fine and the problem is the security group, the IP, or the browser.

## RDS and the migration tool

| Symptom | Likely cause | Fix |
| --- | --- | --- |
| RDS create fails: not authorized | Multi-AZ, a bigger class, or Enhanced Monitoring selected | **Single-AZ**, **db.t3.micro**, untick **Enhanced Monitoring** |
| `ls /opt/bootcamp` → No such file | You are in CloudShell or on the wrong instance | Connect to **your** `web-N` with EC2 Instance Connect |
| Migration: Access denied for user 'admin' | Wrong password | Run the tool again; nothing was changed |
| Migration: connection timed out | RDS not *Available* yet, or no security-group link | Wait for *Available*; recreate with **Connect to an EC2 compute resource** → your `web-N` |
| Green banner, but old messages missing | Answered **n** to the copy question, or MariaDB was stopped first | Run the [recovery](#recover-missing-messages) below |
| Red banner after migrating | Endpoint typo, or RDS stopped/deleted | Undo (below), then rerun the tool |

### Recover missing messages

```bash
sudo systemctl start mariadb
sudo cp /var/www/html/config.php.local /var/www/html/config.php
sudo bash /opt/bootcamp/migrate-to-rds.sh     # answer Y to the copy question
```

### Undo the migration

```bash
sudo cp /var/www/html/config.php.local /var/www/html/config.php
sudo systemctl start mariadb
```
