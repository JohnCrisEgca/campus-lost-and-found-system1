# Campus Found: Campus Lost and Found System

A PHP MVC web application where students report lost and found items, ask to claim them, and campus staff review the requests.

## Group members

| # | Name | Contribution |
|---|------|--------------|
| 1 | John Cris G. Egca | Database and connection, claims and staff desk, testing |
| 2 | Ryan M. Balinas | Home page and item board, reports (Create, Read, Update, Delete), MVC routes |
## Built with

- PHP 8.1 or newer (PDO MySQL and mbstring)
- MySQL or MariaDB
- HTML, CSS and Bootstrap 5.3.3
- A few lines of JavaScript for the "Are you sure?" messages

Bootstrap is saved inside `assets/bootstrap`, so the design works without internet.

## Features

- Report a lost or found item
- Attach an optional item photo to a report (JPG, PNG or WebP, up to 5 MB)
- Give staff a reporter contact address or phone number; it is not shown on public pages
- Search, filter and browse reports with page numbers
- View item details
- Claim a found item, or tell staff you found a lost one, with a required proof photo (JPG, PNG or WebP, up to 5 MB)
- Staff login, check the proof photo, approve or decline claims, edit and delete reports
- Staff dashboard statistics: pending claims, found reports this month, and the most reported category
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
app/core/uploads.php   Item and proof photo checks: type, size, saving and deleting
storage/proofs/        Saved proof photos (not uploaded to GitHub)
storage/items/         Saved item photos (not uploaded to GitHub)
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

**Already imported the database before the proof photo feature?** Import `database/add_proof_image.sql` once. It adds the `proof_image` column to `claims` and keeps your data. New installs do not need it.

**Already imported the database before item photos and reporter contacts?** Import `database/add_item_photo_and_reporter_contact.sql` once. It adds the new `item_photo` and `reporter_contact` columns while keeping existing reports. Existing reports will have no photo and a blank reporter contact until staff updates them. New installations get both columns from `database/lost_and_found.sql`.

The default database settings match XAMPP: host `127.0.0.1`, user `root`, empty password.

## Security and error handling

- Prepared statements against SQL injection
- Escaped output against XSS
- CSRF token on every form
- Hashed staff password
- Proof photos are checked by their real file contents, saved with random names, and shown only to signed-in staff
- Item photos are checked by their real file contents, saved with random names outside public storage, and served through the app; reporter contact is restricted to the staff desk
- Server-side checking of all inputs, with clear error messages
- Friendly pages for "not found" and database problems

## Testing

See [TESTING.md](TESTING.md) for the test cases and [DEMO_GUIDE.md](DEMO_GUIDE.md) for the presentation steps.
