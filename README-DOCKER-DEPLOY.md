# Docker, GitHub Actions, Docker Hub and Kali VM deployment

This is a CodeIgniter 4 / PHP 8.2 application. The Docker setup runs Apache + PHP for the web app and MySQL 8 as a separate service. Apache serves only the `public/` directory.

## What was added

- `Dockerfile` — builds the PHP/Apache application image.
- `docker-compose.yml` — runs the app and MySQL with a persistent database volume.
- `.dockerignore` — keeps local secrets, Git metadata and runtime files out of the image.
- `.env.example` — template for VM-specific settings. Keep the real `.env` private.
- `.github/workflows/ci.yml` — builds the image and pushes `latest` plus a commit-tagged image to Docker Hub.
- `.github/workflows/cd.yml` — deploys on a self-hosted GitHub Actions runner installed on your Kali VM.

## 1. Create GitHub and Docker Hub repositories

1. Create a GitHub repository, for example `student-portal`.
2. Create a Docker Hub repository named `student-portal`.
3. In GitHub, open **Settings → Secrets and variables → Actions → New repository secret**.
4. Add:
   - `DOCKERHUB_USERNAME` = your Docker Hub username
   - `DOCKERHUB_TOKEN` = a Docker Hub access token (create one in Docker Hub Account Settings → Personal access tokens). Do not use or paste your Docker Hub password into the workflow.

## 2. Push this project to GitHub

Extract this ZIP. Open a terminal in the extracted `student-3-dockerized` folder and run:

```bash
git init
git add .
git commit -m "Add application with Docker CI/CD"
git branch -M main
git remote add origin https://github.com/YOUR_GITHUB_USERNAME/YOUR_REPOSITORY.git
git push -u origin main
```

Replace the remote URL with your actual GitHub repository URL. The first push triggers the CI workflow. In GitHub, open **Actions** and wait for “Build and publish Docker image” to finish successfully.

## 3. Prepare Docker on Kali Linux VM

On Kali, install Docker Engine and the Compose plugin using the current Kali/Docker installation instructions. Then verify:

```bash
docker --version
docker compose version
```

Make sure Docker is running and your user can run Docker commands. If you add your user to the `docker` group, sign out and back in before testing.

## 4. Prepare the deployment folder on Kali

Clone your GitHub repository on the Kali VM:

```bash
git clone https://github.com/YOUR_GITHUB_USERNAME/YOUR_REPOSITORY.git
cd YOUR_REPOSITORY
cp .env.example .env
nano .env
```

Edit `.env`:
- Set `DOCKERHUB_USERNAME` to your Docker Hub username.
- Keep `IMAGE_NAME=student-portal` unless you changed the Docker Hub repository name.
- Set strong, unique values for `DB_PASSWORD` and `DB_ROOT_PASSWORD`.
- Set `APP_BASE_URL` to the URL you will use. For local VM testing, `http://localhost:8080/` is fine.

Do not commit `.env`. The repository `.gitignore` and `.dockerignore` exclude it.

## 5. Connect GitHub Actions to your Kali VM (self-hosted runner)

The CD workflow cannot directly reach a private VM behind your home/router network. This package uses a **self-hosted GitHub Actions runner** so the VM itself receives the deployment job.

1. In your GitHub repository, open **Settings → Actions → Runners → New self-hosted runner**.
2. Select Linux and follow GitHub's displayed commands on Kali exactly. GitHub provides a one-time registration token and commands specific to your repository; do not copy a token from anyone else.
3. Configure the runner with the custom label `kali` when prompted, or add that label in the runner configuration. Ensure its labels include `self-hosted`, `linux`, `x64`, and `kali`.
4. Install and start the runner as a service using the commands GitHub shows.
5. Keep the runner online. The CD workflow runs Docker Compose on this VM.

The runner account needs permission to run Docker commands and access the cloned deployment folder. Never run untrusted pull-request workflows on a self-hosted runner.

## 6. First deployment

On Kali, from the cloned repository directory, confirm `.env` exists, then run:

```bash
docker compose pull
docker compose up -d
docker compose ps
docker compose exec app php spark migrate --all
```

The CD workflow performs the pull, start and migration automatically after a successful CI run. The manual commands are useful for the first run and troubleshooting.

Open the app inside the VM at:

```text
http://localhost:8080
```

To access it from your host computer, use the Kali VM's IP address instead of `localhost`, for example `http://KALI_VM_IP:8080`. VMware networking must allow host-to-guest access (bridged networking or correctly configured port forwarding). Do not expose the database port publicly; only the web port is published.

## 7. Normal update process

Make code changes on your development computer, then:

```bash
git add .
git commit -m "Update application"
git push
```

GitHub Actions builds and pushes a new image. After CI succeeds, the CD workflow runs on the Kali VM, pulls the new image and restarts the app.

## Important notes / checks

- Your existing app config defaults to MySQL database `student_db`; the Compose setup supplies the database host `db` and credentials through container environment variables.
- The database data is stored in the named Docker volume `mysql_data`, so recreating the app container does not delete the database.
- The workflow runs `php spark migrate --all` on deployment. Review your migrations before using this against important data.
- If the GitHub Actions deploy job remains queued, check that the Kali runner is online and has all four required labels.
- If the site loads but reports a database connection error, check `docker compose logs db` and `docker compose logs app`, then verify the `.env` values.
- This setup is for learning/testing. Before public production use, configure HTTPS, backups, secure secrets, and a proper production hosting/network setup.
