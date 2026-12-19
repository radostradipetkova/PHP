# Books Database

PHP/MySQLi CRUD exercise based on Lab 10. Includes a database named `info_books`, a `books` table, an HTML form for adding books, a table of records, and two fixed operations: changing the publisher from Anubis to Prosveta and removing all books published by Prosveta.

## Run locally

1. Start Apache and MySQL in XAMPP.
2. Place the project folder inside `htdocs`.
3. If necessary, change the local database credentials in `create.php` and `config.php`.
4. Open `create.php` once to initialize the database and table.
5. Open `index.php`, add five sample books through the input form, then try the update and delete operations.

Do not use the example root credentials or expose this unauthenticated exercise to a public server. The fixed update and deletion affect all matching rows.

## Sample records for manual entry

| Title | Author | Publisher | Year |
| --- | --- | --- | --- |
| Разкази | Елин Пелин | Анубис | 2014 |
| Железният светилник | Димитър Талев | Архимед | 2003 |
| Под игото | Иван Вазов | Изгрев | 1998 |
| Пет приказки | Валери Петров | Анубис | 1965 |
| Приказки | Ангел Каралийчев | Просвета | 2010 |

These are illustrative exercise data, not verified bibliographic records. After updating the first and fourth books, three rows should match Prosveta and be removed by the delete operation, leaving two books.

The insertion uses a prepared statement, and the update/delete operations use confirmation POST forms. `table.php` and `list.php` contain shared output code.
