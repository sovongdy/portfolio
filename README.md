# Moun Sovongdy’s portfolio

From the project folder, start a local preview.

```sh
python3 -m http.server 8000 --bind 127.0.0.1 --directory public
```

Open http://127.0.0.1:8000/ and press Ctrl+C in the terminal to stop the server. Browsers need HTTP to load these JSON files. Opening index.html directly will show a reminder. The site needs JavaScript and static hosting. No build step, database or admin login is required.

## Update your portfolio

Edit the files in [public/data](public/data), save and refresh your browser. All six files are public. Only include information you want visitors to see.

Edit the existing fields in [profile.json](public/data/profile.json). Clear an optional field with `""` to hide it. Keep `name` filled in. Put a portrait in `public/images/` and set `"photo": "images/portrait.jpg"`.

The fixed footer uses `socialLinks` in `profile.json`. Enter a full public URL for each platform. Each icon opens in a new tab. A blank or invalid URL opens the platform homepage. Use `null` or remove the key to hide one icon. Set `socialLinks` to `{}` to hide the footer.

The other files contain lists. Replace the initial `[]` with the matching example below and edit the sample text. To add another entry, copy an object from `{` through `}` and separate the objects with a comma. Keep one pair of square brackets around the entire list. The timeline combines work and education, newest start first. Use a year like `2025` or a month like `2025-06` for `startYear`. Other sections follow file order. Use double quotes and omit the comma after the last item.

### [education.json](public/data/education.json)

```json
[
    {
        "degree": "Bachelor of Computer Science",
        "school": "University Name",
        "startYear": "2019",
        "endYear": "2023",
        "location": "Phnom Penh, Cambodia"
    }
]
```

### [experience.json](public/data/experience.json)

```json
[
    {
        "role": "Full-Stack Developer",
        "company": "Company Name",
        "startYear": "2023",
        "endYear": "Present",
        "location": "Phnom Penh, Cambodia",
        "description": "Developing web and mobile applications."
    },
    {
        "role": "Intern",
        "company": "Previous Company",
        "startYear": "2022",
        "endYear": "2023"
    }
]
```

### [certificates.json](public/data/certificates.json)

```json
[
    {
        "title": "Certificate Name",
        "issuer": "Training Provider",
        "date": "March 2024",
        "url": "https://example.com/certificate",
        "linkText": "View certificate"
    }
]
```

### [achievements.json](public/data/achievements.json)

```json
[
    {
        "title": "Project Name",
        "date": "2025",
        "description": "Describe your contribution and the result."
    }
]
```

### [blog.json](public/data/blog.json)

```json
[
    {
        "title": "My first post",
        "date": "March 2025",
        "description": "A short introduction.",
        "content": "First paragraph.\n\nSecond paragraph."
    }
]
```

Only the first field in each example is required. Use a relative path or a full HTTPS address for `url`. Set `linkText` to customize the link.

- Certificates appear in pairs. With three or more entries the carousel rotates every six seconds. Use the dots to switch slides. Hover, keyboard focus, or reduced motion pauses rotation. Set `image` to a file like `images/certificate.jpg` for an enlarged preview. Optional fields include `credentialId`, `expires`, and `verified`. Only set `"verified": true` for a verified credential.
- Achievements show up to six entries. The first is featured with its description. The others show the title, date and optional link.
- Blog cards open a full article when `content` is present. Use plain text with `\n` for line breaks or basic HTML for paragraphs, headings (`h2` and `h3`), lists, quotes, links and emphasis. Add a unique `slug` such as `my-first-post` for a stable link like `?post=my-first-post`. Without a slug the title is used. Add `images` as a list of up to seven image paths for a gallery. To link directly to an external article, supply `url` and omit `content`.

If a section shows a loading error, check the named JSON file for missing quotes, brackets or commas. The browser console shows the error. Use `[]` to hide Certificates, Achievements or Blog, including any corresponding menu link. Add entries and refresh to show the section again.

## Deploy to Cloudflare Workers

The existing Worker is `portfolio` and its custom domain is [sovongdy.moun.live](https://sovongdy.moun.live/). [wrangler.jsonc](wrangler.jsonc) serves only `public/`. No server code or build command is needed. Keep the working directory at the repository root.

All data in `public/data/` is downloadable, including personal details and sample entries. Review these files before each release. Keep the repository root, `.env` and local dependencies outside the asset directory.

### Preview and validate

Run these commands from the repository root with Node.js and npm installed. The local preview listens at http://127.0.0.1:8787/. Stop it with Ctrl+C before the dry run.

```sh
npx --yes wrangler@4.173.1 dev --local
npx --yes wrangler@4.173.1 deploy --dry-run
```

### Publish when ready

For a Git-connected Worker, use `main` as the production branch, leave the build command blank and use `npx --yes wrangler@4.173.1 deploy` as the deploy command. For manual deployment, sign in to the account that owns the existing Worker with `npx --yes wrangler@4.173.1 login`, then run the deploy command from the repository root. Check the Worker name and domain before publishing.

After deployment, verify the homepage, `/resume/`, `/blog/`, `/sitemap.xml` and `/data/profile.json`. Check that a missing page returns HTTP 404. The homepage metadata in `public/index.html` and sitemap in `public/sitemap.xml` are static. Update them when the public profile or indexable pages change.

### Optional static archive

To recreate the asset-only ZIP on macOS or Linux, run the following from the repository root. The archive places `index.html` at its root. The Wrangler configuration stays in the repository.

```sh
mkdir -p dist
(cd public && zip -r -FS ../dist/sovongdy.moun.live.zip . -x '.*' '*/.*')
```

See Cloudflare’s [static assets guide](https://developers.cloudflare.com/workers/static-assets/get-started/) and [custom domain settings](https://developers.cloudflare.com/workers/configuration/routing/custom-domains/).
