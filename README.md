# Easydo

Easydo is a short list of tasks small enough to finish without a plan.

![List of Easy To-Do records in Easydo](docs/screenshots/list.svg)

![New Easy form in Easydo](docs/screenshots/form.svg)

![Pocket view of Easydo](docs/screenshots/pocket.svg)

Easydo is the Easy To-Do for a person in Kampala. The only working list in the admin is **Easy**. Records live in `easy_todos`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Easydo when they need task written down before the day moves on. Easydo is a short list of tasks small enough to finish without a plan. The city on the home page is Kampala because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Easy, and add a row. Each row is one easy to-do entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Easydo screens, not a shared mock. The list shows saved rows. The form shows a new easy entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Task, Minutes, Tiny, Done note.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Task | `task` | string | free value |
| Minutes | `minutes` | int | free value |
| Tiny | `tiny` | bool | free value |
| Done note | `cheer` | text | free value |

- **Task** (`task`) is the string a person fills when they are working in Easydo. On the Easy screen it is not optional decoration. Example: Task 1.
- **Minutes** (`minutes`) is the int a person fills when they are working in Easydo. On the Easy screen it is not optional decoration. Example: 3.
- **Tiny** (`tiny`) is the bool a person fills when they are working in Easydo. On the Easy screen it is not optional decoration. Example: yes.
- **Done note** (`cheer`) is the text a person fills when they are working in Easydo. On the Easy screen it is not optional decoration. Example: Notes for done note on record 1..

## Sample entries

| Task | Minutes | Tiny | Done note |
| --- | --- | --- | --- |
| Task 1 | 3 | yes | Notes for done note on record 1. |
| Task 2 | 7 | no | Notes for done note on record 2. |
| Task 3 | 11 | yes | Notes for done note on record 3. |

Read the first row as a real entry a person in Kampala would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many easy rows exist.
3. Open **Easy**.
4. Create a row. Start with **Task**.
5. Fill Minutes, Tiny, Done note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Easydo does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on easy to-do.

## Later

- Export the `easy_todos` table when a person asks for their own copy.
- Remind Kampala users the day before a dated **Minutes** falls due.
- Let two people share one Easydo login without overwriting each other's last edit.
- Add a quiet weekly email that lists open easy rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

