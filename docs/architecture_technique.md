# Architecture Technique FAD Academy

```text
=======================================================================
               ⚙️ ARCHITECTURE TECHNIQUE FULL-STACK (MVC / API)
=======================================================================

      [ INTERFACES CLIENTS ]                 [ SERVICES EXTERNES ]
      
 📱 Web App (PWA)    📱 Mobile App          💳 Paiement: Stripe Connect
 (Vue.js / React)    (Flutter)              🤖 IA Tutor: OpenAI API
        |                  |                🔊 TTS: Google Cloud Audio
        +--------+---------+                ✉️ Emailing: Resend/Mailgun
                 |                                    |
                 v                                    v
=======================================================================
                       🛡️ API GATEWAY & SÉCURITÉ
           (Laravel Sanctum / OAuth 2.0 / Rate Limiting)
=======================================================================
                 |                                    |
                 v                                    v
      [ BACK-END LOGIC (Laravel) ]           [ TRAITEMENT ASYNCHRONE ]
                                             (Laravel Horizon / Redis)
 📦 Catalogue & Produits                     ⏳ Génération Filigrane PDF
 🛒 Panier & Commandes                       ⏳ Envoi d'emails en masse
 🧑‍🏫 Gestion Vendeurs & Commissions            ⏳ Compression Vidéo/Image
 ♿ Paramètres d'Accessibilité
                 |
                 v
=======================================================================
                       🗄️ COUCHE DE DONNÉES
=======================================================================
 🛢️ Base Relationnelle : PostgreSQL / MySQL
 🔍 Moteur de Recherche : Meilisearch / ElasticSearch (Recherche rapide)
 🗃️ Stockage Fichiers : AWS S3 / Google Cloud Storage (Fichiers lourds)

=======================================================================
               🗄️ SCHÉMA RELATIONNEL DE LA BASE DE DONNÉES
=======================================================================

[ USERS ] (Acheteurs, Vendeurs, Admins)
- id (PK)
- role (enum: 'admin', 'vendor', 'student', 'kid')
- name, email, password
- stripe_account_id (Pour les vendeurs)
- accessibility_prefs (JSON : taille texte, contraste)

[ PRODUCTS ] (Ressources numériques)
- id (PK)
- vendor_id (FK -> Users.id)
- title, description, slug
- price (décimal)
- file_url (lien vers le fichier PDF/ZIP protégé sur S3)
- preview_url (lien vers l'extrait gratuit)
- category, tags (JSON)

[ ORDERS ] (Commandes globales)
- id (PK)
- buyer_id (FK -> Users.id)
- total_amount
- status (enum: 'pending', 'paid', 'failed')
- payment_intent_id (Stripe)

[ ORDER_ITEMS ] (Lignes de commande pour le Split Payment)
- id (PK)
- order_id (FK -> Orders.id)
- product_id (FK -> Products.id)
- vendor_id (FK -> Users.id)
- price_at_purchase
- platform_fee (commission prélevée)
- vendor_earning (net pour le vendeur)

[ REVIEWS ] (Système d'avis)
- id (PK)
- product_id (FK -> Products.id)
- user_id (FK -> Users.id)
- rating (entier 1-5)
- comment (texte)

=======================================================================
                 🧑‍🏫 DASHBOARD VENDEUR (Espace Créateur)
=======================================================================

[ HEADER ]  Mode Vendeur Actif 🟢 | 🔔 Notifs | 👤 Profil Vendeur | Déconnexion

+-----------------------+---------------------------------------------+
| 📂 MENU LATÉRAL       | 📊 VUE D'ENSEMBLE (Statistiques du mois)    |
|                       |                                             |
| 🏠 Tableau de bord    |  💰 Revenus Nets :       🛒 Ventes :        |
| 📦 Mes Produits       |  [   1,245.50 €  ]       [     342     ]    |
| ➕ Ajouter un Produit |                                             |
| 💬 Avis Clients       |  [ GRAPHIQUE DES VENTES (Courbe Évolutive) ]|
| ⚙️ Paramètres Boutique|  | 📈 ------------------------------------ | |
| 💳 Configuration Stripe|                                             |
+-----------------------+---------------------------------------------+
|                       | ⚡ DERNIÈRES VENTES                         |
| [ Espace Stockage ]   | - Bundle Laravel Pro : 49€ (Aujourd'hui)    |
| ☁️ 4.5 GB / 10 GB      | - Template UI Figma  : 15€ (Hier)           |
|                       | - E-book Accessibilité: 9€  (Hier)          |
+-----------------------+---------------------------------------------+

=======================================================================
               💳 FLUX DE PAIEMENT SÉCURISÉ (STRIPE CONNECT)
=======================================================================

1️⃣ ACHETEUR (Panier de 100€)
   - Contient Produit A (Vendeur 1 : 40€)
   - Contient Produit B (Vendeur 2 : 60€)
          |
          v (Clic sur Payer)
2️⃣ LARAVEL BACK-END
   - Calcule les commissions (ex: 15% pour la plateforme)
   - Produit A : 6€ (Plateforme) + 34€ (Vendeur 1)
   - Produit B : 9€ (Plateforme) + 51€ (Vendeur 2)
          |
          v (Création du Payment Intent)
3️⃣ API STRIPE
   - Valide la carte bancaire du client
   - Divise l'argent automatiquement (Split Payment)
          |
    +-----+-----+-------------------+
    |           |                   |
    v           v                   v
4️⃣ FAD ACADEMY  COMPTE VENDEUR 1    COMPTE VENDEUR 2
   (15€)        (34€)               (51€)
    |           |                   |
    +-----------+-------------------+
          |
          v (Webhook Stripe de validation)
5️⃣ DÉBLOCAGE DES FICHIERS
   - Envoi de la facture PDF par email
   - Fichiers ajoutés à l'espace "Mes Achats" de l'utilisateur
```
