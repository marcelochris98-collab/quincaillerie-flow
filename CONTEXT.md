# Quincaillerie-Flow — Contexte de Développement
> Fichier de reprise — À coller en début de conversation pour continuer le projet

---

## 👤 Développeur
- **Nom** : Chris
- **Contexte** : Étudiant en informatique, Cameroun
-



## 🛠️ Stack Technique
| Élément | Détail |
|---|---|
| Framework | Laravel 12 |
| PHP | 8.2.12 |
| Base de données | MySQL via Laragon (MariaDB 10.4.32) |
| Interface | Blade + Tailwind CSS |
| Compilation assets | Vite + NPM |
| Authentification | Laravel Breeze |
| PDF | barryvdh/laravel-dompdf |
| Environnement | Laragon sur Windows |
| URL locale | http://localhost:8000 |
| Nom BDD | quincaillerie-flow 



## 📁 Structure du Projet

quincaillerie-flow/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DashboardController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── SupplierController.php
│   │   │   ├── ProductController.php
│   │   │   ├── ClientController.php
│   │   │   ├── SaleController.php
│   │   │   ├── StockMovementController.php
│   │   │   ├── CaisseController.php
│   │   │   ├── SettingController.php
│   │   │   ├── ReportController.php
│   │   │   └── ProfileController.php
│   │   └── Middleware/
│   │       └── CheckRole.php
│   └── Models/
│       ├── User.php           (isAdmin(), isCaissier())
│       ├── Category.php       (hasMany Product)
│       ├── Supplier.php       (hasMany Product)
│       ├── Product.php        (belongsTo Category+Supplier, isLowStock(), margin(), hasMany StockMovement)
│       ├── Client.php         (hasMany Sale, isFidele())
│       ├── Sale.php           (belongsTo User+Client, hasMany SaleDetail, payment_label)
│       ├── SaleDetail.php     (belongsTo Sale+Product)
│       ├── StockMovement.php  (belongsTo Product+User, type_label, type_color)
│       └── Setting.php        (getSettings() static)
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php
│   │   ├── sidebar.blade.php
│   │   └── header.blade.php
│   ├── dashboard.blade.php
│   ├── categories/index.blade.php
│   ├── suppliers/index.blade.php
│   ├── products/index.blade.php
│   ├── clients/index.blade.php
│   ├── sales/
│   │   ├── create.blade.php   (Interface POS)
│   │   ├── index.blade.php    (Historique ventes)
│   │   └── receipt.blade.php  (Reçu imprimable)
│   ├── stock_movements/
│   │   └── index.blade.php
│   ├── caisse/
│   │   └── index.blade.php
│   ├── settings/
│   │   └── index.blade.php
│   └── reports/
│       ├── index.blade.php
│       ├── ventes_pdf.blade.php
│       └── stock_pdf.blade.php
└── routes/
    └── web.php
```

---

## 🗄️ Base de Données — 9 Tables
| Table | Colonnes Clés |
|---|---|
| users | id, name, email, password, role (admin\|caissier) |
| categories | id, name |
| suppliers | id, name, specialization, phone, address |
| products | id, category_id, supplier_id, name, reference, price_buy, price_sell, quantity, alert_threshold |
| clients | id, name, phone, type (fidele\|passager) |
| sales | id, user_id, client_id, total_amount, amount_paid, change_due, payment_mode |
| sale_details | id, sale_id, product_id, quantity, unit_price, subtotal |
| stock_movements | id, product_id, user_id, type (entree\|sortie\|casse), quantity, reason |
| settings | id, shop_name, address, phone, currency, tax_rate, logo |

---

## 🔐 Rôles et Accès
| Rôle | Accès |
|---|---|
| **admin** | Tout : Catégories, Fournisseurs, Produits, Clients, Ventes, Caisse, Stock, Paramètres, Rapports |
| **caissier** | Limité : Ventes, Clients, Caisse |

---

## 🔑 Identifiants de Test
| Rôle | Email | Mot de passe |
|---|---|---|
| Admin | admin@quincaillerie.com | admin1234 |
| Caissier | caissier@quincaillerie.com | caissier1234 |

---

## 🗺️ Routes Complètes (routes/web.php)
```php
// Groupe auth
GET  /dashboard                      → DashboardController@index

