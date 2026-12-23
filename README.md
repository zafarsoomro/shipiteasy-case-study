# ShipItEasy: WordPress marketplace case study

**My role:** WordPress / PHP development  
**Stack:** WordPress, WooCommerce, PHP, Stripe, PayPal

ShipItEasy connects people who need to move a shipment with carriers who can bid on the job. The marketplace collects a commission; it does not collect the full shipping price. The key feature I worked on was deciding when the winning carrier could see the shipper's contact details.

## Live demo

[Visit the public ShipItEasy marketplace](https://shipiteasy.net/).

The live website provides a public view of the transport marketplace. The source example in this repository is an independent demonstration, not the production system.

## Test-site workflow screenshots

Actual screens from a fictional, explicitly labeled test shipment on ShipItEasy. The shipper created the Tampa-to-Orlando request and the approved test carrier placed a **$180 pending bid**. No bid was accepted, no shipping took place, and no payment was made. These screenshots contain only demo data and the displayed test account name.

| Shipper dashboard | Carrier dashboard |
| --- | --- |
| ![Shipper dashboard with a fictional open request](docs/screenshots/ShipItEasy-03-Shipper-Dashboard.jpg) | ![Carrier dashboard with the same fictional request](docs/screenshots/ShipItEasy-05-Carrier-Dashboard.jpg) |
| **Request and route details** | **Submitted pending bid** |
| ![Request details and Google Maps route options](docs/screenshots/ShipItEasy-04-Request-Details.jpg) | ![Carrier's $180 pending test bid](docs/screenshots/ShipItEasy-07-Carrier-Pending-Bid.jpg) |

<details>
<summary>View the request and bid forms</summary>

### Create shipment request
![Pickup section and driver requirements](docs/screenshots/ShipItEasy-01-Create-Request.jpg)

### Shipment options
![Dimensions, weight, category and test-only description](docs/screenshots/ShipItEasy-02-Shipment-Options.jpg)

### Place a bid
![Bid form with amount, tiered commission preview and pickup/dropoff dates](docs/screenshots/ShipItEasy-06-Test-Bid-Form.jpg)

</details>

The demonstration verifies the request and bid workflow up to pending status. The independent contact-access code example and tests below document the distinct payment-gated access logic.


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

## Independent PHP code example

The [contact-access policy and tests](examples/contact-access/) are a newly written, standalone illustration of the marketplace access rule, not original client code. They require PHP 8.2+ and no dependencies.

Run from the repository root:

```sh
php examples/contact-access/test.php
```

The sample denies contact access unless the authenticated user is the recorded winning carrier and the **current, confirmed commission records for both parties** match that shipment and their respective payer IDs. The tests cover guest and unrelated accounts, missing or failed payments, refunds, wrong shipment/payer, invalid IDs and the successful scenario.

In a real WordPress application, resolve the authenticated user on the server (for example, using `get_current_user_id()`), load trusted listing and commission records, and check this rule before returning any sensitive fields through templates, REST endpoints or AJAX. Only verified payment-provider events should update payment status; replay protection and transactional persistence belong in that integration layer. This example does not process webhooks, make payments, store personal records or claim end-to-end testing of the original client site.

## Repository scope

This repository is a portfolio case study, not an installable copy of the marketplace. It contains no client source code, database exports, credentials, or customer records.

## Project Visuals

### Marketplace Workflow
![Workflow](ShipItEasy-Workflow.png)

### Technical Architecture
![Architecture](ShipItEasy-Architecture.png)

### Access Validation Scenarios
![Validation](ShipItEasy-Access-Scenarios.png)