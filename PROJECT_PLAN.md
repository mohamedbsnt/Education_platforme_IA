# Plan de Projet : Education Platform IA (FAD Academy)

Ce document présente une vision détaillée à 360° du projet **FAD Academy**, une plateforme d'éducation innovante intégrant des technologies d'Intelligence Artificielle pour optimiser l'apprentissage et la gestion de boutiques e-commerce.

---

## 1. Vision et Objectifs
**FAD Academy** n'est pas qu'un simple LMS (Learning Management System). C'est un écosystème hybride qui combine :
- **Éducation de pointe** : Formations sur la Data Science, l'IA et le Business.
- **Outils IA Actionnables** : Un assistant chatbot pédagogique et un optimiseur de boutiques (Algorithme Génétique).
- **Marketplace de Ressources** : Vente de templates et outils professionnels.

---

## 2. Architecture Technique

### Backend (Laravel 10+)
- **Moteur de routage** : Gestion segmentée (Hub, Player, Shop, AI).
- **Contrôleurs** : Logique métier hybride (données dynamiques via Eloquent + données simulées pour la performance de démo).
- **Livewire** : Utilisé pour les composants interactifs en temps réel (Chatbot).

### Frontend (Modern UI)
- **Styling** : Tailwind CSS avec des configurations de thèmes dynamiques (couleurs primaires/secondaires par cours).
- **Design System** : Utilisation de "Glassmorphism", animations subtiles et responsive design.
- **Composants** : Blade Components pour la réutilisabilité (Cards, Footers, Navbars).

### Intelligence Artificielle
- **LLM Integration** : OpenAI (GPT-3.5-turbo) pour le chatbot pédagogique.
- **Algorithmes de Recherche** : Implémentation prévue d'algorithmes génétiques pour l'optimisation de structures (Shopify Store).
- **Vector Search (Roadmap)** : Intégration de pgvector pour la recherche sémantique dans le catalogue.

---

## 3. Fonctionnalités Détaillées

### A. Le Hub de Formations (LMS)
- **Landing Pages Dynamiques** : Chaque cours possède son propre univers visuel (ex: SQL via UC Davis, Arts via Kidz Academy).
- **Player Vidéo Immersif** : Interface de visionnage avec barre latérale de progression, accès aux ressources (PDF, Notebooks) et notes.
- **Accompagnement IA** : Chatbot contextuel qui "connaît" le cours que l'étudiant regarde.

### B. E-commerce & Marketplace
- **Catalogue de Produits** : Système de filtrage et tri (Prix, Nouveautés).
- **Checkout Premium** : Processus d'achat simplifié avec validation de succès.
- **Gestion des Fournisseurs** : Pages dédiées pour les créateurs de contenus et outils.

### C. Le GA Optimizer (Unique Value Proposition)
- Optimisation automatique de la structure d'une boutique Shopify via IA.
- Objectif : Maximiser les conversions en testant des combinaisons de designs et produits via algorithme génétique.

---

## 4. Schéma de Données (Aperçu)

### Table `products`
- `id` : Identifiant unique.
- `title`, `category`, `description` : Métadonnées du produit.
- `price` : Tarif avec support décimal.
- `embedding` : Champ dédié au stockage des vecteurs IA (pour recommandation sémantique).
- `is_new` : Flag pour les promotions.

### Table `users`
- Gestion des rôles (Étudiant, Instructeur, Admin).
- Suivi de progression (Roadmap).

---

## 5. Roadmap de Développement

### Phase 1 : Consolidation (Actuel)
- [x] Mise en place de l'architecture Blade & Tailwind.
- [x] Intégration du Chatbot OpenAI de base.
- [x] Structure du catalogue de produits.

### Phase 2 : Dynamisation (Court Terme)
- [ ] Migration totale des données "static-array" vers la base SQL.
- [ ] Implémentation du `GeneticAlgorithmController`.
- [ ] Système d'authentification utilisateur complet.

### Phase 3 : IA Avancée (Moyen Terme)
- [ ] Recherche sémantique par vecteurs.
- [ ] Personnalisation du parcours d'apprentissage par l'IA.
- [ ] Génération automatique de quiz via LLM.

---

## 6. Design System & UX
- **Polices** : Utilisation probable d'Inter ou Roboto (via Google Fonts).
- **Palettes** :
    - `Default` : Modern Blue.
    - `Professional` : Coursera-like (Blue/White).
    - `Playful` : Vibrant (Red/Yellow).
    - `Academic` : Sobres (Dark Red/Wood).
