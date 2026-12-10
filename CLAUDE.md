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
- Inject the target class directly. Do not inject a `Closure` that lazily resolves a class (e.g. documented as `@param Closure(): FooInterface`). Solve circular dependencies by splitting classes, not with a `Closure`.
- Make a class `readonly` whenever possible (`readonly class Foo`); promoted properties then need no separate `readonly`. If a class cannot be readonly (e.g. it extends a non-readonly class such as a controller), mark its properties `readonly` instead.
- Always add a type to class constants (e.g. `private const string BASE_PATH = '/v1';`).
- Name constructor-injected parameters after the class in camelCase, without `Interface` (e.g. `SpotifyClientInterface $spotifyClient`, not `$client`).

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

Code is grouped per type name (plural) in one of two main folders under `app/`:

- `app/Foundations/<TypeNamePlural>`: types that are a foundation of the app (e.g. `app/Foundations/Auth`).
- `app/Modules/<TypeNamePlural>`: types that can be seen as a single feature of the app (e.g. `app/Modules/Products`).

Inside the type folder every kind of class gets its own folder:

`app/<Foundations|Modules>/<TypeNamePlural>/<ClassKindPlural>`

Example for `Product` (a module):

| Kind | Folder |
| --- | --- |
| Transformers | `app/Modules/Products/Transformers` |
| Hydrators | `app/Modules/Products/Hydrators` |
| Repositories | `app/Modules/Products/Repositories` |
| Services | `app/Modules/Products/Services` |
| … | `app/Modules/Products/<ClassKindPlural>` |

Exception: Controllers and Requests get an extra `Http` parent folder:

- Controllers → `app/<Foundations|Modules>/<TypeNamePlural>/Http/Controllers` (e.g. `app/Foundations/Auth/Http/Controllers`)
- Requests → `app/<Foundations|Modules>/<TypeNamePlural>/Http/Requests` (e.g. `app/Modules/Products/Http/Requests`)

Entities stay in `app/Entities` (see above).

Exception: Client classes (clients for external services, e.g. Spotify) live in the `Webservices` folder, grouped per client name:

`app/Webservices/<ClientName>/...` (e.g. `app/Webservices/Spotify/SpotifyClient.php`, namespace `App\Webservices\Spotify`)

When adding a new kind of class that has no folder yet, create a new plural folder for it inside the type's folder (e.g. `app/Modules/Products/Validators`). Namespaces match the folder structure (e.g. `App\Modules\Products\Transformers`, `App\Foundations\Auth\Http\Controllers`).

#### Service providers

- Every type folder (`app/Foundations/<Type>`, `app/Modules/<Type>`) and every client folder (`app/Webservices/<ClientName>`) gets its own service provider named `<Name>ServiceProvider`, placed directly in that folder, not in a subfolder (e.g. `app/Webservices/Spotify/SpotifyServiceProvider.php`, `app/Foundations/Auth/AuthServiceProvider.php`). Bind that folder's interfaces to their classes in it.
- Register these providers in `App\Providers\AppServiceProvider::register()` with `$this->app->register(...)`, grouped by main folder and separated by the comments `// Foundations`, `// Modules` and `// Clients`.

## Frontend: CMS (Vue + TypeScript + Vuetify)

- All frontend code lives in `resources/` (`resources/vue` for TS/Vue, `resources/views` for the Blade SPA shell).
- Always use the Composition API with `<script setup lang="ts">`. Do not use the Options API.
- Use **Vuetify** components (`v-*`) as the component base. Don't add other UI libraries or Tailwind; avoid hand-rolled components when Vuetify has one.
- **TypeScript only**: every script is `.ts` or `<script setup lang="ts">`. No `.js` files in `resources/`. Avoid `any` and type props, emits and return values explicitly.
- Use Pinia for state management.
- Code must pass ESLint without errors.
- Write CMS tests with Vitest and Vue Test Utils.
- Structure under `resources/vue`. Entry point is `app.ts`. Use the `@` alias for imports.
  - Feature folders (e.g. `auth/`, `dashboard/`) hold their own `screens/` (routed pages), `components/` (individual components) and `stores/` (Pinia).
  - `models/`: TypeScript models extending the abstract `Model`. `repositories/`: repositories extending the abstract `AbstractRepository`, which performs the backend call; each module can have its own repository.
  - Shared: `components/`, `layouts/`, `router/`, `plugins/`, `types/`, `tests/` (Vitest, mirroring the folders above).
- Routing via Vue Router; Laravel serves `resources/views/app.blade.php` for all non-`/api` routes (see `routes/web.php`).
- HTTP calls go through repositories, which use axios (configured in `bootstrap.ts`) with typed responses.

## Commands

- `npm run dev` – Vite dev server
- `npm run build` – type-check (`vue-tsc`) and build
- `npm run typecheck` – type-check only
- `npm run lint` – ESLint
- `npm run test` – Vitest
- `composer dev` – full local dev stack
