# WordPress + DDEV Setup Guide

This repo contains a reproducible WordPress environment powered by **DDEV + Docker + Composer**.  
Follow the steps below to get started.

---

## 🚀 Quick Start (for teammates)

1. Clone the repo:
   ```sh
   git clone git@github.com:your-username/my-wordpress-site.git
   cd my-wordpress-site
   ```

2. Start the environment:
   ```sh
   ddev start
   ```

3. Install WordPress config:
   ```sh
   ddev wp config create --dbname=db --dbuser=db --dbpass=db --dbhost=db --path=web
   ```

4. Run installation:
   ```sh
   ddev wp core install \
     --url="http://my-wordpress-site.ddev.site" \
     --title="My WordPress Site" \
     --admin_user=admin \
     --admin_password=admin \
     --admin_email=you@example.com \
     --path=web
   ```

5. Open the site:
   - 🌐 Frontend: [http://my-wordpress-site.ddev.site](http://my-wordpress-site.ddev.site)  
   - 🔑 Admin: [http://my-wordpress-site.ddev.site/wp-admin](http://my-wordpress-site.ddev.site/wp-admin)  

---

## 📖 Full Setup (from scratch)

### 1. Prerequisites
- [Docker Desktop](https://www.docker.com/products/docker-desktop/)
- [DDEV](https://ddev.readthedocs.io)

Install DDEV (macOS):
```sh
brew install ddev/ddev/ddev
```

---

### 2. Create Project
```sh
mkdir my-wordpress-site
cd my-wordpress-site
ddev config --project-type=wordpress --docroot=web
ddev start
```

---

### 3. Install WordPress
Inside the container:
```sh
ddev ssh
mkdir /var/www/html/tmpwp
cd /var/www/html/tmpwp
composer create-project johnpbloch/wordpress-core .
exit
```

Back on host:
```sh
rm -rf web/*
cp -r tmpwp/* web/
find tmpwp -maxdepth 1 -name ".*" ! -name "." ! -name ".." -exec cp -r {} web/ \;
rm -rf tmpwp
```

---

### 4. Configure WordPress
Inside the container:
```sh
ddev ssh
wp config create --dbname=db --dbuser=db --dbpass=db --dbhost=db --path=web
wp core install \
  --url="http://my-wordpress-site.ddev.site" \
  --title="My WordPress Site" \
  --admin_user=admin \
  --admin_password=admin \
  --admin_email=you@example.com \
  --path=web
```

---

### 5. Fix Uploads Permissions
```sh
mkdir -p web/wp-content/uploads
chmod -R 775 web/wp-content/uploads
```

---

### 6. Add `wp-cli.yml`
In the project root:
```yaml
path: web
```

---

### 7. GitHub Setup
Add a `.gitignore`:
```gitignore
# macOS
.DS_Store

# DDEV internals
.ddev/.global_commands/
.ddev/db_snapshots/

# WordPress core
web/wp-admin/
web/wp-includes/

# WordPress generated files
web/wp-content/cache/
web/wp-content/uploads/

# Composer
vendor/
composer.lock
```

Initialize Git:
```sh
git init
git add .
git commit -m "Initial WordPress+DDEV setup"
git branch -M main
git remote add origin git@github.com:your-username/my-wordpress-site.git
git push -u origin main
```

---

✅ You now have:
- WordPress running in DDEV  
- Clean Git repo (ignoring core & uploads)  
- Quick start for teammates to spin up instantly

