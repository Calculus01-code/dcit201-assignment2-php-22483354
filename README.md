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