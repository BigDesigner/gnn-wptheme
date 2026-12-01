# 4. GNN Theme Panel

All theme settings and site tools live under **GNN → Theme settings** in the WordPress admin sidebar.

![GNN Theme Panel overview](screenshots/04-panel-overview.png)

## Panel Header, Search and Admin Menu

- **Save Settings**: Saves changes across the settings tabs (**Colors and buttons**, **Fonts**, **Header**, **Footer**, **Pages**, **Blog**, **General**, **Custom code**). A bottom save bar shows whether you have unsaved changes (*No pending changes* / *Unsaved changes*).
- **View site**: Opens your site in a new tab.
- **Check for updates / Update to X.Y.Z**: Appears in the panel header when theme updates are enabled under **Advanced**.
- **Search settings…**: Filters setting groups across tabs by keyword.
- **GNN admin submenus**: Under **GNN** in the WordPress sidebar, you can also open **Reusable blocks**, **Portfolio**, **Products**, **Gallery**, and **Slider**. These content lists require the **GNN Content** plugin to be active.

---

## Panel Tabs

The panel sidebar starts with **Start**, followed by four groups (**Appearance**, **Content**, **Site**, **Advanced**) and a **Content library** shortcut block at the bottom.

### Start
Shows your setup progress checklist (**Set up your site**), quick-action shortcuts (**What do you want to change?**), and a **Status** summary for Theme, WordPress, Elementor, WooCommerce, and GNN Content.

---

### Appearance

#### Colors and buttons
Manages Dark and Light color pairs (**Accent color**, **Text on accent**, **Page background**, **Card / panel background**, **Alternate surface background**, **Primary text**, **Muted text**, **Borders / dividers**), 6 named **Button Styles** (`.gnn-btn-style-1`–`.gnn-btn-style-6`), **Shapes and spacing** (card radius, button radius and padding, section spacing, surface shadow), **Form fields**, and 6 **Global colors**. See [06. Colors and Fonts](06-colors-fonts.md).

#### Fonts
Manages local fonts (`Manrope`, `Space Grotesk`, system fonts, or an uploaded `.woff2` file), optional Google Fonts per element (`H1`–`H6`, `Paragraph`), **Icons** (**Load Google Material Symbols**), **Font files and sizes**, and responsive per-element **Typography** controls. See [06. Colors and Fonts](06-colors-fonts.md).

#### Header
Includes a sticky **Live preview** at the top and eight settings cards: **Layout**, **Elements**, **Menus**, **Logo**, **Top bar**, **Colors**, **Mobile**, and **Advanced**. See [05. Header, Menus and Footer](05-header-footer.md).

#### Footer
Controls **Footer visibility**, **Footer branding** (logos, tagline, columns, contact details, menu alignment, copyright, legal text), and **More footer options** (address, opening hours, social profile URL, footer style, widget columns, and reusable footer overrides). See [05. Header, Menus and Footer](05-header-footer.md).

---

### Content

#### Pages
Controls page layout, widths, featured images, WooCommerce shop grid counts, and the 404 page:

- **Page structure**: **Default sidebar position** (*Right*, *Left*, *No sidebar*), **Contact page**, **Content top spacing (px)** (`0`–`200`), **Content bottom spacing (px)** (`0`–`300`).
- **Layout widths**: **Sidebar width (px)** (`200`–`500`), **Boxed template max width (px)** (`600`–`1600`), **Full Width template max width (px)** (`900`–`1920`).
- **Featured image**: **Page image height (px)** (`80`–`600`), **Page image fit** (*Cover*, *Contain*, *Fill*), **Page image alignment** (*Top*, *Center*, *Bottom*).
- **Title over featured image**: **Show the page title centered inside the featured image**, font size, background color, and opacity. When WooCommerce is active, **Shop columns** (`2`–`6`) and **Products per page** (`2`–`48`) also appear here.
- **404 page**: title, description, search box toggle, button text, and image.
- **Content and blog layout**: **Global container width** (`900`–`1920` px), **Portfolio and catalog columns** (`1`–`4`), **Items per page** (`1`–`48`), **Portfolio image ratio**, **Portfolio image fit**, **Gallery columns** (`1`–`4`), **Portfolio and gallery spacing** (`8`–`80` px), **Project detail maximum width** (`800`–`1920` px).
- Expandable **Layout** (site layout, side/mobile padding, column gap, tablet/mobile breakpoints) and **Image sizes** (large image threshold and 4 custom size slots for future uploads).

#### Blog
Separates archive listings from single posts:

- **Blog listing**: feature first post, date and reading time, desktop/tablet/mobile columns, listing width, **Listing layout** (*Grid* or *List*), card spacing, categories, excerpts, and excerpt length.
- **Listing images**: **Card image sizing** (*Aspect ratio*, *Fixed height*, *Original proportions*, *Hide image*), ratio, fixed height, fit, and alignment.
- **Single post layout and details**: author info, previous/next links, **Single post content width (px)** (`360`–`2000`), metadata, author biography box, tags, and comments.
- **Single featured image**: **Single featured image width** (*Match content width*, *Independent width*, *Full viewport width*, *Hide image*), independent width, sizing, ratio, height, fit, alignment, and caption.

