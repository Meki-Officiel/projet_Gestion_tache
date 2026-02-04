# 📋 Gestionnaire de Tâches - Mini Projet PHP L2 GL 2026

## 📝 Description
Application web de gestion de tâches développée en PHP permettant de gérer les tâches des employés d'une entreprise.

## ✨ Fonctionnalités

### 1. Gestion des tâches
- ✅ Ajout de nouvelles tâches avec :
  - Titre
  - Description
  - Priorité (basse, moyenne, haute)
  - Date limite
  - Responsable
  - Statut initial automatique : "à faire"
  - Date de création automatique

- ✏️ Modification des tâches (uniquement "à faire" et "en cours")
- 🗑️ Suppression de tâches
- 🔄 Changement rapide de statut par clic (à faire → en cours → terminée)

### 2. Affichage et filtrage
- 📋 Liste complète des tâches avec :
  - Badges de priorité colorés (🔴 Haute, 🟡 Moyenne, 🟢 Basse)
  - Badges de statut colorés (📝 À faire, ⚡ En cours, ✅ Terminée)
  - Date limite formatée
  - Responsable

- 🔍 Système de recherche et filtrage :
  - Recherche par mot-clé (titre ou description)
  - Filtre par statut
  - Filtre par priorité
  - Filtre par tâches en retard

### 3. Gestion des dates
- ⏰ Détection automatique des tâches en retard
- 🚨 Alerte visuelle rouge pour les tâches en retard
- Une tâche est en retard si :
  - Elle n'est pas terminée ET
  - Sa date limite est dépassée

### 4. Tableau de bord (Dashboard)
- 📊 Statistiques en temps réel :
  - Nombre total de tâches
  - Nombre de tâches terminées
  - Pourcentage de tâches terminées
  - Nombre de tâches en retard
  - Répartition par priorité
  - Répartition par statut

- 📈 Barre de progression globale
- 🎯 Cartes de statistiques colorées
- 🔗 Liens directs vers les tâches filtrées

### 5. Tri intelligent
Les tâches sont automatiquement triées par :
1. Tâches en retard (en premier)
2. Priorité (haute > moyenne > basse)
3. Date limite (plus proche en premier)

## 📁 Structure du projet

```
projet_final/
├── data/
│   └── taches.json          # Données des tâches (format JSON)
├── include/
│   ├── header.php           # En-tête HTML
│   ├── navbar.php           # Barre de navigation
│   ├── sidebar.php          # Menu latéral
│   └── footer.php           # Pied de page
├── pages/
│   ├── accuielle.php        # Page d'accueil
│   ├── dashbord.php         # Tableau de bord
│   ├── indextache.php       # Gestion des tâches
│   └── error404.php         # Page d'erreur
├── public/
│   ├── css/                 # Fichiers CSS
│   ├── js/                  # Fichiers JavaScript
│   └── assets/              # Images et ressources
├── traitement/
│   ├── requette.php         # Fonctions de gestion des données
│   └── action.php           # Traitement des actions (CRUD)
├── index.php                # Point d'entrée principal
└── README.md                # Ce fichier
```

## 🚀 Installation

1. Cloner ou télécharger le projet
2. Placer le dossier dans votre serveur web (htdocs, www, etc.)
3. Accéder au projet via : `http://localhost/projet_final/`

## 💻 Technologies utilisées

- **Backend** : PHP 7.4+
- **Frontend** : HTML5, CSS3, Bootstrap 5
- **Stockage** : JSON (fichier plat)
- **Icônes** : Font Awesome

## 📋 Structure des données

Chaque tâche contient :
```json
{
  "id": 1,
  "titre": "Titre de la tâche",
  "description": "Description détaillée",
  "priorite": "haute|moyenne|basse",
  "statut": "à faire|en cours|terminée",
  "date_creation": "2026-02-03",
  "date_limite": "2026-02-10",
  "responsable": "Nom Prénom"
}
```

## 🎨 Codes couleurs

### Priorités
- 🔴 **Rouge** : Priorité haute
- 🟡 **Jaune** : Priorité moyenne
- 🟢 **Vert** : Priorité basse

### Statuts
- ⚫ **Gris** : À faire
- 🔵 **Bleu** : En cours
- 🟢 **Vert** : Terminée

### Alertes
- 🔴 **Rouge** : Tâche en retard

## 👥 Auteur

- **Aicha J. Diagne** - L2 GL 2026
- Contact : 777667327

## 📜 Licence

Projet académique - L2 GL 2026

## 🎯 Conformité à l'énoncé

✅ Structure des données respectée
✅ Formulaire d'ajout complet
✅ Statut initial "à faire" automatique
✅ Date de création générée automatiquement
✅ Affichage avec couleurs et icônes
✅ Changement de statut par clic
✅ Suppression et modification (seulement "à faire" et "en cours")
✅ Recherche par mot-clé
✅ Filtres par statut et priorité
✅ Détection des tâches en retard
✅ Alertes visuelles pour retards
✅ Tableau de bord avec statistiques complètes
✅ Template et arborescence respectés

## 🆕 Fonctionnalités bonus

- Tri intelligent des tâches
- Messages de confirmation après chaque action
- Interface responsive (mobile-friendly)
- Barre de progression globale
- Filtres rapides dans la sidebar
- Design moderne et professionnel
- Emojis pour une meilleure UX
