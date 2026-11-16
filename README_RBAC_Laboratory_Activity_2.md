# RBAC Laboratory Activity 2 – Student Organization Management System

> **Framework:** Laravel 10.50.3 (PHP ^8.1) with Laravel Breeze authentication
> **RBAC approach:** Option A – Dynamic Role Middleware (`role:admin`)

---

## 1. Project Overview

The Student Organization Management System lets an organization manage student
member records, activities, announcements and attendance. This laboratory
activity adds **Role-Based Access Control (RBAC)** so that every logged-in user
is either an **Admin** or a **Member**, and the server decides – on every
request – what each role may see and do.

Only two roles exist. There is **no Guest role**: visitors who are not logged in
are simply redirected to the login page when they open any protected URL.

## 2. Selected Middleware Approach

**Option A – Dynamic Role Middleware.** One reusable middleware class,
`app/Http/Middleware/RoleMiddleware.php`, receives the allowed role names as
parameters from the route definition:

```php
->middleware('role:admin')          // admins only
->middleware('role:admin,member')   // either role
```

One class covers every role combination, so no `AdminMiddleware`,
`MemberMiddleware`, etc. are needed.

## 3. Explanation of Role-Based Access Control

RBAC grants permissions to **roles** instead of to individual people. A user is
assigned a role, and the role determines which pages and actions are allowed.
Benefits: permissions are easy to audit (two roles, two rule sets), a new user
automatically receives a safe default (Member), and changing someone's access
means changing one value (their role) rather than editing many rules.
The important rule: **authorization is enforced on the server**. Hiding a button
in the interface is only a convenience; the route/middleware layer is the real
protection.

How roles are stored (existing structure reused):

| Item | Detail |
|------|--------|
| `roles` table | Already in the project (`id`, `name`, `description`). Holds `admin` and `member`. |
| `users.role_id` | Foreign key to `roles.id`. **The project's two `add_role_id_to_users_table` migrations were empty**, so this column is added by the new migration. |
| `Role` model | Already existed; now has `ADMIN` / `MEMBER` constants and `Role::idFor($name)`. |
| `User` model | New `role()` relation and `hasRole()`, `isAdmin()`, `isMember()` helpers. |

## 4. Admin Permissions

- Open the **administrator dashboard** (`/admin/dashboard`).
- Create, view, edit and delete **student member records**.
- Create, view, edit and delete **activities**.
- Create, view, edit and delete **announcements** (including drafts/archived).
- View and manage **attendance** records.
- View **registered users** and **assign roles** (`/admin/users`).
- Everything a Member can see (activities, announcements, own profile).

Safety rule: an admin **cannot change their own role**, so the system can never
be left without an administrator.

## 5. Member Permissions

- Open the **member dashboard** (`/member/dashboard`).
- View **activities** (read-only).
- View **published announcements** only (drafts/archived are hidden, and opening
  them by ID returns 404).
- View and update **their own profile** (name and email only).

A Member **cannot**: open the admin dashboard; create/edit/delete member records,
activities, announcements or attendance; manage users or roles; or read/modify
anyone else's information.

## 6. Middleware Implementation

`app/Http/Middleware/RoleMiddleware.php`

```php
public function handle(Request $request, Closure $next, string ...$roles): Response
{
    $user = $request->user();

    if (! $user) {                                   // not logged in
        if ($request->expectsJson()) {
            abort(401, 'Unauthenticated.');
        }
        return redirect()->guest(route('login'));     // -> login page
    }

    if ($roles === [] || ! $user->hasRole(...$roles)) {   // wrong role
        abort(403, 'Access denied. ...');                  // -> 403 Forbidden
    }

    return $next($request);
}
```

Design notes:
- **Fail closed:** `role` with no parameters, or a user with no role, is denied.
- Role names are compared case-insensitively (`Admin` = `admin`) so roles that
  were typed with capital letters in an older database still work.
- `User::hasRole()` reads the role from the database relation – the role is never
  taken from the request.

An additional **Gate** (`Gate::define('admin', ...)` in `AuthServiceProvider`) is
used for `@can('admin')` in Blade views and `$this->authorize('admin')` inside
`UserController` (a second layer for the most sensitive operation).

## 7. Middleware Registration

Laravel 10 registers route-middleware aliases in `app/Http/Kernel.php`:

```php
protected $middlewareAliases = [
    // ...existing aliases...
    'role' => \App\Http\Middleware\RoleMiddleware::class,
];
```

`Kernel.php` also overrides `$middlewarePriority` (copy of the framework default)
with `RoleMiddleware` placed **before** `SubstituteBindings`. Result: the role
check runs before route-model binding, so a Member receives **403 on every admin
URL, even for IDs that do not exist** (instead of a 404 that would reveal which
records exist).

## 8. Protected Routes

