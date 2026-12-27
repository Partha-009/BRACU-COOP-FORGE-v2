# Deploying BRACU-COOP-FORGE on Vercel

This folder is the Vercel version of the site. It runs PHP through the community
runtime `vercel-php` and keeps its data in **TiDB Cloud** (a free, MySQL-compatible database).

## What is different from the XAMPP version

| | XAMPP version | Vercel version (this folder) |
| --- | --- | --- |
| PHP pages | project root | `pages/`, run by the single function `api/index.php` |
| Routing | Apache | `vercel.json` sends every request to `api/index.php` |
| Database | MySQL on localhost | TiDB Cloud, settings from Environment Variables |
| Login sessions | PHP session files | `sessions` table in the database (`pages/session_db.php`) |

Vercel's Hobby plan allows at most 12 Serverless Functions per deployment, so the whole site runs as
one function (`api/index.php`). When you add a new page, put it in `pages/` and add its file name
to the `$pages` list in `api/index.php`.

## 1. Create the database (TiDB Cloud)

1. Sign up at tidbcloud.com and create a free **Starter** instance.
2. Open **SQL Editor** and run:
   ```sql
   create database bracu_coop;
   use bracu_coop;
   ```
3. Paste the whole of `database/bracu_coop_vercel.sql` and run it. 15 tables are created (the usual 14 + `sessions`).
4. Click **Connect** and note the **host**, **port**, **user** and **password**.

## 2. Deploy on Vercel

1. Push this repository to GitHub.
2. On vercel.com → **Add New → Project** → import the repository.
3. If this folder is inside the repo (for example `vercel/`), set **Root Directory** to that folder.
4. Under **Environment Variables** add:

   | Name | Value |
   | --- | --- |
   | `TIDB_HOST` | host from TiDB Connect |
   | `TIDB_PORT` | `4000` |
   | `TIDB_USER` | user from TiDB Connect (looks like `xxxx.root`) |
   | `TIDB_PASSWORD` | your TiDB password |
   | `TIDB_DATABASE` | `bracu_coop` |

5. Click **Deploy**. Every later `git push` redeploys the site.

## 3. Test

Open the Vercel URL and sign in (password `1234` for all sample accounts):

- Student: `partha@g.bracu.ac.bd`
- Employer: `hr@technova.com`
- Admin: `admin@bracu.ac.bd`

## Running this version on a laptop

With no Environment Variables set, `pages/DBconnect.php` falls back to `localhost` / `root` / no password,
so it also works with XAMPP if the `sessions` table exists in `bracu_coop`.
