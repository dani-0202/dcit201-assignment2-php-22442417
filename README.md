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

## Question 2: Inheritance

### Output

```
Summaries
Jasmine Rice 5kg (FD-001) - GHS 120.00, Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, Expires: 2026-01-15
Electric Kettle (EL-001) - GHS 180.00, Warranty: 12 months
Galaxy A55 (PH-001) - GHS 3,500.00, Warranty: 24 months, Storage: 128GB

Expiry check (2026-12-28)
FD-001: not expired
FD-002: expired

Phone after 10% discount
Galaxy A55 (PH-001) - GHS 3,150.00, Warranty: 24 months, Storage: 128GB

Inheritance checks
SmartPhone instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Why SmartPhone can use $this->name but not $this->sku

`name` is `protected` in `Product`, so subclasses can access it. `sku` is `private`, so only code inside `Product` can access it directly. `SmartPhone` can still read it with `getSku()`.

### Overriding getSku()

```
Fatal error: Cannot override final method Product::getSku() in C:\Users\user\dcit201-assignment2-php-22442417\q2-inheritance\FoodItem.php on line 28
```

This happens because `getSku()` is declared `final` in `Product`, so no subclass may override it.

## Question 3: Polymorphism

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0.
```

### How checkout() gives different results

`checkout()` accepts any object that implements `PaymentMethod` and calls `getName()` and `getFee()` on it. Each class has its own version of these methods, so PHP runs the one belonging to the object passed in. The function never needs to check the type.

### Adding a gift voucher

I would add a new class, such as `GiftVoucher`, that implements `PaymentMethod` with its own `getName()` and `getFee()`, then create one where it is needed. I would not change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### Output

```
Student,Course,Score
Daniel Gyasi,DCIT 201,85
Ama Mensah,DCIT 201,78
Kofi Boateng,DCIT 201,66
Records: 3. Generated on 2026-12-28
Saved to output/lab-scores.csv

# Lab Scores

| Student | Course | Score |
| --- | --- | --- |
| Daniel Gyasi | DCIT 201 | 85 |
| Ama Mensah | DCIT 201 | 78 |
| Kofi Boateng | DCIT 201 | 66 |

Records: 3. Generated on 2026-12-28
Saved to output/lab-scores.md

Cannot instantiate abstract class ReportExporter
```

### Why export() is final but formatHeader() and formatRow() are abstract

`export()` is `final` because the steps (header, rows, footer) must be the same for every exporter, so no subclass may change them. `formatHeader()` and `formatRow()` are `abstract` because the formatting differs, so each subclass must provide its own.

### Interface, abstract class and trait

The interface `Exportable` states what an exporter must be able to do, and `saveReport()` depends only on it. The abstract class `ReportExporter` holds the shared data and steps, and cannot be instantiated. The trait `Timestampable` provides a reusable `stamp()` method that any class can use without inheriting from a particular parent.


## AI usage statement

I used Claude AI to:
- Write the test programs.
- help build up this README.
- Guided me step by step through setting up PhpStorm and using Git and GitHub.