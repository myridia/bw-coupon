<img src="bw-coupon.svg" alt="bw-coupon" width="120">

# BW Coupon

WooCommerce plugin that lets a seller sell coupons as PDF files. A product marked as a BWC coupon generates WooCommerce coupon codes on purchase and delivers a PDF coupon to the customer by email.

- **Version:** 1.5.3
- **Requires WordPress:** 6.5.2+
- **Requires WooCommerce:** 8.9.1+ (tested up to 8.9.1)
- **Requires PHP:** 8.0+
- **Tested up to WordPress:** 6.6.1
- **License:** GPLv2 or later
- **Plugin page:** https://wordpress.org/plugins/bw-coupon/
- **Source:** https://github.com/myridia/bw-coupon

## How it works

1. Create/edit a WooCommerce product and enable **BWC coupon**.
2. Configure the coupon (discount type, amount, usage limits/restrictions, expiry/timeout after purchase, etc.) and design the coupon HTML in the product editor.
3. When an order reaches *Processing* or *Completed*, the plugin generates the WooCommerce coupon(s) for the purchased quantity, renders a PDF (Dompdf), stores it in the `{$prefix}bwc` table, and emails the PDF to the billing address.
4. Generated coupons can be previewed or resent from the WooCommerce Orders/Coupons admin views.

## Coupon design placeholders

Available in the coupon HTML editor:

- `[bwc_value]` — coupon value
- `[bwc_code]` — coupon code
- `[bwc_expire_date]` — expiry date
- `[bwc_issue_date]` — issue date

## Email settings

Configure under **WooCommerce → BWC Settings** (subject, message, CC, BCC, test email). Message placeholders:

- `[customer]`
- `[order_id]`
- `[order_date]`

## REST routes (admin)

Used by the admin preview/send buttons (requires a logged-in user with `manage_woocommerce` and a WP REST nonce):

- `GET /wp-json/bwc/v1/pdf/{id}` (or `?rest_route=/bwc/v1/pdf/{id}`) — returns coupon PDF (base64 JSON)
- `GET /wp-json/bwc/v1/send_pdf/{id}?email=...` — sends coupon PDF
- `POST /wp-json/bwc/v1/pdf` — renders PDF from posted HTML (preview)

## Installation

1. Install and activate **WooCommerce**, then install and activate **BW Coupon**.
2. Open **WooCommerce → BWC Settings** and configure the email.
3. Create a WooCommerce product, check **BWC coupon**, and set up the coupon/design.

## Structure

- `bwc.php` — plugin bootstrap/hooks/activation (creates `bwc` table)
- `includes/` — coupon generation, PDF rendering (Dompdf), mail, product meta
- `admin/` — settings page, admin JS/CSS (preview/send, editor buttons)
- `lib/dompdf/` — bundled Dompdf
- `assets/`, `languages/` — static assets and translations
- `dockers/` — dev docker environment
- `wc-cli-import-csv/` — CLI import helper
- `make_readme.sh` — regenerates `README.md` from `readme.txt` (`wp2md`)
- `uninstall.php` — uninstall hook
