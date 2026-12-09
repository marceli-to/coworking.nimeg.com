# SEO proposal sent to the client

Sent: 2026-12-07
Status: **waiting for client feedback**

The full audit (in English, with file references) is in [seo-plan.md](seo-plan.md).

## Proposed next steps (pending approval)

1. Fix all problems (Hoch, Mittel, Tief)
2. Google Business Profile (local SEO, mostly done by the client)
3. Update content, no subpages for now

After that, check how the ranking changes.

## Implementation checklist (once approved)

Items marked (*) need input from the client, or we write a proposal for them to approve.

### Hoch
- [ ] Meta description: set `meta_description` in `config/client.php`, add `seo_title` / `seo_description` fields to the page blueprint, use them in `resources/views/partials/layout/head.antlers.html`
- [ ] Title, e.g. "Coworking Baden-Dättwil – Arbeitsplätze & Büros mit Aussicht | nimeg CO" (`layout/head`, `is_homepage` branch)
- [ ] JSON-LD LocalBusiness in head (name, address Täfernstrasse 14a 5405 Baden-Dättwil, phone, email, geo, opening hours, amenities, sameAs)
- [ ] (*) Facts block: prices, desk types, opening hours, terms
- [ ] (*) Subpages: optional, not part of the first round

### Mittel
- [ ] Remove `public/robots.txt` from `.gitignore`, add `Allow: /` and a `Sitemap:` line, and don't block AI crawlers
- [ ] Add a `sitemap.xml` route (pages collection with lastmod)
- [ ] (*) Alt texts for all 25 images in `resources/views/home.antlers.html` (we propose them)
- [ ] Load the first hero slide eagerly with `fetchpriority="high"` (`components/media/image.antlers.html` hardcodes `loading="lazy"`, so add a param)
- [ ] H2s with keywords (Projekt / Angebot / Lage / Kontakt → e.g. "Coworking in Baden-Dättwil")

### Tief
- [ ] Canonical tag
- [ ] Compress `public/opengraph.jpg` (490 KB → < 200 KB), use Twitter card `summary_large_image`, fix the `twitter:image` `:url` and `name="og:description"` bugs in head
- [ ] Phone number: one format everywhere (`tel:0628735025` in home vs `+41` in footer)
- [ ] 301 redirect from `www.coworking.nimeg.com` to the apex host (server/DNS)

### Content (*)
- [ ] Facts block, "ab CHF … / Monat" prices, FAQ (5–8 questions, plus `FAQPage` JSON-LD)

### Done by us
- [ ] `public/llms.txt` (summary, address, offer, prices, contact)
- [ ] Google Search Console + Bing Webmaster Tools, submit the sitemap
- [ ] PageSpeed Insights check (mobile) before and after
- [ ] After 4–8 weeks, check rankings for "coworking baden", "coworking dättwil" and "büro mieten baden"

### Needed from the client
- Prices or "from" prices, and a day pass if they offer one
- Number and type of desks and offices
- Opening hours, minimum rental period, contract terms
- Answers to the FAQ questions
- Google Business Profile (their account)

## Message sent to the client

> Ich habe eine kleine SEO Analyse gemacht und einige Dinge festgestellt:
>
> Probleme (die meisten davon kann ich sofort und selbständig lösen, die mit * markierten brauchen euren Input oder ich mache einen Vorschlag)
>
> **Hoch**
> - Meta-Description leer (auch die Vorschau auf Social Media)
> - Titel "Coworking | nimeg.com" ohne Ort und Keywords
> - Keine strukturierten Daten (Adresse, Telefon, Öffnungszeiten)
> - Kaum Fakten: Preise nur "auf Anfrage", keine Angaben zu Platzarten, Öffnungszeiten oder Konditionen*
> - Nur eine Seite: nichts rankt für "Büro mieten Baden", "Meetingraum Dättwil" usw.*
>
> **Mittel**
> - robots.txt fehlt live (steht in .gitignore), keine sitemap.xml
> - 25 Bilder ohne Alt-Text*
> - Headerbild lädt verzögert (schlechtere Ladezeit-Messung)
> - Zwischentitel ("Projekt", "Angebot" …) ohne Suchbegriffe
>
> **Tief**
> - Kein Canonical-Tag
> - Vorschaubild/Share-Image zu gross (490 KB)
> - Telefonnummer uneinheitlich (062 873 50 25 vs. +41 62 873 50 25)
> - www. zeigt Fehler 404
> - KI-Crawler in der robots.txt nicht blockieren
>
> Weitere Massnahmen:
>
> **Lokales SEO** (das meiste müsste durch euch gemacht werden):
> - Google-Unternehmensprofil mit Kategorie "Coworking-Space", Fotos, Öffnungszeiten, exakt gleicher Adresse und Telefonnummer
> - Einträge bei local.ch, search.ch, coworking.ch und in regionalen Gewerbeverzeichnissen
> - Projektpartner (A04, USM, Wilkhahn, EBV) um einen Link bitten
>
> **Inhalte**
> - Zwischentitel mit Suchbegriffen, z. B. "Coworking in Baden-Dättwil"
> - Faktenblock: Anzahl Plätze, Flexdesk / Fixdesk / Büro, Zugang, Mindestmietdauer, Leistungen, Parkplätze, ÖV
> - Preise veröffentlichen, mindestens "ab CHF … / Monat"
> - FAQ mit 5–8 Fragen (Tagespass, Geschäftsadresse, Meetingraum extern, Parkplätze, Vertragsdauer)
> - Optional Unterseiten: Arbeitsplätze, Büro mieten, Meetingraum, Lage
>
> **KI-Suche** (durch mich)
> - llms.txt (Inhalte für KI strukturiert)
>
> **Messen** (durch mich)
> - Google Search Console und Bing Webmaster Tools, Sitemap einreichen
> - Ladezeit mit PageSpeed Insights prüfen
> - Nach 4–8 Wochen Positionen prüfen: "coworking baden", "coworking dättwil", "büro mieten baden"
>
> **Benötigte Angaben/Texte:**
> - Preise bzw. "ab"-Preise, allenfalls Tagespass
> - Anzahl und Art der Arbeitsplätze und Büros
> - Öffnungszeiten, Mindestmietdauer, Vertragsbedingungen
> - Antworten auf die FAQ-Fragen
>
> Mein Vorschlag für das weitere Vorgehen wäre wie folgt:
> - alle Probleme lösen (Hoch, Mittel, Tief)
> - Google Unternehmensprofil (Lokales SEO)
> - Anpassen Inhalte (vorerst ohne Unterseiten)
>
> Danach schauen wir, wie sich das auf das Ranking auswirkt. Was denkst du?
