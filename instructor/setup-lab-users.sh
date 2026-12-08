#!/usr/bin/env bash
# AWS Cloud Bootcamp - instructor tool: create (or delete) IAM users for a class.
#
# Creates student1..studentN in the group "bootcamp" with the policy in bootcamp-lab-policy.json.
# Each user gets a RANDOM temporary password and must set a new one at first sign-in.
# Writes lab-users.csv (username, temporary password, sign-in URL) to hand out, then delete.
#
# Run in AWS CloudShell (as an administrator) with bootcamp-lab-policy.json in the same folder:
#   bash setup-lab-users.sh            # create 40 users
#   COUNT=25 bash setup-lab-users.sh   # create 25 users
#   bash setup-lab-users.sh delete     # after the class: remove users, group and policy
#
# The policy only allows us-east-1. To use another Region, edit "aws:RequestedRegion"
# in bootcamp-lab-policy.json before running.
# Deleting users does NOT delete what they created (EC2, RDS, S3): clean those up first.
set -euo pipefail

COUNT="${COUNT:-40}"
PREFIX="${PREFIX:-student}"
GROUP="bootcamp"
POLICY_NAME="bootcamp-lab-policy"
POLICY_FILE="bootcamp-lab-policy.json"
OUT="lab-users.csv"

ACCOUNT_ID=$(aws sts get-caller-identity --query Account --output text)
POLICY_ARN="arn:aws:iam::${ACCOUNT_ID}:policy/${POLICY_NAME}"
SIGNIN_URL="https://${ACCOUNT_ID}.signin.aws.amazon.com/console"

if [[ "${1:-}" == "delete" ]]; then
  for i in $(seq 1 "$COUNT"); do
    U="${PREFIX}${i}"
    aws iam remove-user-from-group --user-name "$U" --group-name "$GROUP" 2>/dev/null || true
    aws iam delete-login-profile --user-name "$U" 2>/dev/null || true
    aws iam delete-user --user-name "$U" 2>/dev/null && echo "deleted $U" || true
  done
  aws iam detach-group-policy --group-name "$GROUP" --policy-arn "$POLICY_ARN" 2>/dev/null || true
  aws iam delete-group --group-name "$GROUP" 2>/dev/null || true
  aws iam delete-policy --policy-arn "$POLICY_ARN" 2>/dev/null || true
  rm -f "$OUT"
  echo "Done. Resources students created (EC2, RDS, S3) must be deleted separately."
  exit 0
fi

[[ -f "$POLICY_FILE" ]] || { echo "Missing $POLICY_FILE in this folder"; exit 1; }

# Random passwords like "Aws-3f9a1c2e-Lab07" meet AWS's default rules
# (8+ characters, at least 3 of: uppercase, lowercase, numbers, symbols).
# If your account has a stricter custom password policy, user creation will say so.
if aws iam get-account-password-policy >/dev/null 2>&1; then
  echo "Account has a custom password policy: leaving it unchanged."
fi

echo "Creating policy and group '$GROUP'..."
aws iam create-policy --policy-name "$POLICY_NAME" \
  --policy-document "file://${POLICY_FILE}" >/dev/null 2>&1 || echo "  policy exists, reusing"
aws iam create-group --group-name "$GROUP" >/dev/null 2>&1 || echo "  group exists, reusing"
aws iam attach-group-policy --group-name "$GROUP" --policy-arn "$POLICY_ARN"

echo "username,temporary_password,signin_url" > "$OUT"
for i in $(seq 1 "$COUNT"); do
  U="${PREFIX}${i}"
  PW="Aws-$(openssl rand -hex 4)-Lab$(printf '%02d' "$i")"
  if aws iam get-user --user-name "$U" >/dev/null 2>&1; then
    echo "  $U already exists: resetting its password and group"
    aws iam update-login-profile --user-name "$U" --password "$PW" --password-reset-required >/dev/null 2>&1 \
      || aws iam create-login-profile --user-name "$U" --password "$PW" --password-reset-required >/dev/null
  else
    aws iam create-user --user-name "$U" --tags Key=Purpose,Value=bootcamp >/dev/null
    aws iam create-login-profile --user-name "$U" --password "$PW" --password-reset-required >/dev/null
    echo "  created $U"
  fi
  aws iam add-user-to-group --user-name "$U" --group-name "$GROUP"
  echo "${U},${PW},${SIGNIN_URL}" >> "$OUT"
done

echo
echo "Done: $COUNT users in group '$GROUP'. Sign-in URL: $SIGNIN_URL"
echo "Download $OUT (CloudShell: Actions > Download file), hand out one row per student, then: rm $OUT"
echo "After the class: bash setup-lab-users.sh delete"
