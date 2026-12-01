# 8. WooCommerce

GNN styles **WooCommerce** shop grids, product cards, single product galleries, Cart, Checkout, and My Account pages in both Dark and Light modes.

## Installing WooCommerce

1. Go to **GNN → Theme settings → Plugins** and click **Install**, then **Activate** on **WooCommerce** (or install it from **Plugins → Add New**).
2. Complete WooCommerce setup so its core pages (**Shop**, **Cart**, **Checkout**, **My account**) are published.

## Store Settings in GNN Theme Panel

When WooCommerce is active, store controls appear in **GNN → Theme settings**:

![WooCommerce shop settings](screenshots/08-woocommerce-settings.png)

### 1. Shop Columns and Product Count

Go to **GNN → Theme settings → Pages**:

- **Shop columns**: `2`–`6` columns on desktop. Grids with `5` or `6` columns step down on tablet and mobile screens.
- **Products per page**: `2`–`48` products per archive page.

### 2. Header Cart, Search Scope and Shop Structure

Go to **GNN → Theme settings → Header**:

- **Layout → Structure → Shop**: two-row storefront header with a search field in the top row and the menu below.
- **Elements → Cart**: shows the cart link with a live item-count badge that updates automatically when items are added. Control **Desktop** and **Mobile** visibility and order in the **Elements** list.
- **Elements → Search**: choose **Search mode** (*Link*, *Overlay*, or *Field*) and **Search scope** (*Entire site* or *Products*).
- **Mobile → Mobile bottom dock**: when WooCommerce is active, the default dock uses **Cart** in its fourth slot, or you can add **Cart** under **Mobile actions**.

### 3. Asset Scoping

Under **GNN → Theme settings → Maintenance → Maintenance and compatibility**, enable **Scope WooCommerce assets to pages that need them** to load WooCommerce styles and scripts only on shop pages and pages containing store blocks, shortcodes, or product widgets.

---

## Single Product, Cart, Checkout and My Account

![Storefront grid](screenshots/08-woocommerce-shop.png)

- **Single product pages**: support WooCommerce gallery zoom, lightbox, and slider; image widths are `640` px for thumbnails and `960` px for single product images; related products display in a 4-column grid (4 items).
- **Cart, Checkout and My Account**: keep WooCommerce's standard templates for plugin compatibility and suppress page sidebars automatically.

---

## Displaying WooCommerce Products in Elementor

Use the **GNN Products** widget in Elementor Free (under **General**) to place store grids on any page:

- **Store collection**: **Products** (product cards with price and *Add to cart*) or **Product categories** (category cards with counts).
- **Category or slider group**: filter by a WooCommerce product category or show **All categories**.
- **Default columns**: `0` (uses **Shop columns**) or `1`–`4`.
- **Items per page**: `1`–`24` (default `12`).

> **WooCommerce vs. GNN Product Catalogue:** Use **WooCommerce → Products** and **GNN Products** for prices, cart, and checkout. Use **GNN → Products** (requires the **GNN Content** plugin) and **GNN Product catalogue** for a non-commerce specification catalogue.
