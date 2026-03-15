contacts manager  laravel CRUD
-- description
cette application web permet de gerer des contacts avec les operations CRUD

-- L'utilisateur peut :
    - ajouter un contact
    - afficher la liste des contacts
    - modifier un contact
    - supprimer un contact

-- stack utilisée
    - laravel
    - php
    - mySQL
    - bootstrap 5

-- fonctionnalites
    - ajout de contact
    - liste des contacts
    - modification de contact
    - suppression de contact
    - validation des champs (email et telephone)

-- routes principales

    | Method  |    Route |    Description 
    
    | GET     | /contacts | liste des contacts 
    | GET | /contacts/create | formulaire ajout 
    | POST | /contacts | enregistrer contact 
    | GET | /contacts/{contact}/edit | modifier contact 
    | PUT | /contacts/{contact} | mettre a jour contact 
    | DELETE | /contacts/{contact} | supprimer contact 


-- structure du projet
--app
    |
    -- model
       - contact
--http
    |
     --controller:
        - ContactController
--resources
    |
    --views
      --contacts
        - index.blade.php
        - create.blade.php
        - edit.blade.php
--routes
    -web
