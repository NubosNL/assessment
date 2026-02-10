# Assessment Setup

This project is a basic Symfony application designed for technical assessments. It provides a clean, ready-to-use development environment with all essential components configured.

## Prerequisites

Before you begin, ensure you have the following installed on your machine:

### 1. Docker Desktop

Docker is required to run the DDEV development environment.

**macOS:**
```bash
# Download and install from:
https://www.docker.com/products/docker-desktop/

# Or install via Homebrew:
brew install --cask docker
```

**Linux:**
```bash
# Follow the official installation guide:
https://docs.docker.com/engine/install/
```

**Windows:**
```bash
# Download and install from:
https://www.docker.com/products/docker-desktop/
```

After installation, start Docker Desktop and ensure it's running.

### 2. DDEV

DDEV is a Docker-based development environment that simplifies local development.

**macOS:**
```bash
brew install ddev/ddev/ddev
```

**Linux:**
```bash
# Install via script:
curl -fsSL https://ddev.com/install.sh | bash
```

**Windows:**
```bash
# Install via Chocolatey:
choco install ddev
```

For more installation options, visit: https://ddev.com/get-started/

## Getting Started

### 1. Clone and Start the Project

```bash
# Navigate to the project directory
cd assessment

# Start the DDEV environment
ddev start

# Install dependencies (if not already installed)
ddev composer install
```

### 2. Access the Application

Once started, the application is available at:

- **Main URL:** https://assessment.ddev.site
- **Alternative:** http://assessment.ddev.site

You can verify the setup by running:
```bash
ddev describe
```

## Project Setup Overview

This project includes a complete Symfony 7.4 (LTS) setup with the following components:

### Database (Doctrine)

- **Database Engine:** MySQL 8.0
- **Host Port:** 13306 (accessible from your local machine)
- **Credentials:**
  - Username: `db`
  - Password: `db`
  - Database: `db`

**Connect from your local machine:**
```bash
# Via DDEV command (recommended)
ddev mysql

# Or via standard MySQL client
mysql -h 127.0.0.1 -P 13306 -u db -pdb db
```

**Database configuration** is in `.env`:
```
DATABASE_URL="mysql://db:db@db:3306/db?serverVersion=8.0&charset=utf8mb4"
```

### Message Queue (Symfony Messenger)

The project uses Symfony Messenger with Doctrine transport for asynchronous message processing.

**Configuration:**
- **Transport:** Doctrine (database-backed)
- **Queues:**
  - `async` - For asynchronous messages
  - `failed` - For failed messages

**Working with Messenger:**

```bash
# Consume messages from the async queue
ddev exec bin/console messenger:consume async -vv

# Check queue statistics
ddev exec bin/console messenger:stats

# Process failed messages
ddev exec bin/console messenger:failed:retry
```

**Configuration files:**
- `config/packages/messenger.yaml` - Messenger configuration
- Email messages are automatically routed to the `async` queue

### Email Testing (Mailpit)

Mailpit is a local email testing tool that catches all outgoing emails.

**Access Mailpit UI:**
- **URL:** https://assessment.ddev.site:8026
- Or run: `ddev mailpit`

**Email configuration** in `.env`:
```
MAILER_DSN=smtp://127.0.0.1:1025
```

All emails sent by the application are caught by Mailpit and can be viewed in the web interface.

## Common Development Tasks

### Creating Entities

```bash
# Generate a new entity
ddev exec bin/console make:entity

# Create a migration
ddev exec bin/console make:migration

# Run migrations
ddev exec bin/console doctrine:migrations:migrate
```

### Creating Controllers

```bash
# Generate a new controller
ddev exec bin/console make:controller
```

### Creating Messages & Handlers

```bash
# Generate a new message and handler
ddev exec bin/console make:message

# The message will be in src/Message/
# The handler will be in src/MessageHandler/
```

### Running Tests

```bash
# Run PHPUnit tests
ddev exec bin/phpunit

# Run tests with coverage
ddev exec bin/phpunit --coverage-html coverage
```

### Clearing Cache

```bash
# Clear all caches
ddev exec bin/console cache:clear
```

## Project Structure

```
assessment/
├── config/              # Configuration files
│   ├── packages/        # Package-specific configuration
│   ├── routes/          # Routing configuration
│   └── services.yaml    # Service container configuration
├── migrations/          # Database migrations
├── public/              # Web root (index.php)
├── src/
│   ├── Controller/      # Your controllers
│   ├── Entity/          # Doctrine entities
│   ├── Message/         # Messenger messages
│   ├── MessageHandler/  # Messenger handlers
│   ├── Repository/      # Doctrine repositories
│   └── Kernel.php
├── templates/           # Twig templates
├── tests/              # Your tests
├── var/                # Cache, logs, sessions
└── .env                # Environment configuration
```

## Assessment Guidelines

### Your Task

You will be given specific requirements to implement. Use this setup as your foundation and build upon it.

### Best Practices

1. **Code Quality:**
   - Write clean, readable code
   - Follow Symfony best practices
   - Add meaningful comments where necessary

2. **Testing:**
   - Write tests for your functionality
   - Ensure existing tests pass

3. **Git:**
   - Make meaningful commits
   - Write clear commit messages
   - Use feature branches if implementing multiple features

4. **Documentation:**
   - Document any setup changes
   - Add docblocks to your classes and methods
   - Update this README if you add new components

### Useful Commands Reference

```bash
# DDEV commands
ddev start              # Start the environment
ddev stop               # Stop the environment
ddev restart            # Restart the environment
ddev ssh                # SSH into the web container
ddev logs               # View container logs
ddev describe           # Show project details

# Symfony console
ddev exec bin/console   # Access Symfony console
ddev exec bin/console list  # List all available commands

# Database
ddev mysql              # Open MySQL CLI
ddev export-db          # Export database
ddev import-db          # Import database

# Composer
ddev composer install   # Install dependencies
ddev composer require   # Add a new dependency
```

## Troubleshooting

### Port Conflicts

If you encounter port conflicts, you can change the ports in `.ddev/config.yaml`:

```yaml
host_db_port: "13306"  # Change this if port 13306 is already in use
```

After changing ports, restart DDEV:
```bash
ddev restart
```

### Docker Not Running

Ensure Docker Desktop is running before starting DDEV:
```bash
# Check Docker status
docker info

# Start Docker Desktop (macOS)
open -a Docker
```

### Clear DDEV Cache

If you experience issues, try:
```bash
ddev poweroff
ddev start
```

## Support & Resources

- **Symfony Documentation:** https://symfony.com/doc/current/index.html
- **DDEV Documentation:** https://ddev.readthedocs.io/
- **Doctrine Documentation:** https://www.doctrine-project.org/
- **Messenger Component:** https://symfony.com/doc/current/messenger.html

## Need Help?

If you encounter any issues during setup:

1. Check the DDEV logs: `ddev logs`
2. Verify Docker is running: `docker info`
3. Check if all services are up: `ddev describe`
4. Try restarting: `ddev restart`

Good luck with your assessment! 🚀
