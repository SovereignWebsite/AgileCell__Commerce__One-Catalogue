# Fulfilment and print on demand: phase 1a options

By fulfilment.b@SovereignWebsite.dinis, 2 Dec 2026. Everything below comes from the providers' own public pages, all read on 2 Dec 2026, with the URL given. No account was opened, nothing was ordered and nothing was spent. Where a figure is not published, it says "not stated". Nothing here has been estimated.

## 1. Printed book: Bookvault (already chosen by Dinis)

- API: https://api.bookvault.app/ (spec https://api.bookvault.app/swagger/docs/v4). Base https://api.bookvault.app/v4/. It uses an API key made in the portal, shown once. The docs disagree on the header: `Authorization: basic bv_...` (https://help.bookvault.app/api-setup) or `x-bookvault-api-key` (spec). Check which one works before building.
- Orders: `POST /v4/order`, `POST /v4/order/validate` (checks an order without placing it), `GET /v4/order?type=PodRef|DocRef&value=` (status, with `trackingDetails`), `DELETE /v4/order` (cancel).
- Quotes: `POST /v4/title/calculate` (print), `POST /v4/dispatch` (shipping), `POST /v4/dispatch/duties` ("indicative").
- Test: there is no sandbox. `payMethod=Draft` places an order "without charging it". The docs do not say whether a draft order gets printed. `validate` is the only call that is plainly safe.
- Webhooks: ORDER_CREATED, ACKNOWLEDGED, SENTTOPRINT, PRINTED, SHIPPED. Each is signed with HMAC-SHA256 in `X-Webhook-Signature` (https://api.bookvault.app/documentation/webhook-responses).
- Limits: cover and interior files are uploaded by hand in the portal. Bookvault gives no hands-on help with the API.
- Integrations: Shopify, Wix, WooCommerce, Payhip (https://help.bookvault.app/what-websites-do-you-have-apps-and-plugins-for). There is no Etsy integration.
- Plans (https://bookvault.app/cost-to-print-your-book/):
  - MyBookvault: free, with a £19.95 set-up fee per title.
  - Indie: £24.95 a month, with a £4.95 set-up fee per title.
  - Pro: £89.95 a month, with free title set-up.
  - Print cost per copy is not stated on the page. It comes only from the quote tool or the API.
- Production (https://help.bookvault.app/how-long-does-it-take-to-print-my-book, read 2 Dec 2026): UK Standard "Estimated 5-7 working days" (3pm UK cut-off); Express "Aimed to dispatch within 3 working days"; Priority "same day or next working day" ("subject to limits"; 7am UK cut-off for both). "Production times may be longer during peak periods, such as Christmas". No 2026 Christmas cut-off date is published.
- Shipping (https://help.bookvault.app/how-long-does-delivery-take): worldwide from the UK, with partners printing inside the US, Canada and Australia. UK carriers are DPD (next day), Royal Mail (untracked, "Normally 2-5 working days") and The Delivery Group (Economy 3-4, Priority 1-2 working days). Untracked orders get no replacement or refund.
- Faults (https://help.bookvault.app/i-have-a-problem-with-my-order): email with photos. Bookvault may reprint or refund. No deadline is stated.

(In quotations, the pages' en dashes between numbers are written here as hyphens, per this repository's no-dash rule.)

## 2. Merchandise: four candidates

| | Printful | Printify | Gelato | Prodigi |
|---|---|---|---|---|
| API docs | developers.printful.com/docs | developers.printify.com | dashboard.gelato.com/docs | prodigi.com/print-api/reference/v5 |
| Auth | Bearer token or OAuth | Bearer token (valid 1 year) or OAuth | `X-API-KEY` | `X-API-Key` |
| True sandbox (not printed, not charged) | not found | not found | sandbox orders are cancelled and not shipped; whether they are charged is not stated | **yes**: "Orders are not printed, shipped, or charged" (v5 spec) |
| Draft until confirmed | yes, charged only on confirm | yes, "on hold", charged only on send to production | yes, `orderType: draft` | yes, draft until `:submit` |
| Webhooks | yes | yes | yes | yes, signed |
| Official MCP | not found | **"Printify MCP"**, per its own help page and terms (scope not checked; the page returned 403) | not found | not found |
| Free plan | yes, $0 | yes, $0 | yes, no monthly fee | yes, free |
| Paid plan (as written) | Growth $24.99/month, 14-day trial | Premium $39/month, or $24.99/month billed yearly ($299/year) | Gelato+ £24.99/month or £199.99/year | Pro £40/month, or £35/month paid yearly |
| Sample discount | 20% (Free) or 25% (Growth), one order a month of up to 3 items | none, regular price | not stated | not stated |
| UK and EU production | own facilities in the UK, Spain and Latvia | third-party providers: 7 in the UK, 17 in Europe | 17 hubs in the UK and 8 in Germany, among 32 countries | own facilities in the UK, the EU and the US (EU country not stated) |
| Kids' T-shirts | yes | yes, plus a matching family shirts page | yes | yes; the Stanley/Stella Mini "ships from UK", most others from the US |
| Faults | 30 days, photo, reship or refund | 30 days, photo, reprint or refund | 30 days, replacement or refund | no returns of wanted items; production faults covered by its terms (time limit not confirmed) |

Sources:
- Printful: https://www.printful.com/pricing, https://www.printful.com/print-on-demand-europe, https://help.printful.com/hc/en-us/articles/50263870468753
- Printify: https://printify.com/pricing/, https://help.printify.com/hc/en-us/articles/4483630446865, https://help.printify.com/hc/en-us/articles/51429937093777, https://merch.printify.com/print-on-demand/uk/
- Gelato: https://support.gelato.com/en/articles/8996572, https://support.gelato.com/en/articles/8996313, https://support.gelato.com/en/articles/8996076, https://support.gelato.com/en/articles/8996072
- Prodigi: https://www.prodigi.com/print-api/reference/v5/openapi.yml, https://www.prodigi.com/prodigi-pro/, https://www.prodigi.com/products/kids-clothing/kids-t-shirts/, https://www.prodigi.com/faq/returns-and-cancellations/

Caveat: Gelato's main site and API docs blocked our reader. Its API facts come from search excerpts of Gelato's own pages, plus its help centre, which did load.

## 3. Recommendation for Dinis to decide

1. **Merchandise test integration: Prodigi.** It is the only one of the four whose own spec promises a sandbox that is never printed, shipped or charged. It is UK-based, has a free plan and signed webhooks. That fits the rule "no money moves" in phases 1 to 4.
2. **Keep Printful as the alternative** if the shirt range or mockups matter more. It has its own UK and EU facilities, a mockup API and discounted samples, but no sandbox: drafts only.
3. **Look at Printify's official MCP** before ruling it out. It is the only provider with an official Claude connector, which fits the "run from Claude" rule. Its scope has not been checked.
4. **Bookvault:** use only `validate` and the quote endpoints until Dinis says otherwise. Do not test with `payMethod=Draft` until Bookvault confirms that drafts are not printed.

## 4. How each would be run from Claude

Each is an API key held as an environment secret (request_credential), called by a small tool in the commerce cell. There is no key in any file. The order flow is: catalogue line, then a draft or sandbox order, then Dinis's yes, then submit. Webhooks or polling feed status and tracking into commerce.b's ledger. The customer's name and address stay in the vault, never in git.

## 5. Added 3 Dec 2026: Amazon Merch on Demand (Dinis has an account)

No official API was found for uploading designs or reading orders. The search was run on 3 Dec 2026; Amazon's developer page describes only portal upload (https://developer.amazon.com/merch). Amazon prints, ships and sells on Amazon only, and pays a royalty. Nothing found lets it fulfil orders taken on our own checkouts. Third-party upload tools drive a signed-in browser (vendor claims, e.g. https://merchtitans.com/docs/amazon-merch). Amazon's SP-API Uploads API is general purpose and not tied to Merch on Demand in anything found (https://developer-docs.amazon.com/sp-api/docs/uploads-api-use-case-guide).

Proposed: keep Amazon Merch as a sales channel (Amazon fulfils, we record royalties), not as our fulfiller.
