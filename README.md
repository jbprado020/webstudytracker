# Study Tracker — PHP + MySQL (Simple CRUD)

This small app demonstrates Create, Read, Update, Delete operations with image upload using PHP and MySQL.

Setup

1. Place the files in a PHP-capable webserver folder (e.g., XAMPP `htdocs` or IIS site root).
2. Edit `db_connection.php` to adjust DB credentials if necessary.
3. Create database `study_db` (or another name) and update `db_connection.php` accordingly.
4. Run `create_table.php` once in the browser to create the `studies` table.

Usage

- Open `index.php` to view records.
- Use `+ New Study` to add a record and optionally upload an image.
- Edit or Delete records using the corresponding buttons.

Notes

- Uploaded images are stored in the `uploads/` directory. Max file size ~2MB. Allowed types: JPEG, PNG, GIF.
- This app uses `mysqli` with prepared statements.
