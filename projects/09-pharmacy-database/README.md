# Pharmacy Database

Add stock records, filter by a user-entered maximum price, add 20 units to matching medicine names, and delete zero-stock rows. Sample records are fictional and for programming practice only.

## Run locally

1. Start Apache and MySQL in XAMPP.
2. Place the project folder inside `htdocs`.
3. Adjust the local credentials in `create.php` and `config.php` if necessary.
4. Open `create.php` once to create the database and table, then `index.php`.
5. Enter five records manually using the form and test the operations.

## Sample input records (illustrative)

```text
Item A, Manufacturer A, 3.50, 20
Item B, Manufacturer B, 12.00, 0
Item C, Manufacturer C, 8.00, 10
Item D, Manufacturer A, 20.00, 5
Item E, Manufacturer B, 5.50, 0
```

This is a local learning exercise with no authentication; do not expose it on a public server. Mutation buttons modify all matching rows, and pressing the same update button again applies the change again.
