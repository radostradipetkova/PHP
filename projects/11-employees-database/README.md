# Employees Database

Add employees; select those with over five years' experience and salary above 1500; raise IT salaries by 15%; delete an employee by ID.

## Run locally

1. Start Apache and MySQL in XAMPP.
2. Place the project folder inside `htdocs`.
3. Adjust the local credentials in `create.php` and `config.php` if necessary.
4. Open `create.php` once to create the database and table, then `index.php`.
5. Enter five records manually using the form and test the operations.

## Sample input records (illustrative)

```text
Ivan, Ivanov, IT, 2000, 7
Maria, Petrova, HR, 1400, 6
Peter, Petrov, IT, 1700, 3
Anna, Dimitrova, Sales, 1800, 8
Georgi, Georgiev, IT, 2500, 9
```

This is a local learning exercise with no authentication; do not expose it on a public server. Mutation buttons modify all matching rows, and pressing the same update button again applies the change again.
