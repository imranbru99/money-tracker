# Purse

Purse records money moving in or out, the pot it touched, and the balance you believe.

![List of Money Tracker records in Purse](docs/screenshots/list.svg)

![New Money form in Purse](docs/screenshots/form.svg)

![Pocket view of Purse](docs/screenshots/pocket.svg)

Purse is the Money Tracker for a person in Colombo. The only working list in the admin is **Money**. Records live in `money_moves`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Purse when they need direction written down before the day moves on. Purse records money moving in or out, the pot it touched, and the balance you believe. The city on the home page is Colombo because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Money, and add a row. Each row is one money tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Purse screens, not a shared mock. The list shows saved rows. The form shows a new money entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Direction, Amount, Pot, Date.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Direction | `direction` | select | in, out |
| Amount | `amount` | decimal | free value |
| Pot | `pot` | string | free value |
| Date | `on_date` | date | free value |
| Balance you believe | `balance_guess` | decimal | free value |

- **Direction** (`direction`) is the select a person fills when they are working in Purse. On the Money screen it is not optional decoration. Example: in.
- **Amount** (`amount`) is the decimal a person fills when they are working in Purse. On the Money screen it is not optional decoration. Example: 18.50.
- **Pot** (`pot`) is the string a person fills when they are working in Purse. On the Money screen it is not optional decoration. Example: Pot 1.
- **Date** (`on_date`) is the date a person fills when they are working in Purse. On the Money screen it is not optional decoration. Example: 2026-12-02.
- **Balance you believe** (`balance_guess`) is the decimal a person fills when they are working in Purse. On the Money screen it is not optional decoration. Example: 18.50.

## A worked week

| Direction | Amount | Pot | Date | Balance you believe |
| --- | --- | --- | --- | --- |
| in | 18.50 | Pot 1 | 2026-12-02 | 18.50 |
| out | 36.50 | Pot 2 | 2026-12-03 | 36.50 |
| in | 54.50 | Pot 3 | 2026-12-04 | 54.50 |

Read the first row as a real entry a person in Colombo would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many money rows exist.
3. Open **Money**.
4. Create a row. Start with **Direction**.
5. Fill Amount, Pot, Date, Balance you believe.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Purse does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on money tracker.

## Road ahead

- Export the `money_moves` table when a person asks for their own copy.
- Remind Colombo users the day before a dated **Amount** falls due.
- Let two people share one Purse login without overwriting each other's last edit.
- Add a quiet weekly email that lists open money rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

