### Placement in laravel root folder `/packages/haridas/{place-it}

- update laravel composer.json
```json
"repositories": [
        {
            "type": "path",
            "url": "./packages/haridas"
        }
    ]
```
- add auto load provider in laravel composer.json

```json
 "extra": {
        "laravel": {
            "dont-discover": [],
            "providers": [ 
                "Haridas\\Menu\\Provider\\MenuServiceProvider"
            ]
        }
    },
```
- auto load the package
```json
"autoload": {
        "psr-4": {
            "App\\": "app/",
            "Database\\Factories\\": "database/factories/",
            "Database\\Seeders\\": "database/seeders/",
            "Haridas\\Menu\\": "packages/Haridas/Menu/src/"
        }
    },
```