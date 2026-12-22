# Events app: team plan

## Who does what

| | Member 1 | Member 2 | Member 3 |
|---|---|---|---|
| **Branch** | `member1` | `member2` | `member3` |
| **CRUD 1** | Category | Event (+ image upload) | Booking |
| **CRUD 2** | Venue | TicketType | Review |
| **Feature** | Clients admin, security tests | Catalogue: search and event page | Cart and statistics |
| **Presents** | Login, register, security | Events and search | Booking flow, dashboard |

Already done: 7 entities, database, register, login, logout, account page, admin layout, basic dashboard.

## Each teammate, first time
```
git clone <repo-url> events-app
cd events-app
git config user.name "Your Name"
git config user.email "your-github-email"
composer install
php bin/console doctrine:migrations:migrate
php bin/console app:create-admin
git switch -c member1        # or member2 / member3
php -S localhost:8000 -t public
```

## Make a CRUD (example: Category)
```
php bin/console make:crud Category
```
- Controller name: type `Admin\CategoryController`
- Tests: `no`

Then, for every CRUD:

| Step | What to change |
|---|---|
| 1 | In `templates/admin/...`, extend `admin/base.html.twig` and rename `block body` to `block content` |
| 2 | In the form class, change `'choice_label' => 'id'` (delete that line so the name shows) |
| 3 | Add `class="table table-striped"` to tables and style the buttons |
| 4 | Test create, edit, delete |

Run the command with: `Category`, `Venue`, `Event`, `TicketType`, `Booking`, `Review`, `User`.

## Member 1
- [ ] Category CRUD, Venue CRUD
- [ ] Clients: `make:crud User` with `Admin\UserController`. In `UserType` keep ONLY `fullName` and `email`. Remove the "new" action, and remove password and roles from the templates.
- [ ] Test XSS, SQL injection and CSRF, and take screenshots for the demo

## Member 2
- [ ] Event CRUD, TicketType CRUD
- [ ] Image upload. In `EventType`, replace the `image` field:
```php
->add('imageFile', FileType::class, [
    'mapped' => false,
    'required' => false,
    'constraints' => [new Image(maxSize: '2M')],
])
```
In the controller (new and edit), before `flush()`:
```php
$file = $form->get('imageFile')->getData();
if ($file) {
    $name = bin2hex(random_bytes(8)).'.'.$file->guessExtension();
    $file->move($this->getParameter('kernel.project_dir').'/public/uploads/events', $name);
    $event->setImage($name);
}
```
- [ ] Search on the home page (title, category, city) with QueryBuilder and `setParameter()`
- [ ] Event detail page with its ticket types

## Member 3
- [ ] Booking CRUD (admin changes the status), Review CRUD
- [ ] Cart in the session (`/cart`): add, remove, confirm. On confirm, create Bookings for `$this->getUser()`, check stock and lower it
- [ ] Review form on the event page (coordinate with Member 2)
- [ ] Statistics: revenue, bookings per event, one chart

## Git rules
| Do | Don't |
|---|---|
| Commit small and often, under your own name | Commit for someone else |
| `git pull origin main` before pushing | Edit entities without telling the team |
| Merge with a Pull Request on GitHub | Push `.env.local` or passwords |

```
git add .
git commit -m "Add category CRUD"
git push -u origin member1
```
Merge order: Member 1, then 2, then 3.

## Security (what to say at the demo)
| Threat | Protection |
|---|---|
| XSS | Twig escapes output. Never use `\|raw` on user data |
| SQL injection | Doctrine and `setParameter()`. Never concatenate input into a query |
| CSRF | Tokens on forms, login, logout, delete. Cart actions must use POST with a token |
| Passwords | Hashed. Login limited to 5 attempts |
| Access | `/admin` needs ROLE_ADMIN |

## Before the demo
- [ ] All merged into `main`, tested on a clean clone
- [ ] Works on a phone-size screen
- [ ] Set `APP_ENV=prod` and `APP_DEBUG=0` in `.env.local`, then `php bin/console cache:clear`
