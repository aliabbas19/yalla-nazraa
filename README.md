# يلا نزرع (Let's Plant)

An Arabic website for tree-planting campaigns. Volunteers start or join a campaign in their city, donate trees and share photos of what they planted. A team project in plain PHP and MySQL.

![Home page](docs/home.jpg)

## Team (فريق العمل)

- **[Ali Abbas](https://github.com/aliabbas19)** (علي عباس)
- **[Kawthar Qasim](https://github.com/iuuil)** (كوثر قاسم)
- **[Mohammed Alaa](https://github.com/M7mDAJ)** (محمد علاء)

## What it does

- **Campaigns:** create one with a photo, a date and a spot on the map, join or leave one, and search by city or word
- **Volunteering:** pick a city and see its upcoming campaigns
- **Tree donations:** choose a city, a type of tree and a nursery. The site records the donation and takes no payment. The nurseries are sample data; add real ones to the `nurseries` and `nursery_trees` tables.
- **Community:** post a photo, comment, and like a post with "water drops". Members get 10 drops a day, and a like moves 10 drops to the owner of the post.
- **Map:** every upcoming campaign on a map of Iraq. Streets come from OpenStreetMap, and without internet the map still shows the governorates.
- Accounts with a profile photo, live counters on the home page, a light and a dark mode, and a layout for phones

## Run it

You need PHP 7.4 or newer and MySQL or MariaDB. XAMPP includes both.

**Windows:** install [XAMPP](https://www.apachefriends.org), download the project and double-click `start.bat`. It starts MySQL if needed and opens the site in the browser.

**Mac and Linux:** start MySQL, then:

```bash
sh start.sh
```

**With Apache:** put the folder in `htdocs` and open it from `http://localhost/`. Any folder name works.

The site creates its own database on the first visit, with sample campaigns and a demo account: `demo@example.com` / `demo1234`. The database settings are in `config.php`; the default is user `root` with no password, as in XAMPP.

`README.html` is the same guide in Arabic, with fixes for common problems.

## Folders

| Path | What is in it |
| --- | --- |
| `*.php` | One file per page |
| `actions/` | What happens when a form is sent |
| `includes/` | Shared code: database, login, uploads, layout |
| `database/` | Tables and sample data |
| `assets/` | Styles, scripts, fonts, pictures, map |
| `uploads/` | Photos from users |

## Make a copy to send

```bash
git archive --format=zip --prefix=yalla-nazraa/ -o yalla-nazraa.zip "HEAD^{tree}" . ":!README.md" ":!docs"
```

The ZIP leaves out this file, `docs/` and the git settings.

## Before you host it

Set `demo_data` to `false` in `config.php`, use a database password, turn on the PHP `gd` extension so photos are resized and lose their hidden location data, and serve the site over https.

## Credits

The project started in Kawthar's repository, [iuuil/afforestaion](https://github.com/iuuil/afforestaion), and this one is a fork of it.

Libraries and fonts are listed in `assets/THIRD-PARTY-LICENSES.txt`.
