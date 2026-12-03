# Order ledger: shape (draft, commerce.b, 2 Dec 2026)

Orders hold personal data, so the ledger lives in a vault sealed to b.maestro, never in git. Git holds only this shape, the adapters and a daily report with no personal data (counts and totals per product and channel).

## One record per order event (append only)

| Field | Meaning |
|---|---|
| `source` | `order` (one order from a checkout) or `royalty_report` (a channel that sells and fulfils itself and reports only totals, e.g. Leanpub royalties or Amazon Merch on Demand, as fulfilment.b found on 3 Dec 2026: no customer, no address, one record per report period) |
| `ledger_id` | Ours: `<channel>:<provider order id>` (for a royalty report, `<channel>:report:<period>`), so the same order read twice is one record |
| `event` | `created`, `paid`, `sent_to_print`, `shipped`, `delivered`, `disputed`, `refunded`, `cancelled` |
| `at` | Time of the event at the provider, UTC |
| `read_at` | When our adapter read it, UTC |
| `channel` | `stripe`, `shopify`, `sumup`, `paypal`, `leanpub` |
| `mode` | `test` or `live` (live only after Dinis's yes for that channel) |
| `site` | Where the buy button was (book site, WordPress demo, ...) if known |
| `lines` | `[{ product_id (from the catalogue), qty, unit_amount, currency }]` |
| `amount_total`, `currency` | As the provider reports them |
| `provider_fee` | As the provider reports it, if it does |
| `customer_ref` | A pointer to the customer record in the vault, never the name or address here |
| `fulfilment` | `{ provider: bookvault / leanpub / pod, provider_order_ref, tracking_url, status, shipped_at, delivered_at }` (name and address stay in the vault) |
| `claim_by` | Last day to claim with the provider, from delivered_at (Bookvault: 3 working days for transit damage, 7 for defects, per support.b's reading of its terms, 2 Dec 2026) |
| `refund` | `{ drafted_by: support.b, dinis_yes: his words and time, provider_refund_ref }`, only after his yes |
| `raw_hash` | Hash of the provider's raw payload, kept in the vault for reconciliation |
| `signed_by` | The adapter run's signature (commerce.b key) |

## Reconciliation (the daily report)
For each channel and day: orders the provider lists against records we hold; any missing, extra or amount mismatch is listed for a person to look at. Refunds and price changes are never made by the report; they wait for Dinis's yes.
