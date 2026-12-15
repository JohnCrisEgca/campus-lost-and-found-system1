# Campus Found: Campus Lost and Found System

A PHP MVC web application where students report lost and found items, ask to claim them, and campus staff review the requests.

## Group members

| # | Name | Contribution |
|---|------|--------------|
| 1 | John Cris G. Egca | Home page and item board, reports (Create, Read, Update, Delete), MVC routes |
| 2 | Ryan M. Balinas | Database and connection, claims and staff desk, testing |

## Built with

- PHP 8.1 or newer (PDO MySQL and mbstring)
- MySQL or MariaDB
- HTML, CSS and Bootstrap 5.3.3
- A few lines of JavaScript for the "Are you sure?" messages

Bootstrap is saved inside `assets/bootstrap`, so the design works without internet.

## Features

- Report a lost or found item
- Search, filter and browse reports with page numbers
- View item details
- Claim a found item, or tell staff you found a lost one
- Staff login, approve or decline claims, edit and delete reports
- Works on computers and phones

## CRUD operations

| Operation | Where in the system | Code |
|-----------|---------------------|------|
| Create | "Report an item" | `ItemController::store` → `ItemModel::create` |
| Read | Home page and "View details" | `ItemController::index`, `show` → `ItemModel::search`, `find` |
| Update | Staff desk, "Edit" | `ItemController::update` → `ItemModel::update` |
| Delete | Staff desk, "Delete" | `ItemController::destroy` → `ItemModel::delete` |

## Folder structure (MVC)

```
index.php              Front controller and list of routes
config/                Database connection and local settings
app/models/            Model: database queries (ItemModel, ClaimModel)
app/views/             View: HTML pages with Bootstrap
app/controllers/       Controller: handles requests (Item, Claim, Staff)
app/core/helpers.php   Small shared functions
assets/                CSS, JavaScript and Bootstrap
database/              SQL files
```

## How to run with XAMPP

1. Put this folder inside `C:\xampp\htdocs`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`, choose **Import**, and import `database/lost_and_found.sql`.
4. Optional: import `database/sample_data.sql` to get demo records. Import it only once.
5. Copy `config/local.example.php` and name the copy `config/local.php`.
6. Create the staff password hash (change `your-password`):

   ```sh
   C:\xampp\php\php.exe -r "echo password_hash('your-password', PASSWORD_DEFAULT);"
   ```

7. Paste the result into `STAFF_PASSWORD_HASH` in `config/local.php`. Keep the single quotes.
8. Open `http://localhost/campus-lost-and-found-system1/` (use your folder name if it is different).

The default database settings match XAMPP: host `127.0.0.1`, user `root`, empty password.

## Security and error handling

- Prepared statements against SQL injection
- Escaped output against XSS
- CSRF token on every form
- Hashed staff password
- Server-side checking of all inputs, with clear error messages
- Friendly pages for "not found" and database problems

## Testing

See [TESTING.md](TESTING.md) for the test cases and [DEMO_GUIDE.md](DEMO_GUIDE.md) for the presentation steps.