All routes are in `routes/web.php` inside `auth` + `verified` middleware.

| Access | URL(s) | Middleware |
|--------|--------|-----------|
| Public | `/` (→ login), `/login` | – (`guest` for login) |
| Any logged-in user | `/dashboard` (redirects by role), `/profile` | `auth` |
| **Member** | `/member/dashboard` | `role:member` |
| **Admin and Member** (read-only) | `GET /activities`, `GET /activities/{id}`, `GET /announcements`, `GET /announcements/{id}` | `role:admin,member` |
| **Admin only** | `/admin/dashboard` | `role:admin` |
| **Admin only** | `/admin/users`, `PATCH /admin/users/{user}/role` | `role:admin` |
| **Admin only** | `/members` (all CRUD routes) | `role:admin` |
| **Admin only** | `/attendance` (all CRUD routes) | `role:admin` |
| **Admin only** | `activities` create/store/edit/update/destroy | `role:admin` |
| **Admin only** | `announcements` create/store/edit/update/destroy | `role:admin` |

Route order matters: the admin group is registered *before* the shared read-only
group so `/activities/create` is never captured by `/activities/{activity}`.

Activities, announcements and attendance had controllers and views in the project
but **no routes registered**; those routes are now defined (with the protection
above).

## 9. Security Measures

1. **Backend enforcement** – every admin route is behind `role:admin`; hiding
   buttons (`@can('admin')`) is only cosmetic.
2. **Direct URL access blocked** – typing an admin URL as a Member returns 403.
3. **No role self-assignment** – `role_id` is *not* in `User::$fillable`, and
   `ProfileUpdateRequest` only validates `name` and `email`, so a forged
   `role=admin` field in a profile request is ignored.
4. **Only admins change roles** – `PATCH /admin/users/{user}/role` is
   `role:admin` + `authorize('admin')`; the submitted value must be exactly
   `admin` or `member` (`Rule::in`); an admin cannot change their own role.
5. **Ownership** – the profile pages always use the logged-in user
   (`$request->user()`); no user ID is accepted from the request, so one member
   cannot open or modify another member's profile. Members cannot reach
   `/members/*` at all.
6. **Draft protection** – members see only `published` announcements, and drafts
   opened by ID return 404.
7. **Safe default** – every new user is created with the **Member** role
   (model `creating` hook); existing users without a role become Members when
   the migration runs. No one is auto-promoted to admin.
8. **Fail closed** – unknown/missing role = no access.
9. CSRF protection and server-side validation of the existing controllers are
   unchanged.

## 10. Testing Procedures

### Setup (first time)

```bash
composer install            # only if the vendor/ folder is missing
php artisan migrate         # adds users.role_id, creates roles admin/member
php artisan db:seed --class=RoleSeeder   # creates the 2 demo accounts below
php artisan optimize:clear
npm install && npm run build             # rebuild CSS (public/build is git-ignored)
php artisan serve
```

Open <http://127.0.0.1:8000> (redirects to the login page).

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@example.com` | `Admin@12345` |
| Member | `member@example.com` | `Member@12345` |

*(Demo accounts for the laboratory only – change or delete them for real use.)*

**Make an existing account an admin** (migration makes all existing users Members):

```bash
php artisan tinker
>>> $u = App\Models\User::where('email', 'your-email@example.com')->first();
>>> $u->forceFill(['role_id' => App\Models\Role::idFor('admin')])->save();
>>> exit
```

### Automated tests

`tests/Feature/RbacTest.php` contains the RBAC test cases. `phpunit.xml` now uses
an in-memory SQLite database, so tests do **not** touch your MySQL data
(requires the `pdo_sqlite` PHP extension).

```bash
php artisan test --filter=RbacTest
```

> **Verification status:** The test file was written and statically checked
> (bracket/token check and Blade-directive balance), but **PHP was not available
> in the environment where it was prepared, so the tests have NOT been executed
> there.** Run the command above and record your real result:
>
> `php artisan test --filter=RbacTest` → Result: ________________ (fill in)

Some stock Laravel Breeze tests in `tests/Feature/Auth` (e.g. registration,
password reset) target routes that this project never registered (`routes/auth.php`
only has login/logout), so they are expected to fail independently of RBAC.

### Manual test checklist

| # | Account | Action | Expected |
|---|---------|--------|----------|
| 1 | none | open `/admin/dashboard` | redirect to `/login` |
| 2 | admin | login | lands on `/admin/dashboard` |
| 3 | admin | open Members, Activities, Announcements, Attendance, Users | all load |
| 4 | admin | Users → change member's role | saved |
| 5 | admin | Users → own row | no role form shown |
| 6 | member | login | lands on `/member/dashboard` |
| 7 | member | open Activities, Announcements, Profile | load; no Add/Edit/Delete buttons |
| 8 | member | open `/admin/dashboard`, `/members`, `/members/create`, `/attendance`, `/admin/users`, `/activities/create` | **403** |
| 9 | member | send DELETE `/members/1` (see screenshot 4) | **403**, record still exists |
| 10 | member | Profile → change name | saved; role unchanged |

Fill in your actual results: ______________________

## 11. Screenshot Evidence Checklist

Save into the `evidence/` folder using **exactly** these names. Capture the
browser **address bar** in each screenshot. Do not edit the images.

- [ ] **`01-admin-allowed.png`** – Log in as `admin@example.com`. Open
  `http://127.0.0.1:8000/admin/dashboard` (or `/members`). Capture the page.
