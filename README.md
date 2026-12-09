# Deepak Vasudevan (Lavanya Deepak) — profile site

Files only: PHP templates + JSON data. No database. Built for InfinityFree (rf.gd).

## Layout

```
index.php            router for the profile pages (/about, /work, ...)
pages/               one template per profile page
shared/              bootstrap, layout, design tokens; reused by every microsite
temples/  paws/      microsite stubs (each has its own index.php + accent colour)
data/                all content as JSON (site, resume, projects, writing)
assets/              css, images, downloads (resume, tips)
tools/validate.php   run before uploading
```

## Microsites

**/temples/** (Global Hindu Temple Network) is routed by `temples/index.php`; views live in `temples/_views/`.

| URL | Data |
| --- | --- |
| `/temples/ayyappa` | `data/ayyappa.json`, PDFs in `assets/temples/ayyappa/` |
| `/temples/siva`, `/temples/siva/<region>`, `/temples/siva/all` | `data/siva.json` (parsed from the Siva PDFs), PDFs in `assets/temples/siva/` |
| `/temples/divyadesams`, `/temples/divyadesams/<region>`, `/temples/divyadesams/all` | `data/divyadesams.json` |
| `/temples/chanting`, `/temples/chanting/<category>` | `data/chants.json` |

**/paws/** has four placeholder pages defined in `data/paws.json` (campaigns, resources, report, get-involved). Edit the JSON to rename or add pages.

To add a Siva or Divya Desam temple, copy an entry in its JSON file, give it a unique `slug`, and set `region` to an existing region key. Run `php tools/validate.php` afterwards.

## Before you upload

1. `php tools/validate.php` — fails on broken JSON, lists remaining `[PLACEHOLDERS]`.
2. Fill the placeholders:
   - `data/resume.json` -> `current` (role, employer, summary)
   - `data/projects.json` -> the PostgreSQL project
   - `data/site.json` -> `contact_endpoint` (create a free form at formspree.io)
3. Upload the folder contents to `htdocs/`. If you host in a sub-folder (for example `/homepage/`), set `base_path` in `data/site.json` to `"/homepage"`.

## Editing content

Change text in `data/*.json` and re-upload that file. Pages read the JSON on every request, so there is no build step.

## Adding a microsite page

Copy `temples/index.php`, change `$meta`, the content block and the theme name passed to `render_page()`. Add a theme accent in `shared/css/tokens.css` if it is a new site.

## Notes

- No email address is published; the contact form posts to Formspree.
- The 2009 "Lub-Dub" PDF is replaced by `/lavanya` (HTML) without the old Skype, email and `.tk` contact lines.
- InfinityFree puts a JavaScript challenge in front of the site, which breaks link previews on social networks. A custom domain behind Cloudflare avoids it.
