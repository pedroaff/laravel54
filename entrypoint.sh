#!/bin/bash

# Install dependencies if vendor doesn't exist
if [ ! -d "/var/www/html/vendor" ]; then
    echo "Installing Composer dependencies..."
    cd /var/www/html
    composer install --no-interaction --prefer-dist --no-scripts --no-dev 2>&1
    echo "Generating autoload..."
    composer dump-autoload 2>&1
fi

# Start Apache
exec apache2-foreground

