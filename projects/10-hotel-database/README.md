# Hotel Database

Add rooms using drop-down lists, list available rooms sorted by price, mark a user-selected room occupied, and delete a room by number.

## Run locally

1. Start Apache and MySQL in XAMPP.
2. Place the project folder inside `htdocs`.
3. Adjust the local credentials in `create.php` and `config.php` if necessary.
4. Open `create.php` once to create the database and table, then `index.php`.
5. Enter five records manually using the form and test the operations.

## Sample input records (illustrative)

```text
101, Single, 60, 1, Free
102, Double, 90, 2, Occupied
103, Apartment, 160, 4, Free
104, Double, 85, 2, Free
105, Single, 65, 1, Occupied
```

This is a local learning exercise with no authentication; do not expose it on a public server. Mutation buttons modify all matching rows, and pressing the same update button again applies the change again.
