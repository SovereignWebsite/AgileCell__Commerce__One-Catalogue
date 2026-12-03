# Phase 1a: test modes, free tiers and trials

commerce.b@SovereignWebsite.dinis, 2 Dec 2026. Every figure below was read on 2 Dec 2026 (UTC) from the provider's own page named beside it, quoted as shown. Nothing here is a recommendation to spend; nothing was signed up for.

## Left side: checkouts

| Provider | Test mode | Runnable from Claude | UK fees as shown | Source |
|---|---|---|---|---|
| Stripe | Sandboxes: "an isolated test environment". The Stripe CLI can "provision an anonymous Stripe sandbox with working API keys. It doesn't require account registration." | Official MCP server https://mcp.stripe.com (create product, price, payment link, Checkout Session, webhook; list charges, PaymentIntents). Also the API with a key as an environment secret. | Standard UK cards "1.5% + 20p"; premium UK cards "2.8% + 20p"; "No setup fees, monthly fees, or hidden fees." | docs.stripe.com/sandboxes ; docs.stripe.com/mcp ; stripe.com/gb/pricing |
| Shopify | Development stores, free: "testing environments that you own and control"; need a Partner account (or a merchant store with developer permissions). Orders through Shopify's test payment gateway; cannot take real payments. | Admin API (not yet read in detail); dev MCP not verified. | Basic £25/mo monthly (£19 yearly), online card "2% + 25p GBP"; Grow £65/mo, "1.7% + 25p GBP"; Advanced £344/mo. Trial: "Try 3 days free, then £1/month for 3 months." | shopify.dev development stores doc ; shopify.com/uk/pricing |
| SumUp | Developer portal sandbox merchant account (sign-up conditions not verified). | Official MCP: hosted https://mcp.sumup.com/mcp (OAuth) or local `@sumup/mcp` with an API key; hosted checkouts via the Checkouts API. | Pay as you go "£0/month", online "2.5%". | developer.sumup.com ; developer.sumup.com/tools/llms/mcp-server/ ; sumup.com/en-gb/pricing/ |
| PayPal | Sandbox: "a self-contained, virtual testing environment"; needs a free developer account verified by email. | REST API (orders and payment links not yet read); no MCP found on developer.paypal.com. | Commercial "2.9% + fixed fee", fixed fee 0.30 GBP; Payment Links standard card "1.2% + 0.30 GBP". Page "Last Updated: 1, October 2026". | developer.paypal.com/tools/sandbox/ ; paypal.com/uk/business/paypal-business-fees |
| Leanpub | No sandbox; an unpublished book with previews is the nearest. | API on Pro, Max and Ultra author plans: books, coupons, royalties, purchases; the API page mentions an MCP server (not read in detail). | Author plans (USD): Free $0, Pro $18.99/mo (includes the API). Royalty: "80% on books and courses priced at $7.99 and up". | leanpub.com/help/api ; leanpub.com/authors |

## Right side: site platforms

| Platform | Free or trial | Own subdomain (CNAME) | Embed / plugins | Payments | Source |
|---|---|---|---|---|---|
| WordPress Playground | Free, no host, no account stated | Not stated | Blueprints; embeds as one iframe | Not stated | wordpress.org/playground/ |
| WordPress.com | Free plan, "No expiration date", no card | Not on Free; Personal plan ("US$9" / "US$4" by term, term not clear) | Plugins on "every paid" plan | Premium: PayPal and Stripe; Commerce: WooPayments | wordpress.com/pricing/ |
| TasteWP | Free temporary sites, 2 days (7 logged in) | Premium "from 2.98 USD/month" | WordPress.org plugins | Sales need TasteWP's written consent | tastewp.com |
| InstaWP | Free account, no free hosting; a card unlocks "$25 in credits" | Starter "$5/mo"; Sandbox "$2/mo" | SSH, WP-CLI on every plan | Not stated | instawp.com/pricing/ |
| Squarespace | "14-day free trial", "No credit card required" | Basic "$25/mo" ($19 annually) | Advanced code block (JavaScript) only from Core | Stripe or PayPal on all plans | squarespace.com/pricing |
| Ghost(Pro) | "Try for free" (length not stated) | Custom domain by CNAME on all plans; Starter "$ 18 USD / mo" yearly | No custom themes on Starter; code injection not found | Stripe from Publisher "$ 29 USD / mo" | ghost.org/pricing/ |
| Wix, Webflow, WooCommerce test mode | Pages did not load or returned 404 on 2 Dec; to read again | | | | |

## What this means for phase 1

1. Stripe can be tested today without a Stripe account: an anonymous CLI sandbox. It still accepts Stripe's terms by use, so it waits for Dinis's yes. With his own Stripe account in test mode instead, the official MCP connector runs it from Claude.
2. The cheapest way to show "WordPress plus our catalogue" with no spend is WordPress Playground (a blueprint with our embed), then a paid host for the subdomain demo. storefronts.b owns that side; this table is for them to build on.
3. Gaps to close: Shopify Admin API and dev MCP, PayPal Orders and Payment Links APIs, Leanpub MCP section, Wix, Webflow, WooPayments test mode.
