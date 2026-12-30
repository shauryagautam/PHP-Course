# UNIT-I: PHP Fundamentals

Course notes · Dec 30, 2026

## 1. How PHP works

PHP is a scripting language that runs on the server. Your browser never sees the PHP code. It only receives what the code prints, which is usually HTML.

Think of a restaurant. You (the browser) place an order. The kitchen (the server) cooks it using a recipe (your PHP file). Only the finished dish comes to your table.

![Diagram: PHP runs on the server; the browser gets only HTML (Request and response in PHP)](images/chart-8fcaa4ab347a31ff.png)

+ Browser · shows the page
+ Web server · finds page.php
+ PHP interpreter (highlighted) · runs the code
+ Browser → Web server: 1. request
+ Web server → PHP interpreter: 2. execute
+ PHP interpreter → Web server: 3. output
+ Web server → Browser: 4. HTML

**What you should be able to do after this unit**

- Write and run a PHP file.
- Store values in variables and constants.
- Recognise every PHP data type.
- Use operators to build expressions and predict their results.

**Words you will meet**

| Term | Meaning |
| --- | --- |
| Script | A file of instructions, saved as `.php` |
| Server | The computer that runs the script |
| Interpreter | The PHP program that reads and executes your code |
| Output | Whatever the script prints back |

## 2. Setting up PHP in GitHub Codespaces

A codespace is a ready-made computer in the cloud with a VS Code editor in your browser. You install nothing on your own laptop. You need only a free GitHub account.

### Step 1: Create the repository

1. Sign in at github.com.
2. Select the **+** icon (top right), then **New repository**.
3. Name it `php-unit1`.
4. Choose Public or Private.
5. Turn **Add README** to **On**.
6. Click **Create repository**.

### Step 2: Add the code files

The repository holds code only. Theory stays in these notes. Use this layout:

```text
php-unit1/
  .devcontainer/
    devcontainer.json
  .gitignore
  unit1/
    01_syntax.php
    02_variables.php
    03_constants.php
    04_datatypes.php
    05_operators.php
    06_expressions.php
    07_marksheet.php
```

On the repository page choose **Add file**, then **Create new file**. Type the full path, for example `.devcontainer/devcontainer.json`, paste the contents and commit.

### Step 3: The configuration file

This file tells Codespaces which software to prepare.

```json
{
  "name": "PHP Unit I",
  "image": "mcr.microsoft.com/devcontainers/php:8.4",
  "forwardPorts": [8080],
  "customizations": {
    "vscode": {
      "extensions": [
        "bmewburn.vscode-intelephense-client",
        "xdebug.php-debug"
      ]
    }
  }
}
```

| Item | What it does |
| --- | --- |
| `image` | Microsoft’s official PHP container, version 8.4 |
| `forwardPorts` | Lets you open your web pages in the browser |
| Intelephense | Code completion and error hints |
| PHP Debug | Step-by-step debugging with Xdebug |

No other packages or Composer libraries are needed for this unit.

### Step 4: Start the codespace

1. Open your repository.
2. Click **Code**, then the **Codespaces** tab.
3. Create a codespace on `main`.
4. Wait while the container is built. The first start takes longer.

If you added `devcontainer.json` after creating a codespace, open the Command Palette (`Ctrl+Shift+P`) and run **Codespaces: Rebuild Container**.

### Step 5: Check and run

```bash
php -v                              # shows the PHP version
php unit1/01_syntax.php             # run one file in the terminal
php -S 0.0.0.0:8080                 # start PHP's built-in web server
```

When the port popup appears, click **Open in Browser** and add `/unit1/07_marksheet.php` to the address. You can also use the **Ports** tab. Press `Ctrl+C` to stop the server.

![Browser view of the marksheet page produced by 07\_marksheet.php](images/image-87e22577e4fc3645.png)

### Step 6: Save your work

```bash
git add .
git commit -m "Add Unit I programs"
git push
```

⚠️ A GitHub Free account includes 120 core hours and 15 GB-month of storage each month. A 2-core codespace therefore gives about 60 hours. Stop your codespace when you finish.

