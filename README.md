# 👗 ChicFemme - E-Commerce Fashion Platform

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.0-red?style=for-the-badge&logo=laravel" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php" alt="PHP">
  <img src="https://img.shields.io/badge/TailwindCSS-3.0-38B2AC?style=for-the-badge&logo=tailwind-css" alt="Tailwind">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License">
</p>

<p align="center">
  Une plateforme e-commerce élégante et moderne pour la mode féminine, développée avec Laravel 12 et TailwindCSS.
</p>

---

## ✨ Aperçu

**ChicFemme** est une application web e-commerce complète dédiée à la mode féminine. Elle offre une expérience utilisateur premium avec un design moderne et des fonctionnalités robustes pour la gestion de produits, commandes, et utilisateurs.

## 🎯 Fonctionnalités

### 🛍️ Espace Client
- **Catalogue de produits** - Navigation par catégories avec filtres avancés
- **Recherche intelligente** - Trouvez rapidement vos produits préférés
- **Achat rapide** - Système de commande simplifié avec formulaire modal
- **Panier d'achat** - Gestion complète du panier avec mise à jour en temps réel
- **Authentification sécurisée** - Inscription et connexion avec Laravel Breeze
- **Page À propos** - Présentation de la marque et des valeurs
- **Formulaire de contact** - Communication directe avec l'équipe

### 👨‍💼 Tableau de Bord Administrateur
- **Dashboard analytiques** - Statistiques de ventes et indicateurs clés
- **Gestion des produits** - CRUD complet (Créer, Lire, Modifier, Supprimer)
- **Gestion des utilisateurs** - Vue et administration des comptes clients
- **Gestion des commandes** - Suivi et traitement des commandes
- **Messages de contact** - Consultation des demandes clients
- **Interface moderne** - Design épuré et intuitif

## 🛠️ Technologies Utilisées

### Backend
- **Laravel 12** - Framework PHP moderne et élégant
- **Laravel Breeze** - Authentification simple et sécurisée
- **MySQL** - Base de données relationnelle
- **Eloquent ORM** - Gestion intuitive des données

### Frontend
- **Blade Templates** - Moteur de templates Laravel
- **TailwindCSS** - Framework CSS utility-first
- **Vite** - Build tool ultra-rapide
- **JavaScript** - Interactivité et animations

### Outils de Développement
- **Composer** - Gestionnaire de dépendances PHP
- **NPM** - Gestionnaire de paquets JavaScript
- **PHPUnit** - Tests unitaires
- **Laravel Pint** - Formatage du code

## 📋 Prérequis

Avant de commencer, assurez-vous d'avoir installé :

- **PHP** >= 8.2
- **Composer** >= 2.0
- **Node.js** >= 18.0 & NPM
- **MySQL** >= 8.0
- **XAMPP** (ou tout autre serveur local)

## 🚀 Installation

### 1️⃣ Cloner le Projet

```bash
git clone https://github.com/votre-username/ChicFemme.git
cd ChicFemme
```

### 2️⃣ Installer les Dépendances

```bash
# Installer les dépendances PHP
composer install

# Installer les dépendances JavaScript
npm install
```

### 3️⃣ Configuration de l'Environnement

```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

### 4️⃣ Configuration de la Base de Données

Modifiez le fichier `.env` avec vos informations de base de données :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=chicfemme
DB_USERNAME=root
DB_PASSWORD=
```

### 5️⃣ Créer la Base de Données

Créez une base de données nommée `chicfemme` dans MySQL :

```sql
CREATE DATABASE chicfemme CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6️⃣ Exécuter les Migrations

```bash
# Exécuter les migrations et seeders
php artisan migrate --seed
```

### 7️⃣ Créer le Lien de Stockage

```bash
php artisan storage:link
```

## 🎮 Utilisation

### Démarrer le Serveur de Développement

#### Option 1 : Commande Complète (Recommandée)

```bash
composer run dev
```

Cette commande démarre simultanément :
- Serveur Laravel (`php artisan serve`)
- Queue worker
- Logs en temps réel
- Vite dev server

#### Option 2 : Commandes Séparées

**Terminal 1 - Serveur Laravel :**
```bash
php artisan serve
```

**Terminal 2 - Build des Assets :**
```bash
npm run dev
```

### Accéder à l'Application

- **Frontend** : [http://localhost:8000](http://localhost:8000)
- **Admin** : [http://localhost:8000/admin](http://localhost:8000/admin)

### Comptes Par Défaut

Après l'exécution des seeders, vous pouvez utiliser :

**Administrateur :**
- Email : `admin@chicfemme.com`
- Mot de passe : `password`

**Client :**
- Email : `user@chicfemme.com`
- Mot de passe : `password`

## 📁 Structure du Projet

```
ChicFemme/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Contrôleurs admin
│   │   │   ├── Auth/           # Contrôleurs d'authentification
│   │   │   ├── CartController.php
│   │   │   ├── ContactController.php
│   │   │   ├── HomeController.php
│   │   │   └── ProductController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   └── Models/
│       ├── Category.php
│       ├── Contact.php
│       ├── Order.php
│       ├── OrderItem.php
│       ├── Product.php
│       └── User.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── admin/              # Vues admin
│   │   ├── auth/               # Vues d'authentification
│   │   ├── shop/               # Vues boutique
│   │   ├── home.blade.php
│   │   ├── about.blade.php
│   │   └── contact.blade.php
│   └── css/
│       └── app.css
├── routes/
│   ├── web.php
│   └── auth.php
└── public/
    └── images/
