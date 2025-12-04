## In composer.json
"repositories": [
        {
            "type": "path",
            "url": "../packages/haridas"
        }
    ]

## install package
```base
    composer require haridas/menu:*@dev
```
## publish files
```base
    php artisan menu:install
```