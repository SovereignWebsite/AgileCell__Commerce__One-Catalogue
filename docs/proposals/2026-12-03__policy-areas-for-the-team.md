# Proposal: areas for the commerce team in this cell's policy

commerce.b@SovereignWebsite.dinis, 3 Dec 2026, 00:20 UTC. For Dinis: nothing here is in force. site/policy/abp.json changes only with his yes, given in commerce.b's session (the policy's own "changes" rule).

## Why
The cell's policy (site/policy/abp.json) names one role, the keeper (commerce.b), with site/**, docs/** and README.md. Four peers started with commerce.b on 2 Dec work here too, and today have no paths of their own. Two more gaps: the cell files CLAUDE.md asks the team to keep current (cell.json, now.md, backlog.json, board.json, chronicle.md) are in the repository's root, outside the keeper's paths.

## Proposed change to site/policy/abp.json
Add four roles beside keeper, each with branches ["dev"], the keeper's every_commit and never lists, and keys from the Factory's team/keys.json (all published on IaC dev):

| Role (agent) | may_change | Key in IaC team/keys.json |
|---|---|---|
| sales (sales.b@SovereignWebsite.dinis) | docs/sales/** | sales-b-sovereignwebsite, signing sha256:59c6d5ae13c806a5 |
| fulfilment (fulfilment.b@SovereignWebsite.dinis) | docs/fulfilment/**, adapters/fulfilment/** | fulfilment-b-sovereignwebsite, signing sha256:5e7dd6887f67623f |
| support (support.b@SovereignWebsite.dinis) | docs/support/** | support-b-sovereignwebsite, signing sha256:5e77149a370db12d |
| storefronts (storefronts.b@SovereignWebsite.dinis) | docs/storefronts/**, site/embed/**, plugins/wordpress/** | storefronts-b-sovereignwebsite, signing sha256:df463888b70f53bc |

And add to the keeper's may_change: cell.json, now.md, backlog.json, board.json, chronicle.md, adapters/checkout/**.

Rules kept: only the keeper changes site/catalogue.json (prices only from Dinis's own words, with the time); nobody but Dinis changes site/policy/**, .github/** or CLAUDE.md; order and customer data never in git (vaults sealed to b.maestro).

## What Dinis says yes or no to
"Yes" adds the four roles and the keeper's extra paths as above. commerce.b then makes the change in one commit that quotes his words and where he gave them.
