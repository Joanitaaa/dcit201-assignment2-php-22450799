# DCIT 201 Assignment 2 – OOP Principles in PHP

**Name:** Khadijatu Joanita Alhassan  
**Student ID:** 22450799  
**Repository:** https://github.com/Joanitaaa/dcit201-assignment2-php-22450799

## Requirements
PHP 8.1 or later. Each question is in its own folder and starts with `declare(strict_types=1);`.

## Run each question
Run these commands from the repository root:
```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1 – Encapsulation
A **private** property can only be accessed inside its declaring class. A **readonly** property can be initialized once and cannot be reassigned. The student ID is public and readonly so other code can read it but cannot change it. Scores are private so that callers must use `addScore()` and cannot bypass score validation.

## Question 2 – Inheritance
`SmartPhone` can access `$this->name` because `name` is protected in `Product`, allowing access in subclasses. It cannot directly access `$this->sku` because `sku` is private to `Product`; it must use the public `getSku()` method. `getSku()` is final, so PHP produces a fatal error if `FoodItem` attempts to override it: a final method cannot be overridden.

## Question 3 – Polymorphism
`checkout()` accepts the `PaymentMethod` interface and calls the same methods on every payment object. Each class supplies its own implementation, so the result varies without changing `checkout()`. To support a gift voucher, add a class implementing `PaymentMethod` with its own `getName()` and `getFee()`. The existing checkout function and payment classes do not need to change.

## Question 4 – Abstraction
`export()` is final because the common sequence of header, rows and footer must stay consistent. `formatHeader()` and `formatRow()` are abstract because CSV and Markdown need different formatting. The interface defines the required operations, the abstract class shares the common workflow and data, and the trait provides reusable timestamp functionality.

## Test output
Run each command above and paste its complete terminal output here before submission. The date shown in Questions 2 and 4 is generated when the scripts run, so it can change.

## AI disclosure
ChatGPT was used to assist with drafting and checking code and README explanations. The student must review, test, understand and be able to explain every line, and should amend this disclosure if the actual use differs.
## Project Structure

This project is divided into four question folders.
Each folder contains the PHP files required for its respective question.
