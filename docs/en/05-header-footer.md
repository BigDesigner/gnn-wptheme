# 5. Header, Menus and Footer

Configure your header, navigation menus, mega menus, mobile dock, and footer from **GNN → Theme settings** and **Appearance → Menus**.

## Header Configuration

Open **GNN → Theme settings → Header**.

![Header settings](screenshots/05-header-settings.png)

### 1. Live Preview

The **Live preview** card stays at the top while you scroll through settings. Switch between **Desktop** and **Mobile** to preview structure, surface, shape, height, top bar, active elements, and mobile dock.

### 2. Layout

- **Structure**: Visual wireframe cards (plus *Default*):
  - **Classic** — logo, menu, and buttons in one row.
  - **Centered** — logo in the middle, menu on both sides.
  - **Stacked** — two-row header with the menu on a second row.
  - **Shop** — search field in the top row, menu below.
- **Surface**: **Solid** (filled background), **Glass** (see-through with blur), or **Transparent** (no background).
- **Shape**: **Full** (edge-to-edge bar) or **Floating** (rounded bar with space around it).
- **Width**: **Contained** (lines up with page content) or **Wide** (full screen width).
- **Menu alignment**: **Left**, **Center**, or **Right**.
- **Main row height**: `48`–`160` px (default `64` px).
- **Scroll behavior**: **Static** (scrolls away), **Sticky** (stays on top), **Hide on scroll** (hides scrolling down, returns scrolling up), or **Shrink on scroll** (gets shorter).
- **Overlay first section**: **On**, **Off**, or default. Overlays the header only when the first section is a hero.
- **Overlay logo**: Optional logo shown over a hero before the page scrolls.
- **Mobile breakpoint**: `600`–`1280` px (default `900` px). Below this width, the mobile menu is used.
- **Menu overflow**: **More menu** (extra links move under *More*) or **Mobile menu** (switches to the mobile menu).

### 3. Elements

Manage header action elements in one reorderable list: **Contact**, **Language**, **Button**, **Search**, **Theme switch**, and **Cart** (shown when WooCommerce is active).

- Toggle each element on or off, choose **Desktop** and **Mobile** visibility independently, and change its order with the up/down arrows.
- **Button**: set **Button label** and **Button URL**.
- **Search**:
  - **Search mode**: **Link** (icon opening the search page), **Overlay** (search box over the page), or **Field** (search box in the header).
  - **Search scope** (when WooCommerce is active): **Entire site** or **Products**.
- **Theme switch**: turns the dark/light mode toggle on or off. Turning it off locks the site to **Default mode** under **General**.
- **Language**: displays a language switcher when a supported multilingual plugin is active.

### 4. Menus

Displays which menus are currently assigned to **Primary menu**, **Mobile menu**, **Header left**, and **Header right**. When **Centered** structure is selected, this card shows whether side menus are used or **Primary menu** is split automatically. Click **Open Appearance > Menus** to edit menus.

### 5. Logo

Upload light and dark mode logos, plus optional `2×` retina versions:

- **Light mode (1×)**, **Light mode (2×)**
- **Dark mode (1×)**, **Dark mode (2×)**
- **Desktop max height** (`12`–`200` px) and **Mobile max height** (`12`–`200` px)

### 6. Top Bar

- **Enable top bar**: turns on the announcement bar above the header.
- **Announcement text**, **Background color**, **Text color**, **Show on mobile** (*Show* / *Hide*), **Top bar phone**, and **Top bar email** (fall back to the public phone/email below when empty).
- **Company name**, **Public phone**, and **Public email**.

### 7. Colors

Override header colors separately for **Dark** and **Light** modes: **Background**, **Text**, and **Accent**. Leave any field empty to use the design default.

### 8. Mobile

- **Mobile bottom dock**: displays a fixed quick-action bar on screens up to `600` px.
- **Mobile actions**: configure up to 6 items in display order (*Home*, *Search*, *Contact*, *Call*, *Email*, *Custom link*, *Cart*, *Theme*). Leave all empty for the default 4-item dock.

### 9. Advanced

- **Site header**, **Archive header**, and **Single post header**: choose **Inherit**, **Theme header**, **Hide header**, or a published reusable block. When a shared header is selected, the layout, row, and element settings above do not apply; use `[gnn_header_menu]` to place the menu inside a shared header.
- **Brand dot**: shows a dot after the site title when no logo image is set.

---

## Navigation Menus and Mega Menu

Create and assign menus under **Appearance → Menus**.

### Menu Locations

- **Primary Menu** — main desktop navigation.
- **Mobile Menu** — mobile menu (falls back to **Primary Menu** if unassigned).
- **Header Left (centered layout)** and **Header Right (centered layout)** — optional left/right menus for the **Centered** structure.
- **Footer Column 1** through **Footer Column 4** — footer navigation columns.

### Mega Menu and Badges

Expand any menu item in **Appearance → Menus** to access GNN fields:

![Mega menu settings](screenshots/05-mega-menu.png)

1. **Menu layout**:
   - **Standard menu item** — normal dropdown.
   - **Mega menu parent (top level)** — turns the dropdown into a multi-column mega menu (second-level items become column headings, third-level items become links).
   - **Featured card (second level)** — renders a second-level item inside a mega menu as a callout card. Use *Title Attribute* for the kicker, *Description* for card text, and **Choose card image** / **Remove image** to pick an optional image.
2. **Badge (e.g. New, Hot, Sale)**: adds a small badge next to the menu label.

---

## Footer Configuration

Open **GNN → Theme settings → Footer**.

![Footer settings](screenshots/05-footer-settings.png)

- **Footer visibility**:
  - **Show shared footer**: displays an assigned shared footer block.
  - **Show theme footer with shared footer**: off by default (a shared footer replaces the theme footer). Turn on to display both.
- **Footer branding**:
  - **Show footer brand** and **Footer brand** (*Text (site title)*, *Image logo*, *Image + text*, or *Hide*).
  - **Footer logo — light mode (1× / 2× retina)**, **Footer logo — dark mode (1× / 2× retina)**, and **Footer logo max height (px)** (`12`–`200` px, default `40` px).
  - **Show footer tagline** and **Footer tagline** (falls back to the site tagline when empty).
  - **Show footer columns**, **Show footer contact details**, **Footer menu alignment** (*Left*, *Center*, *Right*).
  - **Show footer copyright** and **Footer copyright line** (supports `%year%` and `%site%`).
  - **Show footer legal text** and **Footer legal text** (shown bottom-right).
- **More footer options**:
  - **Address**, **Opening hours**, **Social profile URL**
  - **Footer style** (*Existing layout*, *Compact*, *Balanced columns*, or *Centered*)
  - **Footer widget columns** (`1`–`4`, populated from **Appearance → Widgets → Footer Column 1–4** or footer menus)
  - **Reusable footer**, **Archive footer override**, and **Single post footer override**.

---

## Replacing Header or Footer with Reusable Blocks

Reusable blocks require the **GNN Content** plugin to be active.

1. Go to **GNN → Reusable blocks** and click **Add reusable block**.
2. Set **Block role** on the right to **Header** or **Footer** (or leave as **General purpose**).
3. Build and publish the block with Elementor Free or the block editor.
4. Assign it under **Header → Advanced** (or **Footer → More footer options**), per context under **GNN → Theme settings → Display rules**, or on a single page via **Site layout overrides**.
