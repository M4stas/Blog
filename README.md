# Blog

## Required programs

- Git
- PHP 8.3 or newer and Composer
- Bun
- Docker with Docker Compose
- A code editor, such as VS Code (optional)

Laravel is installed by Composer as a project dependency.

### Windows (PowerShell)

```powershell
winget install --id Git.Git -e
winget install --id PHP.PHP.8.4 -e
winget install --id Composer.Composer -e
winget install --id Oven-sh.Bun -e
winget install --id Docker.DockerDesktop -e
winget install --id Microsoft.VisualStudioCode -e
```

Complete the installers, start Docker Desktop, and open a new terminal so `PATH` changes take effect.

### macOS (Homebrew)

```bash
brew install git php composer oven-sh/bun/bun
brew install --cask docker
```

### Arch Linux

```bash
sudo pacman -Syu git php composer bun docker docker-compose
sudo systemctl enable --now docker
```

### Ubuntu

```bash
sudo apt update
sudo apt install git php-cli php-mysql php-mbstring php-xml php-curl php-zip composer curl unzip docker.io docker-compose-v2
sudo systemctl enable --now docker
curl -fsSL https://bun.sh/install | bash
```

## Configure PHP extensions

Run `php --ini` to locate the loaded `php.ini` file and `php -m` to check enabled extensions. On Windows, copy `php.ini-development` to `php.ini` if no configuration file is loaded. Uncomment the required extensions by removing the leading `;`:

```ini
extension=curl
extension=fileinfo
extension=mbstring
extension=openssl
extension=pdo_mysql
extension=zip
```

Set `extension_dir = "ext"` in `php.ini` if needed on Windows.

## Setup

Clone the repository and enter the project directory:

```bash
git clone https://github.com/M4stas/Blog.git
cd Blog
```

Copy the environment file, install dependencies, and generate the application key:

```bash
cp .env.example .env
composer install
bun install
php artisan key:generate
```

In PowerShell, you can use `Copy-Item .env.example .env` instead of `cp`. The default `.env.example` matches the MariaDB container in `docker-compose.yml` on port `33062`.

Start the database container and run migrations (add `--seed` to generate sample posts):

```bash
docker compose up -d
php artisan migrate --seed
```

If migrations fail while MariaDB is still initializing, wait a few seconds and retry.

## Run the application

```bash
composer run dev
```

Open http://localhost:8000 in your browser. Keep this terminal running while developing. To stop the database container later, run `docker compose down`.

To build frontend assets for production:

```bash
bun run build
```
