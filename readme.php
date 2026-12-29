Name: Samuel Adriel Papa Nii Tettey
Student ID: 22441358
Public repository:https://github.com/rarepapi/dcit201-assignment2-php-22441358.git
## Run

Use PHP 8.1 or newer. From the project folder run each command.
```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Q1 — Encapsulation

Private limits access to the declaring class. Readonly prevents reassignment after initialization. The ID can be read publicly and stays fixed. Scores are private so additions go through validation.



Expected output
```
DCIT 201 82: added
MATH 201 76: added
PHYS 201 101: rejected
DCIT 201 90: rejected
bad 50: rejected
Ama Mensah | Courses: 2 | Average: 79
Grades: A, B+, N/A
Name cannot be empty.
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId
ID must contain exactly 8 digits.
```

## Q2 — Inheritance

SmartPhone inherits the protected name property through ElectronicItem. The private SKU belongs to Product and can be read through getSku().



To test overriding getSku(), temporarily add a method with that name to FoodItem and run the program. PHP should report that the method cannot override the final method in Product. Remove the temporary method afterward. Record the exact error here after running the experiment.



Expected output
```
Milk (FD-001) - GHS 15.00 | Expiry: 2026-01-01
Rice (FD-002) - GHS 120.00 | Expiry: 2028-01-01
Radio (EL-001) - GHS 250.00 | Warranty: 12 months
Phone (EL-002) - GHS 1500.00 | Warranty: 24 months | Storage: 128 GB
Expired: yes
Expired: no
Phone (EL-002) - GHS 1350.00 | Warranty: 24 months | Storage: 128 GB
Phone is Product: yes
Direct parent: ElectronicItem
```

## Q3 — Polymorphism

Checkout calls the interface methods on the supplied object. Each implementation provides its own name and fee. A gift voucher would need a new class implementing PaymentMethod. Checkout can stay unchanged.



Expected output
```
Amount GHS 200.00 | Mobile Money MTN | Fee GHS 2.00 | Total GHS 202.00
Amount GHS 200.00 | Card ****3456 | Fee GHS 5.00 | Total GHS 205.00
Amount GHS 200.00 | Cash | Fee GHS 0.00 | Total GHS 200.00
Amount GHS 200.00 | Bank Transfer Example Bank | Fee GHS 3.50 | Total GHS 203.50
Total fees: GHS 10.50
Invalid phone number.
```

## Q4 — Abstraction

Export is final to preserve the shared sequence of header, rows and footer. The abstract formatting methods require subclasses to provide their own formatting. The interface defines the public contract. The abstract class supplies the shared process. The trait supplies the timestamp method.



Expected exported content
```csharp
Student,Score
Ama,82
Kojo,76
Esi,68
3 records | Generated on 2026-12-28

# Lab Scores

| Student | Score |
| --- | --- |
| Ama | 82 |
| Kojo | 76 |
| Esi | 68 |
3 records | Generated on 2026-12-28
```
