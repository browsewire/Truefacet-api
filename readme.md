
## Truefacet API

#### Setup

##### Local setup

1. Install the `mcrypt` PHP module
	- `brew install php5-mcrypt`
2. Create a new vhost for nginx:
	- `vim /usr/local/etc/nginx/sites-available/truefacet-api`
3. Partial vhost config:
    ```
    server {
        listen      80;
        server_name truefacet-api.com;
        root        /var/www/truefacet-api/;
        index index.php;
        
        ...
    }
    ```
4. Create two symbolic links: 1. from the public directory to your server root, and 2. from */sites-available/* to */sites-enabled/*
	- `ln -s ${this project directory}/public /var/www/truefacet-api`
    - `ln -s /usr/local/etc/nginx/sites-available/truefacet-api /usr/local/etc/nginx/sites-enabled/truefacet-api`
5. Reload nginx
    - `sudo nginx -s reload`
6. [Install Composer](https://getcomposer.org/doc/00-intro.md#locally) if you do not have it
    
##### Project Configuration

1. Create two copies of *.env.example*: 
    - *.env*
    - *.env.local* (or *.env.{{environmentName}}*
    The variable piece, {{environmentName}}, can be any arbitrary string. With the exception of: 
        - `testing` (unit-testing)
        - `local` (local development. loads some dev classes like generating migration files. This will cause errors if you ran composer with `--no-dev`) )
        - `production` (production. some artisan commands will require a --force option to prevent bad things. eg, `migrate:rollback` will delete your tables)
2. The *.env* file should only contain the APP_ENV key and value, whereas *.env.local* will contain all other keys, and have your local values. The `APP_ENV` variable should be set to `local` for local development. For production, you should have a file named *.env.production* (the string value matters).
	1. If `APP_DEBUG=true`, any exceptions thrown when hitting API endpoints will result in detailed error messages rendered on your browser. Additionally, ElasticSearch endpoints will output the ES query as a string.
    These will not show up if hit via an AJAX request. The logic for this is located in `${this project directory}/app/Exceptions/Handler.php`
	2. Examples:
    
        *.env* : 
        ```php
        APP_ENV=local
        ```
    
        *.env.local* (note the lack of APP_ENV):
        ```php
        APP_DEBUG=true
        APP_KEY=SomeRandomString
        
        DB_HOST=localhost
        DB_DATABASE=homestead
        DB_USERNAME=homestead
        ...
        ```
3. Install the 3rd party PHP packages
    - `composer install`
    
4. Generate your application key (used for encrypting db entries, like user passwords, etc.)
	- `php artisan key:generate`
4. If you're using an IDE like PHPStorm or Intellij IDEA, you can run the following so that the IDE can properly hint methods for Laravel Facades
	- `php artisan ide-helper:generate` 
5. Environment file config (aka, your *.env.{{environmentName}}* file). Make sure to set the correct values for your environment file. For production, APP_DEBUG should be `false`. If there are any spaces within your values, use double quotes.
    - e.g. - `KEY_KEY="my value"` ***not*** `KEY_KEY=my value`


    
--- 

#### Hitting endpoints

1. All available routes will be in the *routes.php* file, located in `${this project directory}/app/Http`. For example, the product search endpoint should be available at:
    http://truefacet-api.com/api/products/search
    
--- 

#### Unit testing

1. On OS X, install phpunit via `brew install phpunit`
2. The test database will need to be created manually. Match the db config with the one on production (as of this writing, default).
3. Unit tests can be run via `phpunit`. To only run specific ones, there are multiple groups set up, which can be run individually via `phpunit --group {{groupName}}`
4. Only select tables have migration files (see below). To create additional migration files, run `php artisan migrate:generate --tables={{comma seperated list of tables}} --env=local`. You will need to do this on the `local` environment, and have development packages installed (via `composer install`)

For now, only the following tables have migration files (basically, the category and product tables, and all their auxiliary tables):
    
    core_store
    core_config_data
    eav_attribute
    eav_attribute_group
    eav_attribute_label
    eav_attribute_option
    eav_attribute_option_value
    eav_attribute_set
    eav_entity
    eav_entity_attribute
    eav_entity_datetime
    eav_entity_decimal
    eav_entity_int
    eav_entity_store
    eav_entity_text
    eav_entity_type
    eav_entity_varchar
    catalog_category_entity
    catalog_category_entity_datetime
    catalog_category_entity_decimal
    catalog_category_entity_int
    catalog_category_entity_text
    catalog_category_entity_varchar
    catalog_category_product
    catalog_product_entity
	
	