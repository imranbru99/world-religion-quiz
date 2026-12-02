# Worldfaithquiz

Worldfaithquiz asks one fair question about a named tradition, stores the answer, and the source a teacher can verify.

![List in Worldfaithquiz](docs/screenshots/list.svg)

![Form in Worldfaithquiz](docs/screenshots/form.svg)

![Pocket view of Worldfaithquiz](docs/screenshots/pocket.svg)

Worldfaithquiz is a Multi-faith desk for **World Religion Quiz**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Quiz** and **Circle**.

## The work this week

The first week of December 2026 holds Advent, Hanukkah from sunset on 4 December, and Bodhi Day on 8 December. Ramadan 1448 is expected in February 2027, subject to moon sighting. Each row in this desk keeps the tradition's own calendar beside the Gregorian date.

In Worldfaithquiz, that week is not a banner. You open **Quiz** and write **Question** while the date is still true. Worldfaithquiz asks one fair question about a named tradition, stores the answer, and the source a teacher can verify.

## Screens

The three pictures are this product. The list shows saved quiz rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Question | `question_text` | string | written by the steward |
| Tradition | `tradition` | string | written by the steward |
| Answer | `answer_line` | string | written by the steward |
| Source | `source_name` | string | written by the steward |
| Age | `age_band` | select | youth, adult |
| Checked | `checked` | bool | written by the steward |
| Explanation | `explanation` | text | written by the steward |

**Question.** On the Quiz form this is the string a steward fills for Worldfaithquiz. A saved example from the seeder looks like: Question 1.

**Tradition.** On the Quiz form this is the string a steward fills for Worldfaithquiz. A saved example from the seeder looks like: Tradition 1.

**Answer.** On the Quiz form this is the string a steward fills for Worldfaithquiz. A saved example from the seeder looks like: Answer 1.

**Source.** On the Quiz form this is the string a steward fills for Worldfaithquiz. A saved example from the seeder looks like: Source 1.

**Age.** On the Quiz form this is the select a steward fills for Worldfaithquiz. A saved example from the seeder looks like: youth.

**Checked.** On the Quiz form this is the bool a steward fills for Worldfaithquiz. A saved example from the seeder looks like: yes.

**Explanation.** On the Quiz form this is the text a steward fills for Worldfaithquiz. A saved example from the seeder looks like: Notes for explanation on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Question | Tradition | Answer | Source | Age | Checked | Explanation |
| --- | --- | --- | --- | --- | --- | --- |
| Question 1 | Tradition 1 | Answer 1 | Source 1 | youth | yes | Notes for explanation on record 1. |
| Question 2 | Tradition 2 | Answer 2 | Source 2 | adult | no | Notes for explanation on record 2. |
| Question 3 | Tradition 3 | Answer 3 | Source 3 | youth | yes | Notes for explanation on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Circle** keeps the people around the practice: name, role, community, a way to reach them, whether they are active, and a short note. Roles for this faith are member, guide, host, student, guest. A record in Quiz can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts quiz rows and circle.
3. Open **Quiz**. Edit a seeded row or create one.
4. Fill Question, Tradition, Answer, Source, Age, Checked, Explanation.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Honest limits

Traditions are not merged into one liturgy. A row names its tradition and its own date.

Worldfaithquiz does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `world_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **Tradition** falls due.
- Let two people edit the same Worldfaithquiz row without overwriting each other’s last note.
- Keep a weekly digest that lists open quiz rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

