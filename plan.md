# Plan: MySQL 5.7 → 8.4

Target 8.4 LTS, not 8.0 (end of life since April 2026). MySQL can't upgrade 5.7
data files straight to 8.4, so don't just change the image tag: export the data
and import it into a new, empty 8.4 database.

## 1. Config changes

- [ ] `docker-compose.yaml` and `docker-compose.prod.yaml`: `image: mysql:8.4`
- [ ] Both compose files: change the db volume to `./.data/db84:/var/lib/mysql`
      (the old data in `.data/db` stays untouched as the rollback)
- [ ] `serverVersion=8.4.0` in `DATABASE_URL`: `src/.env`, `src/.env.test` and any
      env file on the server that overrides them

Deploy the cases changes separately, so if something breaks it's clear which
change caused it.

## 2. Rehearse locally

- [ ] Run the steps below locally, ideally with a copy of the production dump
      (use `docker-compose.yaml` instead of `docker-compose.prod.yaml`)
- [ ] Run the PHP tests

## 3. Production

Plan a few minutes of downtime. Start before deploying the config changes.

```bash
alias dc='docker compose -f docker-compose.prod.yaml'
```

- [ ] Check for extra databases or MySQL users. The new database only creates
      root and the app user from the env variables; move any others separately.

- [ ] Stop everything that writes to the database

  ```bash
  dc stop nginx php-fpm messenger
  ```

- [ ] Export, then check that the file ends with "Dump completed"

  ```bash
  dc exec -T db sh -c 'mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" --single-transaction --routines --triggers "$MYSQL_DATABASE"' > dumps/before-mysql84.sql
  tail -1 dumps/before-mysql84.sql
  ```

- [ ] Copy the dump off the server

- [ ] Stop 5.7

  ```bash
  dc stop db
  ```

- [ ] Deploy the config changes, without starting the whole site yet
      (`git pull` and env files only). Don't run `scripts/release.sh` before the
      import: it starts the site and runs the migrations on the empty database.

- [ ] Start 8.4 and wait until `dc ps` says healthy

  ```bash
  dc up -d db
  ```

- [ ] Import, then start the site

  ```bash
  dc exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' < dumps/before-mysql84.sql
  dc up -d
  dc exec php-fpm php bin/console cache:clear
  ```

## 4. Check

- [ ] Blog, cases, admin login, contact form
- [ ] `dc logs db php-fpm messenger` has no errors

## Rollback

Revert the config changes and run `dc up -d`: 5.7 starts again on `.data/db`.
Anything saved after the switch would be lost, so test before reopening the site.

Keep `.data/db` and the dump until you're sure everything works.
