# Pulpitpad

Pulpitpad keeps the preacher's outline, the biblical text, and the illustration that actually landed when the congregation was listening.

![List in Pulpitpad](docs/screenshots/list.svg)

![Form in Pulpitpad](docs/screenshots/form.svg)

![Pocket view of Pulpitpad](docs/screenshots/pocket.svg)

Pulpitpad is a Christianity desk for **Sermon Notes App**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Sermons** and **Households**.

## The work this week

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Pulpitpad, that week is not a banner. You open **Sermons** and write **Title** while the date is still true. Pulpitpad keeps the preacher's outline, the biblical text, and the illustration that actually landed when the congregation was listening.

## Screens

The three pictures are this product. The list shows saved sermons rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `sermon_title` | string | written by the steward |
| Preached | `preached_on` | date | written by the steward |
| Text | `scripture` | string | written by the steward |
| Series | `series_name` | string | written by the steward |
| Illustration landed | `landed` | bool | written by the steward |
| Preacher | `voice` | select | pastor, guest, deacon |
| Outline | `outline` | text | written by the steward |

**Title.** On the Sermons form this is the string a steward fills for Pulpitpad. A saved example from the seeder looks like: Title 1.

**Preached.** On the Sermons form this is the date a steward fills for Pulpitpad. A saved example from the seeder looks like: 2026-12-02.

**Text.** On the Sermons form this is the string a steward fills for Pulpitpad. A saved example from the seeder looks like: Text 1.

**Series.** On the Sermons form this is the string a steward fills for Pulpitpad. A saved example from the seeder looks like: Series 1.

**Illustration landed.** On the Sermons form this is the bool a steward fills for Pulpitpad. A saved example from the seeder looks like: yes.

**Preacher.** On the Sermons form this is the select a steward fills for Pulpitpad. A saved example from the seeder looks like: pastor.

**Outline.** On the Sermons form this is the text a steward fills for Pulpitpad. A saved example from the seeder looks like: Notes for outline on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Title | Preached | Text | Series | Illustration landed | Preacher | Outline |
| --- | --- | --- | --- | --- | --- | --- |
| Title 1 | 2026-12-02 | Text 1 | Series 1 | yes | pastor | Notes for outline on record 1. |
| Title 2 | 2026-12-03 | Text 2 | Series 2 | no | guest | Notes for outline on record 2. |
| Title 3 | 2026-12-04 | Text 3 | Series 3 | yes | deacon | Notes for outline on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Sermons can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts sermons rows and households.
3. Open **Sermons**. Edit a seeded row or create one.
4. Fill Title, Preached, Text, Series, Illustration landed, Preacher, Outline.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Pulpitpad does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `sermon_notes` when a household asks for its own copy.
- Remind stewards the day before a dated **Preached** falls due.
- Let two people edit the same Pulpitpad row without overwriting each other’s last note.
- Keep a weekly digest that lists open sermons rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

