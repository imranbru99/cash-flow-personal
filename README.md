# Weekcash

Weekcash is the cash you expect in and out for one week, plus what actually happened.

![List of Cash Flow Personal records in Weekcash](docs/screenshots/list.svg)

![New Cash week form in Weekcash](docs/screenshots/form.svg)

![Pocket view of Weekcash](docs/screenshots/pocket.svg)

Weekcash is the Cash Flow Personal for a person in Dhaka. The only working list in the admin is **Cash week**. Records live in `week_cashes`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Weekcash when they need week of written down before the day moves on. Weekcash is the cash you expect in and out for one week, plus what actually happened. The city on the home page is Dhaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Cash week, and add a row. Each row is one cash flow personal entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Weekcash screens, not a shared mock. The list shows saved rows. The form shows a new cash week entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Week of, Expected in, Expected out, What happened.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Week of | `week_of` | date | free value |
| Expected in | `expect_in` | decimal | free value |
| Expected out | `expect_out` | decimal | free value |
| What happened | `actual_note` | text | free value |

- **Week of** (`week_of`) is the date a person fills when they are working in Weekcash. On the Cash week screen it is not optional decoration. Example: 2026-12-02.
- **Expected in** (`expect_in`) is the decimal a person fills when they are working in Weekcash. On the Cash week screen it is not optional decoration. Example: 18.50.
- **Expected out** (`expect_out`) is the decimal a person fills when they are working in Weekcash. On the Cash week screen it is not optional decoration. Example: 18.50.
- **What happened** (`actual_note`) is the text a person fills when they are working in Weekcash. On the Cash week screen it is not optional decoration. Example: Notes for what happened on record 1..

## A worked week

| Week of | Expected in | Expected out | What happened |
| --- | --- | --- | --- |
| 2026-12-02 | 18.50 | 18.50 | Notes for what happened on record 1. |
| 2026-12-03 | 36.50 | 36.50 | Notes for what happened on record 2. |
| 2026-12-04 | 54.50 | 54.50 | Notes for what happened on record 3. |

Read the first row as a real entry a person in Dhaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many cash week rows exist.
3. Open **Cash week**.
4. Create a row. Start with **Week of**.
5. Fill Expected in, Expected out, What happened.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Weekcash does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on cash flow personal.

## Road ahead

- Export the `week_cashes` table when a person asks for their own copy.
- Remind Dhaka users the day before a dated **Expected in** falls due.
- Let two people share one Weekcash login without overwriting each other's last edit.
- Add a quiet weekly email that lists open cash week rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

