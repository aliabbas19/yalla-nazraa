# Yalla Nazraa (يلا نزرع)

An Arabic website for tree-planting campaigns in Iraq. The name means "let's plant". People start or join a campaign in their city, donate trees, and share photos of what they planted.

**[اقرأ هذه الصفحة بالعربية](docs/README.ar.md)**

![Home page](docs/home.jpg)

## Team (فريق العمل)

- **[Ali Abbas](https://github.com/aliabbas19)** (علي عباس)
- **[Kawthar Qasim](https://github.com/iuuil)** (كوثر قاسم)
- **[Mohammed Alaa](https://github.com/M7mDAJ)** (محمد علاء)

## What it does

- **Campaigns:** create one with a photo, a date and a spot on the map, join or leave one, and search by city or word.
- **Volunteering:** pick a city and see its upcoming campaigns.
- **Tree donations:** choose a city, a type of tree and a nursery. The site records the donation and takes no payment.
- **Community:** post a photo, comment, and like a post with "water drops". Members get 10 drops a day, and each like moves 10 drops to the owner of the post.
- **Map:** every upcoming campaign on a map of Iraq. Streets come from OpenStreetMap, and without internet the map still shows the governorates.
- **Profile:** your photo, your campaigns and your donations.

It has a light and a dark mode, and it works on phones.

| Campaigns | Map |
| --- | --- |
| ![Campaigns page](docs/campaigns.jpg) | ![Map with the upcoming campaigns](docs/map.jpg) |
| **Community** | **On a phone** |
| ![Community page](docs/community.jpg) | ![Home page, a campaign, and the community page in dark mode](docs/phone.jpg) |

## Run it on your computer

You need PHP 7.4 or newer and MySQL or MariaDB. [XAMPP](https://www.apachefriends.org) includes both.

### Windows

1. Install XAMPP with its default settings.
2. On this page press **Code**, then **Download ZIP**, and extract the file.
3. Double-click `start.bat`. It starts MySQL if it is off and opens the site in the browser.

### Mac and Linux

Start MySQL, then run this in the project folder:

```bash
sh start.sh
```

### With Apache

Put the folder in `htdocs`, start Apache and MySQL, and open `http://localhost/` followed by the name of the folder. Any folder name works.

### First visit

The site creates its own database, with sample campaigns. To try it as a member, log in with `demo@example.com` and `demo1234`.

If something goes wrong, open `README.html` from the project folder. It is a guide in Arabic with fixes for common problems.

## Settings

They are all in `config.php`.

| Setting | What it is for | Default |
| --- | --- | --- |
| `site_name` | The name at the top of every page | يلا نزرع |
| `footer_text` | A line at the bottom of every page, such as the names of the team | empty |
| `db_host`, `db_port`, `db_user`, `db_pass`, `db_name` | The database connection | same as XAMPP: user `root`, no password |
| `demo_data` | Add sample campaigns, posts and accounts when the database is created | `true` |
| `timezone` | The time zone for all dates | `Asia/Baghdad` |
| `debug` | Show the details of an error in the browser | `false` |

## Folders

| Path | What is in it |
| --- | --- |
| `*.php` | One file per page |
| `actions/` | What happens when a form is sent: login, posts, donations, deletes |
| `includes/` | Code shared by the pages: database, login, uploads, layout |
| `database/` | The tables and the sample data |
| `assets/` | Styles, scripts, fonts, pictures and the map |
| `uploads/` | Photos from members |

## Database

The site creates these tables from `database/schema.sql`.

```mermaid
erDiagram
    users |o--o{ campaigns : creates
    users ||--o{ volunteers : "signs up as"
    campaigns ||--o{ volunteers : has
    users ||--o{ donations : makes
    nurseries ||--o{ donations : receives
    nurseries ||--o{ nursery_trees : offers
    users ||--o{ posts : publishes
    users ||--o{ likes : gives
    posts ||--o{ likes : gets
    users ||--o{ comments : writes
    posts ||--o{ comments : gets
```

## Before you put it online

- Set `demo_data` to `false`, because everyone can read the password of the sample accounts here.
- Give the database its own user and a password.
- Add real nurseries to the `nurseries` and `nursery_trees` tables. The ones in the sample data are made up.
- Turn on the `gd` extension of PHP. It makes uploaded photos smaller and removes the location hidden inside them.
- Serve the site over https.
- Replace the photos in `assets/img` with ones you have the right to publish.

## Credits

The project started in Kawthar's repository, and this one is a fork of it.

The map library, the fonts, the icons and the map data are open source. Their licences are in `assets/THIRD-PARTY-LICENSES.txt`.
