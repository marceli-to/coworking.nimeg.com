# Next

## Texte in Du-Form (2026-12-14)

- The client sent the facts (12 fix desks, from CHF 420/month, 24/7 badge, 3 months minimum, domicile address and more), asked for the whole site in "Du", and set up Google Business Profile, local.ch and search.ch.
- Draft copy, FAQ and reply (including the coworking.ch question): [docs/texte-entwurf.md](docs/texte-entwurf.md). Open points are marked [?].
- Mail versions: `docs/texte-entwurf.txt` (copy) and `docs/fragen-kunde.txt` (6 open questions + coworking.ch answer).
- Sent to the client on 2026-12-14. Waiting: proofreading and answers to the open questions.
- Next: once the client approves it, put it into `resources/views/home.antlers.html` and the form partials, then add the facts block, the FAQ with `FAQPage` JSON-LD, and `llms.txt`.

## Google Search Console (2026-12-11)

- Done: added the DNS TXT record `coworking.nimeg.com` → `google-site-verification=…` at Hostpoint. Hostpoint's nameserver already returns it.
- To do: confirm the domain property in Search Console. The first attempt failed because public resolvers still had the empty answer cached (up to 1 h). Check with `dig +short TXT coworking.nimeg.com @8.8.8.8`, then click Bestätigen again.
- Then: in Search Console, submit the sitemap under Sitemaps: `https://coworking.nimeg.com/sitemap.xml`.

## SEO (2026-12-07)

- Done: audited the live site (it matches local `master`) and sent an SEO proposal to the client.
- Waiting: client feedback on the proposal.
- Next, once approved: work through the checklist in [docs/seo-client-proposal.md](docs/seo-client-proposal.md). The technical fixes need no input. The content needs prices, desk types, opening hours, terms and FAQ answers from the client.
- Full audit with file references: [docs/seo-plan.md](docs/seo-plan.md)
