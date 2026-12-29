# DCIT 201 · Programming I · Assignment 2
University of Ghana, Department of Computer Science · First Semester 2026/2027

**Thaddeus Tagoe · 22487349** | [Public repository](https://github.com/ThaddeusHackz/dcit201-assignment2-php-22487349)

## Run
From the repository root, with PHP CLI 8.1 or newer (tested on 8.4.29):

```sh
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

Alternatively, enter a question folder and run `php index.php`. Q4 writes both files under `q4-abstraction/output/`. The demos use fixed dates so the output is reproducible.

## Q1 — Encapsulation
`private` controls **who** can access a property. `readonly` controls **whether it can be reassigned** after initialization. Anyone can read `studentId` to identify the record, but nobody can replace it. The scores must change as courses are added, so making them readonly would not work. Keeping them private forces callers through `addScore()`: a caller cannot bypass the range check or overwrite a course. A zero is a valid score, distinct from a missing course.

```text
Thaddeus Tagoe | empty average: 0
DCIT 201 (80): added
DCIT 202 (75.5): added
DCIT 203 (0): added
DCIT 204 (101): rejected
DCIT 201 (90): rejected
dcit201 (65): rejected
DCIT 205 (-1): rejected
Courses: 3 | average: 51.83
DCIT 201: 80 => A
DCIT 202: 75.5 => B+
DCIT 203: 0 => F
DCIT 204: missing => N/A
ID must contain exactly eight digits.
Name cannot be empty.
Direct score access blocked.
ID change blocked.
```

## Q2 — Inheritance
`SmartPhone` extends `ElectronicItem`, which extends `Product`. `Product` declares `$name` as protected, so a phone method can read `$this->name`. Only `Product` can directly read its private `$sku`; a phone calls the inherited `getSku()` instead. The phone also inherits `applyDiscount()`: one price change is reflected by every level of its summary. An item is still in date on its expiry date.

In a temporary copy, adding `public function getSku(): string { return "demo"; }` to `FoodItem` produced:

```text
PHP Fatal error:  Cannot override final method Product::getSku() in /tmp/q2-final-demo.php on line 23
```

`public` permits calling the method; `final` forbids replacing it in a subclass. PHP rejects the class declaration before the demo can run, so the invalid override is not in the working program.

```text
Milk (FD-001) - GHS 15.00 | expires 2026-12-28
Rice (FD-002) - GHS 120.00 | expires 2026-12-29
Radio (EL-001) - GHS 200.00 | warranty: 6 months
Phone (EL-002) - GHS 1000.00 | warranty: 12 months | storage: 128 GB
FD-001 on 2026-12-29: expired
FD-002 on 2026-12-29: not expired
Phone (EL-002) - GHS 900.00 | warranty: 12 months | storage: 128 GB
Product? yes | parent: ElectronicItem
Discount must be from 0 to 100.
Expected a real Y-m-d date.
```

## Q3 — Polymorphism
`checkout()` asks its `PaymentMethod` for a name and a fee. PHP selects the implementation belonging to the object passed in: for the same GHS 200, cash returns zero while the card returns five. A gift voucher would need a class implementing `getName()` and `getFee()`, and a voucher instance in the test array. Neither `checkout()` nor the existing payment classes need to change.

```text
GHS 200.00 | MTN Mobile Money | fee GHS 2.00 | total GHS 202.00
GHS 200.00 | Card ending 1234 | fee GHS 5.00 | total GHS 205.00
GHS 200.00 | Cash | fee GHS 0.00 | total GHS 200.00
GHS 200.00 | Bank transfer: Campus Bank | fee GHS 3.50 | total GHS 203.50
All fees: GHS 10.50
Phone must be ten digits starting with 0.
```

## Q4 — Abstraction
`Exportable` is the contract used by `saveReport()`: it requires export text and an extension, not a particular parent class. `ReportExporter` supplies shared state (title and date) and a working algorithm. Its final `export()` keeps the order header → rows → footer consistent. Its abstract `formatHeader()` and `formatRow()` require each concrete exporter to supply the formatting that the parent cannot choose. `Timestampable` is a trait: it contributes the reusable `stamp()` implementation without requiring another superclass or defining an exporter type.

```text
Student,Score
Ama,81
Kojo,74
Efua,90
Records: 3; Generated on 2026-12-29
Saved: output/scores.csv
# Lab scores

| Student | Score |
| --- | --- |
| Ama | 81 |
| Kojo | 74 |
| Efua | 90 |

Records: 3; Generated on 2026-12-29
Saved: output/scores.md
Cannot instantiate abstract class ReportExporter
```

## AI use
I used an AI assistant to write the PHP classes and CLI demonstrations, run the programs, prepare the explanations and publish the repository. The outputs above are from the CLI runs. The lab presentation is my responsibility.
