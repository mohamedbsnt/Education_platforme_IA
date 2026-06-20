# Schéma Directeur & Architecture : Education Platform IA

Ce document détaille l'organisation technique et structurelle de la plateforme **FAD Academy**.

---

## 1. Architecture Globale du Système

L'architecture suit un modèle MVC (Modèle-Vue-Contrôleur) moderne avec une couche d'IA interactive.

```mermaid
graph TD
    User((Utilisateur))
    LoadBalancer[Interface Web - Tailwind/Blade]
    Laravel[Moteur Laravel]
    SQL[(Base de Données SQL)]
    OpenAI[API OpenAI - GPT-3.5]
    Livewire[Composants Livewire]

    User --> LoadBalancer
    LoadBalancer --> Laravel
    Laravel --> SQL
    Laravel --> Livewire
    Livewire <--> OpenAI
    Laravel --> OpenAI
```

---

## 2. Schéma de Données (ERD)

Le cœur de la donnée repose sur la gestion des produits (cours/outils) et des utilisateurs.

```mermaid
erDiagram
    USER ||--o{ ENROLLMENT : "s'inscrit à"
    USER ||--o{ ORDER : "passe"
    PRODUCT ||--o{ ENROLLMENT : "contient"
    PRODUCT ||--o{ ORDER : "est vendu dans"
    
    USER {
        string name
        string email
        string password
    }

    PRODUCT {
        string title
        string category
        decimal price
        text description
        string slug
        vector embedding
    }

    ORDER {
        int id
        datetime order_date
        decimal total_amount
    }
```

---

## 3. Flux de l'Assistant IA (Chatbot)

Comment l'intelligence artificielle interagit avec l'étudiant de manière contextuelle.

```mermaid
sequenceDiagram
    participant Student as Étudiant
    participant UI as Interface Livewire
    participant App as Laravel Backend
    participant AI as OpenAI API

    Student->>UI: Pose une question sur le cours
    UI->>App: Envoie la question + Contexte du cours
    App->>AI: Requête enrichie (System Prompt)
    AI-->>App: Réponse textuelle
    App-->>UI: Mise à jour réactive
    UI-->>Student: Affiche la réponse didactique
```

---

## 4. Guide d'exportation en PDF

Pour obtenir une version PDF professionnelle de ce document :

1. **Via VS Code** : 
   - Ouvrez ce fichier `SCHEMA_OVERVIEW.md`.
   - Appuyez sur `Ctrl+Shift+P`.
   - Tapez `Markdown: Export as PDF` (nécessite l'extension Markdown PDF).
2. **Via Navigateur** :
   - Ouvrez le dépôt GitHub.
   - Affichez le fichier.
   - Utilisez la fonction `Imprimer` de votre navigateur (`Ctrl+P`) et choisissez **Enregistrer au format PDF**.
3. **Via Pandoc** (Ligne de commande) :
   - `pandoc SCHEMA_OVERVIEW.md -o SCHEMA_OVERVIEW.pdf`
