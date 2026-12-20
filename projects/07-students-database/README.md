# Students Database

Add students, select those with grade above 5.00, rename specialty СИТ to КСТ, delete students below grade 3.00.

## Run locally

1. Start Apache and MySQL in XAMPP.
2. Place the project folder inside `htdocs`.
3. Adjust the local credentials in `create.php` and `config.php` if necessary.
4. Open `create.php` once to create the database and table, then `index.php`.
5. Enter five records manually using the form and test the operations.

## Sample input records (illustrative)

```text
FN001, Ivan, Ivanov, СИТ, 5.50
FN002, Maria, Petrova, КСТ, 5.80
FN003, Petar, Petrov, СИТ, 2.80
FN004, Anna, Dimitrova, СИТ, 4.90
FN005, Georgi, Georgiev, КСТ, 5.20
```

This is a local learning exercise with no authentication; do not expose it on a public server. Mutation buttons modify all matching rows, and pressing the same update button again applies the change again.
