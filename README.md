## Question 1: Encapsulation — Student Academic Record

### Description
This question implements the principle of encapsulation in PHP using a `StudentRecord` class. The class stores a student's academic information and protects course scores from direct external access.

### Files
- `StudentRecord.php` — Contains the `StudentRecord` class.
- `index.php` — Contains the test program.

### How to Run
Navigate to the `q1-encapsulation` folder and execute:

```bash
php index.php
```

### Program Output

```text
========================================
   STUDENT ACADEMIC RECORD SYSTEM
========================================

Student Information
Student ID: 22483354
Student Name: Ofei Alexander Kwasi

ADDING COURSE SCORES
DCIT 201 (85): true
STAT 111 (77.5): true
MATH 121 (68): true

TESTING INVALID SCORES
Score above 100: false (Rejected)
Duplicate course DCIT 201: false (Rejected)
Bad course code dcit 203: false (Rejected)

ACADEMIC STATISTICS
Course Count: 3
Average Score: 76.83

COURSE GRADES
DCIT 201: A
STAT 111: B+
MATH 121: C+
DCIT 299: N/A

TESTING ENCAPSULATION
Empty name rejected: Student name cannot be empty.
Private scores protected: Cannot access private property StudentRecord::$scores
Readonly student ID protected: Cannot modify readonly property StudentRecord::$studentId
Invalid student ID rejected: Student ID must contain exactly 8 digits.

========================================
       END OF TESTING
========================================
```

### Explanation: Private vs Readonly

**1. Difference between private and readonly**

- `private` is an access modifier that restricts direct access to a property from outside its class. A private property can only be accessed directly within the class where it is declared.
- `readonly` is a property modifier that prevents a property from being modified after its initial assignment. It allows reading but prevents reassignment.

**2. Why is `$studentId` public and readonly while `$scores` is private?**

The `$studentId` property is declared as `public readonly string` because the student ID should be accessible from outside the class for identification purposes, but it must not be changed after the student record is created.

The `$scores` property is declared as `private array` because course scores must be protected from direct external modification. Scores can only be added through the `addScore()` method, which validates the course code, checks that the score is between 0 and 100, and prevents duplicate courses.

This demonstrates encapsulation by protecting sensitive data and controlling how it is accessed and modified.

### Testing Summary

The test program successfully demonstrates:
- Valid student record creation.
- Rejection of an invalid student ID.
- Successful addition of valid course scores.
- Rejection of scores above 100.
- Rejection of duplicate course codes.
- Rejection of incorrectly formatted course codes.
- Calculation of the average score.
- Correct grade



## QUESTION 2: INHERITANCE

### Objective
To demonstrate inheritance in PHP using a parent class, child classes, multilevel inheritance, protected and private properties, method overriding, and the `final` keyword.

### Files Created
The following files are contained in the `q2-inheritance` folder:

- `Product.php` – Parent class containing common product properties and methods.
- `FoodItem.php` – Child class representing food products with expiry dates.
- `ElectronicItem.php` – Child class representing electronic products with warranty periods.
- `SmartPhone.php` – Child class extending ElectronicItem with storage capacity.
- `index.php` – Command-line test program.

### How to Run

Open PowerShell in the project root and execute:

```powershell
cd q2-inheritance
php index.php
```

### Inheritance Structure

```text
Product
├── FoodItem
└── ElectronicItem
    └── SmartPhone
```

### Program Output

```text
========================================
       PRODUCT INHERITANCE SYSTEM
========================================

PRODUCT SUMMARIES
-----------------
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2025-12-31
Milo 1kg (FD-002) - GHS 85.00 | Expires: 2027-12-31
Bluetooth Speaker (EL-001) - GHS 350.00 | Warranty: 12 months
Samsung Galaxy A55 (EL-002) - GHS 2500.00 | Warranty: 24 months | Storage: 256GB

EXPIRY TESTING
--------------
Today: 2026-12-27
Jasmine Rice expired: Yes
Milo expired: No

DISCOUNT TESTING
----------------
Phone price before discount: GHS 2,500.00
Phone price after 10% discount: GHS 2,250.00
Updated phone summary:
Samsung Galaxy A55 (EL-002) - GHS 2250.00 | Warranty: 24 months | Storage: 256GB

INHERITANCE TESTING
-------------------
Is SmartPhone a Product? Yes
Is SmartPhone an ElectronicItem? Yes
Direct parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

========================================
           END OF TESTING
========================================
```

### Answers to the README Questions

**1. Why can SmartPhone access `$this->name` but not `$this->sku`?**

The `$name` property is declared as `protected` in the Product class. Protected properties can be accessed within the parent class and its child classes.

The `$sku` property is declared as `private`. Private properties can only be accessed directly inside the class where they are declared. Therefore, SmartPhone cannot access `$this->sku` directly. It must use the inherited public `getSku()` method.

**2. What happens when you try to override `getSku()` inside FoodItem?**

The `getSku()` method is declared as `final` in Product. PHP does not allow child classes to override final methods.

The attempted override produces an error similar to:

```text
Fatal error: Cannot override final method Product::getSku()
```

This protects the original implementation of the method from being changed by child classes.

### Additional Implementation Notes

- `Product` contains shared product information.
- `FoodItem` adds expiry-date validation and an `isExpired()` method.
- `ElectronicItem` adds warranty information.
- `SmartPhone` extends ElectronicItem and adds storage capacity.
- The `applyDiscount()` method is inherited from Product and reused by SmartPhone without rewriting it.
- The `instanceof` operator confirms that SmartPhone is also a Product through multilevel inheritance.

### Note on the Final Method Requirement

The assignment instructions describe `getSummary()` as final in Product but also require FoodItem and SmartPhone to override it. These two requirements conflict because PHP does not permit overriding a final method.

To satisfy the required subclass summaries, this implementation keeps `getSummary()` overridable while `getSku()` and `getPrice()` remain final. This is the deliberate resolution of that conflict.