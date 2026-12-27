# EvenXt

Billetterie d'événements : on trouve une sortie, on réserve, on reçoit un billet avec un code QR. Les organisateurs publient leurs événements et valident les entrées.

Projet de démonstration : les événements et les ventes sont fictifs.

## Fonctions

- **Public :** recherche, filtres par catégorie, calendrier, places restantes, site en français et en anglais.
- **Participant :** achat de 1 à 10 places, billet imprimable avec code QR, billets à venir et passés.
- **Organisateur :** création d'événements avec photo, suivi des ventes, liste des participants, contrôle des entrées par code.
- **Administrateur :** gestion des comptes, des rôles et de tous les événements.

## Règles vérifiées côté serveur

- Le prix vient de la base de données, jamais du navigateur.
- Les places sont retenues 35 minutes pendant le paiement ; on ne peut pas vendre plus de places que prévu.
- Un billet n'est payé qu'après confirmation de Stripe (retour de paiement ou webhook signé).
- Un organisateur ne voit et ne modifie que ses événements.
- Un billet ne passe l'entrée qu'une fois.

## Installation

Il faut PHP 8.3 ou plus, Composer et Node.js.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Le site est sur http://localhost:8000. Comptes de démonstration, mot de passe `password` :

| Rôle | E-mail |
|---|---|
| Participant | `client@evenxt.test` |
| Organisatrice | `organisatrice@evenxt.test` |
| Administrateur | `admin@evenxt.test` |

Le seeder refuse de tourner en production, car ces mots de passe sont publics.

## Paiement

Sans clé Stripe, une page simule le paiement. Pour essayer Stripe, mettez des clés **de test** (`sk_test_…`) dans `STRIPE_KEY` et `STRIPE_SECRET`. Le webhook est `POST /stripe/webhook`, signé avec `STRIPE_WEBHOOK_SECRET`.

## Tests

```bash
php artisan test
```

## Technologies

Laravel 13, Blade, Tailwind CSS 4, Alpine.js, Stripe Checkout, spatie/laravel-permission, Pest.