// Groupe auth + role:admin (préfixe /admin)
CRUD /admin/categories               → CategoryController
CRUD /admin/suppliers                → SupplierController
CRUD /admin/products                 → ProductController
GET  /admin/stock-movements          → StockMovementController@index
POST /admin/stock-movements          → StockMovementController@store
GET  /admin/settings                 → SettingController@index
POST /admin/settings                 → SettingController@update
GET  /admin/reports                  → ReportController@index
POST /admin/reports/ventes           → ReportController@exportVentes
GET  /admin/reports/stock            → ReportController@exportStock

// Groupe auth + role:admin,caissier
CRUD /clients                        → ClientController
CRUD /sales                          → SaleController
GET  /sales/{sale}/receipt           → SaleController@receipt
GET  /caisse                         → CaisseController@index
```

---

## ✅ PROJET 100% TERMINÉ

### Semaine 1 ✅
- [x] Infrastructure Laravel + Laragon
- [x] 9 migrations BDD
- [x] Authentification + Rôles (Admin/Caissier)
- [x] Middleware CheckRole
- [x] Layout Sidebar + Header + Dashboard

### Semaine 2 ✅
- [x] Module Catégories (CRUD + 5 catégories seedées)
- [x] Module Fournisseurs (CRUD)
- [x] Module Matériel/Produits (CRUD + alertes stock + filtres)

### Semaine 3 ✅
- [x] Module Clients (Fidèles ⭐ + Passagers 👤)
- [x] Interface POS — panier dynamique, calcul total
- [x] 4 modes de paiement : Cash, Chèque, Orange Money, MTN Money
- [x] Calcul automatique monnaie rendue
- [x] Reçu de vente imprimable
- [x] Historique des ventes avec annulation (Admin)
- [x] Décrémentation automatique du stock à chaque vente

### Semaine 4 ✅
- [x] Mouvements de stock (Entrées / Sorties / Casses)
- [x] Gestion de Caisse (résumé jour, par mode, par caissier)
- [x] Dashboard dynamique (stats, graphique 7 jours, top produits, alertes)
- [x] Paramètres système (nom boutique, logo, TVA, monnaie)
- [x] Exports PDF (rapport ventes par période + rapport stock)

---

## 🎨 Charte Visuelle
| Élément | Couleur |
|---|---|
| Sidebar | #1A3A5C (Bleu marine) |
| Accent / Page active | #E8A020 (Or) |
| Fond général | #F3F4F6 (Gris clair) |
| Cartes | #FFFFFF (Blanc) |
| Alerte danger | #DC2626 (Rouge) |
| Succès | #16A34A (Vert) |

---

## ⚠️ Points d'Attention
1. Toujours lancer **2 terminaux** : `npm run dev` + `php artisan serve`
2. La BDD s'appelle `quincaillerie-flow
3. Après modif routes/vues : `php artisan route:clear && php artisan view:clear`
4. Les erreurs rouges VS Code sont souvent des faux positifs Intelephense
5. En cas de perte BDD : vérifier Laragon → `php artisan migrate` → `php artisan db:seed`
6. Le storage doit être lié : `php artisan storage:link` (pour les logos)



## 💬 Commandes Utiles
```bash
php artisan serve                            # Démarrer le serveur
npm run dev                                  # Compiler CSS Tailwind
php artisan migrate                          # Exécuter les migrations
php artisan db:seed                          # Insérer données initiales
php artisan storage:link                     # Lier le storage (logos)
php artisan route:clear                      # Vider cache routes
php artisan view:clear                       # Vider cache vues
php artisan cache:clear                      # Vider cache général
php artisan config:clear                     # Vider cache config
php artisan make:model X                     # Créer un modèle
php artisan make:controller X --resource     # Créer un controller CRUD
```

---

*Mis à jour le 09 Mars 2026 — PROJET 100% TERMINÉ*
*Quincaillerie-Flow v1.0 — Laravel 12 + MySQL + Tailwind CSS*
*Développé par Chris*