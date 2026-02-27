# CallMeDevByPeter

## Initial Setup
### Setup phpunit
- PHPUnit use for testing php function.
- Add `--dev` flag, because we only need for development purpose.
```
composer require --dev phpunit/phpunit
```
Verify phpunit
```
./vendor/bin/phpunit --version
```

### Run autoload
```
composer dump-autoload
```


### Configure PHPUnit in phpunit.xml
```
phpunit.xml
```

### Technical details
- PHP 8.2.24
- PHPUnit 11.5.55


## Test case
#### Test for UserRegisteration
```
composer test tests/UserRegistrationTest.php
```