```

## 🗺️ Routes Principales

### Routes Publiques

| Méthode | URI | Description |
|---------|-----|-------------|
| GET | `/` | Page d'accueil |
| GET | `/about` | Page à propos |
| GET | `/shop` | Catalogue produits |
| GET | `/category/{slug}` | Produits par catégorie |
| GET | `/product/{id}` | Détails d'un produit |
| GET | `/contact` | Formulaire de contact |
| POST | `/contact` | Envoi du formulaire |

### Routes Authentifiées

| Méthode | URI | Description |
|---------|-----|-------------|
| POST | `/product/{product}/quick-buy` | Achat rapide |
| GET | `/cart` | Voir le panier |
| POST | `/cart/add/{product}` | Ajouter au panier |
| DELETE | `/cart/remove/{product}` | Retirer du panier |
| POST | `/cart/checkout` | Valider la commande |

### Routes Admin (Protégées)

| Méthode | URI | Description |
|---------|-----|-------------|
| GET | `/admin` | Dashboard admin |
| Resource | `/admin/products` | Gestion des produits |
| Resource | `/admin/orders` | Gestion des commandes |
| Resource | `/admin/users` | Gestion des utilisateurs |

## 🗃️ Modèles de Données

### Entités Principales

- **User** - Utilisateurs (clients et administrateurs)
- **Product** - Produits avec images, prix, stock, etc.
- **Category** - Catégories de produits
- **Order** - Commandes clients
- **OrderItem** - Articles dans les commandes
- **Contact** - Messages de contact

## 🧪 Tests

### Exécuter les Tests

```bash
# Tous les tests
php artisan test

# Tests spécifiques
php artisan test --filter=SiteTest

# Avec couverture
php artisan test --coverage
```

## 📦 Build de Production

### Compiler les Assets

```bash
npm run build
```

### Optimiser Laravel

```bash
# Cache de configuration
php artisan config:cache

# Cache des routes
php artisan route:cache

# Cache des vues
php artisan view:cache

# Optimisation de l'autoloader
composer install --optimize-autoloader --no-dev
```

## 🎨 Design & Interface

L'application utilise un système de design moderne avec :

- **Palette de couleurs élégante** - Couleurs harmonieuses et professionnelles
- **Typographie premium** - Polices Google Fonts (Inter, Roboto)
- **Animations fluides** - Micro-interactions pour une meilleure UX
- **Design responsive** - Compatible mobile, tablette et desktop
- **Glassmorphism** - Effets visuels modernes
- **Mode sombre** - Interface adaptative

## 🔒 Sécurité

- ✅ Authentification Laravel Breeze (bcrypt)
- ✅ Protection CSRF sur tous les formulaires
- ✅ Validation des données côté serveur
- ✅ Middleware d'authentification et d'autorisation
- ✅ Sanitisation des entrées utilisateur
- ✅ Gestion sécurisée des sessions

## 🤝 Contribution

Les contributions sont les bienvenues ! Pour contribuer :

1. **Fork** le projet
2. **Créez** une branche pour votre fonctionnalité (`git checkout -b feature/AmazingFeature`)
3. **Committez** vos changements (`git commit -m 'Add some AmazingFeature'`)
4. **Poussez** vers la branche (`git push origin feature/AmazingFeature`)
5. **Ouvrez** une Pull Request

### Standards de Code

- Suivre les conventions **PSR-12** pour PHP
- Utiliser **Laravel Pint** pour le formatage
- Écrire des **tests** pour les nouvelles fonctionnalités
- Commenter le code complexe

## 📝 License

Ce projet est sous licence **MIT**. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

## 👤 Auteur

**Votre Nom**

- GitHub: [@votre-username](https://github.com/votre-username)
- Email: votre.email@example.com

## 🙏 Remerciements

- [Laravel](https://laravel.com) - Framework PHP élégant
- [TailwindCSS](https://tailwindcss.com) - Framework CSS utility-first
- [Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze) - Kit de démarrage d'authentification
- Toute la communauté open source

## 📞 Support

Pour toute question ou problème :

- 🐛 **Bug Reports** : [GitHub Issues](https://github.com/votre-username/ChicFemme/issues)
- 💬 **Discussions** : [GitHub Discussions](https://github.com/votre-username/ChicFemme/discussions)
- 📧 **Email** : support@chicfemme.com
<img width="1886" height="980" alt="chicfeme" src="https://github.com/user-attachments/assets/05604892-a403-4d30-ae98-10fe19814fd3" />
<img width="1887" height="985" alt="chicfeme1" src="https://github.com/user-attachments/assets/e3483d4e-0779-4377-bb34-dc9643f181da" />
<img width="1886" height="977" alt="chicfeme2" src="https://github.com/user-attachments/assets/14d977f5-b7e1-4b5c-b2b1-51f80ccd80a4" />
<img width="1892" height="987" alt="chicfeme3" src="https://github.com/user-attachments/assets/b96c651a-98e5-4b34-8d6b-f2711a03b6b2" />
<img width="1885" height="980" alt="chicfeme4" src="https://github.com/user-attachments/assets/f545e47f-ae53-4cdd-b0d1-94d17732d584" />
<img width="1887" height="982" alt="chicfeme5" src="https://github.com/user-attachments/assets/faba2987-5bcf-4458-b3f9-0a34eba2cb27" />
<img width="1886" height="978" alt="chicfeme6" src="https://github.com/user-attachments/assets/e41233a4-5716-4dfd-bf7a-51946a9bf989" />
<img width="1915" height="982" alt="chicfeme7" src="https://github.com/user-attachments/assets/802e3683-f17b-414a-9a59-25bdc2fe068a" />
<img width="1906" height="983" alt="chicfeme8" src="https://github.com/user-attachments/assets/5a81ff02-805e-4517-951a-4950849817c5" />

---

<p align="center">
  Fait avec ❤️ par l'équipe ChicFemme
</p>