Official references: [Repository quickstart](https://docs.github.com/en/repositories/creating-and-managing-repositories/quickstart-for-repositories) · [Create a codespace](https://docs.github.com/en/codespaces/developing-in-a-codespace/creating-a-codespace-for-a-repository) · [Forwarded ports](https://docs.github.com/en/codespaces/quickstart) · [PHP dev container image](https://hub.docker.com/r/microsoft/devcontainers-php) · [Codespaces included usage](https://docs.github.com/en/billing/concepts/product-billing/github-codespaces)

## 3. Basic syntax

PHP code lives between an opening tag `<?php` and a closing tag `?>`. Each statement ends with a semicolon.

```php
<?php
    echo "Hello, PHP!";
?>
```

If a file contains only PHP, leave out the closing tag. This avoids stray blank space being sent to the browser.

| Rule | Example | Note |
| --- | --- | --- |
| File extension | `home.php` | The server runs `.php` files through PHP |
| End of statement | `$x = 5;` | A missing `;` is the most common beginner error |
| Variable names are case-sensitive | `$city` and `$City` | These are two variables |
| Keywords and function names are not | `echo`, `ECHO` | Both work, but write lowercase |
| Single-line comment | `// note` or `# note` | Ignored by PHP |
| Block comment | `/* note */` | Can span many lines |
| Short output tag | `<?= $name ?>` | Same as `<?php echo $name ?>` |

**Mixing PHP with HTML**

```php
<h1>Welcome</h1>
<p>Today is <?= date("l") ?></p>
```

**echo and print**

`echo` can take several values separated by commas and returns nothing. `print` takes one value and returns 1. Use `echo` unless you have a reason not to.

**See it run**

![Editor and terminal output for 01\_syntax.php](images/image-fc86902320ff7d58.png)

## 4. Variables and constants

A **variable** is a named box that holds a value you can change. A **constant** is a label fixed to one value for the whole run.

### Declaring a variable

PHP has no separate declaration step. Assigning a value creates the variable.

```php
$name  = "Asha";
$marks = 82;
$marks = 90;   // the old value is replaced
```

**Naming rules**

- Start with `$`, then a letter or underscore.
- After that use letters, digits or underscores.
- No spaces or hyphens.
- `$total_marks` and `$_temp` are valid. `$2marks` and `$my-marks` are not.

**Quotes matter**

Double quotes replace a variable with its value. Single quotes print the text exactly as typed.

### Scope: where a variable can be seen

| Scope | Where it works | Keyword |
| --- | --- | --- |
| Local | Only inside its function | none |
| Global | Outside functions; needs `global` inside one | `global` |
| Static | Local, but keeps its value between calls | `static` |

![Editor and terminal output for 02\_variables.php](images/image-26eab7f146622794.png)

### Defining constants

```php
define("PI", 3.14159);
const COLLEGE = "City College";
```

| Point | `define()` | `const` |
| --- | --- | --- |
| Kind | Function | Language keyword |
| Decided | While the script runs | When the file is compiled |
| Inside `if` blocks | Allowed | Not allowed |
| Inside a class | Not allowed | Allowed |

Constants have no `$`, are usually written in capitals, and can be read anywhere.

**Magic constants** change with their position. `__LINE__` gives the line number, `__FILE__` the file path and `__DIR__` the folder.

![Editor and terminal output for 03\_constants.php](images/image-c690d80c7063251e.png)

## 5. Data types

A data type says what kind of value you are holding. PHP works it out from the value, so this is called dynamic typing.

![Diagram: PHP data types fall into three groups (Data type family tree)](images/chart-1c0fa0c9af8ff8c9.png)

+ PHP data types (highlighted)
+ Scalar: one value · int · float · string · bool
+ Compound: many · array · object · callable · iterable
+ Special · null · resource · no value, or an · outside handle
+ PHP data types — Scalar: one value, Compound: many, Special

| Group | Type | Holds | Example |
| --- | --- | --- | --- |
| Scalar | int | Whole numbers | `19`, `-4`, `0x1F` |
| Scalar | float | Numbers with a decimal point | `49.5`, `1.2e3` |
| Scalar | string | Text | `"PHP"` |
| Scalar | bool | `true` or `false` | `true` |
| Compound | array | Many values under one name | `["PHP", "DBMS"]` |
| Compound | object | An instance of a class | `new Student()` |
| Compound | callable | Something that can be called | `"strlen"` |
| Compound | iterable | Anything `foreach` can loop over | array, generator |
| Special | null | No value | `null` |
| Special | resource | A handle to something outside PHP | open file |

**Checking a type**

- `var_dump($x)` shows type and value.
- `gettype($x)` returns the type name. It says `integer`, `double` and `boolean` for int, float and bool.
- `is_int($x)`, `is_string($x)` and `is_array($x)` answer true or false.

**Type juggling and casting**

PHP sometimes converts types for you: `"5" + 10` gives `int(15)`. You can also force a conversion with a cast such as `(int)`, `(float)`, `(string)`, `(bool)` or `(array)`.

**Values that count as false**

`false`, `0`, `0.0`, `""`, `"0"`, an empty array and `null`. Objects and most other values count as true.

**See it run**

![Editor and terminal output for 04\_datatypes.php](images/image-b4b3d95bcd575475.png)

## 6. Operators

An operator is a symbol that does work on values. The values are called operands. In the examples, `$a = 17` and `$b = 5`.

### Arithmetic

| Operator | Meaning | Example | Result |
| --- | --- | --- | --- |
| `+` | Add | `$a + $b` | 22 |
| `-` | Subtract | `$a - $b` | 12 |
| `*` | Multiply | `$a * $b` | 85 |
| `/` | Divide | `$a / $b` | 3.4 |
| `%` | Remainder | `$a % $b` | 2 |
| `**` | Power | `$b ** 2` | 25 |

### Assignment

| Operator | Same as |
| --- | --- |
| `$x = 5` | store 5 in `$x` |
| `$x += 5` | `$x = $x + 5` |
| `$x -= 5` | `$x = $x - 5` |
| `$x *= 5` | `$x = $x * 5` |
| `$x /= 5` | `$x = $x / 5` |
| `$x %= 5` | `$x = $x % 5` |
| `$x .= "a"` | `$x = $x . "a"` |

### Comparison

| Operator | Meaning | Example | Result |
| --- | --- | --- | --- |
| `==` | Equal value | `10 == "10"` | true |
| `===` | Equal value and type | `10 === "10"` | false |
| `!=` | Not equal | `17 != 5` | true |
| `!==` | Not identical | `10 !== "10"` | true |
| `>` `<` `>=` `<=` | Greater or smaller | `17 > 5` | true |
| `<=>` | Gives -1, 0 or 1 | `17 <=> 5` | 1 |

### Increment and decrement

| Form | Name | What happens |
| --- | --- | --- |
| `++$i` | Pre-increment | Add 1, then use the value |
| `$i++` | Post-increment | Use the value, then add 1 |
| `--$i` | Pre-decrement | Subtract 1, then use the value |
| `$i--` | Post-decrement | Use the value, then subtract 1 |

### Logical

| Operator | True when |
| --- | --- |
| `&&` or `and` | Both sides are true |
| `\|\|` or `or` | At least one side is true |
| `xor` | Exactly one side is true |
| `!` | The value is false |

⚠️ `and` and `or` rank below `=`. In `$ok = true and false;` the variable `$ok` becomes true. Prefer `&&` and `||`.

### String, conditional and array

| Operator | Use | Example |
| --- | --- | --- |
| `.` | Join strings | `"Web" . "Dev"` gives `WebDev` |
| `?:` | Choose between two values | `$a % 2 == 0 ? "even" : "odd"` |
| `??` | Fallback if missing or null | `$_GET["user"] ?? "guest"` |
| `+` | Array union; the left side wins on equal keys | `$x + $y` |

### Bitwise

These work on the binary form. 6 is `110` and 3 is `011`.

| Operator | Name | Example | Result |
| --- | --- | --- | --- |
| `&` | AND | `6 & 3` | 2 |
| `\|` | OR | `6 \| 3` | 7 |
| `^` | XOR | `6 ^ 3` | 5 |
| `~` | NOT | `~6` | -7 |
| `<<` | Shift left | `6 << 1` | 12 |
| `>>` | Shift right | `6 >> 1` | 3 |

**All operators in one program**

![Editor and terminal output for 05\_operators.php](images/image-3e95debfc51fff7f.png)

## 7. Expressions

An expression is anything that produces a value. `5`, `$a`, `$a + $b` and `$x = 7` are all expressions. A statement is a complete instruction, usually an expression followed by `;`.

**Order of work, highest first**

| Rank | Operators |
| --- | --- |
| 1 | `**` |
| 2 | `++` `--` `~` casts |
| 3 | `!` |
| 4 | `*` `/` `%` |
| 5 | `+` `-` |
| 6 | `<<` `>>` |
| 7 | `.` |
| 8 | `<` `<=` `>` `>=` |
| 9 | `==` `!=` `===` `!==` `<=>` |
| 10 | `&`, then `^`, then `\|` |
| 11 | `&&`, then `\|\|` |
| 12 | `??`, then `?:` |
| 13 | `=` `+=` and other assignments |
| 14 | `and`, then `xor`, then `or` |

When two operators share a rank, most are read left to right: `20 - 8 - 2` is 10. `**` is read right to left: `2 ** 3 ** 2` is `2 ** 9`, which is 512. When in doubt, use brackets.

![Diagram: In 2 + 3 \* 4, multiplication happens first (Order of evaluation)](images/chart-af4b8d25dc89a31b.png)

*The text below describes the image above and may be incomplete or inexact.*

+ 2 + 3 \* 4
+ 2 + 12
+ 14 (highlighted)
+ step 1: 3 \* 4
+ step 2: 2 + 12
+ 2 + 3 \* 4 — 2 + 12
+ 2 + 12 — 14

**A match expression** picks a value from several cases. It arrived in PHP 8.0.

```php
$grade = match (true) {
    $marks >= 75 => "Distinction",
    $marks >= 40 => "Pass",
    default      => "Fail",
};
```

![Editor and terminal output for 06\_expressions.php](images/image-ef1ee5aecf1b7358.png)

## 8. Revision and practice

**Predict the output, then run it**

1. `echo 10 - 2 * 3;`
2. `var_dump("abc" === "ABC");`
3. `$i = 3; echo $i++ + ++$i;`
4. `echo "5" . 2 + 3;`
5. `var_dump((bool) "false");`

**Answers:** 1) 4 · 2) bool(false) · 3) 8 · 4) 55 · 5) bool(true)

**Short questions**

1. Why can `define()` be used inside an `if` block but `const` cannot?
2. What is the difference between `==` and `===`?
3. Name the four scalar types.
4. What does a `static` variable remember?

**Programs to write**

1. Convert a temperature from Celsius to Fahrenheit using a constant for 32.
2. Calculate simple interest and print it with two decimal places.
3. Store three marks, then print total, average and result.
