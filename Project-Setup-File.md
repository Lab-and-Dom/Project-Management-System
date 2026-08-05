# PROJECT MANAGEMENT SYSTEM - COMPLETE SETUP GUIDE

> Last Updated: 2026-08-05

------------------------------------------------------------------------

# TECHNOLOGY STACK

## Frontend

-   HTML
-   SCSS
-   JavaScript (ES6+)
-   React
-   Vite

## Backend

-   PHP
-   REST API
-   PDO PostgreSQL (`pdo_pgsql`)

## Infrastructure

-   Docker
-   Docker Compose

## Database

-   PostgreSQL 17
-   pgAdmin 4

## Version Control

-   Git
-   GitHub

------------------------------------------------------------------------

# REQUIRED SOFTWARE

## Git

Verify:

``` bash
git --version
```

------------------------------------------------------------------------

## Node.js (LTS)

Verify:

``` bash
node -v
npm -v
```

------------------------------------------------------------------------

## VS Code

Recommended Extensions:

-   Docker
-   PostgreSQL
-   GitLens
-   ESLint
-   Prettier
-   Error Lens
-   SCSS IntelliSense
-   ES7+ React Snippets

------------------------------------------------------------------------

## Docker Desktop

Verify:

``` bash
docker --version
docker compose version
```

Runs:

-   React
-   PHP
-   PostgreSQL

------------------------------------------------------------------------

## pgAdmin 4

Purpose:

Visual interface for PostgreSQL.

Connection:

``` text
Host: localhost
Port: 5432
Database: project_management_system
Username: admin
Password: admin123
```

------------------------------------------------------------------------

# PROJECT STRUCTURE

``` text
Project-Management-System/

backend/
frontend/

database/
├── 001_create_roles.sql
├── 002_create_users.sql
├── ...

docker-compose.yml
README.md
.gitignore
```

Each SQL file creates one database table.

------------------------------------------------------------------------

# DOCKER COMPOSE

The PostgreSQL service contains:

``` yaml
environment:
  POSTGRES_DB: project_management_system
  POSTGRES_USER: <configured in docker-compose-yml>
  POSTGRES_PASSWORD: <configured in docker-compose-yml>

volumes:
  - postgres_data:/var/lib/postgresql/data
  - ./database:/docker-entrypoint-initdb.d
```

The second volume tells PostgreSQL to execute every `.sql` file inside
the `database` folder **only the first time** the database is created.

------------------------------------------------------------------------

# DATABASE WORKFLOW

Current approach:

One SQL file per table.

Example:

``` text
001_create_roles.sql
002_create_users.sql
003_create_companies.sql
```

For now, foreign keys will be added after all tables are created.

------------------------------------------------------------------------

# FIRST PROJECT SETUP

Run:

``` bash
docker compose up -d --build
```

Docker will:

-   Build frontend
-   Build backend
-   Create PostgreSQL
-   Create the database
-   Execute every SQL file inside the `database` folder

------------------------------------------------------------------------

# DAILY WORKFLOW

## Only frontend/backend changed

``` bash
git pull
docker compose up -d --build
```

## Database schema changed

``` bash
git pull
docker compose down -v
docker compose up -d --build
```

`-v` deletes the PostgreSQL volume so Docker recreates the database from
the latest SQL files.

------------------------------------------------------------------------

# GIT WORKFLOW

Before work:

``` bash
git pull
```

After work:

``` bash
git add .
git commit -m "Meaningful message"
git push
```

------------------------------------------------------------------------

# IMPORTANT NOTES

-   PostgreSQL executes initialization SQL files **only once**.
-   SQL files run alphabetically.
-   Keep one SQL file per table.
-   During development it is fine to recreate the database.
-   Later the project will use migrations instead of deleting the
    database.

------------------------------------------------------------------------

# CURRENT STATUS

-   ✅ Docker configured
-   ✅ PostgreSQL running in Docker
-   ✅ pgAdmin connected
-   ✅ Automatic database initialization working
-   ✅ Users table created
-   ✅ Roles table created
-   ✅ New developers can clone the project and create the same database
    on first run
