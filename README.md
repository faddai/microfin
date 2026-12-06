# microfin

A micro-finance solution written using the Laravel web framework.

[![Build Status](https://travis-ci.org/faddai/microfin.svg?branch=master)](https://travis-ci.org/faddai/microfin)
[![codecov](https://codecov.io/gh/faddai/microfin/branch/master/graph/badge.svg)](https://codecov.io/gh/faddai/microfin)

## Getting Started

These instructions will get you a copy of the project up and running on your local machine for development and testing purposes. See deployment for notes on how to deploy the project on a live system.

### Prerequisites

* PHP ^8.3 with the `mbstring`, `xml`, `sqlite3`, `curl`, `zip`, `bcmath`, `intl` and `gd` extensions
* [Composer](https://getcomposer.org/doc/00-intro.md) 2.x
* A database: SQLite (simplest for local development) or MySQL

### Installing

Please run the following commands to setup your development env up.

```bash
# clone this repository
git clone https://github.com/faddai/microfin.git

# change directory
cd microfin/

# install the project's dependencies using Composer
composer install

# make a copy of the .env.example to configure the application
# for your local environment
cp .env.example .env

# generate the application key
php artisan key:generate
```

**Update your `.env` file with appropriate values for your database, cache, mail, etc.**

For local development the simplest database is SQLite. Create the database file and point `.env` at it:

```bash
touch database/database.sqlite
```

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/microfin/database/database.sqlite
```

For MySQL instead, set `DB_CONNECTION=mysql` with `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` (the defaults in `.env.example` are the old Homestead values - update them for your own server). For outgoing mail in development, set `MAIL_MAILER=log` to write mail to the log instead of sending it.

```bash
# run the migrations together with the seeders to setup the database
php artisan migrate --seed
```

Run the setup command to create a Super admin user for the application (it asks for a name, email and password interactively):

```bash
php artisan microfin:setup
```
### Running the application

You can use the development server that ships with Laravel by running, from the project root:

```bash
php artisan serve
```
You can visit [http://localhost:8000](http://localhost:8000) to see the application in action.

## Running the tests

There are tests for some Controllers, Jobs, Entities and Listeners available in the `tests/` directory. They run against an in-memory SQLite database (see `phpunit.xml`), so no database setup is needed first.

```bash
# to run all tests
vendor/bin/phpunit
```

## Deployment

TDB

## Built With

* [Laravel](https://laravel.com) - The web framework used
* [Bootstrap](https://getbootstrap.com/) - The CSS framework used

## Contributing

TDB

## Authors

* **Francis Addai** - *Initial work* - [faddai](https://github.com/faddai)


## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details

