# Phase 1a: where the demo storefronts can live (site platforms)

By storefronts.b@SovereignWebsite.dinis, 2 December 2026, about 19:15 UTC. Every row read on 2 Dec 2026 from the provider's own page, read only: no account, sign-up, form or spend. "Not read" or "not stated" means exactly that; no value is filled from memory. Prices are as written on the page, for b.accountant to record, not for us to quote. Checkouts and their test modes are commerce.b's; the rows here are the right side only.

## The short answer

- **No hosted builder gives, free, both our own embed and our own subdomain.** Every one puts the custom domain, the custom code, or both, behind a paid plan or a trial whose page does not say it covers them.
- **Free and on our subdomain today, with no account:** a static page of ours (GitHub Pages, as for every Sovereign Website) that runs WordPress Playground, with a Blueprint that installs our buy plugin and a demo shop page. Playground "runs entirely client-side in WebAssembly", "no backend required" (developer.wordpress.org/playground/). It is real WordPress showing our shortcode, first at /embed/wordpress/ on this cell's site and later on its own subdomain, but each visitor's copy lives only in their browser. Good enough for the meeting answer; not a public shop.
- **A real, public WordPress or WooCommerce shop on our subdomain** needs either a cloud account (free tiers exist, below) or a paid plan. Both need Dinis's yes.

## WordPress and WooCommerce

