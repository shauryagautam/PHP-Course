# PHP-Programming-for-Beginners

Code examples and beginner-friendly walkthroughs covering the PHP syllabus:

1. **PHP Fundamentals**: Introduction & Evolution of PHP, Basic Syntax, Variables & Constants, Data Types, Operators & Expressions
2. **Decisions & Loops**: `if`/`elseif`/`else`, `switch`, `while`, `do...while`, `for`, `foreach`, and mixing PHP with HTML
3. **Functions**: Defining functions, Call by Value & Call by Reference, and Recursive functions
4. **Strings**: Creating & accessing strings, Searching & replacing, Formatting, and String library functions

## Repository Structure

```text
PHP-Course/
├── .devcontainer/
│   └── devcontainer.json
├── .gitignore
├── README.md
├── 01-introduction-to-php/
│   ├── README.md
│   └── hello.php
├── 02-php-syntax-and-variables/
│   ├── README.md
│   ├── variables.php
│   └── constants.php
├── 03-data-types-and-operators/
│   ├── README.md
│   ├── datatypes.php
│   ├── operators.php
│   └── expressions.php
├── 04-decisions-and-loops/
│   ├── README.md
│   ├── decisions.php
│   ├── loops.php
│   └── html_mix.php
├── 05-functions/
│   ├── README.md
│   ├── functions.php
│   ├── call_by_value_ref.php
│   └── recursion.php
├── 06-strings/
│   ├── README.md
│   ├── creating_accessing.php
│   ├── search_replace.php
│   └── formatting_and_library.php
└── projects/
    └── student-marksheet/
        ├── README.md
        └── index.php
```

Each folder includes a `README.md` with a complete, beginner-friendly walkthrough of every file in that folder.

## For Students

Read [STUDENT_INSTRUCTIONS.md](STUDENT_INSTRUCTIONS.md) for the 4-step **Fork + GitHub Codespaces** workflow to practice and submit your code inside `students/<your-name>/`.

## Running in GitHub Codespaces

1. Open this repository in **GitHub Codespaces** (configured via `.devcontainer/devcontainer.json` with PHP 8.4).
2. Run any CLI example:
   ```bash
   php 01-introduction-to-php/hello.php
   ```
3. Run an HTML-mixed page with PHP's built-in web server:
   ```bash
   php -S 0.0.0.0:8080 -t projects/student-marksheet
   ```
