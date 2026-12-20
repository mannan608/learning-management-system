# Taste

## Code Changes

- When a bug involves a shared/reusable component (e.g. `x-form.*` Blade components), fix it at the call site in the view rather than editing the component itself ("do not change component"). Confidence: 0.6

## Database / Migrations

- Wants one migration file per table — each new table in its own `create_*_table` migration rather than one combined migration — while still avoiding duplicate/overlapping migrations: when adding columns to an existing table, fold them into the original create-table migration instead of adding a separate alter migration. Confidence: 0.9
- In development with no real data, never add alter-table migrations for schema changes — edit the original migration and reset the database (`migrate:fresh --seed`) instead. Confidence: 0.7
