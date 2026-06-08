# README - AP SIO2 SLAM Laravel Mediateq

## Installation des dépendances et mise en route

Toutes les commandes ci-dessous sont à lancer dans un terminal bash.

1. Se placer dans l’application Laravel

```bash
cd site/L12-mediateq
```

2. Installer les dépendances PHP (Composer)

```bash
composer install
```

3. Préparer l’environnement

```bash
cp .env.exemple .env
```

4. Générer la clé d’application

```bash
php artisan key:generate
```

5. Copier les images du site dans le dossier storage

```bash
cp -r images-ressources/ storage/app/public/images/
```

6. Lier le stockage

```bash
php artisan storage:link
```

7. Installer les dépendances front et compiler les assets

```bash
npm install
npm run dev
```

## Pense-bete utilisations des requetes avec l'ORM Eloquent

Voici un pense‑bête des opérations Eloquent les plus courantes, avec des exemples basés sur le modèle `Client` du projet.

### Repères clés

- Eloquent = ORM de Laravel, chaque table a un modèle (ex: table `clients` → modèle `App\Models\Client`).
- La clé primaire de `Client` est personnalisée: `ID_Client` (déclarée dans le modèle). Les méthodes `find()`/`findOrFail()` utilisent donc cette clé.
- Utilisez l’eager loading `with('relation')` pour éviter le problème N+1 quand vous affichez des relations dans une liste.

### Lecture simple

```php
use App\Models\Client;

// Tous les clients (attention aux gros volumes)
$all = Client::all();

// Un client par clé primaire (ici ID_Client)
$c = Client::find(2);          // null si non trouvé
$c = Client::findOrFail(22);    // 404 si non trouvé

// Premier résultat d’une requête
$first = Client::where('Email', 'like', '%@email.com')->orderBy('Nom')->first();
$first = Client::where('Email', 'like', '%@email.com')->firstOrFail();
```

### Builder de requêtes

```php
// Point d’entrée pour chaîner des conditions
$q = Client::query();

// Filtres
$parType = Client::where('ID_Type_Client', $typeId)->get();
$inscritsRecents = Client::whereNotNull('DateInscription')->orderBy('DateInscription', 'desc')->limit(10)->get();

// Sélection partielle et projections
$emails = Client::orderBy('Nom')->pluck('Email');                 // Collection<string>
$tuples = Client::select('ID_Client','Nom','Prenom')->get();      // Collection d’objets partiels

// Compter
$nbAvecMail = Client::where('Email', 'like', '%@%')->count();
```

### Pagination

```php
// 15 par page; en vue Blade: {{ $clients->links() }}
$clients = Client::orderBy('Nom')->paginate(15);
```

### Création / mise à jour / suppression

```php
// Création (assurez-vous que les champs sont dans $fillable du modèle)
$c = Client::create([
	'Nom' => 'Doe',
	'Prenom' => 'Jane',
	'Email' => 'jane.doe@example.com',
	'MotDePasse' => 'hashIci',
	'ID_Type_Client' => 2,
	'DateInscription' => Carbon::now(),
]);

// Mise à jour
$c->update(['Email' => 'jane@example.org']);

// Suppression
$c->delete();
```

## 🧹 Dépannage Laravel : Commandes de Ménage Artisan

Voici les principales commandes Artisan utiles pour nettoyer et régénérer les caches dans une application Laravel. Ces commandes sont particulièrement utiles en cas de :

- Comportements inattendus après des modifications de config, routes ou vues
- Problèmes de cache en environnement local ou de production
- Déploiement ou mise à jour d'une application

php artisan cache:clear # Vide le cache applicatif (cache driver)
php artisan config:clear # Vide le cache de configuration
php artisan config:cache # Recrée le cache de configuration à partir des fichiers config/
php artisan route:clear # Vide le cache des routes
php artisan route:cache # Recrée le cache des routes
php artisan view:clear # Vide le cache des vues compilées Blade
php artisan view:cache # Compile toutes les vues Blade à l’avance
php artisan event:clear # Vide le cache des événements (si utilisé)
php artisan event:cache # Met en cache les événements/listeners

## Tests fonctionnels (Feature Tests Laravel)

Les tests sont situés dans `site/L12-mediateq/tests/Feature/CatalogueTest.php`.  
Ils utilisent **SQLite en mémoire** (configuré dans `phpunit.xml`) : aucune connexion à la base MySQL n'est nécessaire.

### Lancer les tests

```bash
cd site/L12-mediateq
php artisan test
```

Pour s'arrêter au premier échec :

```bash
php artisan test --stop-on-failure
```

Pour lancer un test spécifique :

```bash
php artisan test tests/Unit/LivreModelTest.php
```

### Tests disponibles

| Méthode                                    | Route testée                       | Ce qui est vérifié                                          |
| ------------------------------------------ | ---------------------------------- | ----------------------------------------------------------- |
| `test_accueil_redirige_vers_catalogue`     | `GET /`                            | Redirection 302 vers `/catalogue`                           |
| `test_page_recherche_simple_accessible`    | `GET /catalogue`                   | HTTP 200, vue `recherche.simple`                            |
| `test_page_recherche_contient_formulaire`  | `GET /catalogue`                   | Présence des champs `searchText`, `searchType` et du bouton |
| `test_recherche_simple_retourne_resultats` | `POST /catalogue/recherche`        | HTTP 200, vue `recherche.resultats`                         |
| `test_recherche_par_type_livre`            | `POST /catalogue/recherche`        | Vue résultats avec variables `livres`, `dvds`, `revues`     |
| `test_page_nouveautes_accessible`          | `GET /catalogue/nouveautes`        | HTTP 200, vue `nouveautes.index`                            |
| `test_page_faq_accessible`                 | `GET /catalogue/faq`               | HTTP 200, présence du mot "FAQ"                             |
| `test_page_recherche_avancee_accessible`   | `GET /catalogue/recherche-avancee` | HTTP 200                                                    |
| `test_route_inexistante_retourne_404`      | `GET /catalogue/inexistant`        | HTTP 404                                                    |
