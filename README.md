# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

- **Name:** Julius Epiphane Sessi
- **Student ID:** 22456462
- **Repository:** https://github.com/iamsessijulius-afk/dcit201-assignment2-php-22456462

## How to run

PHP 8.1 or newer is needed, because the code uses enums and readonly properties. Run each block from the top folder of the repository.

```
cd q1-encapsulation
php index.php
```

```
cd q2-inheritance
php index.php
```

```
cd q3-polymorphism
php index.php
```

```
cd q4-abstraction
php index.php
```

Question 4 saves its files in `q4-abstraction/output` when it is run from inside its own folder.

## Question 1: Encapsulation

### Output

```
Name (trimmed): [Ama Mensah]
Student ID: 10987654
Average with no scores: 0
--- Valid scores ---
DCIT 201, 85: true
DCIT 203, 72.5: true
MATH 223, 58: true
STAT 221, 40: true
--- Rejected scores ---
DCIT 205, 120 (above 100): false
DCIT 205, -5 (below 0): false
DCIT 201, 90 (duplicate): false
dcit201, 70 (bad format): false
--- Results ---
Courses: 4
Average: 63.88
Score in DCIT 201: 85
Grade in DCIT 201: A
Grade in DCIT 203: B
Grade in MATH 223: D+
Grade in STAT 221: F
Grade in DCIT 205: N/A
--- Errors caught ---
Empty name: Name cannot be empty
Bad ID: Student ID must be exactly 8 digits
Reading $scores: Cannot access private property StudentRecord::$scores
Changing $studentId: Cannot modify readonly property StudentRecord::$studentId
```

### The difference between private and readonly

`private` controls who can use a property: only code inside the same class can read or change it. `readonly` controls how often it can be set: it gets a value once, inside the class, and can never be changed after that, even by the class itself.

### Why $studentId is public and readonly while $scores is private

Other code often needs to read the student ID, and reading it does no harm. `public` allows the reading and `readonly` stops any change, so no getter is needed.

`$scores` has to change each time a course is added, so it cannot be `readonly`. It is `private` so that the only way to add a score is `addScore()`, which checks the course code, the range and duplicates. If it were public, any code could write `$record->scores['abc'] = 500;`.

### Notes

- Scores can have decimals, so a score between two bands gets the lower grade. For example, 79.5 is a B+ because it is below 80.

## Question 2: Inheritance

### Output

```
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-08-31
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-12-01
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Campus Phone X (SP-001) - GHS 2500.00 | Warranty: 24 months | Storage: 128GB
--- Expiry check on 2026-12-27 ---
Rice expired: No
Milk expired: Yes
--- 10% discount on the phone ---
Campus Phone X (SP-001) - GHS 2250.00 | Warranty: 24 months | Storage: 128GB
SKU: SP-001
Price: GHS 2250.00
--- Invalid discount ---
Caught: Discount must be between 0 and 100
--- Class relationships ---
SmartPhone is a Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is `protected` in `Product`, so `Product` and all of its subclasses can use it, including `SmartPhone` two levels down. `$sku` is `private`, so only code written inside `Product` can use it. `SmartPhone` has to call the public method `getSku()` to read it.

### Trying to override getSku() in FoodItem

Claude tested adding this method to `FoodItem`, then removed it again so that the program runs:

```php
public function getSku(): string
{
    return 'FOOD-' . parent::getSku();
}
```

Error:

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 31
```

`getSku()` is declared `final` in `Product`. Subclasses inherit a `final` method but cannot replace it, so PHP stops when it loads the `FoodItem` class. This guarantees that every product reports its real stock code.

## Question 3: Polymorphism

### Output

```
--- Checkout ---
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 3456 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50
--- Invalid mobile money number ---
Caught: Phone number must be 10 digits starting with 0
```

### How checkout() gives different results without changing

`checkout()` only knows that it has a `PaymentMethod`, so it can call `getName()` and `getFee()`. While the program runs, PHP looks at the actual object and runs that class's version of the method. A `MobileMoney` object returns 1% and a `BankTransfer` object returns 3.50, but the line `$method->getFee($amount)` is the same for both.

### Supporting a gift voucher

I would add one new class, `GiftVoucher`, that implements `PaymentMethod` with its own `getName()` and `getFee()`. Then I would create a `GiftVoucher` object where it is needed, for example in the array in `index.php`.

I would not need to change `checkout()`, the `PaymentMethod` interface or any of the four existing payment classes.

## Question 4: Abstraction

### Output

```
--- CsvExporter ---
student_id,name,score
10987654,Ama Mensah,85
10876543,Kofi Boateng,72
10765432,Efua Quaye,64
Records: 3 | Generated on 2026-12-27
Saved to: output/lab1-scores.csv
--- MarkdownExporter ---
# DCIT 201 Lab 1 Scores

| student_id | name | score |
| --- | --- | --- |
| 10987654 | Ama Mensah | 85 |
| 10876543 | Kofi Boateng | 72 |
| 10765432 | Efua Quaye | 64 |

Records: 3 | Generated on 2026-12-27
Saved to: output/lab1-scores.md
--- Errors caught ---
Abstract class: Cannot instantiate abstract class ReportExporter
Empty report: There are no rows to export
```

The saved files are [lab1-scores.csv](q4-abstraction/output/lab1-scores.csv) and [lab1-scores.md](q4-abstraction/output/lab1-scores.md).

### Why export() is final while formatHeader() and formatRow() are abstract

The steps in `export()` are the same for every format: header, rows, footer. Making it `final` means no subclass can change the order or leave a step out.

A header and a row look different in each format, so `ReportExporter` cannot write them itself. Making them `abstract` forces every subclass to supply its own version.

### The roles of the interface, the abstract class and the trait

| Part | Role in this solution |
| --- | --- |
| `Exportable` (interface) | Says what an exporter can do, with no code. `saveReport()` depends only on this, so it works with any exporter. |
| `ReportExporter` (abstract class) | Holds the code and data that all exporters share: the title, the date, `export()` and `formatFooter()`. It cannot be instantiated. |
| `Timestampable` (trait) | A small piece of reusable code, `stamp()`. Any class can use it, even one that has nothing to do with reports. |

### Notes

- The CSV exporter only joins values with commas, as the question asks, so the values themselves must not contain commas.

## AI tool statement

I used an AI tool, Claude (by Anthropic), for this assignment. It wrote the first version of the PHP classes, the test programs and this README, and it ran the programs to produce the output and error shown above.

