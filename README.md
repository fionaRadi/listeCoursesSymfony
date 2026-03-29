# Liste2Courses par CoursesMalin

## Installation

Les instructions suivantes vous permettront de mettre en place Liste2Courses.
Des utilisateurs génériques seront créés par défaut. Ils seront de la forme : usern@example.com (avec n un nombre, exemple : user1@example.com) avec comme mot de passe "password".

Un admin est également créé : minh@ad.fr avec comme mot de passe "Admin01*"

1. Cloner le dépôt
2. Créer un fichier .env.local à la racine du projet et renseigner la ligne suivante en remplaçant les éléments correspondants ```DATABASE_URL="mysql://NOM_UTILISATEUR:MOT_DE_PASSE@ADRESSE_BD/NOM_BD?serverVersion=VERSION_BD"```
3. ```composer install```
4. ```npm install```
5. Créer une base de données (exemple: liste2courses)
6. ```php bin/console doctrine:migrations:diff```
7. ```php bin/console doctrine:migrations:migrate```
8. ```php bin/console doctrine:fixtures:load```
9. ```npm run watch```
10. Démarrer votre serveur, soit avec Xampp, Wampp ou encore ```symfony server:start```
11. C'est terminé, vous pouvez maintenant accéder à Liste2Courses !