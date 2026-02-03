<p align="center">
    <a href="https://github.com/yiisoft" target="_blank">
        <img src="https://avatars0.githubusercontent.com/u/993323" height="100px" alt="Yii2 Logo">
    </a>
</p>
<h1 align="center">Yii 2 Basic Project Template</h1>
<br>

# Subscription Module Assessment

## Architecture Decisions

### 1. Model Refactoring
- **Subscription Model**: Moved from raw SQL to `ActiveRecord`. 
- **Behaviors**: Implemented `TimestampBehavior` to handle `created_at` and `updated_at` automatically using Unix timestamps.
- **ActiveQuery**: Created `SubscriptionQuery` to encapsulate common query logic (e.g., `active()`, `expiredTrials()`). This keeps the model and controller clean.
- **Trial Logic**: Added a `beforeSave` hook to automatically set `trial_end_at` to +7 days when a new trial subscription is created.

### 2. Controller and View Refactoring
- **N+1 Fix**: Used eager loading (`with(['user', 'plan'])`) in `actionIndex` to fetch all related data in a single query.
- **Data Security**: Integrated `AccessControl` and manual ownership checks (`user_id === Yii::$app->user->id`) in `actionView`.
- **RBAC**: Implemented role-based checks where admins can view all subscriptions while regular users are restricted to their own.

### 3. Automations
- **Console Command**: `TrialController` now scans for expired trials using the `expiredTrials()` scope and converts them to paid status.
- **Queue Integration**: Instead of sending emails directly, the console command pushes `SendSubscriptionEmailJob` to the Yii2 Queue. This ensures reliability and better performance.

### 4. Database Migrations
- **Idempotency**: Created `m230101_123457_fix_subscription_table` which safely adds missing columns, indexes, and foreign keys regardless of whether the initial broken migration partially succeeded.

## Security Changes
- **RBAC Roles**: Added `admin` and `user` roles.
- **Access Control**: 
    - `SubscriptionController::actionIndex`: Filters results by `user_id` unless the user has `admin` role.
    - `SubscriptionController::actionView`: Throws `ForbiddenHttpException` if a non-admin tries to view someone else's subscription.

## Performance Optimization
- **Before**: N+1 queries. Listing 50 subscriptions resulted in 101 queries (1 for subscriptions + 50 for users + 50 for plans).
- **After**: 3 queries total (1 for subscriptions, 1 for all related users, 1 for all related plans) regardless of the number of rows.

## How to Run

### 1. Database Setup
Create a database named `subscription_db` (or as configured in `config/db.php`).
Run migrations to set up the schema and RBAC:
```bash
# Run all migrations
php yii migrate --interactive=0
```

### 2. Seeding Data
Import the seed data from `data/seed.sql`:
```bash
mysql -u root -p subscription_db < data/seed.sql
```

### 3. Start the Application
You can use the built-in PHP server:
```bash
php yii serve
```
The application will be accessible at `http://localhost:8080`.

### 4. Subscription Module Access
The subscription list is available at:
`http://localhost:8080/subscriptions`

(Note: Requires login. Use `alice` or `bob` from the seed data. The password is the same as the username, e.g., `alice`/`alice` or `bob`/`bob`.)

### 5. Running Automations
To process expired trials and send email notifications:
```bash
# Run trial conversion
php yii trial/run

# Listen to the queue to process email jobs
php yii queue/listen
```

### 6. Running Tests
```bash
vendor/bin/codecept run unit
```

