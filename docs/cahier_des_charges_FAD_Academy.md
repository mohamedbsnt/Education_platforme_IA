# Cahier des Charges: FAD Academy

## 1. Contexte et Vision Stratégique
La plateforme a pour objectif de devenir un écosystème d'apprentissage universel. Elle ne se limite pas à la simple vente de formations, mais intègre une Marketplace de produits digitaux (e-books, bundles, templates) et s'adresse à toutes les générations (du préscolaire à l'autoformation adulte), tout en incluant des normes strictes d'accessibilité pour les personnes en situation de handicap.

**Objectifs principaux :**
- **Remplacer la navigation technique** ("Logique d'ingénieur") par une navigation orientée bénéfices ("Logique d'apprenant").
- **Créer une économie circulaire** où les créateurs/enseignants peuvent monétiser leurs ressources.
- **Offrir une Expérience Utilisateur (UX) adaptative** selon l'âge et le profil de l'utilisateur.

---

## 2. Architecture de Navigation (Refonte du Header)
Le header doit agir comme un aiguillage intelligent et intuitif.

- **Sélecteur de Profil** (En haut à gauche) : Menu permettant de basculer l'interface (Kids / Étudiants / Pro & Autoformation).
- **Menu Principal** (Mega-Menu) :
  - *Catalogue & Formations* : Trié par compétences (IA, Business, Design, Langues).
  - *Boutique de Ressources (Marketplace)* : E-books, Bundles, Exercices, Templates.
  - *Ressources Gratuites* : Blog, webinaires, guides.
  - *Comment ça marche ?* : Explication du modèle pour les acheteurs et les vendeurs.
- **Barre de Recherche Intelligente** : Centrale, avec auto-complétion et suggestions.
- **Espace Utilisateur** (CTA) :
  - Panier d'achat global.
  - Bouton discret "Connexion".
  - Bouton primaire très contrasté "Rejoindre l'Académie".

---

## 3. Fonctionnalités d'Inclusivité et d'Accessibilité
La plateforme doit être utilisable par tous, sans exception.

- **Barre d'Accessibilité (Sticky)** : Un bouton permanent ouvrant un panneau de contrôle (contraste élevé, police pour dyslexiques, agrandissement du texte).
- **Lecteur Immersif** : Synthèse vocale intégrée lisant le contenu texte (essentiel pour les malvoyants et les jeunes enfants).
- **Smart Tutor IA** : Un chatbot/assistant capable d'adapter son niveau de langage (expliquer simplement à un enfant ou techniquement à un adulte).
- **Handi-Learn Hub** : Catégorie dédiée proposant des contenus en FALC (Facile À Lire et à Comprendre) et des vidéos entièrement sous-titrées avec langue des signes (LSF).

---

## 4. La Marketplace de Produits Digitaux (Modèle KDP/TPT)
La plateforme intègre un système multi-vendeurs permettant aux créateurs de vendre leurs propres contenus pédagogiques.

### A. Espace Créateur / Vendeur
- **Dashboard Vendeur** : Suivi des ventes, revenus, statistiques de trafic.
- **Outil d'Upload** : Ajout simple de fichiers PDF, ZIP (Bundles), et vidéos.
- **Création de Page Produit** : Éditeur pour ajouter des descriptions orientées bénéfices, des images de couverture, et fixer le prix (ou proposer en gratuit/Lead Magnet).

### B. Espace Acheteur / Apprenant
- **Filtres de Recherche Avancés** : Par niveau (Préscolaire, Lycée, Pro), par format (E-book, Flashcards), et par prix.
- **Fonction "Feuilleter" (Look Inside)** : Aperçu sécurisé (avec filigrane) des premières pages d'un document avant l'achat.
- **Preuve Sociale** : Système de notation (1 à 5 étoiles) et avis clients vérifiés sur chaque produit.

---

## 5. Structure de la Page Produit (Conversion)
La page de vente d'un produit digital doit être optimisée pour déclencher l'achat.

| Zone | Éléments Inclus |
| :--- | :--- |
| **Zone Visuelle** (Gauche) | Fil d'Ariane, Image 3D du Bundle/E-book, Bouton "Aperçu rapide", Miniatures du contenu intérieur. |
| **Zone Conversion** (Droite) | Titre orienté bénéfice, Note globale (étoiles), Nom du Créateur (badge vérifié), Prix (et ancien prix barré si promo), Grand bouton "Ajouter au Panier". |
| **Zone Information** (Bas) | Description détaillée, Objectifs pédagogiques ("À la fin, vous saurez..."), Section commentaires/avis, Recommandations ("Vous aimerez aussi..."). |

---

## 6. Modèle Économique (Monétisation)
Un système hybride et attractif pour inciter les créateurs à publier en masse.

- **Plan Vendeur Standard (Gratuit)** : Commission vendeur de 60% + frais de transaction fixes (ex: 0,30€). Upload basique.
- **Plan Vendeur Premium (Abonnement mensuel)** : Commission vendeur de 85% + frais réduits. Accès à des outils marketing de mise en avant sur la plateforme.
- **Gestion des Paiements** : Intégration d'un système de Split Payment (ex: Stripe Connect) pour répartir automatiquement l'argent entre la plateforme et le vendeur à chaque vente. Panier global permettant d'acheter à plusieurs vendeurs en une fois.

---

## 7. Spécifications Techniques Requises
- **Architecture** : Module Multi-vendor e-commerce.
- **Responsive Design** : Application Web Progressive (PWA) priorisant l'affichage mobile et tablette.
- **Normes d'Accessibilité** : Respect des directives WCAG 2.2 niveau AA/AAA.
- **Sécurité** : Filigranes dynamiques sur les aperçus PDF pour protéger les droits d'auteur des créateurs.

---

## 8. Planning de Mise en Œuvre (Phases du Projet)
1. **Phase 1 - Fondations UX/UI** : Création des wireframes, validation de la navigation, du nouveau header et de la page produit.
2. **Phase 2 - Développement E-commerce** : Mise en place du socle d'achat, du panier global et du système de paiement (Split Payments).
3. **Phase 3 - Déploiement Marketplace** : Création des espaces Vendeurs/Créateurs et des outils d'upload de produits digitaux.
4. **Phase 4 - Implémentation de l'Inclusivité** : Intégration des profils adaptatifs (Kids/Pro) et de la barre d'accessibilité (Lecteur immersif, FALC).
5. **Phase 5 - Bêta-Test & Lancement** : Onboarding des premiers vendeurs tests, vérification des processus de paiement, et lancement public.
