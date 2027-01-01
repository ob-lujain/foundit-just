# FoundIt JUST

FoundIt is a lost and found board for Jordan University of Science and Technology. Anyone can search active reports. Sign in to see the reporter's preferred contact detail, post an item, or manage your own reports.

## Install locally with XAMPP on Windows

1. Install XAMPP with Apache, PHP 8 or newer, and MariaDB (shown as MySQL in XAMPP). The app needs PHP extensions `pdo_mysql`, `mbstring` and `fileinfo`. Check with `C:\xampp\php\php.exe -m`. Enable missing extensions in `C:\xampp\php\php.ini` and restart Apache. Bootstrap loads from jsDelivr and needs internet access.
2. Download the PHP version from [GitHub](https://github.com/ob-lujain/foundit-just). Choose **backend-final** until it is merged into **main**. Extract the ZIP outside the web root. Copy the root PHP files and the `includes`, `css`, `js` and `images` folders into an empty `C:\xampp\htdocs\found_it_php` folder. Verify that `index.php` is directly inside it. Keep Git metadata and database scripts outside the served folder.
3. Start **Apache** and **MySQL** in the XAMPP Control Panel. Open [phpMyAdmin](http://localhost/phpmyadmin/) and select **Import** at the server level. Choose [database/schema.sql](database/schema.sql) from the extracted project and click **Import** or **Go**. Use an account with database and table creation privileges. The script creates `found_it` and two empty tables, `users` and `items`. Run it once on a fresh installation. If you already have a populated database, back it up and compare the schema before making changes.
4. Check the connection settings below. For a default local XAMPP installation no edits are needed. Restart Apache after changing settings.
5. Enable `file_uploads` in php.ini. Set `upload_max_filesize` to at least `2M` and `post_max_size` to a larger value such as `8M`. Allow Apache to create and write to `C:\xampp\found_it_photos`, or create it manually and grant Apache write access. Keep this folder outside `htdocs`. Photos are optional and limited to JPEG or PNG, 2 MiB and 20 megapixels.
6. Open [FoundIt](http://localhost/found_it_php/), register and log in. Submit a test report, check it in Explore Items, then mark it resolved in My Reports. It should disappear from public listings. No accounts or reports are supplied.

## Local settings

The app reads environment variables through PHP. To override a value, use Apache's `SetEnv` directive in a private local Apache configuration file outside the repository, for example `SetEnv FOUND_DB_PORT 3307`. Restart Apache. If you change the database name, update both database statements in a local copy of the schema before importing.

| Variable | Local default |
| --- | --- |
| FOUND_DB_HOST | 127.0.0.1 |
| FOUND_DB_PORT | 3306 |
| FOUND_DB_NAME | found_it |
| FOUND_DB_USER | root |
| FOUND_DB_PASSWORD | Empty |
| FOUND_UPLOAD_DIR | found_it_photos beside Apache's document root |

Use the default database account only on an isolated development machine. For shared deployments use a dedicated account with SELECT, INSERT, UPDATE and DELETE on the application database, a private password and HTTPS. Keep credentials, uploads and database exports out of Git.

If pages fail to load, check the Apache error log, database port and imported tables. For a custom Apache port, include it in both localhost URLs. If uploads fail, check the PHP limits and directory permissions.
