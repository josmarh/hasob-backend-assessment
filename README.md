# DMO Savings bond

## Installation
* Clone repository `git clone https://github.com/josmarh/hasob-backend-assessment`
* Move into project path `cd hasob-backend-assessment`
* Run composer update from inside <strong>hasob-foundation-core-bs-5</strong> package and then from inside <strong>dmo-savings-bond-module</strong>, and then from inside <strong>dmo-savings-bond-portal</strong>. This should resolve your package dependencies.
* Create DB and copy .env.example to .env `cp .env.example .env` in <strong>dmo-savings-bond-portal</strong>, ensure you have setup your local database
* Generate APP_KEY `php artisan key:generate`
* Run migration `php artisan migrate`
* Run app `php artisan serve`

## Assessment Task
<p>This task is focused on only the Bond Offer entity, its model, controllers, events, listeners, and user interfaces</p>

<strong>Test cases:</strong>

* CRUD test to ensure the model creates a record, retrieves records, updates records, and delete records.
* Relationship tests to ensure that the relationship functions in the models return the appropriate relationships.
* Event/Listener test to ensure that the events are being raised and fired correctly.

<p>To run test, cd into <strong>dmo-savings-bond-portal</strong> and run `php artisan test`</p>

<strong>UI Improvement:</strong>

* The listing user interface
* The create/edit user interface
* The detail page, showing the entity and its related records.

<p>To review UI update: </p> 

* Login to <strong>dmo-savings-bond-portal</strong> using the following credentials `admin@app.com|password`.
* Navigate to SavingsBond Admin > Bond Offers
* Create, Update a record, preview listing records