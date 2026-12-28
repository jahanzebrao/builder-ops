# Builder Ops

A website for a web audit and development service. Visitors ask for an audit of their site or order a plan, and each request is saved for follow-up.

## What it does

- Landing page that presents the service and its plans
- Audit form: the visitor enters a website address and an email
- Each request is validated and saved, and a confirmation email goes to the visitor with a copy to the site owner
- If the email fails, the request is still saved and the error is logged
- Order page for each plan, with the order details saved for follow-up

## Built with

Laravel 13, PHP 8.3+, Blade, Tailwind CSS 4, Vite, SQLite or MySQL

## Run it locally

```bash
git clone https://github.com/jahanzebrao/builder-ops.git
cd builder-ops
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm run build
php artisan serve
```

Then open http://localhost:8000.

Emails are written to `storage/logs/laravel.log` by default. Set the `MAIL_*` values in `.env` to send real ones.

## Still to do

- Admin dashboard for viewing requests, behind a login
- Online payment (orders are confirmed by hand for now)

## Author

Jahanzeb Akhtar, Laravel developer and founder of ZebCore Systems
