# URL Shortener

A simple URL shortener web application built with **Laravel 11**, **MySQL 8**, and **Nginx**, fully containerised with **Docker**.
<img width="1861" height="870" alt="Screenshot 2026-03-11 230305" src="https://github.com/user-attachments/assets/a2e382b3-d168-4988-99e7-ecd4e63b96d2" />

## Requirements

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (includes Docker Compose)

## How to Run

### Step 1 — Install Docker

Download and install Docker Desktop from [https://www.docker.com/products/docker-desktop/](https://www.docker.com/products/docker-desktop/).

### Step 2 — Start the application

Open a terminal, navigate to the project folder, and run:

```bash
docker compose up
```

The first run will take a few minutes as Docker downloads images and installs dependencies. Subsequent runs will be much faster.

### Step 3 — Open your browser

Once you see the application is ready, open:

```
http://localhost:8080
```

That's it! No additional setup required.

## Features

- **Shorten URLs** — Paste any long URL and receive a 6-character short code
- **Redirect** — Visiting a short URL redirects to the original link (HTTP 302)
- **Click tracking** — Each visit increments the click counter
- **URL table** — The homepage lists all shortened URLs with ID, original URL, short URL, click count, and creation date
- **Validation** — Only valid URLs are accepted; empty values are rejected

## Tech Stack

| Layer       | Technology         |
|-------------|-------------------|
| Framework   | Laravel 11 (PHP 8.2) |
| Database    | MySQL 8           |
| Web Server  | Nginx             |
| Containers  | Docker + Compose  |

## Project Structure

```
url-shortener/
├── app/
│   ├── Http/Controllers/UrlController.php
│   ├── Models/Url.php
│   └── Providers/AppServiceProvider.php
├── bootstrap/
│   ├── app.php
│   └── providers.php
├── config/
│   ├── app.php
│   ├── cache.php
│   ├── database.php
│   ├── filesystems.php
│   ├── logging.php
│   ├── session.php
│   └── view.php
├── database/
│   └── migrations/
│       └── 2024_01_01_000000_create_urls_table.php
├── docker/
│   ├── entrypoint.sh
│   └── nginx/
│       └── default.conf
├── public/
│   └── index.php
├── resources/
│   └── views/
│       └── index.blade.php
├── routes/
│   └── web.php
├── docker-compose.yml
├── Dockerfile
└── README.md
```

## Stopping the Application

```bash
docker compose down
```

To also remove the database volume (all data):

```bash
docker compose down -v
```
