<!-- Architecture MVC -->

L’architecture MVC (Modèle – Vue – Contrôleur) permet de séparer
les responsabilités de l’application :

- Le MODEL gère la logique métier et l’accès à la base de données.
- La VIEW est responsable de l’affichage.
- Le CONTROLLER fait le lien entre le Model et la View.

et cette séparation rend le code plus lisible et plus évolutif.



<!-- Flux de requête -->

URL → index.php (Routeur) → Controller → Model → View

1. L’utilisateur accède à une URL.
2. La requête arrive dans ''index.php'', qui est le point d’entrée unique.
3. ''index.php'' redirige la requête vers le contrôleur concerné.
4. Le contrôleur appelle le modèle pour récupérer les données.
5. Le modèle interagit avec la base de données.
6. Les données sont envoyées à la vue.
7. La vue affiche le résultat à l’utilisateur.

 <!-- Classes principales -->

### BaseModel
- Classe abstraite.
- Contient la connexion à la base de données.
- Évite la duplication du code.
- Les classes ''Categorie'' et ''Vehicule'' héritent de ''BaseModel''.

### BaseController
- Classe abstraite.
- Contient la logique commune aux contrôleurs.
- Permet d’organiser le traitement des requêtes.

---

 <!-- Concepts de POO -->

- Encapsulation : les données sont protégées et accessibles via des méthodes.
- Héritage : les modèles héritent de ''BaseModel'''.
- Abstraction : utilisation de classes abstraites pour définir une structure commune.
- Polymorphisme : possibilité d’avoir des comportements différents via les classes enfants.

    
 <!-- Autoload PSR-4 -->

Un autoload PSR-4 natif est utilisé dans ''index.php'' afin de charger
automatiquement les classes sans utiliser plusieurs ''require''.
Cela améliore la lisibilité et l’organisation du code.
