#!/bin/bash
# Moves the Cloud Bootcamp Wall database from this EC2 instance to Amazon RDS.
# Run ON THE EC2 INSTANCE:   sudo bash /opt/bootcamp/migrate-to-rds.sh
set -euo pipefail
APP_DIR=${APP_DIR:-/var/www/html}
HELPERS=${HELPERS:-/opt/bootcamp}

echo "=== Move the database to Amazon RDS ==="
read -rp "RDS endpoint (e.g. student07-db.xxxx.us-east-1.rds.amazonaws.com): " RDS_HOST
read -rp "RDS master username [admin]: " RDS_USER
RDS_USER=${RDS_USER:-admin}
read -rsp "RDS master password: " RDS_PASS; echo
read -rp "Copy the existing messages to RDS? [Y/n] (press Enter for yes): " COPY
COPY=$(echo "${COPY:-y}" | tr '[:upper:]' '[:lower:]' | tr -d '[:space:]')
case "$COPY" in
  n|no) COPY=no;  echo "    OK: RDS will start empty." ;;
  *)    COPY=yes ;;
esac

APP_DIR="$APP_DIR" SCHEMA="$HELPERS/schema.sql" RDS_HOST="$RDS_HOST" RDS_USER="$RDS_USER" \
RDS_PASS="$RDS_PASS" COPY="$COPY" php "$HELPERS/migrate.php"

chown apache:apache "$APP_DIR/config.php" 2>/dev/null || true
chmod 640 "$APP_DIR/config.php"
echo
echo "Done! Refresh your website: the banner should now say 'EC2 + Amazon RDS'."
echo "Try:  sudo systemctl stop mariadb   -> the site keeps working, because the data is in RDS."
echo "Undo: sudo cp $APP_DIR/config.php.local $APP_DIR/config.php"
