## Installation steps
- Clone repository  
- Run composer update in cmd  
- import database structure from db folder  
- Change database credentials in **.env** file  
- open cmd and run **php artisan key:generate** to generate APP_KEY  
- add following line **Schema::defaultStringLength(191);** in **app/Providers/AppServiceProvider** under **boot** function  
- run **php artisan serve** in cmd and run **http://localhost:8000** in browser or directly **localhost/arcon-admin** in browser  
- [https and custom domain in xampp](https://shellcreeper.com/how-to-create-valid-ssl-in-localhost-for-xampp/)  
- [https and custom domain in xampp](https://www.ssldragon.com/blog/how-to-install-an-ssl-certificate-for-localhost-xampp/)
- [https and custom domain in xampp](https://medium.com/@ajtech.mubasheer/setup-https-in-xampp-for-localhost-bc3d01393f31)

## Composer Commands
- In order to get the latest versions of the dependencies by running **composer update** command  
- Show all packages, not just outdated **composer show -l**  
- Show all outdated packages **composer show -lo**  
- Deletes all content from Composer's cache directories by running **composer composer clearcache** command  
- To get the current memory_limit value, run: **php -r "echo ini_get('memory_limit').PHP_EOL;"**  
- change **memory_limit=128M** to higher value or **-1** for composer memory limit issue  

## Git Command
- To add files into index of git use command **git add * **  
- To reset last add run command **git reset**  
- To commit run command **git commit -m "COMMENTS"**  
- To push it to server run command **git push**  
- To pull it from server run command **git pull**  
- To discard changes on selected file run command **git checkout -- <file_name>**  
- [Github Username](https://stackoverflow.com/questions/43378060/meaning-of-the-github-message-push-declined-due-to-email-privacy-restrictions)  

## Local Environment
- APP_ENV=local  
- APP_DEBUG=true  
- composer update  
- php artisan optimize:clear

## Production Environment
- APP_ENV=production  
- APP_DEBUG=false  
- composer install --optimize-autoloader --no-dev  
- php artisan config:cache  
- php artisan route:cache  
- php artisan view:cache  
- public_html/bootstrap/cache rename config.php to configg.php for error free  

## Clear Cache
- Clear Application cache **php artisan cache:clear**  
- Clear route cache **php artisan route:cache**  
- Clear config cache **php artisan config:clear**  
- Clear compiled view files **php artisan view:clear**  
- Clear all cache **php artisan optimize:clear**

## Base default paths
- Path to the project's root folder echo **base_path();**  
- Path to the 'app' folder echo **app_path();**  
- Path to the 'public' folder echo **public_path();**  
- Path to the 'storage' folder echo **storage_path();**  
- Path to the 'storage/app' folder echo **storage_path('app');**  

## Remove public from URL
- Create .htaccess in laravel root folder file and copy below code
```
RewriteEngine On

RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)/$ /$1 [L,R=301]

RewriteCond %{REQUEST_URI} !(\.css|\.scss|\.js|\.ico|\.png|\.jpg|\.gif|\.svg|robots\.txt|\.woff2|\.woff|\.ttf|\.map)$ [NC]
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^ index.php [L]

RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_URI} !^/public/
RewriteRule ^(assets|css|fonts|images|js|sass|plugins|vendors|vendor)/(.*)$ public/$1/$2 [L,NC]
```
- Create index.php in laravel root folder file and copy below code  

```php
<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

// This file allows us to emulate Apache's "mod_rewrite" functionality from the
// built-in PHP web server. This provides a convenient way to test a Laravel
// application without having installed a "real" web server software here.
if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    return false;
}

require_once __DIR__.'/public/index.php';
```

## Artisan Command
- https://quickadminpanel.com/blog/list-of-16-artisan-make-commands-with-parameters/  
- Create controller with resources **php artisan make:controller PhotoController --resource**  
- Run queue with **php artisan queue:work --queue=course_interactions**

## Artisan Command for database
- Create table **php artisan make:migration create_users_table**  
- Create column to table **php artisan make:migration add_faq_category_id_to_faqs_table --table=faqs**  
- Run to migrate databse schema **php artisan migrate**  

## Insert New records
- create function will auto-increment the primary key  
- insert function can create new as primary id 1  
- [Reference 1](https://www.youtube.com/watch?v=Qm4KZCN-I7Q)  

## composer command
- remove package by **composer remove vendor/package-name**  
- get latest package status by **composer show -l**  

## vendor/facade/ignition/config/flare.php
- change to false 'collect_git_information' => false,

## Auto generate table relationship
- reliese/laravel -> [Docs](https://github.com/reliese/laravel)
- php artisan code:models (All Tables)
- php artisan code:models --table=users (Specific Tables)

## Laravel Telescope
- vendor\laravel\telescope\resources\views
```javascript
window.Telescope.path = 'arcon-admin/telescope'; Add in script
```

## Admin Theme
[Cuba](http://admin.pixelstrap.com/cuba/theme/landing-page.html)
