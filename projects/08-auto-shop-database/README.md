# Auto Shop Database

Add cars using a fuel-type radio group, select those made after 2015, discount Citroen cars by 10%, and delete those made before 2000.

## Run locally

1. Start Apache and MySQL in XAMPP.
2. Place the project folder inside `htdocs`.
3. Adjust the local credentials in `create.php` and `config.php` if necessary.
4. Open `create.php` once to create the database and table, then `index.php`.
5. Enter five records manually using the form and test the operations.

## Sample input records (illustrative)

```text
Citroen, C5, 2001, Diesel, 2500
BMW, X3, 2020, Diesel, 21000
Citroen, C3, 2019, Petrol, 9500
Toyota, Corolla, 2021, Hybrid, 18000
Ford, Fiesta, 1998, Petrol, 1000
```

This is a local learning exercise with no authentication; do not expose it on a public server. Mutation buttons modify all matching rows, and pressing the same update button again applies the change again.
