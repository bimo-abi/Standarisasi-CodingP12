# Standarisasi-CodingP12: Automasi CI/CD

Project pertemuan 12 yang berisi pre-commit hook lokal, pipeline CI di GitHub Actions, dan quality gate coverage 80%.

## Teknologi
- PHP 8.3
- PHPUnit 10 (test)
- PHPStan level 5 (lint)
- PHP_CodeSniffer dengan PSR-12 (format)
- GitHub Actions (CI)
- Codecov (laporan coverage)

## Cara Menjalankan Secara Lokal

```bash
composer install
composer run lint
composer run format:check
composer run test:coverage
composer run coverage:check
```

Untuk mengaktifkan pre-commit hook:

```bash
git config core.hooksPath .githooks
```

## Ringkasan Pipeline CI
1. Install dependensi dengan `composer install`
2. Lint dengan PHPStan
3. Format check dengan PHP_CodeSniffer (PSR-12)
4. Test dengan PHPUnit dan generate coverage
5. Coverage gate minimal 80% (`scripts/check-coverage.php`)

## Threshold Coverage
- Statements minimal **80%**

## Author
- Nama: Moch. Bimo Abi Supyan
- NIM: E41250904 
- Golongan : C
=======
test