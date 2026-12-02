# Taxpot

Taxpot records money set aside for tax, the period, and whether it has been paid in.

![List of Tax Tracker records in Taxpot](docs/screenshots/list.svg)

![New Tax form in Taxpot](docs/screenshots/form.svg)

![Pocket view of Taxpot](docs/screenshots/pocket.svg)

Taxpot is the Tax Tracker for a person in Edinburgh. The only working list in the admin is **Tax**. Records live in `tax_set_asides`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Taxpot when they need period written down before the day moves on. Taxpot records money set aside for tax, the period, and whether it has been paid in. The city on the home page is Edinburgh because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Tax, and add a row. Each row is one tax tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Taxpot screens, not a shared mock. The list shows saved rows. The form shows a new tax entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Period, Set aside, Paid in, Note.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Period | `period` | string | free value |
| Set aside | `set_aside` | decimal | free value |
| Paid in | `paid_in` | bool | free value |
| Note | `note` | text | free value |

- **Period** (`period`) is the string a person fills when they are working in Taxpot. On the Tax screen it is not optional decoration. Example: Period 1.
- **Set aside** (`set_aside`) is the decimal a person fills when they are working in Taxpot. On the Tax screen it is not optional decoration. Example: 18.50.
- **Paid in** (`paid_in`) is the bool a person fills when they are working in Taxpot. On the Tax screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Taxpot. On the Tax screen it is not optional decoration. Example: Notes for note on record 1..

## A worked week

| Period | Set aside | Paid in | Note |
| --- | --- | --- | --- |
| Period 1 | 18.50 | yes | Notes for note on record 1. |
| Period 2 | 36.50 | no | Notes for note on record 2. |
| Period 3 | 54.50 | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Edinburgh would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many tax rows exist.
3. Open **Tax**.
4. Create a row. Start with **Period**.
5. Fill Set aside, Paid in, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Taxpot does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on tax tracker.

## Road ahead

- Export the `tax_set_asides` table when a person asks for their own copy.
- Remind Edinburgh users the day before a dated **Set aside** falls due.
- Let two people share one Taxpot login without overwriting each other's last edit.
- Add a quiet weekly email that lists open tax rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

