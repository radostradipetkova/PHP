# Vehicle Parking

A standalone PHP exercise demonstrating abstract classes, inheritance, constructors, encapsulation, polymorphism, and arrays of objects.

## Exercise

- Define an abstract `Vehicle` class that stores the year of manufacture.
- Implement two subclasses: `Car` (sedan, cabrio, or wagon/kombi) and `Bus` (maximum passenger capacity).
- Calculate each parking fee: the car's year multiplied by 2 for sedans or cabrios and by 3 for wagons; the bus's year multiplied by its passenger capacity.
- Implement a capacity-limited `Parking` class with methods to append a vehicle, remove the last vehicle, and calculate the total fee.

## Run

Open the project through a PHP server (for example XAMPP) or run:

```sh
php -S localhost:8000 -t projects/01-vehicle-parking
```

Open http://localhost:8000.

## Example output

```text
90694
10094
```

The first number is the total fee for two cars and a bus; the second is the total after removing the bus. The example assumes valid vehicle types and positive values.
