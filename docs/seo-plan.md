# SEO plan – coworking.nimeg.com

Audit date: 2026-12-07

## Live vs. local

The live homepage matches local `master` (e11675f). The only differences in the rendered HTML are the Herd dev scripts that are injected locally. The live site has the same text, images, nav, form, CSS and JS.

It is still a one-page site: one URL, four short sections (Projekt, Angebot, Lage, Kontakt), about 350 words of body text.

## Findings

| # | Problem | Where | Impact |
|---|---------|-------|--------|
| 1 | `robots.txt` returns 404 on live because `public/robots.txt` is in `.gitignore` | `.gitignore` | medium |
| 2 | No `sitemap.xml` | – | medium |
| 3 | Meta description, `og:description` and `twitter:description` are empty (`meta_description => ''`) | `config/client.php` | high |
| 4 | Title is "Coworking \| nimeg.com". It has no place name or service keyword | `layout/head` | high |
| 5 | No structured data (LocalBusiness, address, geo, phone, opening hours) | – | high (local + AI) |
| 6 | No `<link rel="canonical">` | `layout/head` | low |
| 7 | All 25 content images have `alt=""` | `home.antlers.html` | medium (image search, a11y) |
| 8 | The first hero image is `loading="lazy"`, which delays LCP | `components/media/image` | medium (Core Web Vitals) |
| 9 | The H2s are generic ("Projekt", "Angebot", "Lage", "Kontakt") | `home.antlers.html` | medium |
| 10 | Prices are "on request" only, with no facts about desks, opening hours, terms or capacity | content | high (search intent, AI answers) |
| 11 | Only one indexable URL, so there is nothing to rank for "Büro mieten Baden", "Meetingraum Dättwil", "Fixdesk Baden" … | structure | high |
| 12 | `og:image` is 490 KB. The Twitter card is `summary` and should be `summary_large_image` | `public/opengraph.jpg`, head | low |
| 13 | Head bugs: `twitter:image` uses `open_graph_image` without `:url`. One branch writes `name="og:description"` instead of `property=` | `layout/head` | low (only affects subpages) |
| 14 | The phone link in the body is `tel:0628735025` and the footer uses `+41…`. Pick one format (NAP consistency) | `home.antlers.html` | low |
| 15 | `www.coworking.nimeg.com` returns 404 instead of a 301 | server | low |

Already good: HTTPS with an http→https 301, `lang="de"`, gzip, AVIF/WebP with srcset, one H1, a mobile layout, and a backlink from spie-nimeg.com.

---

## Phase 1: Technical quick wins (about ½ day)

1. **robots.txt**: remove it from `.gitignore` and deploy it with a sitemap reference:
   ```
   User-agent: *
   Allow: /
   Sitemap: https://coworking.nimeg.com/sitemap.xml
   ```