[![Latest Stable Version](https://img.shields.io/packagist/v/yiisoft/yii2-app-basic.svg)](https://packagist.org/packages/yiisoft/yii2-app-basic)
[![Total Downloads](https://img.shields.io/packagist/dt/yiisoft/yii2-app-basic.svg)](https://packagist.org/packages/yiisoft/yii2-app-basic)
[![build](https://github.com/yiisoft/yii2-app-basic/workflows/build/badge.svg)](https://github.com/yiisoft/yii2-app-basic/actions?query=workflow%3Abuild)

DIRECTORY STRUCTURE
-------------------

      assets/             contains assets definition
      commands/           contains console commands (controllers)
      config/             contains application configurations
      controllers/        contains Web controller classes
      mail/               contains view files for e-mails
      models/             contains model classes
      runtime/            contains files generated during runtime
      tests/              contains various tests for the basic application
      vendor/             contains dependent 3rd-party packages
      views/              contains view files for the Web application
      web/                contains the entry script and Web resources



REQUIREMENTS
------------

The minimum requirement by this project template that your Web server supports PHP 7.4.


INSTALLATION
------------

### Install via Composer

If you do not have [Composer](https://getcomposer.org/), you may install it by following the instructions
at [getcomposer.org](https://getcomposer.org/doc/00-intro.md#installation-nix).

You can then install this project template using the following command:

~~~
composer create-project --prefer-dist yiisoft/yii2-app-basic basic
~~~

Now you should be able to access the application through the following URL, assuming `basic` is the directory
directly under the Web root.

~~~
http://localhost/basic/web/
~~~

### Install from an Archive File

Extract the archive file downloaded from [yiiframework.com](https://www.yiiframework.com/download/) to
a directory named `basic` that is directly under the Web root.

Set cookie validation key in `config/web.php` file to some random secret string:

```php
'request' => [
    // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
    'cookieValidationKey' => '<secret random string goes here>',
],
```

You can then access the application through the following URL:

~~~
http://localhost/basic/web/
~~~


### Install with Docker

Update your vendor packages

    docker-compose run --rm php composer update --prefer-dist
    
Run the installation triggers (creating cookie validation code)

    docker-compose run --rm php composer install    
    
Start the container

    docker-compose up -d
    
You can then access the application through the following URL:

    http://127.0.0.1:8000

**NOTES:** 
- Minimum required Docker engine version `17.04` for development (see [Performance tuning for volume mounts](https://docs.docker.com/docker-for-mac/osxfs-caching/))
- The default configuration uses a host-volume in your home directory `.docker-composer` for composer caches


CONFIGURATION
-------------

### Database

Edit the file `config/db.php` with real data, for example:

```php
return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=yii2basic',
    'username' => 'root',
    'password' => '1234',
    'charset' => 'utf8',
];
```

**NOTES:**
- Yii won't create the database for you, this has to be done manually before you can access it.
- Check and edit the other files in the `config/` directory to customize your application as required.
- Refer to the README in the `tests` directory for information specific to basic application tests.


TESTING
-------

Tests are located in `tests` directory. They are developed with [Codeception PHP Testing Framework](https://codeception.com/).
By default, there are 3 test suites:

- `unit`
- `functional`
- `acceptance`

Tests can be executed by running

```
vendor/bin/codecept run
```

The command above will execute unit and functional tests. Unit tests are testing the system components, while functional
tests are for testing user interaction. Acceptance tests are disabled by default as they require additional setup since
they perform testing in real browser. 


### Running  acceptance tests

To execute acceptance tests do the following:  

1. Rename `tests/acceptance.suite.yml.example` to `tests/acceptance.suite.yml` to enable suite configuration

2. Replace `codeception/base` package in `composer.json` with `codeception/codeception` to install full-featured
   version of Codeception

3. Update dependencies with Composer 

    ```
    composer update  
    ```

4. Download [Selenium Server](https://www.seleniumhq.org/download/) and launch it:

    ```
    java -jar ~/selenium-server-standalone-x.xx.x.jar
    ```

    In case of using Selenium Server 3.0 with Firefox browser since v48 or Google Chrome since v53 you must download [GeckoDriver](https://github.com/mozilla/geckodriver/releases) or [ChromeDriver](https://sites.google.com/a/chromium.org/chromedriver/downloads) and launch Selenium with it:

    ```
    # for Firefox
    java -jar -Dwebdriver.gecko.driver=~/geckodriver ~/selenium-server-standalone-3.xx.x.jar
    
    # for Google Chrome
    java -jar -Dwebdriver.chrome.driver=~/chromedriver ~/selenium-server-standalone-3.xx.x.jar
    ``` 
    
    As an alternative way you can use already configured Docker container with older versions of Selenium and Firefox:
    
    ```
    docker run --net=host selenium/standalone-firefox:2.53.0
    ```

5. (Optional) Create `yii2basic_test` database and update it by applying migrations if you have them.

   ```
   tests/bin/yii migrate
   ```

   The database configuration can be found at `config/test_db.php`.


6. Start web server:

    ```
    tests/bin/yii serve
    ```

7. Now you can run all available tests

   ```
   # run all available tests
   vendor/bin/codecept run

   # run acceptance tests
   vendor/bin/codecept run acceptance

   # run only unit and functional tests
   vendor/bin/codecept run unit,functional
   ```

### Code coverage support

By default, code coverage is disabled in `codeception.yml` configuration file, you should uncomment needed rows to be able
to collect code coverage. You can run your tests and collect coverage with the following command:

```
#collect coverage for all tests
vendor/bin/codecept run --coverage --coverage-html --coverage-xml

#collect coverage only for unit tests
vendor/bin/codecept run unit --coverage --coverage-html --coverage-xml

#collect coverage for unit and functional tests
vendor/bin/codecept run functional,unit --coverage --coverage-html --coverage-xml
```

You can see code coverage output under the `tests/_output` directory.
