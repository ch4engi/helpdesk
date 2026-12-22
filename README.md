# Relay IT Helpdesk

Relay is a PHP and MySQL ticketing system for a small IT support team. Employees submit issues, follow the conversation and reopen a ticket if a fix fails. An administrator manages the queue and records how each issue was resolved.

## How it works

| Employee | IT administrator |
| --- | --- |
| Submit an issue with a subject, category and description | Search tickets by number, subject or requester |
| View and reply to personal tickets | Filter the queue by status, priority or category |
| Review replies and status changes in order | Set priority, update status and document the fix |
| Reopen a resolved ticket by replying | Track open, in-progress and resolved counts |

Both views support light and dark themes. JavaScript saves the theme in the browser’s `localStorage` so the choice survives a refresh. The preference belongs to that browser profile.

## Run locally

Use PHP 8 or later with `mbstring` and `pdo_mysql`, plus a running MySQL or MariaDB server. No Composer or npm installation is required.

1. Download or clone the repository. Open the folder that contains `index.php`.
2. Start MySQL or MariaDB. With XAMPP on Windows, start **MySQL** in the control panel.
3. Check the database settings below. The first visit creates the `relay_helpdesk` database and tables if needed.
4. Run the development server from the project folder and leave the terminal open.

```sh
php -S 127.0.0.1:8000 -t .
```

For a Windows XAMPP installation in `C:\xampp`, this PowerShell command starts PHP with the two extensions Relay needs.

```powershell
C:\xampp\php\php.exe -n -d extension_dir=C:\xampp\php\ext -d extension=mbstring -d extension=pdo_mysql -S 127.0.0.1:8000 -t .
```

Open [Relay on localhost](http://127.0.0.1:8000/). Create the first administrator account and optionally include six fictional tickets. All later registrations create employee accounts. Press **Ctrl+C** in the terminal to stop the server.

### Database settings

The local defaults are host `127.0.0.1`, port `3306`, user `root` and a blank password. To override them, create a file named `config.local.php` alongside `index.php`. Return a PHP array with the settings you need. For example, to change the port only, use the following.

```php
<?php
return ['port' => 3307];
```

The supported keys are `host`, `port`, `user` and `password`. Keep local credentials in this ignored file. The database user needs permission to create the database and tables during setup. Timestamps use Malaysia time (UTC+8).

## Try the workflow

Keep the admin session open. In a private browser window, visit the same address and register an employee with a different email address. Refresh the relevant view after each change.

| Check | Expected result |
| --- | --- |
| Submit a hardware issue as the employee | The admin sees a new open ticket. Refreshing preserves its number. |
| Mark it **In progress** and reply as the admin | The employee sees the updated status and reply. |
| Try to resolve it without entering a fix | Relay requests a resolution note. |
| Add the fix and resolve the ticket | The employee can read the fix in the conversation. |
| Reply to the resolved ticket as the employee | The same ticket reopens with its history intact. |
| Open a sample reporter’s ticket URL as the employee | Relay displays **Ticket unavailable**. |
| Enable dark mode, refresh and open a ticket | The selected theme remains active. |

## Source guide

- [index.php](index.php) routes requests, checks sessions and selects a view.
- [Account logic](app/accounts.php) handles registration, password hashing and sign-in.
- [Ticket logic](app/tickets.php) limits employee queries to their own tickets and saves updates with their history in a transaction.
- [Database schema](app/schema.sql) defines the users, tickets and updates tables.
- [Views](views/), [CSS](assets/style.css) and [JavaScript](assets/app.js) render the screens, style the themes and filter the queue.

## Scope

Relay is a local development project. Use fictional test data. Git tracks the source and database schema. Accounts, ticket records and browser preferences stay on the machine where you created them.
