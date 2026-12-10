# CLAUDE.md

Code rules for this project. Follow them for all new and changed code.

## General

- Write all code, comments and identifiers in English.
- Do not add new dependencies (Composer or npm) without asking first.
- Claude Code must never commit changes. Leave all changes uncommitted for the user to review and commit.

## Backend: Laravel 12 + Doctrine

- The backend is Laravel 12 and uses Doctrine ORM for persistence. Do not use Eloquent or Model classes.
- All Doctrine entities live in `app/Entities`.
- Interact with the database through Doctrine (entities, repositories, EntityManager).
- Map entities with PHP attributes (`#[ORM\Entity]`, `#[ORM\Column]`, …). Do not use XML, YAML or annotation mapping.

### PHP conventions

- Use full type hints everywhere: parameters, return types and properties.
- Use constructor injection only for dependencies. Do not use facades or the `app()` / `resolve()` helpers inside classes.

### Interfaces (contracts)

- Every backend class for which code standards recommend an interface (e.g. transformers, hydrators, repositories, services, clients, helpers) must implement an interface.
- The interface lives in a `Contracts` folder inside the class's own folder and is named `<ClassName>Interface`.
  Example: `app/Products/Transformers/ExampleTransformer.php` implements `app/Products/Transformers/Contracts/ExampleTransformerInterface.php` (namespace `App\Products\Transformers\Contracts`).
- Depend on the interface, not the concrete class, when injecting.

### Testing (backend)

- Write backend tests with PHPUnit.

### Code style (PHP)

- Follow the PSR rules used by Laravel Pint (default `laravel` preset).
- Code must pass `./vendor/bin/pint --test` without changes.
- Run `./vendor/bin/pint` on changed files before finishing a task.

### Folder structure (PHP)

Code is grouped per type name (plural) under `app/`, and inside that every kind of class gets its own folder:

`app/<TypeNamePlural>/<ClassKindPlural>`

Example for `Product`:

| Kind | Folder |
| --- | --- |
| Transformers | `app/Products/Transformers` |
| Hydrators | `app/Products/Hydrators` |
| Repositories | `app/Products/Repositories` |
| Services | `app/Products/Services` |
| … | `app/Products/<ClassKindPlural>` |

Exception: Controllers and Requests get an extra `Http` parent folder:

- Controllers → `app/<TypeNamePlural>/Http/Controllers` (e.g. `app/Products/Http/Controllers`)
- Requests → `app/<TypeNamePlural>/Http/Requests` (e.g. `app/Products/Http/Requests`)

Entities stay in `app/Entities` (see above).

Exception: Client classes (clients for external services, e.g. Spotify) live in the `Webservices` folder, grouped per client name:

`app/Webservices/<ClientName>/...` (e.g. `app/Webservices/Spotify/SpotifyClient.php`, namespace `App\Webservices\Spotify`)

When adding a new kind of class that has no folder yet, create a new plural folder for it inside the type's folder (e.g. `app/Products/Validators`). Namespaces match the folder structure (e.g. `App\Products\Transformers`, `App\Products\Http\Controllers`).

## Frontend: CMS (Vue + TypeScript + Vuetify)

- All frontend code lives in `resources/` (`resources/vue` for TS/Vue, `resources/views` for the Blade SPA shell).
- Always use the Composition API with `<script setup lang="ts">`. Do not use the Options API.
- Use **Vuetify** components (`v-*`) as the component base. Don't add other UI libraries or Tailwind; avoid hand-rolled components when Vuetify has one.
- **TypeScript only**: every script is `.ts` or `<script setup lang="ts">`. No `.js` files in `resources/`. Avoid `any` and type props, emits and return values explicitly.
- Use Pinia for state management.
- Code must pass ESLint without errors.
- Write CMS tests with Vitest and Vue Test Utils.
- Structure under `resources/vue`: `pages/`, `components/`, `layouts/`, `router/`, `plugins/`, `types/`. Entry point is `app.ts`. Use the `@` alias for imports.
- Routing via Vue Router; Laravel serves `resources/views/app.blade.php` for all non-`/api` routes (see `routes/web.php`).
- HTTP calls use axios (configured in `bootstrap.ts`) with typed responses.

## Commands

- `npm run dev` – Vite dev server
- `npm run build` – type-check (`vue-tsc`) and build
- `npm run typecheck` – type-check only
- `composer dev` – full local dev stack
