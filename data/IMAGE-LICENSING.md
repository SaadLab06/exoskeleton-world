# Image & content licensing — read before launch

## Product data provenance
`products.json` (62 products) was generated from **your own WordPress site, `moj-egzoszkielet.pl`**, pulled via its authorised REST API (Application Password) and translated **FR → EN with DeepL Pro** (~200k characters).

No third-party site was scraped. exosquelette.fr was explicitly **not** accessed — its `robots.txt` disallows `ClaudeBot` and signals `ai-train=no`.

- **Brand** is derived from each product title; **segment** from the source category; **type / body area / weight** are inferred from the text. Verify these in wp-admin — a handful will be blank or approximate.
- **Ratings** are empty and **prices** show "On quote". Set real values per product (and your own editorial verdict/rating) before launch.

## Images are NOT bundled
No product images ship in the theme or the dataset. Each entry keeps an `image_url` pointing at the original on `moj-egzoszkielet.pl` **for reference only** — the importer does **not** download or embed them. Every product shows a neutral placeholder until you add a **Featured image**.

Before launch, for each product add a properly licensed photo — your own media library, a manufacturer press/media kit, or licensed stock — as the **Featured image**. The theme then uses it automatically across the homepage, catalog, segment pages and the review page.
