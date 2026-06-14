# CivicLens
<<<<<<< HEAD

CivicLens is a citizen-powered public project verification platform built with Laravel. It compares official progress reports with citizen verification, calculates the transparency gap, and flags suspicious public works for audit.

## Core Idea

Each project has two progress streams:

- Official progress from government officers or contractors
- Citizen verified progress from residents, journalists, or auditors

The app turns the difference into a measurable transparency signal that can drive dashboards, investigations, and audits.

## Implemented So Far

- A branded CivicLens landing dashboard at `/`
- A rule-based transparency scoring service
- Configurable suspicious project rules in `config/civilens.php`
- A first durable `projects` table and `Project` model

## Run Locally

```bash
composer install
php artisan migrate
php artisan serve
```

If you want frontend assets, run:

```bash
npm install
npm run dev
```

## Next Build Steps

- Add roles and permissions for super admin, officer, contractor, citizen, auditor, and journalist
- Add citizen report, complaint, audit, and score tables
- Add project CRUD screens and upload flows for evidence
- Add Leaflet-based GIS views for nearby and high-risk projects
- Add dashboards for each role

## Research Angle

CivicLens can support academic work on citizen-centric public infrastructure transparency using crowdsourced verification and rule-based anomaly detection.
=======
Powered Public Project Verification Platform
>>>>>>> 08ebaaaa888738837b110d24ad2f37962b03effe
