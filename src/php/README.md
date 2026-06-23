# PHP LeetCode Solutions

PHP ports of the LeetCode problems originally solved in Python (see `../Easy`, `../Medium`, `../Hard`).

Each file defines a `SolutionNNN` class (numbered to avoid name clashes when many
solutions are loaded in one process), mirroring LeetCode's `class Solution` convention.

## Layout

```
php/
  Easy/    70, 104, 121, 191, 202, 206, 217, 242, 283, 392, 412, 509, 704, 1480, 1672
  Medium/  17
  Hard/
```

## Running the tests

A self-contained test runner lives in `../tests/run_tests.php` (no external
framework required). From the repository root:

```bash
php src/tests/run_tests.php
```

It exits with status `0` when every assertion passes, `1` otherwise.

Requires PHP 8 (`brew install php`).
