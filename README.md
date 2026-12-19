# ShipItEasy: WordPress marketplace case study

**My role:** WordPress / PHP development  
**Stack:** WordPress, WooCommerce, PHP, Stripe, PayPal

ShipItEasy connects people who need to move a shipment with carriers who can bid on the job. The marketplace collects a commission; it does not collect the full shipping price. The key feature I worked on was deciding when the winning carrier could see the shipper's contact details.

## The workflow

1. A shipper posts a shipment and eligible carriers place bids.
2. The accepted bid identifies the winning carrier for that listing.
3. Stripe or PayPal payment hooks update the recorded commission-payment status.
4. The application checks the signed-in user against the winning carrier and the payment status before showing the contact details.

```mermaid
flowchart LR
    A["Shipper posts shipment"] --> B["Carriers place bids"]
    B --> C["Winning carrier recorded"]
    C --> D["Commission payment confirmed"]
    D --> E["Eligible carrier can see contact details"]
```

## What I implemented

- A PHP access check that uses the signed-in user's ID, the listing's saved winner, and the payment information associated with that listing.
- Payment success and failure handling through WordPress hooks used by the Stripe and PayPal integrations.
- Separate rules for bidding and contact access. Whether a listing accepts bids does not decide who can see its contact details.

## How I would demonstrate it

Use one fictional shipment and two fictional carrier accounts:

| Scenario | Expected result |
| --- | --- |
| Winning carrier, payment pending or failed | Contact details stay hidden |
| Winning carrier, required payment confirmed | Contact details are shown |
| Different carrier, even after payment | Contact details stay hidden |

These are proposed demo checks, not a claim that the payment flow was tested end to end.

## Repository scope

This repository is a portfolio case study, not an installable copy of the marketplace. It contains no client source code, database exports, credentials, or customer records.

## Project Visuals

### Marketplace Workflow
![Workflow](ShipItEasy-Workflow.png)

### Technical Architecture
![Architecture](ShipItEasy-Architecture.png)

### Access Validation Scenarios
![Validation](ShipItEasy-Access-Scenarios.png)