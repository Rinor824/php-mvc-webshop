# PHP MVC Webshop

A small online shop for gaming accessories, written in plain PHP with a self-built MVC architecture and a MariaDB database. The whole environment runs in Docker.

## Features
- **Order page**: customers pick articles and place orders
- **Customer page**: customers follow the status of their orders
- **Warehouse page**: staff update the status of incoming orders
- **Shipping page**: staff mark orders as shipped

## Architecture
- `src/Praktikum/App/Core`: router, base controller and base model
- `src/Praktikum/App/Controller`: one controller per page
- `src/Praktikum/App/Model`: database access for articles and orders
- `src/Praktikum/App/View`: templates and shared partials

## Tech stack
PHP · MariaDB · HTML/CSS · JavaScript · Apache · Docker Compose

## Getting started
```bash
docker compose up -d
```
Then open http://localhost/Praktikum. More details in [DOCKER_SETUP.md](DOCKER_SETUP.md).

---
Team project (2 students) from the course *Web Application Development (EWA)* at Darmstadt University of Applied Sciences. The Docker setup, lecture demos and base framework were provided by the course.
