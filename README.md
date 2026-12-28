# DCIT 201 Assignment 2: OOP Principles in PHP

**Name:** Daniel Gyasi  
**Student ID:** 22442417  
**Repository:** https://github.com/dani-0202/dcit201-assignment2-php-22442417

## How to run

From the top-level folder, open the question's folder and run `index.php`.

| Question | Commands |
|---|---|
| 1. Encapsulation | `cd q1-encapsulation` then `php index.php` |
| 2. Inheritance | `cd q2-inheritance` then `php index.php` |
| 3. Polymorphism | `cd q3-polymorphism` then `php index.php` |
| 4. Abstraction | `cd q4-abstraction` then `php index.php` |

## Question 1: Encapsulation

### Output

```
Record for Daniel Gyasi (22442417)

Valid scores
DCIT 201, 85: added
MATH 223, 72: added
STAT 221, 64: added

Invalid scores
Score above 100: rejected
Duplicate course: rejected
Bad course code: rejected

Courses: 3
Average: 73.67
DCIT 201 score: 85

Grades
DCIT 201: A
MATH 223: B
STAT 221: C
DCIT 205: N/A

Cases that should fail
Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Private scores: Cannot access private property StudentRecord::$scores
Readonly ID: Cannot modify readonly property StudentRecord::$studentId
```

### private vs readonly

`private` controls who can access a property: only code inside the class. The class can still change it.

`readonly` controls whether a property can change: once it is set, it cannot be modified.

`$studentId` is `public readonly` because other code needs to read it, but it must never change. `$scores` is `private` because it has to change when courses are added, but only through `addScore()`, which checks each entry.