# SONATRACH — Gestion des Formations
## Setup XAMPP/WAMP (5 étapes)

### 1. Copier le dossier
```
C:\xampp\htdocs\sonatrach-formations\
```

### 2. Créer la base de données
- Ouvrir **phpMyAdmin** → http://localhost/phpmyadmin
- Cliquer **Importer**
- Sélectionner le fichier `sql/database.sql`
- Cliquer **Exécuter**

### 3. Configurer la connexion (si besoin)
Ouvrir `includes/config.php` et modifier :
```php
define('DB_USER', 'root');   // votre user MySQL
define('DB_PASS', '');       // votre mot de passe MySQL
```

### 4. Lancer l'application
Ouvrir le navigateur → http://localhost/sonatrach-formations/

### 5. Connexion
| Rôle        | Email                      | Mot de passe |
|-------------|----------------------------|--------------|
| Admin RH    | admin@sonatrach.dz         | password     |
| Formateur   | r.mebarki@sonatrach.dz     | password     |
| Participant | a.benali@sonatrach.dz      | password     |

---

## Structure du projet
```
sonatrach-formations/
├── index.php               ← Page de connexion
├── logout.php              ← Déconnexion
├── dashboard.php           ← Tableau de bord
├── includes/
│   ├── config.php          ← Config BDD
│   ├── auth.php            ← Sessions & sécurité
│   ├── header.php          ← Layout sidebar + topbar
│   ├── footer.php          ← Fermeture layout
│   └── print_attestation.php ← Template PDF
├── pages/
│   ├── formations.php      ← CRUD formations
│   ├── participants.php    ← CRUD participants
│   ├── affectations.php    ← Affecter participants
│   ├── presence.php        ← Feuille de présence
│   ├── attestations.php    ← Générer attestations
│   └── statistiques.php   ← Rapports & stats
├── assets/
│   ├── css/style.css       ← Design orange & noir
│   └── js/app.js           ← Modals & interactions
└── sql/
    └── database.sql        ← Structure + données test
```

## Technologies
- **Backend** : PHP 8+ avec PDO
- **Base de données** : MySQL 5.7+
- **Frontend** : HTML5, CSS3, JavaScript (vanilla)
- **Sécurité** : Sessions PHP, password_hash(), htmlspecialchars()