2. **sitemap.xml**: add a small route that lists the `pages` collection with `lastmod`. That is enough for now. Switch to Statamic SEO Pro only once there are several pages.
3. **Meta tags**:
   - Title: `Coworking Baden-Dättwil – Arbeitsplätze & Büros mit Aussicht | nimeg CO`
   - Description (≈150 characters): `Moderne Coworking-Arbeitsplätze und Büros im Täfernquartier Baden-Dättwil: Dachterrasse, Meetingraum, Lounge, 3 Min. zur A1. Jetzt besichtigen.`
   - Make them editable per page: add `seo_title` and `seo_description` to the page blueprint and fall back to the config values.
   - Add a canonical, `summary_large_image`, fix the head bugs (#13), and compress `opengraph.jpg` to under 200 KB.
4. **JSON-LD** in the head (LocalBusiness, `additionalType` = coworking space):
   name, url, logo, image[], telephone `+41 62 873 50 25`, email, address (Täfernstrasse 14a, 5405 Baden-Dättwil), geo (take it from the Mapbox config), openingHoursSpecification, priceRange, amenityFeature (Dachterrasse, Meetingraum, Lounge, Küche, Drucker/Scanner, Schliessfächer, Tiefgarage), sameAs (Google Business Profile, LinkedIn).
5. **Images**: write descriptive alt texts (e.g. "Coworking-Arbeitsplätze mit USM-Möbeln und Blick auf die Voralpen, Baden-Dättwil"). Make the first hero slide `loading="eager" fetchpriority="high"` and lazy-load only the others.
6. **NAP**: use one phone format everywhere and make the footer address match the Google Business Profile exactly.
7. **Server**: 301 `www.` to the apex host.

## Phase 2: On-page content (the biggest lever after local)

The site currently answers "what does it look like", but not "what can I rent, for how much, and when". Searchers and AI assistants both need those facts.

1. **Keyword H2s**: e.g. "Coworking in Baden-Dättwil", "Arbeitsplätze, Büros & Meetingraum", "Lage: 3 Minuten zur A1", "Besichtigung vereinbaren".
2. **Facts block** on the homepage: number of desks, desk types (Flex desk, Fix desk, closed office), opening hours / 24-7 access, minimum rental period, what is included, parking, public transport (bus stop and walking time).
3. **Prices**: publish at least "ab CHF …/Monat" or a day-pass price. Searches like "Coworking Baden Preise" are common, and "on request" loses those visitors to competitors.
4. **FAQ section** (5–8 questions, also marked up as `FAQPage`): day pass? trial day? business address / mail service? meeting room for externals? parking? contract terms?
5. **Split into subpages** later, once there is content for them. Each subpage gets its own title, description and photos:
   - `/arbeitsplaetze` (Flex/Fix desk)
   - `/buero-mieten-baden` (private office)
   - `/meetingraum-baden` (hourly or daily booking, if offered to externals)
   - `/lage` (directions from Baden, Zürich, Aarau, Brugg; ÖV/A1)
6. **Trust**: a short testimonial or two from current coworkers, and photos of real usage.

## Phase 3: Local SEO and off-site (highest ROI for a local business)

1. **Google Business Profile**: create or claim it with the category "Coworking-Space", photos, opening hours, the website link and the same NAP. Ask current tenants for reviews. For "coworking baden" the map pack matters more than the organic results.
2. **Bing Places / Apple Business Connect**: the same data (Apple Maps feeds Siri, Bing feeds ChatGPT search).
3. **Directories**: local.ch, search.ch, coworking.ch (Coworking Switzerland network), coworker.com, plus regional business directories (Baden Regio, Gewerbeverein Baden).
4. **Backlinks**: ask the partners named on the page (A04, USM, Wilkhahn, EBV Immobilien) for a reference or project link. Get a more prominent link from spie-nimeg.com. Approach local media or a "neu in Dättwil" piece.

## Phase 4: AI search / LLMs

- **llms.txt**: cheap to add (one static file), so add it. The impact is small, though. Google ignores it and most AI crawlers do not request it yet. It should contain a short summary, address, offering, prices and contact details, plus links to the sections.
- What actually feeds ChatGPT, Perplexity and Google AI Overviews is **crawlable plain text with concrete facts** (Phase 2), **JSON-LD** (Phase 1), and **consistent listings on Google, Bing and Apple and in directories** (Phase 3).
- Leave AI crawlers allowed in `robots.txt` (GPTBot, OAI-SearchBot, PerplexityBot, ClaudeBot, Google-Extended). The proposed robots.txt already allows them.

## Phase 5: Measure

- Set up Google Search Console and Bing Webmaster Tools, verify both, submit the sitemap, and request indexing.
- Check PageSpeed Insights (mobile) after the hero and LCP fix.
- Track contact-form submissions (Plausible, Fathom or GA4) so the effect of the SEO work is visible.
- Review rankings for "coworking baden", "coworking dättwil", "büro mieten baden" and "arbeitsplatz mieten baden" after 4–8 weeks.

## Suggested order

1. Phase 1 (code, can be done right away)
2. Google Business Profile + Search Console (needs client access)
3. Facts, prices, FAQ and H2s (needs content from the client)
4. llms.txt (along with item 3, since it reuses the same facts)
5. Directories, backlinks, subpages
