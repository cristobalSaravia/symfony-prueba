# Symfony + Doctrine Command Cheat Sheet

## 🚀 Symfony CLI Basics
``` bash
symfony new my_project --webapp        # Create a new Symfony web application
symfony serve                          # Start the local development server
symfony serve -d                       # Run server in background (daemon mode)
symfony server:stop                    # Stop background server
symfony check:requirements             # Check PHP and environment configuration
symfony console                        # Shortcut for "php bin/console"
```

## 🧱 Project & Code Generation
``` bash
php bin/console make:controller NameController      # Generate a new controller
php bin/console make:entity EntityName              # Create a new Doctrine entity
php bin/console make:form FormTypeName              # Create a form class
php bin/console make:crud EntityName                # Generate CRUD for an entity
php bin/console make:command app:custom-command     # Create a custom console command
php bin/console make:service                       # Create a service class
php bin/console make:subscriber                    # Create an event subscriber
```
## ⚙️ Configuration & Caching
``` bash
php bin/console cache:clear                         # Clear cache
php bin/console cache:warmup                        # Warm up cache
php bin/console debug:router                        # List all routes
php bin/console debug:container                     # Inspect available services
php bin/console debug:config <bundle>               # Show config for a specific bundle
php bin/console about                               # Show basic project info

## 🧠 Doctrine ORM Basics
``` bash
composer require symfony/orm-pack                   # Install Doctrine ORM
composer require symfony/maker-bundle --dev         # Install MakerBundle (code generation)

php bin/console doctrine:database:create            # Create the database
php bin/console doctrine:database:drop --force      # Drop the database
php bin/console doctrine:schema:update --force      # Update DB schema directly (no migration)
php bin/console doctrine:schema:validate            # Validate mapping and schema
```
## 📦 Doctrine Migrations
``` bash
php bin/console make:migration                      # Generate a migration from entity changes
php bin/console doctrine:migrations:migrate         # Run pending migrations
php bin/console doctrine:migrations:status          # Show migration status
php bin/console doctrine:migrations:list            # List all migrations
php bin/console doctrine:migrations:diff            # Compare DB vs entity definitions
```
## 🧩 Doctrine Utilities
``` bash
php bin/console doctrine:query:sql "<SQL>"          # Run raw SQL query
php bin/console doctrine:query:dql "<DQL>"          # Run a DQL (Doctrine Query Language) query
php bin/console doctrine:mapping:info               # Show all mapped entities
php bin/console doctrine:cache:clear-metadata       # Clear Doctrine metadata cache
```
## 🧪 Testing & Debugging
``` bash
php bin/console debug:autowiring                   # Show available autowireable services
php bin/console lint:twig                          # Lint Twig templates
php bin/console lint:yaml config/                  # Lint YAML files
php bin/console lint:container                     # Validate service container
php bin/console router:match /path                  # Check which route matches a URL
```
## 🧰 Common Dev Shortcuts
``` bash
php bin/console make:user                          # Create a User entity for auth
php bin/console make:auth                          # Set up login form or API auth
php bin/console doctrine:fixtures:load             # Load seed data (DoctrineFixturesBundle)
php bin/console security:hash-password             # Hash a password manually
```
## 🧼 Maintenance
``` bash
composer dump-autoload                             # Rebuild class autoloader
composer install                                   # Install project dependencies
composer update                                    # Update dependencies
php bin/console doctrine:ensure-production-settings # Check Doctrine production config
```
