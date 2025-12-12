#!/bin/bash

echo "Starting Laravel Staging Deployment..."

# Server details
FTP_HOST="82.197.80.67"
FTP_USER="u184574441.bztech"
FTP_PASS="wibNuzsuvgyv9tibsu!"
FTP_PORT="21"
REMOTE_DIR="/public_html"

# Local project directory
LOCAL_DIR="./"

echo "Step 1: Uploading files via FTP..."
lftp -e "
set ftp:ssl-allow no;
open ftp://$FTP_USER:$FTP_PASS@$FTP_HOST:$FTP_PORT;
cd $REMOTE_DIR;
mirror -R --delete --verbose $LOCAL_DIR .;
quit"