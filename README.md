# WariFlow - Financial Management SaaS / Plateforme SaaS de Gestion Financière

---

## 🇫🇷 VERSION FRANÇAISE

### 1. Objectif du Projet
**WariFlow** est une solution logicielle en mode SaaS (Software as a Service) conçue pour transformer la gestion administrative et financière des Petites et Moyennes Entreprises (PME). Le projet centralise en une seule interface sécurisée la création de devis, la transformation en factures, le suivi des paiements et la gestion de la relation client, le tout dans un environnement multi-entreprises.

### 2. Le Problème Technique Résolu
WariFlow répond à des défis critiques rencontrés par les gestionnaires et entrepreneurs :
- **Absence d'Isolation des Données** : Chaque entreprise dispose de son propre espace de stockage et de sa propre base de données via une architecture Multi-Tenant rigoureuse.
- **Incohérence de la Facturation** : Automatisation de la génération de documents PDF professionnels, éliminant les erreurs de calcul et normalisant l'identité visuelle.
- **Complexité Multi-Devises** : Gestion native du Franc CFA (XOF), de l'Euro (€) et du Dollar ($) pour une flexibilité totale à l'international.
- **Communication Inefficace** : Les factures sont souvent perdues ou envoyées manuellement avec des risques d'oubli ou d'erreurs de destinataire.

### 3. Solution Technique : Emails Personnalisés & Automatisés
L'un des piliers de WariFlow est son système de communication intelligent :
- **Envoi Direct et Personnalisé** : Intégration transparente avec l'API **Resend** pour expédier les documents (Factures/Devis) directement depuis la plateforme.
- **Branding Dynamique** : Chaque email envoyé porte le nom du client et les détails spécifiques de la transaction, renforçant le professionnalisme de la PME.
- **Pièces Jointes Automatisées** : Le document PDF est généré et joint automatiquement à l'email, garantissant une réception instantanée par le client.
- **Suivi de Délivrabilité** : Utilisation de drivers modernes pour assurer que les documents arrivent toujours en boîte de réception, et non en spam.

### 4. Architecture & Tech Stack
- **Cœur du Système** : Laravel 12 (PHP 8.2+) pour une logique métier robuste.
- **Multi-Tenancy** : `stancl/tenancy` pour une séparation physique et logique des données.
- **Interface Admin** : Filament PHP v4 pour une expérience utilisateur réactive.
- **Génération PDF** : Laravel DomPDF pour des rendus A4 professionnels.
- **Moteur d'Emailing** : API **Resend** pour une expédition ultra-fiable et personnalisée.

---

## 🇺🇸 ENGLISH VERSION

### 1. Project Goal
**WariFlow** is a SaaS (Software as a Service) software solution designed to transform the administrative and financial management of Small and Medium Enterprises (SMEs). The project centralizes the creation of quotes, invoice generation, payment tracking, and customer relationship management into a single secure multi-company interface.

### 2. Technical Problems Resolved
WariFlow addresses critical challenges faced by managers and entrepreneurs:
- **Lack of Data Isolation**: Every company has its own storage space and database through a rigorous Multi-Tenant architecture.
- **Inconsistent Invoicing**: Automated production of professional PDF documents, eliminating calculation errors and standardizing visual identity.
- **Multi-Currency Complexity**: Native management of CFA Franc (XOF), Euro (€), and Dollar ($) for total international flexibility.
- **Inefficient Communication**: Invoices are often lost or sent manually, risking oversight or recipient errors.

### 3. Technical Solution: Personalized & Automated Emails
One of WariFlow's main pillars is its intelligent communication system:
- **Direct & Personalized Dispatch**: Seamless integration with the **Resend** API to send documents (Invoices/Quotes) directly from the platform.
- **Dynamic Branding**: Every email sent carries the customer's name and specific transaction details, reinforcing the SME's professional image.
- **Automated Attachments**: The PDF document is automatically generated and attached to the email, ensuring instant delivery to the client.
- **Deliverability Tracking**: Leveraging modern email drivers to ensure documents always land in the primary inbox, never in spam.

### 4. Architecture & Tech Stack
- **Core Engine**: Laravel 12 (PHP 8.2+) for robust business logic.
- **Multi-Tenancy**: `stancl/tenancy` for physical and logical data separation.
- **Admin Interface**: Filament PHP v4 for a reactive user experience.
- **PDF Generation**: Laravel DomPDF for professional A4 rendering.
- **Email Engine**: **Resend** API for ultra-reliable and personalized dispatch.

---
**Développé par : Kouat Ekra Samuel**
*Mars 2026*

© 2026 WariFlow - Simplifying Financial Excellence for SMEs.
