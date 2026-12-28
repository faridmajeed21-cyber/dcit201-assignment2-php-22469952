# DCIT 201 Assignment 2 — PHP

**Name:** Abdul-Majeed Farid  
**Student ID:** 22469952  
**Repository:** https://github.com/faridmajeed21-cyber/dcit201-assignment2-php-22469952

## How to run

All four programs were executed and verified using PHP 8.6.1

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

The last command also creates or updates the two files in `q4-abstraction/output`.

All four programs were executed and verified using PHP 8.6.1.

## Question 1: Encapsulation

### output

```text
Student: Abdul-Majeed Farid (22469952)
Average before adding scores: 0.00
DCIT 201 (85): Added
DCIT 203 (76): Added
DCIT 205 (68): Added
DCIT 207 (101): Rejected
DCIT 201 (90): Rejected
dcit201 (80): Rejected
DCIT 209 (-1): Rejected
Course count: 3
Average: 76.33
DCIT 201 score: 85
DCIT 201 grade: A
DCIT 203 grade: B+
DCIT 205 grade: C+
DCIT 999 grade: N/A
Invalid ID rejected: Student ID must be exactly 8 digits.
Empty name rejected: Name cannot be empty.
Private scores cannot be accessed.
Readonly student ID cannot be changed.
```

### Explanation

The private keyword controls who can access a property. A private property can be accessed directly only inside the class that declares it. The readonly keyword prevents a property from being assigned again after it has been initialized.

The student ID is public and readonly because people should be able to read the ID, but they should not be able to change it after the record is created. The scores array is private because changing scores directly could bypass validation. The addScore() method checks the course code, score range and duplicate courses before adding a score.

## Question 2: Inheritance

### output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry: 2027-06-30
Fresh Milk (FD-002) - GHS 25.00 | Expiry: 2026-12-20
Headphones (EL-001) - GHS 180.00 | Warranty: 6 months
Smartphone (EL-002) - GHS 2500.00 | Warranty: 12 months | Storage: 128 GB
Checking expiry on 2026-12-28
Rice expired? No
Milk expired? Yes
Phone SKU: EL-002
Phone price before discount: GHS 2500.00
After 10% discount: Smartphone (EL-002) - GHS 2250.00 | Warranty: 12 months | Storage: 128 GB
SmartPhone is a Product? Yes
SmartPhone parent: ElectronicItem
ElectronicItem parent: Product
Invalid discount rejected: Discount must be between 0 and 100.
```

### Explanation

SmartPhone can use $this->name because the name property in Product is protected. Protected members are accessible inside their declaring class and its subclasses. SmartPhone cannot use $this->sku directly because sku is private to Product. It can obtain the SKU by calling the inherited public getSku() method.

The getSku() method is final, meaning a subclass cannot override it. To test this without breaking the normal FoodItem class, run the following command from the root folder:

```bash
php -r 'require "q2-inheritance/Product.php"; class FoodItem extends Product { public function getSku(): string { return "NEW"; } }'
```

### Error received when overriding getSku()

```text
Fatal error: Cannot override final method Product::getSku() in Command line code on line 1
Stack trace:
#0 {main}
```

This error occurs because getSku() is declared as final in the Product class. Therefore, FoodItem cannot override it. Declaring a method as final prevents subclasses from changing its implementation.

The error occurs because final prevents FoodItem from replacing the inherited implementation of getSku(). The working FoodItem file does not include an override of that method. The getSummary() method is not final because the subclasses need to extend its output.

## Question 3: Polymorphism

### output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid phone rejected: Phone number must have 10 digits and start with 0.
```

### Explanation

The checkout() function accepts any object that implements PaymentMethod. It calls getName() and getFee() in the same way for each object. PHP uses the implementation belonging to the actual object, so the result changes depending on the payment method without changing the checkout function.

To support a gift voucher, I would create a GiftVoucher class that implements PaymentMethod and defines its own getName() and getFee() methods. I would then add a GiftVoucher object to the payment methods array. I would not need to modify checkout(), the interface or any of the existing payment classes.

## Question 4: Abstraction

### output

```text
CSV report:
Student,Course,Score
Ama,"DCIT 201",82
Kwame,"DCIT 201",76
Abena,"DCIT 201",91
Records: 3
Generated on 2026-12-28
Saved: output/lab_scores.csv

MD report:
# Lab Scores

| Student | Course | Score |
| --- | --- | --- |
| Ama | DCIT 201 | 82 |
| Kwame | DCIT 201 | 76 |
| Abena | DCIT 201 | 91 |

Records: 3
Generated on 2026-12-28
Saved: output/lab_scores.md

Abstract ReportExporter cannot be instantiated.
```

### Explanation

The export() method is final because every report must follow the same procedure: create a header, format each row and finish with a footer. Subclasses should not be able to change this process. The formatHeader() and formatRow() methods are abstract because different file formats need different formatting. CsvExporter and MarkdownExporter provide their own implementations.

Exportable is an interface that defines the methods every exporter must provide. ReportExporter is an abstract class that implements the common export process and stores shared properties, while leaving format-specific methods to subclasses. Timestampable is a trait that provides the reusable stamp() method for generating the date message.

I used AI to help explain key concepts but i did the coding on my own.
