# 7. Pages, Content Library and Elementor Widgets

GNN combines WordPress page templates and per-page overrides with shared content types and 6 Elementor Free widgets.

## Page Templates and Display Options

When editing a page in WordPress, you can choose a page template and override layout settings without Elementor Pro.

![Page display options](screenshots/07-page-display-options.png)

### Page Templates (Page Attributes → Template)

- **Default template** — full-width content container without a sidebar.
- **Boxed (max 1200px)** — centered column constrained to **Boxed template max width (px)** under **GNN → Theme settings → Pages**.
- **Right Sidebar** — main content on the left, **Sidebar** widget area on the right.
- **Left Sidebar** — **Sidebar** widget area on the left, main content on the right.
- **Blank Canvas (no header/footer)** — renders only page content without header or footer.
- **Design Profile Showcase** / **Architecture Showcase** — canvas templates for starter pages.

### GNN Display Options (Pages and Posts)

- **Hide the page title**: hides the page/post title above the content (syncs with Elementor's **Page Settings → Hide Title**).
- **Hide the breadcrumb (Home / …)**: hides the breadcrumb trail (also available in Elementor under **Page Settings → GNN Theme → Hide Breadcrumb**).
- **Title over featured image**: *Theme default*, *Force on for this page*, or *Force off for this page*. When active on a page with a featured image, the title renders centered over the featured image.

### Site Layout Overrides

Available in the editor sidebar of pages, posts, projects, and catalogue products:

- Override **Header**, **Footer**, **Title bar**, **Sidebar**, and **Page template** (*Inherit*, *Theme default*, *Hide*, or a published reusable block).
- Override header style, header surface, overlay first section, hero layout, slider group, and content top/bottom spacing for that item.
- On single posts, override single-post content width and featured image layout, width, sizing, ratio, height, fit, and alignment.

---

## Content Library (Under the GNN Menu)

Portfolio projects, catalogue products, gallery albums, slides, and reusable blocks require the **GNN Content** plugin to be active. Manage each record once under **GNN** in the WordPress admin sidebar and display it anywhere:

1. **GNN → Portfolio** and **Project categories**:
   - Supports title, editor content (block editor or Elementor), excerpt, featured image, **Gallery images**, **Project location**, **Project year**, and **Client or project context**.
   - Only published, non-password-protected projects appear in portfolio grids.
2. **GNN → Products** and **Product categories**:
   - Standalone non-commerce product catalogue without prices or checkout.
   - Supports title, content, excerpt, featured image, **Gallery images**, **Product code**, **Material**, and **Dimensions**.
3. **GNN → Gallery**:
   - Independent image albums. Use **Choose and order gallery images** to pick and reorder Media Library images (removing an image from an album does not delete it from the Media Library).
4. **GNN → Slider** and **Slider groups**:
   - Supports title (slides with an empty title are hidden), **Background image (1×)** (Featured Image), optional **Background image (2× retina)**, **Kicker**, **Text**, **Button label**, **Button URL**, and **Image fit**. Set order via *Page Attributes → Order*.
5. **GNN → Reusable blocks**:
   - Shared layouts built with Elementor Free or the block editor. Set **Block role** (*General purpose*, *Header*, *Title bar*, *Sidebar*, *Footer*, or *Page template*) so the block appears in matching dropdowns under **GNN → Theme settings → Display rules**. Insert blocks anywhere via the **GNN Shared Block** widget or `[gnn_block id="123"]`.

---

## GNN Elementor Widgets

When **Elementor** is active, GNN registers 6 widgets under the **General** category. All 6 work with **Elementor Free**.

![GNN Elementor widgets](screenshots/07-elementor-widgets.png)

### 1. GNN Portfolio

Displays project cards from **GNN → Portfolio** with category line, location/year, category filtering, and pagination.

- **Central content source**: **Default columns** (`0`–`4`; `0` uses the panel setting), **Items per page** (`0`–`48`), **Category or slider group**, **Filter display** (*Links* or *Dropdown*), **Show category filters**.
- **Project selection**: **Order by**, **Order**, **Excluded project IDs**, and **Related projects** (on a single project page, shows other projects in the same category).
- **Style tab**: responsive **Columns**, **Gap**, **Image ratio**, **Image fit**, **Corner radius**, **Title color**, and typography.

### 2. GNN Product catalogue

Displays product cards from **GNN → Products** with category label, **Product code**, and link to the product page.

- **Central content source**: **Default columns** (`0`–`4`), **Items per page** (`0`–`48`), **Product category**, **Filter display**, **Show category filters**.
- **Product selection**: **Order by**, **Order**, **Excluded product IDs**, and **Related products**.
- **Style tab**: responsive **Columns**, **Gap**, **Image ratio**, **Image fit**, **Corner radius**, **Title color**, and typography.

### 3. GNN Gallery

Displays a responsive image grid from your media collections. When **GNN Lightbox** is active, clicking an image opens it in a lightbox.

- **Central content source**: **Default columns** (`0`–`4`), **Items per page** (`0`–`48`), **Category or slider group**, **Gallery source** (*Project category*, *Single project*, *Single product*, or *Independent album*), and **Project, product or album**.
- **Style tab**: responsive **Columns**, **Gap**, **Image ratio**, **Image fit**, and **Corner radius**.

### 4. GNN Products

Displays live **WooCommerce** products or product categories (requires WooCommerce).

- **Central content source**: **Default columns** (`0`–`4`; `0` uses **Shop columns**), **Items per page** (`1`–`24`, default `12`), **Category or slider group**, and **Store collection** (*Products* or *Product categories*).

### 5. GNN Slider

Embeds slides from **GNN → Slider** anywhere in an Elementor page, with keyboard navigation and an autoplay pause control.

- **Central content source**: **Items per page** (`0`–`48`; `0` shows all published slides in the group) and **Category or slider group**.

### 6. GNN Shared Block

Embeds a published **Reusable block** inside an Elementor page. Editing the block updates every page where it is used.

- **Shared block**: select a published block by title, or enter **Other block ID** to override the dropdown. Drafts, password-protected blocks, and recursive references are skipped automatically.
