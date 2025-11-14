# CakePHP 5 CRM layer

This directory contains the CakePHP 5 ORM layer that replaces the legacy CakePHP 2.x models.  
Key improvements:

* Dedicated Table/Entity classes for `customers`, `contacts`, `callbacks`, `core_settings`, `users`, `mt_queues`, and `mt_statuses` (see `src/Model`).
* Shared Timestamp + SoftDelete behaviors so the ORM automatically keeps the `created`/`updated`/`deleted` columns in sync.
* Finder scopes (`findSearch`, `findPending`, `findActive`, etc.) that encapsulate all of the filtering logic that used to live in hand-written SQL strings.
* A Phinx migration (`config/Migrations/20240201000000_CreateCrmTables.php`) that can be used to bootstrap the schema on a clean database.

## Running the migrations

```bash
cd cakephp5_newcrm
composer install # only needed the first time to pull cakephp/migrations
bin/cake migrations migrate
```

The migration mirrors the structures found in `democrm.sql`. If you prefer to seed a database with production data, you can import that dump directly and then run the migrations with the `--no-lock` flag so the ORM layer recognises the schema without rewriting existing tables.

## Finder usage

Each Table exposes high-level finders to replace the raw SQL pagination queries from the legacy models. Examples:

```php
// CustomersController::index()
$customers = $this->Customers
    ->find('search', ['filters' => $this->request->getQueryParams()])
    ->contain(['CreatedUsers'])
    ->all();

// ContactsController::index()
$contacts = $this->Contacts
    ->find('search', ['filters' => $this->request->getQueryParams()])
    ->limit(50)
    ->all();

// Pending callbacks ordered by date/time
$callbacks = $this->Callbacks->find('pending')->all();
```

All of the filter names match the ones used by the CakePHP 2.x search forms (`s_tel_only`, `s_date_from_create`, etc.) so existing controllers can simply swap `paginate` calls for `find('search')` and keep their query parameter parsing unchanged.
