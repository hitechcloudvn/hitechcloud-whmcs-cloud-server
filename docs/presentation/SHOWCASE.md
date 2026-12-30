<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Cloud Server for WHMCS"></p>

# HiTechCloud Cloud Server for WHMCS: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Cloud Server from HiTechCloud as a WHMCS product: order, renewal and customer controls.

Download: [PowerPoint](hitechcloud-whmcs-cloud-server-en.pptx) · [PDF](hitechcloud-whmcs-cloud-server-en.pdf)

## Sell cloud servers from the panel you already run

| Before | With this project |
| --- | --- |
| A paid cloud server waits until staff order it in another portal | CreateAccount places the order and pays it from your credit |
| A failed payment can turn into a second order | A retry pays the same invoice and never orders twice |
| Customers open a ticket to restart a virtual machine | Power, console, rescue and rebuild sit on the service page |
| Unpaid servers keep running until someone stops them | Suspending the service can switch the machine off, unsuspend restores it |

## What the WHMCS module does

<img src="images/features-en.png" alt="Order on payment; Power and console; Rebuild and rescue; Renewal and upgrade; Suspend with power off; Admin service tab">

## From paid invoice to a running server

<img src="images/flow-en.png" alt="Customer pays → Module orders → Invoice settled → Server delivered">

## What the zip contains and needs

| Part | What it does |
| --- | --- |
| hitechcloud_cloudserver.php | WHMCS functions: create, suspend, renew, terminate, change package, client and admin areas |
| lib/CloudServerGroup.php | Actions, product keywords and service overview of this group |
| templates/clientarea.tpl | Service page the customer sees |
| hitechcloud-whmcs-core | Required addon: credentials, HTTP client on the official PHP SDK, import, daily sync |

## Install on WHMCS

1. Install and configure hitechcloud-whmcs-core
2. Unzip this module into the WHMCS root
3. Import products of this group in Addons, HiTechCloud Reseller
4. Check price and description, then unhide the products

```bash
unzip hitechcloud-whmcs-cloud-server-<version>.zip \
  -d /path/to/whmcs

# Addons > HiTechCloud Reseller > Import
#   module: hitechcloud_cloudserver
# optional: System Settings > Servers
#   type: hitechcloud_cloudserver
#   hostname: ote.hitechcloud.vn (test)
#   password: your API token
```

## Check these before you sell

- **Core addon required.** The module does not run without hitechcloud-whmcs-core: WHMCS 8.x, PHP 8.1 to 8.4
- **Terminate is a request.** Cancellation is sent for end of period or immediately; it is reported as a request, not as a finished deletion
- **Test on OTE first.** The automated tests use WHMCS stand-ins and a mocked API. OTE simulates writes, nothing is provisioned or billed
- **Power off is optional.** With On suspend = local the machine keeps running and billing; choose poweroff to stop it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-whmcs-cloud-server-en.pdf)
