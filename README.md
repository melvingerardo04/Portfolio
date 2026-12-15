# Melvin Gerardo | Portfolio

Personal developer portfolio built with **Laravel 13, Vue 3, MySQL and Docker**.
Content is stored in MySQL and served through `GET /api/portfolio`.

## Setup Instructions

1. **Required software:** Visual Studio Code, Docker Desktop, Ubuntu (WSL, from the Microsoft Store).
2. **Connect VS Code to WSL:** install the *Remote - WSL* extension, then `Ctrl + Shift + P` → *Remote-WSL: New Window* → Ubuntu.
3. **Open/clone this project** in VS Code.
4. **Start Docker and run the setup commands:**

```bash
docker compose up -d

chmod -R 777 storage
chmod -R 777 bootstrap

docker exec -it portfolio php artisan migrate --force
docker exec -it portfolio php artisan db:seed --force

npm install
npm run build
```

5. **Done.** Open http://localhost:8090

## Editing your content

All portfolio content (profile, projects, skills, experience) lives in
`database/seeders/PortfolioSeeder.php`. After editing, re-run:

```bash
docker exec -it portfolio php artisan db:seed --force
```

For live frontend development, use `npm run dev` instead of `npm run build`.

## Structure

| Path | Purpose |
| --- | --- |
| `app/Http/Controllers/PortfolioController.php` | Renders the page + JSON API |
| `app/Models/` | `Profile`, `Project`, `Skill`, `Experience` |
| `database/migrations/2026_12_15_000000_create_portfolio_tables.php` | Schema |
| `database/seeders/PortfolioSeeder.php` | **Your content** |
| `resources/js/App.vue`, `resources/js/components/` | Vue frontend |
| `resources/css/app.css` | Light theme styles |
| `docker-compose.yaml`, `dockerfile`, `nginx/` | Docker stack (app, nginx, MySQL) |

## Ports

- App: http://localhost:8090
- MySQL: `localhost:3317` (user `portfolio` / `secret`, db `portfolio`)