- [ ] **`02-member-allowed.png`** – Log out, log in as `member@example.com`.
  Open `/member/dashboard` (or `/announcements`). Capture the page.
- [ ] **`03-role-denied.png`** – Still as the member, type
  `http://127.0.0.1:8000/admin/dashboard` (or `/members`) in the address bar.
  Capture the **403 Forbidden** page.
- [ ] **`04-restricted-action-denied.png`** – First, as admin, make sure at least
  one member record exists (note its id, e.g. `1`). Log in as the member, open
  any page, press **F12 → Console**, paste and press Enter:

  ```js
  fetch('/members/1', {
    method: 'DELETE',
    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
  }).then(r => console.log('HTTP status:', r.status));
  ```

  The console prints `HTTP status: 403`. Capture the console (optionally also
  the **Network** tab showing the red `403` request). Then log in as admin and
  confirm the record is still there. *(Chrome/Firefox may ask you to type
  `allow pasting` first.)*

## 12. Implementation Justification

I chose Dynamic Role Middleware because a single `RoleMiddleware` class can
protect any route with `role:admin` or `role:admin,member`, which keeps the code
small and easy to read compared with one middleware class per role. The project
already had a `roles` table and `Role` model, so I reused them and only added the
missing `users.role_id` link instead of introducing a new package. Enforcing the
rules in the routes means a Member is blocked even if they type an admin URL or
send a forged request, while the Blade `@can` checks only improve the interface.
Making the role non-mass-assignable and limiting role changes to a validated,
admin-only action prevents privilege escalation.

## 13. Reflection

*(Edit this paragraph so it reflects your own experience.)*
Working on this activity showed me that hiding buttons does not secure an
application, because anyone can type a URL or send a request manually, so the
server must check the role every time. I also learned that reading the existing
code first mattered: the `roles` table existed, but the migrations that were
supposed to connect it to users were empty, and several controllers had no
routes. Writing tests for both allowed and denied cases made the permissions
clearer to me than reading the code alone. In the future I would add policies for
record-level rules and an audit log for role changes.

---

## Files created / modified

**Created**
`app/Http/Middleware/RoleMiddleware.php`,
`app/Http/Controllers/DashboardController.php`,
`app/Http/Controllers/UserController.php`,
`database/migrations/2026_11_16_000000_add_role_id_to_users_and_seed_roles.php`,
`database/seeders/RoleSeeder.php`,
`resources/views/admin/dashboard.blade.php`,
`resources/views/admin/users/index.blade.php`,
`resources/views/member/dashboard.blade.php`,
`tests/Feature/RbacTest.php`,
`evidence/README.md`, `evidence/.gitkeep`,
`README_RBAC_Laboratory_Activity_2.md`

**Modified**
`app/Http/Kernel.php`, `app/Models/User.php`, `app/Models/Role.php`,
`app/Providers/AuthServiceProvider.php`,
`app/Http/Controllers/AnnouncementController.php`,
`routes/web.php`, `routes/console.php`,
`database/seeders/DatabaseSeeder.php`, `phpunit.xml`,
`resources/views/layouts/navigation.blade.php`,
`resources/views/activities/index.blade.php`, `resources/views/activities/show.blade.php`,
`resources/views/announcements/index.blade.php`, `resources/views/announcements/show.blade.php`,
and (housekeeping, see below) four existing migrations.

**Housekeeping fixes to existing files (not RBAC itself)**
- `create_members/activities/announcements` migrations dated `2026_09_29_1449xx`
  duplicated the `…1726xx/1727xx/1729xx` ones, so a fresh `php artisan migrate`
  failed with "table already exists". The earlier three are now no-ops (databases
  that already ran them are unaffected).
- `create_roles_table` migration: removed stray whitespace before `<?php`.
- `routes/console.php`: removed a stray `e` before `<?php`.
- `routes/web.php`: removed a blank line before `<?php`.
- `phpunit.xml`: tests use in-memory SQLite instead of your real database.
- `resources/views/dashboard.blade.php` is kept but no longer used; `/dashboard`
  now redirects to the role-specific dashboard.
