# Additional info D: The lab IAM policy, explained

Every learner signs in as an IAM user in the group `bootcamp`. That group has one policy, [`instructor/bootcamp-lab-policy.json`](../instructor/bootcamp-lab-policy.json), which gives learners just enough access for this lab and blocks the expensive or risky things. It is a practical example of **least privilege**.

## How AWS decides: three rules

1. **Everything is denied by default.** A new IAM user can do nothing.
2. **An `Allow` opens a door**, for the listed actions, resources and conditions.
3. **An explicit `Deny` always wins**, even over an `Allow`.

So the policy first *allows* a broad set of actions, then *denies* the specific things we don't want.

## The seven statements

### 1. `LabServicesInNVirginiaOnly` (Allow)

```json
"Action": ["ec2:*", "s3:*", "rds:*", "ec2-instance-connect:SendSSHPublicKey", "ec2-instance-connect:OpenTunnel",
           "cloudwatch:Describe*", "cloudwatch:Get*", "cloudwatch:List*", "logs:Describe*", "logs:Get*",
           "pi:DescribeDimensionKeys", "pi:GetResourceMetrics"],
"Condition": { "StringEquals": { "aws:RequestedRegion": "us-east-1" } }
```

- **Allows** everything in EC2, S3 and RDS, plus EC2 Instance Connect (the browser terminal) and **read-only** monitoring graphs (CloudWatch, logs, RDS Performance Insights).
- **Only in US East (N. Virginia).** `aws:RequestedRegion` is the Region the request goes to. In any other Region there is no matching Allow, so the default deny applies, and learners see "not authorized" everywhere.

### 2. `GlobalReadsTheConsoleNeeds` (Allow)

Some console pages call global services that have no Region, so they need their own Allow:

| Action | Why the console needs it |
| --- | --- |
| `s3:ListAllMyBuckets`, `s3:GetBucketLocation` | The S3 bucket list |
| `iam:ListRoles`, `iam:ListInstanceProfiles`, `iam:GetRole` | Dropdowns in the EC2 and RDS launch pages (read only) |
| `iam:CreateServiceLinkedRole` | The first time RDS is used in an account, AWS creates its service-linked role |
| `kms:ListAliases`, `kms:DescribeKey` | Encryption key dropdowns |
| `sts:GetCallerIdentity` | Shows who you are signed in as |

No IAM *write* actions are allowed, so learners cannot create users, roles or policies.

### 3. `ChangeOwnPasswordOnFirstLogin` (Allow)

`iam:ChangePassword` only ever changes **the caller's own** password, so this is safe. It is needed when users must set a new password at first sign-in.

### 4. `OnlySmallEc2` (Deny)

```json
"Effect": "Deny", "Action": "ec2:RunInstances", "Resource": "arn:aws:ec2:*:*:instance/*",
"Condition": { "StringNotEquals": { "ec2:InstanceType": ["t2.micro", "t3.micro"] } }
```

- Any launch of an instance type **other than** `t2.micro` or `t3.micro` is denied.
- Why `Resource` is `instance/*`: `RunInstances` touches many resources (the instance, its volume, subnet, security group…), and only the **instance** resource has an instance type. Scoping the Deny to it keeps the rest of the launch working.

### 5. `OnlySmallRds` (Deny)

Creating or modifying a database is denied unless its class is `db.t3.micro` or `db.t4g.micro` (`rds:DatabaseClass`).

### 6. `NoMultiAzRds` (Deny)

Creating a **Multi-AZ** database (a standby copy in a second AZ, double the price) is denied (`rds:MultiAz` = `true`).

### 7. `BlockCostlyOrRiskyActions` (Deny)

| Denied action | Why |
| --- | --- |
| `ec2:PurchaseReservedInstancesOffering`, `rds:PurchaseReservedDBInstancesOffering`, `ec2:PurchaseHostReservation` | Long-term purchases: a one-click mistake can commit a year of spending |
| `ec2:AllocateHosts` | Dedicated hosts are billed per hour whether used or not |
| `ec2:RequestSpotFleet`, `ec2:CreateFleet` | Can launch many instances in one request |
| `ec2:CreateNatGateway` | Billed per hour plus per GB, easy to forget |
| `ec2:AllocateAddress` | Elastic IPs: limited per account, billed when unattached |
| `rds:CreateDBCluster` | Aurora clusters: bigger and costlier than this lab needs |
| `s3:PutAccountPublicAccessBlock` | Stops learners turning off the account-wide S3 public-access protection |

## What the policy does NOT do (be honest about the limits)

- **Learners can see and change each other's resources.** `ec2:*` and `rds:*` apply to every instance and database in the Region. Ask learners to use their own number in every name. Stricter isolation is possible with **tags** (attribute-based access control): allow changes only where `aws:ResourceTag/Owner` equals `${aws:username}`. It works, but the policy becomes much longer.
- **It does not cap how many** instances or databases there are. **Service quotas** do that ([Additional info A](extra-a-service-quotas.md)), plus a **budget alert**.
- **S3 is fully open in the Region,** including public buckets, because a static-website lab needs that.

## Adapting it for your own class

| You want | Change |
| --- | --- |
| Another Region | Replace `us-east-1` in statement 1 |
| Other sizes | Edit the lists in statements 4 and 5 |
| A load balancer / Auto Scaling lab | Add `elasticloadbalancing:*` and `autoscaling:*` to statement 1 |
| Learners to read IAM in the console | Add `iam:Get*` and `iam:List*` to statement 2 (still read only) |

Test changes before class with the **IAM Policy Simulator** (IAM → Policies → your policy → *Simulate*), or by signing in as a test user.

## Try it: an exercise for learners

1. Signed in as a lab user, start launching an instance and choose **`t3.large`**. Click **Launch instance**. What error appears?
2. Switch the Region to **Asia Pacific (Mumbai)** and open **EC2 → Instances**. What do you see?
3. Try to create a database with **Multi-AZ** enabled.

<details><summary>What happens, and why</summary>

1. *"You are not authorized to perform this operation … with an explicit deny in an identity-based policy"*: statement 4 (`OnlySmallEc2`).
2. "Not authorized" messages everywhere: there is no Allow for that Region (statement 1's condition), so the default deny applies.
3. Not authorized: statement 6 (`NoMultiAzRds`).

</details>

## The instructor files

| File | What it does |
| --- | --- |
| [`instructor/bootcamp-lab-policy.json`](../instructor/bootcamp-lab-policy.json) | This policy |
| [`instructor/setup-lab-users.sh`](../instructor/setup-lab-users.sh) | Creates `student1`…`studentN` in the `bootcamp` group with **random** temporary passwords that must be changed at first sign-in, writes `lab-users.csv`; `delete` removes them |
| [`instructor/bootcamp-loadtest.yaml`](../instructor/bootcamp-loadtest.yaml) | CloudFormation load test: 16 × (EC2 + RDS), each migrated automatically, to check capacity before a class. Delete the stack afterwards |

Back to the [README](../README.md)
