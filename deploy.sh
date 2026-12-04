#!/bin/bash

# Colors for output
RED=\033[0;31m
GREEN=\033[0;32m
YELLOW=\033[0;33m
NC=\033[0m

function log() {
    echo -e "${YELLOW}[$(date +'%Y-%m-%d %H:%M:%S')] $1${NC}"
}

function error() {
    echo -e "${RED}[$(date +'%Y-%m-%d %H:%M:%S')] ERROR: $1${NC}"
    exit 1
}

# Check prerequisites
if ! command -v git &> /dev/null; then
    error "Git is not installed. Please install Git first."
fi

if ! command -v composer &> /dev/null; then
    error "Composer is not installed. Please install Composer first."
fi

# Check project directory
if [ ! -d ".git" ]; then
    error "This script must be run from the project root directory"
fi

# Check environment
ENVIRONMENT=$1
if [ -z "$ENVIRONMENT" ]; then
    error "Please specify an environment: staging or production"
fi

if [ "$ENVIRONMENT" != "staging" ] && [ "$ENVIRONMENT" != "production" ]; then
    error "Invalid environment. Must be either 'staging' or 'production'"
fi

# Check branch
CURRENT_BRANCH=$(git rev-parse --abbrev-ref HEAD)
if [ "$CURRENT_BRANCH" != "main" ]; then
    error "You must be on the main branch to deploy"
fi

# Update local repository
log "Updating local repository..."
git pull origin main || error "Failed to pull latest changes"

# Run composer install
log "Installing dependencies..."
composer install --no-dev --optimize-autoloader || error "Failed to install dependencies"

# Run database migrations
log "Running database migrations..."
php bin/migrate.php --environment=$ENVIRONMENT || error "Database migrations failed"

# Clear cache
log "Clearing cache..."
rm -rf cache/* || error "Failed to clear cache"

# Build assets
log "Building assets..."
npm install || error "Failed to install npm dependencies"
npm run build || error "Failed to build assets"

# Deploy to server
log "Deploying to $ENVIRONMENT..."

if [ "$ENVIRONMENT" = "staging" ]; then
    # Staging deployment
    rsync -avz --delete --exclude='.git' \
        --exclude='cache' \
        --exclude='logs' \
        --exclude='uploads' \
        --exclude='node_modules' \
        . staging@staging.thegables.co.sz:/var/www/thegables/staging
    
    # Restart PHP-FPM
    ssh staging@staging.thegables.co.sz 'sudo systemctl restart php-fpm'
    
    # Clear server cache
    ssh staging@staging.thegables.co.sz 'rm -rf /var/www/thegables/staging/cache/*'
    
    # Update permissions
    ssh staging@staging.thegables.co.sz 'chown -R www-data:www-data /var/www/thegables/staging'
fi

if [ "$ENVIRONMENT" = "production" ]; then
    # Production deployment
    rsync -avz --delete --exclude='.git' \
        --exclude='cache' \
        --exclude='logs' \
        --exclude='uploads' \
        --exclude='node_modules' \
        . production@thegables.co.sz:/var/www/thegables/production
    
    # Restart PHP-FPM
    ssh production@thegables.co.sz 'sudo systemctl restart php-fpm'
    
    # Clear server cache
    ssh production@thegables.co.sz 'rm -rf /var/www/thegables/production/cache/*'
    
    # Update permissions
    ssh production@thegables.co.sz 'chown -R www-data:www-data /var/www/thegables/production'
fi

# Push changes to remote
log "Pushing changes to remote..."
git push origin main || error "Failed to push changes"

# Show success message
log "${GREEN}Deployment to $ENVIRONMENT completed successfully!${NC}"
