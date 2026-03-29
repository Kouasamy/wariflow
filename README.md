# WariFlow - Plateforme SaaS de Gestion Financière 

---

## PRÉSENTATION DU PROJET

### 1. Objectif du Projet
WariFlow est une solution logicielle métier conçue pour transformer la gestion administrative et financière des Petites et Moyennes Entreprises (PME). L'objectif est de centraliser en une seule interface sécurisée la création de devis, la transformation en factures, le suivi des paiements et la gestion de la relation client, le tout dans un environnement de type SaaS (Software as a Service).

### 2. Le Problème Technique Résolu
WariFlow répond à des défis critiques rencontrés par les gestionnaires et entrepreneurs :
- Absence d'Isolation des Données : Contrairement aux outils classiques, WariFlow utilise une architecture Multi-Tenant rigoureuse. Chaque entreprise dispose de son propre espace de stockage et de sa propre base de données, garantissant une confidentialité absolue.
- Incohérence de la Facturation : Le projet automatise la génération de documents PDF haute fidélité, éliminant les erreurs de calcul manuel et normalisant l'identité visuelle de l'entreprise.
- Complexité Multi-Devises : Le système gère nativement le Franc CFA (XOF), l'Euro (€) et le Dollar ($), permettant une flexibilité totale dans les transactions internationales sans conversion manuelle fastidieuse.
- Rupture de Communication : Grâce à l'intégration de Resend, WariFlow assure une délivrabilité maximale des factures par email, évitant les pertes d'informations et les retards de paiement.

### 3. Système d'Envoi de Mails Personnalisés
WariFlow intègre un moteur d'expédition d'emails sophistiqué via l'API **Resend**. Chaque document (Facture ou Devis) peut être envoyé directement au client depuis l'interface d'administration :
- **Templates Professionnels** : Les emails utilisent des modèles HTML élégants et épurés, renforçant l'image de marque de l'entreprise.
- **Pièces Jointes Automatisées** : Le document PDF correspondant est généré et joint instantanément à l'email, garantissant que le client reçoit toujours la version officielle.
- **Expédition Hautement Fiable** : L'utilisation de drivers modernes assure que vos factures ne finissent jamais en spam.

### 4. Personalized Email Dispatch System 🇺🇸
WariFlow features a sophisticated email dispatch engine powered by the **Resend API**. Every document (Invoice or Quote) can be sent directly to the client from the admin interface:
- **Professional Templates**: Emails utilize elegant and clean HTML templates, strengthening the company's brand image.
- **Automated Attachments**: The corresponding PDF document is generated and instantly attached to the email, ensuring clients always receive official copies.
- **High Deliverability**: Modern drivers ensure your invoices land in inboxes, not spam folders.

---

## ARCHITECTURE & TECH STACK

Le projet repose sur une architecture moderne assurant performance et scalabilité :

- Cœur du Système : Laravel 12 (PHP 8.2+) pour une logique métier robuste.
- Isolation SaaS : stancl/tenancy pour une séparation physique et logique des données par entreprise.
- Interface de Gestion : Filament PHP v4, offrant une expérience utilisateur fluide et réactive.
- Génération Documentaire : Laravel DomPDF pour des factures et devis au rendu professionnel.
- Délivrabilité Email : API Resend pour une expédition sécurisée et fiable.
- Gestion Financière : Laravel Cashier pour la gestion intégrée des abonnements et paiements.

---

## INSTALLATION & DÉMARRAGE

1. Pré-requis : PHP 8.2+, Composer, Node.js.
2. Installation :
   ```bash
   composer install
   php artisan migrate
   npm install && npm run build
   ```
3. Configuration : Configurez vos clés d'API (Resend, Stripe/Cashier) dans le fichier .env.

---

## CRÉDITS & DÉVELOPPEMENT

Ce projet a été conçu et implémenté avec une exigence de qualité "Audit-Ready" et une attention particulière portée à la sécurité des données.

**Développé par : Kouat Ekra Samuel**
*Mars 2026*

---
© 2026 WariFlow - L'excellence financière au service des PME.
