# WariFlow - SaaS Finance Management Platform

---

## 🇫🇷 VERSION FRANÇAISE

### 1. Présentation du Projet
**WariFlow** est une plateforme logicielle en mode SaaS (Software as a Service) conçue spécifiquement pour simplifier la gestion financière et administrative des Petites et Moyennes Entreprises (PME). Le projet vise à offrir une solution centralisée pour la facturation, la gestion de devis et la relation client, tout en garantissant une isolation totale des données entre les différentes entreprises utilisatrices.

### 2. Le Problème
De nombreuses PME africaines et internationales font face à plusieurs défis majeurs :
- **Outils Inadaptés** : Utilisation de tableurs (Excel) ou de documents Word manuels, sources d'erreurs de calcul et de pertes de temps.
- **Manque de Professionnalisme** : Difficulté à générer des documents (Factures/Devis) avec un branding propre et une numérotation automatique.
- **Complexité des Logiciels Existants** : Les solutions ERP classiques sont souvent trop lourdes, complexes à configurer et coûteuses.
- **Multi-Devises** : Le besoin de facturer en Dollars ($), en Euros (€) ou en Franc CFA (XOF) sans avoir à refaire les calculs manuellement.

### 3. La Solution (Cahier des Charges)
WariFlow apporte une réponse technique moderne avec les fonctionnalités clés suivantes :
- **Architecture Multi-Tenancy** : Chaque entreprise (tenant) possède son propre sous-domaine et sa propre base de données isolée. Une entreprise ne peut jamais accéder aux données d'une autre.
- **Génération PDF Haute Fidélité** : Création instantanée de factures et devis professionnels avec la marque **WariFlow** intégrée.
- **Système Multi-Devises** : Choix de la devise par produit et par document (USD, EUR, XOF) avec affichage automatique des symboles monétaires.
- **Notifications par Email** : Envoi direct des documents aux clients via un moteur de messagerie haute performance avec pièces jointes PDF.
- **Tableau de Bord Intuitif** : Une interface d'administration simplifiée pour suivre l'état des paiements (Brouillon, Envoyé, Payé, Retard).

### 4. Stack Technique & Technologies
Le projet a été conçu avec des technologies de pointe assurant rapidité, sécurité et évolutivité :
- **Laravel 12 (Backend)** : Le framework PHP le plus robuste au monde, utilisé pour la logique métier, la sécurité et la structure API.
- **Filament PHP v4 (Admin Panel)** : Un écosystème puissant permettant de construire des interfaces d'administration professionnelles et réactives en un temps record.
- **Stancl/Tenancy (Multi-Tenancy)** : Solution d'isolation de données permettant de gérer des milliers d'entreprises sur un seul serveur avec une séparation stricte au niveau base de données.
- **TALL Stack (Frontend)** : Utilisation de **Tailwind CSS** (style moderne), **Alpine.js** (interactivité légère), **Laravel** et **Livewire** (composants dynamiques sans rechargement de page).
- **Resend & SMTP** : Utilisation de l'API Resend pour garantir que les emails arrivent toujours dans la boîte de réception des clients.
- **SQLite/PostgreSQL** : Flexibilité dans le stockage des données pour s'adapter du développement local à la production cloud.

---

## 🇺🇸 ENGLISH VERSION

### 1. Project Overview
**WariFlow** is a SaaS (Software as a Service) platform specifically designed to simplify financial and administrative management for Small and Medium Enterprises (SMEs). The project provides a centralized solution for invoicing, quote management, and customer relations, while ensuring complete data isolation between different tenant companies.

### 2. The Problem
Many SMEs face significant challenges in their daily operations:
- **Unsuitable Tools**: Reliance on manual spreadsheets (Excel) or Word documents, leading to calculation errors and wasted time.
- **Lack of Professionalism**: Difficulty in generating documents (Invoices/Quotes) with consistent branding and automatic numbering.
- **Complexity of Existing Software**: Traditional ERP solutions are often too bulky, complex to set up, and expensive.
- **Multi-Currency Needs**: The necessity to invoice in Dollars ($), Euros (€), or CFA Francs (XOF) without manual conversion headaches.

### 3. The Solution (Technical Specifications)
WariFlow offers a modern technical answer with these core features:
- **Multi-Tenancy Architecture**: Each company (tenant) has its own subdomain and isolated database. One company can never access another's data.
- **High-Fidelity PDF Generation**: Instant creation of professional invoices and quotes with integrated **WariFlow** branding.
- **Multi-Currency System**: Choice of currency per product and per document (USD, EUR, XOF) with automatic currency symbol rendering.
- **Email Notifications**: Direct delivery of documents to clients via a high-performance mailing engine with PDF attachments.
- **Intuitive Dashboard**: A simplified admin interface to track payment statuses (Draft, Sent, Paid, Overdue).

### 4. Tech Stack & Technologies
The project was built using state-of-the-art technologies focused on speed, security, and scalability:
- **Laravel 12 (Backend)**: The world's most robust PHP framework, used for business logic, security, and API structure.
- **Filament PHP v4 (Admin Panel)**: A powerful ecosystem used to build professional, reactive admin interfaces in record time.
- **Stancl/Tenancy (Multi-Tenancy)**: A data isolation solution that manages thousands of companies on a single server with strict database-level separation.
- **TALL Stack (Frontend)**: Powered by **Tailwind CSS** (modern styling), **Alpine.js** (lightweight interactivity), **Laravel**, and **Livewire** (dynamic components without page reloads).
- **Resend & SMTP**: Leveraging the Resend API to ensure emails always land in customers' inboxes.
- **SQLite/PostgreSQL**: Data storage flexibility to transition seamlessly from local development to cloud production.

---
© 2026 WariFlow - Simplifying SME Management.
