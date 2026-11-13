### TP1:
Create the Symfony project:
symfony new tp1_sf7 --webapp --version="7.4.*"
Start the Symfony local server
cd path/tp1_sf7
symfony server:start
Test the project
Open in your browser: http://127.0.0.1:8000/

### TP2: Création de Controller
Master routing using YAML files
Master routing using annotations (attributes)
Master routing with and without parameters
Create and call Twig views
Master sending parameters to Twig views
Master data handling in Twig views

### TP3:Twig et Bootstrap 5
Understand inheritance in Twig views
Modify inherited blocks in Twig views
Master the integration of Bootstrap in your project
Understand how to integrate a menu (navbar) in your project
Master sending an array of data to Twig views
Master handling an array of data in Twig views

### TP4 :
#### create database:
php bin/console doctrine:database:create
#### create entity Article:
php bin/console make:entity Article
php bin/console make:crud Article
#### create table Article:
php bin/console make:migration
php bin/console doctrine:migrations:migrate 

php bin/console cache:clear

symfony server:start
### TP5 :
Add custum form controle
### TP6 :
php bin/console make:entity Categorie
DELETE FROM article;

php bin/console make:migration
php bin/console doctrine:migrations:migrate

## TP7
UPload image