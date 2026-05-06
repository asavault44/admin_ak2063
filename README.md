# AKADEMIYA2063 Admin Panel

A content management admin panel for the [AKADEMIYA2063](https://akademiya2063.org) website, built with CodeIgniter 3.x (PHP).

## Requirements

- [MAMP](https://www.mamp.info/) (Apache on port 8888, MySQL)
- PHP 7.x+
- MySQL database

## Local Setup

1. Clone the repository into your MAMP htdocs directory:
   ```
   /Applications/MAMP/htdocs/akademiya2063/admin_A2063
   ```

2. Create the MySQL database named `akademiyhtbabs6c` and import the SQL dump.

3. Configure the database connection in `application/config/database.php`:
   ```php
   'hostname' => 'localhost',
   'username' => 'akademiyhtbabs6c',
   'password' => '',
   'database' => 'akademiyhtbabs6c',
   ```

4. Set the base URL in `application/config/config.php`:
   ```php
   $config['base_url'] = 'http://localhost:8888/akademiya2063/admin_A2063';
   ```

5. Start MAMP and visit `http://localhost:8888/akademiya2063/admin_A2063/`

## Content Managed

- Blog posts
- Events
- Highlights
- Jobs
- Annual Reports
- Brochures
- Press Releases
- Media List
- Webinars
- COVID-19 Research Analysis
- Featured Content

## Tech Stack

- **Framework**: CodeIgniter 3.x
- **Authentication**: Ion Auth
- **UI**: Gentelella Admin Template (Bootstrap 3)
- **Rich Text Editor**: TinyMCE 6
- **Tables**: DataTables
- **Database**: MySQL (MySQLi driver)

## Bilingual Support

All content supports English and French (`_en` / `_fr` field variants).
