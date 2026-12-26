#!/bin/sh
# Starts the site on Mac or Linux:  sh start.sh
cd "$(dirname "$0")" || exit 1

for php in /Applications/XAMPP/xamppfiles/bin/php /opt/lampp/bin/php "$(command -v php)"; do
    if [ -x "$php" ]; then
        exec "$php" includes/launch.php
    fi
done

echo "PHP was not found. Install XAMPP first: https://www.apachefriends.org"
exit 1