#### Page templates
Provides the **Section library** for creating Elementor section templates, links to **Saved templates** and **Add template**, and a list of imported starter pages with **Preview** and **Edit with Elementor** links.

#### Display rules
Assigns published **Reusable blocks** to five regions (**Header**, **Title bar**, **Sidebar**, **Footer**, **Page template**) across site contexts (**Site**, **Pages**, **Posts**, **Projects**, **Products**, **Archives**, **Categories**, **Tags**, **Authors**, **Search**, **404 page**, and public taxonomies). Each slot accepts **Inherit**, **Theme default**, **Hide**, or a matching published block. Reusable blocks require the **GNN Content** plugin to be active.

---

### Site

#### General
- **Appearance and behavior**: **Default mode** (*Dark* or *Light*), **Remember each visitor's choice** (applies while the theme switch is visible in the header), **Favicon (site icon, 512×512)**.
- **Interactions**: **Smooth scroll for anchor links**, **Show the “Scroll to top” button**, **Reveal blocks on scroll**.
- **Hero slider**: **Autoplay**, **Autoplay interval (seconds)** (`2`–`30`), **Full-height slider**, **Slider source** (*GNN Slider* or *Slider Revolution*), **Slider Revolution alias**, **Hero layout** (*Centered*, *Left aligned*, *Compact banner*, *No theme slider*), **Slider group**.
- **Loading**: **Top loading progress bar**, **Full-screen loading overlay**.
- **Elementor**: **Sync colors and fonts with Elementor** — opt-in one-way sync that updates Elementor's active kit colors and fonts when you save panel settings (turning it off restores Elementor's previous kit values).
- **Site design**: selects the active ready-made design profile (*None*, *GNN Core*, *GNN Advisory*, *GNN Studio*, *GNN Launch*, or *GNN Monograph*).

#### Ready-made sites
Provides **Ready-made site** (demo installation and **Load demo package**) and **Start from scratch**. See [03. First Site and Ready-Made Sites](03-first-site.md).

#### Plugins
Install and activate cards for **Elementor**, **WooCommerce**, and **GNN Lightbox**. See [02. Installation](02-install.md).

---

### Advanced

#### Custom code
Requires an administrator account with the `unfiltered_html` capability:

- **Custom CSS**: site-wide custom CSS.
- **Analytics and consent**: **Google Analytics 4 ID**, **Google Tag Manager ID**.
- **JavaScript**: **Custom JavaScript — head** and **Custom JavaScript — footer**.
- **Verification and custom markup**: **Extra `<head>` HTML (meta/verification tags)** and **After `<body>` HTML**.
- **Tracking options**: **Analytics delivery** (*Disabled*, *After analytics consent*, or *Managed entirely outside the theme*).

#### Maintenance
![Maintenance tab](screenshots/04-panel-maintenance.png)

- **Export demo package**: downloads supported content, media, menus, and appearance as a `.zip`.
- **System status**: shows Theme, WordPress, and PHP versions, server limits, multisite/debug flags, PHP extensions (`curl`, `dom`, `zip`, `mbstring`), and **Download support summary**.
- **Connection and editor checks**: **Run checks** tests **Site response**, **REST API**, **Media write test**, and **Shared block preview**.
- **Maintenance and compatibility**: requires checking **I reviewed the changes.** before clicking **Apply settings**. Includes visitor maintenance mode and message, emoji script removal, oEmbed link removal, front-end jQuery Migrate removal, Heartbeat API throttling (60s), WooCommerce asset scoping, theme font preloading, and third-party plugin compatibility mode.
- **Settings backup**: **Create snapshot** saves up to 10 local snapshots of theme settings (does not include content or media). Click **Restore** to roll back settings.
- **Reset WordPress**: confirmed **Wipe** that permanently deletes all site content, orders, uploaded media, other user accounts, and plugin settings while keeping your administrator account and theme/plugin files (plugins are deactivated).

#### Advanced
- **Exclude from search**: exclude **Pages**, **Posts**, **Projects**, or **Products** from site search.
- **Export settings**: download a JSON file (**Export JSON**) as either **Portable design profile (no site identity or code)** or **Site settings (includes private configuration)**.
- **Import settings**: upload a GNN settings `.json` file (max 1 MB) and click **Preview import** before confirming.
- **Reset settings**: **Reset to defaults** resets panel settings, accent color, default mode, and footer legal text while preserving the site icon and update preferences.
- **Elementor templates** (when Elementor is active): **Refresh Elementor templates** updates untouched GNN Saved Templates while keeping edited ones.
- **Theme updates (GitHub)**: toggle **Check GitHub for new releases**.