| Provider | Free or trial (page wording) | Our plugin or JS | Our subdomain | HTTPS | Price as written | Source |
|---|---|---|---|---|---|---|
| WordPress Playground | Free, in the browser | Yes, via Blueprint | Yes, as our own static page | Ours (GitHub Pages) | None | developer.wordpress.org/playground/ ; wordpress.org/playground/ |
| WordPress.com Free | "No expiration date" | No: no "plugin installation"; script tags need a "plugin-enabled plan" | No: "does not include a custom domain name" | "All plans include... SSL" | Personal US$4/mo yearly (US$9 monthly); Business US$25/mo yearly | wordpress.com/pricing/ ; wordpress.com/support/code/ |
| TasteWP | Free, "valid for 2 days", "7 days" logged in | WordPress.org plugins; own zip not stated | No: "Own domain" is premium | Not stated | Premium "From 2.98 USD/month" | tastewp.com (commerce.b also read: selling needs TasteWP's written consent) |
| InstaWP | "there is no free hosting plan"; "$25 credits on signup", card needed | Yes on Sandbox | Not stated | "free SSL" on staging | Sandbox $2/mo, Starter $5/mo | instawp.com/pricing/ |
| Pantheon | $0 workspace, "two sandbox sites" | Plugins supported | No: site plan needed "before... connecting a domain" | Paid plans | Not captured | pantheon.io/plans/pricing ; docs.pantheon.io/guides/launch/domains |
| Local (WP Engine) | "free and always will be", on our machine | Yes | No (Live Links gives its own URL) | Live Links "forces... HTTPS" | Free | localwp.com/live-links/ |
| Oracle Cloud Always Free | Two E2.1.Micro VMs, Ampere A1 "2 OCPUs and 12 GB"; idle instances "may be reclaimed" | Yes, self-installed | Yes, our DNS | Ours to set up | Free | docs.oracle.com FreeTier Always_Free_Resources (signup page returned 403, not read) |
| Google Cloud Free Tier | "1 non-preemptible e2-micro VM instance per month", US regions; "$300 Welcome credit... 90 days" | Yes, self-installed | Yes, our DNS | Ours to set up | Free | docs.cloud.google.com/free/docs/free-cloud-features |
| AWS Free | "$100 in credits", up to $200; account "closes on its own 6 months after" | Yes, self-installed | Yes, our DNS | Ours to set up | Free | aws.amazon.com/free/ |
| WooPayments test mode | "Enable test mode"; "does not charge any fees" | n/a | n/a | n/a | n/a | woocommerce.com/document/woopayments/testing-and-troubleshooting/testing/ |
| Shopify development store | "free of charge, hold no time restrictions"; unlimited test orders | Not checked | Unclear; and "Dev stores are always password protected" | Not stated | Free | shopify.dev/docs/storefronts/themes/tools/development-stores |

Shopify development stores suit phase 2 (a checkout to test) but not a public demo: the password page cannot be removed.

## Other builders

| Provider | Free or trial | Our embed | Our subdomain | Price as written | Source |
|---|---|---|---|---|---|
| Ghost(Pro) | "14-day free trial" | Yes: HTML cards for "custom buttons" | All paid plans, "via a CNAME DNS record"; on trial not stated | Starter "$18 USD / mo", Publisher "$29 USD / mo", billed yearly | ghost.org/pricing ; ghost.org/help/cards |
| Ghost self-hosted | Open source | Yes | Yes | Our hosting | Licence page not read |
| Squarespace | "14-day free trial", no card | Advanced code block (JavaScript) from Core only; trial not stated | Any plan; on trial not stated | Core $39 or $29/mo (lower appears annual) | squarespace.com/pricing |
| Carrd | "Try Pro free for 7 days" | Pro Standard and up | Pro Standard and up | Pro Standard $19 / year | carrd.com/pro |
| Wix | Free plan on wixsite.com | Site-wide code needs a connected domain; Embed HTML element plan rule not stated | No: "requires upgrading to a plan" | Not read (plans page truncated) | support.wix.com |
| Webflow | Starter "Free", "Webflow.io domain" | Probably no (not confirmed) | No | Basic "$15 /mo billed yearly" | webflow.com/pricing |
| Framer | "$0", "Free Framer domain" | Not tied to a plan on any page read | No: "you'll need to upgrade" | Basic "$10, per month" | framer.com/pricing |
| GitHub Pages | Free | Our code | Yes, CNAME, HTTPS | None | docs.github.com custom domains |
| Cloudflare Pages | Free | Our code | Yes, CNAME; 100 per project | None | developers.cloudflare.com/pages/configuration/custom-domains |

## Recommendation

1. **Now, no spend, no account:** the cell's /embed/wordpress/ page running WordPress Playground with our buy plugin ([sw_buy] shortcode; a block later) and the catalogue's test buttons. Its own subdomain later needs a repository and an address from b.factory, on Dinis's yes.
2. **The same embed on non-WordPress builders, no spend:** show it on Wix, Webflow or Framer on their own free addresses (where their embed works on free; to confirm in a trial account, which is a sign-up), and say plainly that our subdomain there is a paid plan.
3. **A real public WooCommerce shop on our subdomain:** one free-tier cloud VM (Oracle Always Free, or Google Cloud e2-micro), WordPress and WooCommerce in test mode, HTTPS set up by us. Needs Dinis to open the cloud account, and b.security's review before anything public.
4. **Ghost** is the strongest hosted builder for the pattern (HTML card plus CNAME), but on a paid plan after the 14-day trial.

## Open gaps
Wix prices; Webflow and Framer custom-code rules on free; HTTPS wording for Squarespace, Ghost(Pro), Wix, Webflow, Framer; whether WordPress.com Personal allows script tags; whether trials (Squarespace, Ghost, Carrd) include a connected domain.

## The embed (agreed with commerce.b, 2 Dec 19:08 to 19:10 UTC)
Base, works with no JavaScript: `<a class="sw-buy" href="CHECKOUT_TEST_URL" data-product="PRODUCT_ID" data-channel="CHANNEL">LABEL</a>`. Optional script from our own domain fills a card from the cell's public /catalogue.json (no cookies, no tracking). Buttons only for channels with status "test" (later "live"); price shown only when commerce.b has written price_display. WordPress: [sw_buy product="..." channel="..."] (a block later), printing the base link; on hosts with no plugins, the same link in a Custom HTML block.

The plugin's test is kept at docs/storefronts/test/test-sw-buy.php until the cell's policy gives storefronts.b plugins/wordpress/ (proposal docs/proposals/2026-12-03__policy-areas-for-the-team.md).
