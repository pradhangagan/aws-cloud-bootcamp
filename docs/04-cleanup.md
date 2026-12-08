# 4. Cleanup: delete what you created (5 minutes)

Delete your resources before you leave. A forgotten database keeps costing money every hour, even when nobody uses it.

Check the region is **N. Virginia**, then go in this order:

- [ ] **1. RDS database:** RDS → Databases → select `db-N` → **Actions → Delete** →
  - untick **Create final snapshot**
  - untick **Retain automated backups**
  - tick the acknowledgement → type `delete me` → **Delete**
- [ ] **2. EC2 instance:** EC2 → Instances → select `web-N` (and `web-N-2` if you made one) → **Instance state → Terminate (delete) instance** → confirm.
- [ ] **3. Security groups** (after 1 and 2 are gone): EC2 → Security Groups → delete the groups you created (`launch-wizard-…`, `rds-ec2-…`, `ec2-rds-…`). Never delete `default`. If one refuses because another references it, delete the other first.
- [ ] **4. S3 buckets** (only if you created any for this lab): S3 → select your bucket → **Empty** → then **Delete**.

**Check:** EC2 → Instances shows your instance as *terminated*, and RDS → Databases shows yours as *deleting* or gone.

> Deleting your IAM user does not delete what you created. Your instructor also checks the whole account after the session.

Next: [5. Troubleshooting](05-troubleshooting.md) · [6. What's next and quiz](06-whats-next-and-quiz.md)
