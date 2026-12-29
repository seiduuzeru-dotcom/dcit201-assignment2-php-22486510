DCIT 201 – Assignment 2: Object-Oriented Programming in PHP

Name: Uzeru Seidu
Student ID: 22486510
Course: DCIT 201 – Programming I
Language: PHP

A
The $name property is protected in the Product class. Protected properties can be accessed by the parent class and its child classes.
However, $sku is private. Private properties can only be accessed directly within the class where they were declared.
Therefore, SmartPhone can access $name directly but must use the public getSku() method to retrieve the SKU.

B
Why can't FoodItem override getSku()?
The getSku() method was declared using the final keyword in Product.
The final keyword prevents child classes from overriding that method.
Project Description




This project demonstrates the four fundamental principles of Object-Oriented Programming (OOP) using PHP.

The assignment is divided into four independent programs, each demonstrating a different OOP concept:

- Question 1: Encapsulation
- Question 2: Inheritance
- Question 3: Polymorphism
- Question 4: Abstraction

Each question has its own folder and can be executed independently using the PHP command-line interface.


Requirements

- PHP 8.4 or a compatible PHP 8 version.
- Visual Studio Code or another code editor.
- Command-line terminal.

How to Run the Programs

Open the project folder in Visual Studio Code.

Open the integrated terminal and navigate into the folder of the question you want to execute.

Question 1 – Encapsulation

```bash
cd q1-encapsulation
php index.php
```

Question 2 – Inheritance

```bash
cd q2-inheritance
php index.php
```

Question 3 – Polymorphism

```bash
cd q3-polymorphism
php index.php
```

Question 4 – Abstraction

```bash
cd q4-abstraction
php index.php
```

Each program runs independently.

Explanation of the Four OOP Principles

Question 1: Encapsulation

Encapsulation is the OOP principle of combining data and methods within a class while controlling access to the internal data.

In this question, the `StudentRecord` class protects student information using private properties and controlled public methods.

- The student ID is declared as public readonly.
- The student's name and scores are private.
- The `setName()` method validates student names.
- The `addScore()` method validates course codes and scores.
- Getter methods provide controlled access to information.

This prevents unauthorized modification of sensitive student records.

Question 2: Inheritance

Inheritance allows a class to acquire properties and methods from another class.

The `Product` class serves as the parent class.

Its child classes include:

- `FoodItem`
- `ElectronicItem`

The `SmartPhone` class extends `ElectronicItem`, which itself extends `Product`.

This creates a hierarchical relationship and promotes code reuse.

The `protected` visibility modifier allows child classes to access inherited properties, while `private` restricts access to the class in which a property is declared.

Question 3: Polymorphism

Polymorphism means that different classes can implement the same interface or method contract in different ways.

The payment system uses a `PaymentMethod` interface.

The following classes implement the interface:

- `MobileMoney`
- `CardPayment`
- `CashPayment`
- `BankTransfer`

Each payment class calculates its transaction fee differently.

The `checkout()` method accepts a `PaymentMethod` object and processes the payment without needing to identify the specific payment class.

This makes the program flexible and easier to extend.

Question 4: Abstraction

Abstraction involves hiding implementation details and exposing only the essential functionality.

This question uses:

- An `Exportable` interface to define required export methods.
- A `Timestampable` trait to provide reusable timestamp functionality.
- An abstract `ReportExporter` class to provide shared report-generation functionality.
- `CsvExporter` and `MarkdownExporter` classes to implement different report formats.

The `export()` method is declared final to prevent child classes from changing the main export process.

The abstract methods require child classes to provide their own formatting implementations.

Testing and Results

The programs were tested using PHP's command-line interface.

Question 1 – Encapsulation

Tests included:

- Creating a student record.
- Adding valid course scores.
- Rejecting scores above 100.
- Rejecting duplicate course codes.
- Rejecting malformed course codes.
- Calculating the average score.
- Assigning grades.
- Rejecting empty student names.
- Testing private property access.
- Testing readonly property modification.

**Result:** Tests completed successfully.

Question 2 – Inheritance

Tests included:

- Creating food products.
- Creating electronic products.
- Creating a smartphone.
- Displaying inherited and extended product summaries.
- Checking food expiry dates.
- Applying product discounts.
- Testing inheritance relationships using `instanceof` and `get_parent_class()`.

**Result:** Tests completed successfully.

Question 3 – Polymorphism

Tests included:

- Mobile Money payment.
- Card payment.
- Cash payment.
- Bank transfer.
- Transaction fee calculations.
- Total payment calculations.
- Invalid mobile money number validation.

For a GHS 200 transaction:

| Payment Method | Transaction Fee | Total |
|---|---:|---:|
| Mobile Money | GHS 2.00 | GHS 202.00 |
| Card Payment | GHS 5.00 | GHS 205.00 |
| Cash Payment | GHS 0.00 | GHS 200.00 |
| Bank Transfer | GHS 3.50 | GHS 203.50 |

**Result:** All payment methods produced the expected results, and invalid mobile money numbers were rejected.

Question 4 – Abstraction

Tests included:

- Generating CSV reports.
- Generating Markdown reports.
- Exporting three student records.
- Saving generated files.
- Checking file extensions.
- Testing timestamp generation.
- Confirming that an abstract class cannot be instantiated.

**Result:** CSV and Markdown reports were generated and saved successfully.

Comparison of OOP Concepts

| Concept | Meaning | PHP Implementation |
|---|---|---|
| Interface | Defines methods a class must implement. | `Exportable`, `PaymentMethod` |
| Abstract Class | Provides a base class that cannot be instantiated directly. | `ReportExporter` |
| Trait | Allows reusable methods to be shared between classes. | `Timestampable` |
| Final Method | Prevents a method from being overridden by child classes. | `export()` |

AI Use Disclosure

I used Artificial Intelligence to check or look for mistakes and reasons why my code
is not running also it was used to explain and define terms and some parts of the assignment to me.

Conclusion

This assignment provided practical experience with the four fundamental principles of Object-Oriented Programming in PHP.

Through the four independent programs, encapsulation, inheritance, polymorphism, and abstraction were implemented and tested.

The project also strengthened understanding of classes, objects, constructors, interfaces, traits, access modifiers, inheritance hierarchies, exception handling, and code reuse.

Final Testing Results

All four PHP questions were executed successfully using PHP 8.4.29.

 Encapsulation
- Successfully added valid student scores.
- Rejected invalid scores and duplicate courses.
- Calculated the correct average.
- Tested private and readonly property protection.

 Inheritance
- Successfully created food and electronic products.
- Tested inheritance across Product, ElectronicItem and SmartPhone.
- Tested expiry dates and product discounts.

 Polymorphism
- Successfully tested Mobile Money, Card, Cash and Bank Transfer payments.
- Verified transaction fees and totals.
- Tested invalid mobile money phone numbers.

 Abstraction
- Successfully generated CSV and Markdown reports.
- Tested file extensions and abstract class restrictions.
- Confirmed that both reports contain three student records.

All four questions completed their runtime tests successfully.