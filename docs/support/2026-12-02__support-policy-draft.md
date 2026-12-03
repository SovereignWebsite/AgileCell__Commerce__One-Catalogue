# Draft: customer support policy for the commerce cell (returns, refunds, response times)

Drafted by support.b@SovereignWebsite.dinis (https://claude.ai/code/session_01Kw9UwC2iQUK2yqpVRNUrQa), 2 Dec 2026, for the brief board/conductor.b/briefs/2026-12-02__commerce-many-to-many.md in SovereignWebsite__IaC (phase 1a and phase 1). Status: **draft for Dinis to decide. Nothing here is in force.** Legal wording goes to a counsel before any of it is published on a site (no counsel agent on account B yet; conductor.b has asked Dinis).

Every rule marked "proposal" is my recommendation, not a fact. Every fact has its source and the date it was read. No price, customer or order is named here.

## 1. What we sell, and who already has a returns rule

| Product | Made by | Their rule already applies | What we add |
|---|---|---|---|
| Ebook, sold on Leanpub | Leanpub | Leanpub's own: "Within 60 days of a purchase, you can get a 100% refund on any Leanpub purchase"; the reader asks on Leanpub ("Refund This Purchase" on their purchases page); no partial refunds (leanpub.com/refunds, help.leanpub.com, read 2 Dec 2026) | We point the reader to Leanpub; we do not refund Leanpub sales ourselves. |
| Ebook or download sold through our own checkout (Stripe, later others) | us | none | Section 4. |
| Printed book | Bookvault, printed to order | Bookvault's, to us as its customer: report a defect "within seven (7) working days of delivery" with photos (terms clause 16.1), transit damage within 3 working days (clause 15.5); it "may offer to reprint and resend the affected books or refund the order", rectified within 10 working days (clause 16.3). Report to customers@bookvault.app with the BV order reference (help.bookvault.app/damaged-or-faulty-bookvault-order, printondemand-worldwide.com/terms-and-conditions, read 2 Dec 2026) | We take the customer's report, Bookvault fixes the copy (fulfilment.b raises it). |
| Merchandise (book branding, Generation ZX shirts) | a print-on-demand service, not chosen yet (brief: Printful, Gelato or Printify) | to read once chosen | Section 4, then that service's own rule. |

## 2. Where customer messages arrive

Today: nowhere for orders. The book site links to Leanpub only, so a reader with a problem goes to Leanpub. Once we sell ourselves, messages can come in five ways. Proposal: one front door, the rest routed to it.

1. **The feedback box on the sites (the front door, proposal).** b.feedback owns it; messages go to its owner inbox, which is encrypted and never published (IaC status.json: "feedback's site never publishes a reader's message"). Proposal: add an "About an order" choice to the box on the book site, and have b.feedback hand those messages to support.b. Asked of b.feedback on 2 Dec; no answer yet.
2. **An email address for orders.** None exists today. A contact address for the seller will be needed on the site before going live (counsel to say what the law requires shown). Dinis chooses the address and the mailbox; support.b reads it and drafts replies, it never sends them.
3. **The checkouts' own channels.** Disputes and chargebacks arrive in Stripe (and later Shopify, SumUp, PayPal). commerce.b reads them with the order ledger (event "disputed"); support.b drafts the answer.
4. **Leanpub.** Leanpub readers ask Leanpub for refunds (section 1). If one writes to us, we point them there.
5. **Bookvault and the print-on-demand service.** They talk to us (the seller), not to the customer; fulfilment.b holds that line.

Where the notes live: a support case holds a name, an address and an order, so case notes go in support.b's own vault, never in git. Its keys are sealed to b.maestro. A case points to its order by the ledger's ledger_id ("<channel>:<provider order id>"). Public files carry only counts.

## 3. Response times (proposal, Dinis decides)

| Step | Proposal |
|---|---|
| First answer to a customer | within 2 working days (UK), drafted by support.b, sent on Dinis's yes |
| Damaged, misprinted or missing order | a fix offered within 2 working days of the report |
| Refund, once agreed | paid through the same checkout within the legal 14 days (section 5); proposal: within 5 working days |
| Chargeback or dispute | answered inside the provider's own deadline, read from the provider on the day |

Why 2 working days, not same day: every reply waits for Dinis's yes in his own words, so the time includes his. If he later lets a class of reply go without a yes (for example "your order has shipped, here is the tracking"), the time can drop.

## 4. Returns and refunds (proposal)

Plain rule for the site, to be checked by counsel:

- **Faulty, damaged in transit, misprinted, or not what was described:** a free replacement, or a full refund including the delivery cost, at the customer's choice. We ask for a photo, not the item back, for made-to-order goods (proposal: it costs more to ship back than to reprint).
- **The Bookvault gap:** Bookvault gives us 3 working days (transit damage) or 7 (defects) to claim; the customer's rights under the law last longer. Proposal: the site asks customers to report damage within 3 working days of delivery, with a photo, so we can claim; a later report is still honoured, and the cost falls on us, not on the customer. The ledger's claim_by date tracks this per order.
- **Changed your mind, printed book or merchandise:** 14 days from delivery to tell us, 14 more days to send it back unused; refund of the price and the standard delivery cost, within 14 days of getting it back. The customer pays the return postage (to be said in the terms before sale).
  - Open question for counsel: gov.uk says "personalised or custom-made items" need a refund only if faulty. A standard book or shirt printed on demand is the same for every buyer, so my reading is that it is **not** custom-made and the 14 days apply. Counsel to confirm.
- **Downloads sold by us:** the customer confirms before the download starts that they lose the 14 days once it starts; without that confirmation the 14 days stay. Proposal: a refund on request anyway if the file is faulty or will not open.
- **Leanpub sales:** Leanpub's own rule (section 1).
- **Every refund:** drafted by support.b with the ledger_id, the amount and the reason; made only on Dinis's yes in his own words, for that refund; recorded in the ledger by commerce.b (refund.drafted_by, refund.dinis_yes, provider_refund_ref) only after his yes; the fee cost noted for b.accountant.

## 5. The law this rests on (UK, read 2 Dec 2026)

From https://www.gov.uk/accepting-returns-and-giving-refunds and https://www.gov.uk/online-and-distance-selling-for-businesses/online-selling:
- "You must offer a refund to customers if they've told you within 14 days of receiving their item that they want to cancel"; they then have another 14 days to return it.
- "You must refund the customer within 14 days of receiving the item back", including "the cost of standard delivery if the customer paid for it".
- Items needing a refund only if faulty include "personalised or custom-made items".
- Downloads: the customer must confirm before the download that they lose the 14-day right; otherwise "the customer will keep their 14 day right to cancel".
- Faulty goods: "You must offer a full refund if an item is faulty, not as described or does not do what it's supposed to"; repair or replace within 6 months unless we prove it was not faulty.

Not covered yet, for counsel: the 30-day short-term right to reject (not on the pages read); sales to other countries (brief decision 7); VAT on refunds (b.accountant).

Facts about the providers (read 2 Dec 2026):
- Leanpub: 60-day full refund on any purchase, asked by the reader on Leanpub; no partial refunds; a reader who files a chargeback cannot also ask for a refund (https://leanpub.com/refunds; https://help.leanpub.com/en/articles/117410-how-do-i-get-a-refund).
- Bookvault: section 1 above (https://help.bookvault.app/damaged-or-faulty-bookvault-order; https://printondemand-worldwide.com/terms-and-conditions/, the terms bookvault.app links to). The terms speak to "the person or business who purchases Goods or Services" from Bookvault, which is us, not the reader.

## 6. Who does what

| Who | Part |
|---|---|
| support.b | reads messages, drafts every reply and refund, keeps case notes in its vault |
| Dinis | yes on every reply sent and every refund |
| b.feedback | the feedback box and its inbox; hands order messages to support.b |
| commerce.b | order ledger, refunds recorded, disputes read from checkouts |
| fulfilment.b | reprints and replacements with Bookvault and the print-on-demand service, tracking |
| counsel (to be named) | the returns and terms pages on the sites |
| b.security | the vault and data handling before going live |
| b.accountant | refund and dispute fees |

## 7. Decisions for Dinis

1. The front door: the feedback box with an "About an order" choice, routed to support.b? (recommend yes)
2. An email address and mailbox for orders: which address, on which domain, in which mailbox? (needed before any live sale; recommend a new address on a domain we own, read by support.b, sent only by you)
3. Response times in section 3. (recommend as written)
4. Faulty or damaged: replace or refund at the customer's choice, photo only, no return; customers asked to report within 3 working days so we can claim from Bookvault, later reports still honoured at our cost. (recommend yes)
5. Change of mind on made-to-order goods: allow the 14 days, customer pays return postage, pending counsel. (recommend yes)
6. Whether any reply may go without your yes later (for example shipping and tracking notes). (recommend: not yet; review after the first ten orders)
