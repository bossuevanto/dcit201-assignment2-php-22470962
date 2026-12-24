# DCIT 201 Assignment 2 (PHP)

- Name: Evans Otoo
- Student ID: 22470962
- Repository: https://github.com/bossuevanto/dcit201-assignment2-php-22470962

Requires PHP 8.1 or later.

## Question 1: Encapsulation

Run: `cd q1-encapsulation` then `php index.php`

```
DCIT 201, 85: added
DCIT 203, 72: added
MATH 223, 64: added
DCIT 205, 120: rejected
DCIT 201, 90 (duplicate): rejected
dcit201, 70 (bad code): rejected
Courses: 3
Average: 73.67
DCIT 201 grade: A
DCIT 203 grade: B
MATH 223 grade: C
UGRC 210 grade: N/A
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

private controls who can access a property: only code inside the class. readonly means it cannot be changed once set. $studentId is public so others can read it, and readonly so it stays fixed. $scores is private because it must change only through addScore(), which checks each score.

## Question 2: Inheritance

Run: `cd q2-inheritance` then `php index.php`

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-08-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Tecno Spark (PH-001) - GHS 1,500.00 | Warranty: 12 months | Storage: 128 GB
FD-001 expired: No
FD-002 expired: Yes
After 10% discount: Tecno Spark (PH-001) - GHS 1,350.00 | Warranty: 12 months | Storage: 128 GB
Phone is a Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

SmartPhone can use $this->name because it is protected, so subclasses can access it. $sku is private to Product, so SmartPhone must use getSku().

Error from overriding getSku() in FoodItem:

```
[PASTE YOUR ERROR HERE]
```

getSku() is declared final in Product, so no subclass can override it.

## Question 3: Polymorphism

Run: `cd q3-polymorphism` then `php index.php`

```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

checkout() calls getName() and getFee() on whatever object it receives, and PHP runs that object's own version. To add a gift voucher, I would write a new class that implements PaymentMethod. checkout() and the existing classes would not change.

## Question 4: Abstraction

Run: `cd q4-abstraction` then `php index.php`

```
ID,Name,Score
22470001,Ama Mensah,85
22470002,Kofi Boateng,72
22470003,Efua Quaye,64
Records: 3 | Generated on 2026-12-24
Saved: output/lab_scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 22470001 | Ama Mensah | 85 |
| 22470002 | Kofi Boateng | 72 |
| 22470003 | Efua Quaye | 64 |

Records: 3 | Generated on 2026-12-24
Saved: output/lab_scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

export() is final so every report follows the same steps. formatHeader() and formatRow() are abstract because each format must write them differently. The interface states what an exporter can do, the abstract class holds the shared steps and data, and the trait adds reusable timestamp code.

## AI use

I used AI as a guide to understand concepts 