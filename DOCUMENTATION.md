# TaskFlow Documentation

TaskFlow est une application collaborative de gestion de tâches, développée avec Symfony 8.0 et PHP 8.4.

## Table des matières
1. Présentation
2. Fonctionnalités
3. Architecture
4. Spécifications techniques
5. Modèles de données
6. Installation
7. Utilisation
8. Sécurité
9. UI/UX
10. API et Extensibilité

---

## 1. Présentation
TaskFlow permet la gestion de projets, tâches et membres, avec une interface moderne et des fonctionnalités avancées.

## 2. Fonctionnalités
- Création et gestion de projets
- Gestion des membres (rôles : Owner, Admin, Member, Viewer)
- Création, assignation et suivi des tâches (statuts : TODO, IN_PROGRESS, COMPLETED)
- Authentification et inscription des utilisateurs
- Interface moderne avec Tailwind CSS
- Notifications
- Sécurité avancée (encapsulation, visibilité asymétrique)

## 3. Architecture
- Symfony 8.0, PHP 8.4
- Doctrine ORM pour la persistance
- Twig pour le rendu des templates
- Symfony UX, Stimulus, Tailwind CSS pour le frontend

## 4. Spécifications techniques
- PHP >= 8.4
- Composer
- Base de données : MySQL, PostgreSQL, SQLite
- Structure des entités : Project, Task, User, ProjectMember
- Enum : TaskStatus, ProjectRole, SubscriptionPlan

## 5. Modèles de données
### Project
- id (int)
- name (ProjectName)
- owner (User)
- tasks (Collection<Task>)
- projectMembers (Collection<ProjectMember>)

### Task
- id (int)
- title (string)
- description (TaskDescription)
- status (TaskStatus)
- project (Project)
- assignedTo (User)

### User
- id (int)
- email (string)
- password (string, hashé)
- roles (array)
- projectMemberships (Collection<ProjectMember>)

> **Note :** L’assignation des tâches et l’utilisation de TaskFlow sont entièrement gratuites pour tous les utilisateurs. Aucun abonnement n’est requis.

### ProjectRole (enum)
- OWNER, ADMIN, MEMBER, VIEWER

### TaskStatus (enum)
- TODO, IN_PROGRESS, COMPLETED

## 6. Installation
Voir README.md pour les étapes détaillées.

## 7. Utilisation
- Accéder à l'application via http://127.0.0.1:8000
- Inscription, connexion, création de projets et tâches

## 8. Sécurité
- Authentification via Symfony Security
- Encapsulation des entités
- Gestion des rôles et permissions

## 9. UI/UX
- Utilisation de Tailwind CSS
- Composants Twig inspirés de shadcn
- Responsive design

## 10. API et Extensibilité
- Extensible via Symfony Bundles
- Possibilité d'ajouter des endpoints API REST

---

Pour plus de détails, consultez le code source et le README.
