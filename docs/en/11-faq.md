# 11. Frequently Asked Questions (FAQ)

### Do I need Elementor Pro to use the ready-made sites or widgets?
No. All five ready-made sites (**GNN Core**, **GNN Advisory**, **GNN Studio**, **GNN Launch**, **GNN Monograph**), the **Section library**, **Reusable blocks**, and all 6 GNN Elementor widgets work with **Elementor Free**. Elementor Pro Theme Builder locations are registered as an optional fallback if you use Elementor Pro.

### What is the difference between "Install demo site" and "Start from scratch"?
- **Install demo site** (under **Ready-made sites → Ready-made site**) asks for one **Delete and apply** confirmation, permanently deletes all existing pages, posts, projects, albums, slides, menus, comments, orders, and media files, and installs the chosen demo.
- **Start from scratch** applies only your selected header, footer, local fonts, and accent color without adding or deleting content.

### What is the difference between "Reset settings" and "Reset WordPress (Wipe)"?
- **GNN → Theme settings → Advanced → Reset settings → Reset to defaults** resets only theme panel options, accent color, default mode, and footer legal text. Pages, posts, media, users, and plugins are untouched.
- **GNN → Theme settings → Maintenance → Reset WordPress → Wipe** permanently deletes all site content, orders, media files, other user accounts, and plugin settings, and deactivates all plugins. Only the initiating administrator account and theme/plugin files remain.

### Do settings snapshots back up my pages, posts, or media?
No. **GNN → Theme settings → Maintenance → Settings backup** keeps up to 10 snapshots of your theme settings, brand mods, and site icon. Restoring a snapshot does not restore deleted pages, orders, or media. Always take an external database and files backup before destructive actions or upgrades.

### Why do Portfolio, Products, Gallery, Slider, and Reusable blocks need GNN Content?
Projects, catalogue products, gallery albums, slides, and reusable blocks require the **GNN Content** plugin to be active so your content stays separate from theme presentation and remains editable if you switch themes later.

### What is the difference between GNN Products and WooCommerce products?
- **GNN → Products** and **GNN Product catalogue** create a non-commerce specification catalogue (product code, material, dimensions, gallery) without prices or checkout.
- **WooCommerce → Products** and **GNN Products** power an online store with prices, cart, and checkout.

### How do I lock my site to Dark mode only (or Light mode only)?
Go to **GNN → Theme settings → General**, set **Default mode** to **Dark** or **Light**, then go to **Header → Elements** and turn off **Theme switch**. Every visitor sees the chosen default mode with no toggle.

### Does GNN connect to external font servers by default?
No. By default, GNN uses its bundled, self-hosted `Manrope` and `Space Grotesk` WOFF2 files with no external requests. External font requests only occur if you enable **Use Google Fonts instead** or **Load Google Material Symbols** under **GNN → Theme settings → Fonts**.

### When do analytics tags load?
Under **GNN → Theme settings → Custom code → Tracking options**, **Analytics delivery** defaults to **After analytics consent**. Entering a GA4 or GTM ID does not load tracking scripts until consent is granted via the WP Consent API (`statistics` category), `GNNConsent.setAnalyticsConsent(true)`, or the `gnn:consent` document event with `detail: { analytics: true }`. When both IDs are set, GTM takes precedence. If another plugin manages analytics, choose **Managed entirely outside the theme**.

### How can I give limited panel access to a client, designer, or support person?
Assign one of the three optional roles under **Users**:
- **GNN Client** — edits assigned public brand and contact fields.
- **GNN Designer** — also manages design settings and reusable blocks.
- **GNN Support** — views the masked diagnostics summary and downloads `gnn-support.json`.

Custom code, imports, demo installation, resets, and theme updates remain administrator-only.

### How do I customize CSS or PHP safely?
Use **GNN → Theme settings → Custom code → Custom CSS** for CSS tweaks. For PHP or template overrides, install and activate `gnn-child.zip`. Do not edit files in the parent theme folder directly.
