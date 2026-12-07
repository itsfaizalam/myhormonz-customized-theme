# MyHormonz WordPress Theme

- **Theme Name:** `myhormonz`
- **Theme URI:** https://myhormonz.com/
- **Author:** Faiz Alam
- **Author URI:** https://faizalam.in
- **Version:** 1.2.0

1:1 WordPress theme conversion of [https://mh-website-black.vercel.app/](https://mh-website-black.vercel.app/).

## Installation

1. Upload `myhormonz.zip` via **WordPress Admin → Appearance → Themes → Add New → Upload Theme**, or copy the `myhormonz/` folder into `wp-content/themes/`.
2. Activate **myhormonz** under **Appearance → Themes** (or install and activate `myhormonz-child.zip` for safe customizations).

## Page Setup (Custom Page Templates in `page-templates/`)

Pages are **not** auto-created on theme installation. Create your pages in **WP Admin → Pages → Add New** and select the matching template under **Template**:

- **Home** → select **Home Page** (`page-templates/template-home.php`), then set it as your static homepage under **Settings → Reading → Your homepage displays → A static page**.
- **How it works** → select **How It Works Page** (`page-templates/template-how-it-works.php`).
- **About Nisha** → select **About Page** (`page-templates/template-about.php`).
- **Privacy Policy** → select **Privacy Policy Page** (`page-templates/template-privacy-policy.php`).

## Menu Setup (WP Dashboard)

1. Go to **Appearance → Menus**.
2. Create your menus and assign them to the theme's registered locations:
   - **Primary Header Menu** (`primary`) — e.g. *How it works*, *About Nisha* (automatically styled with the exact header typography, spacing, hover, and active pink highlight).
   - **Footer Discover Menu** (`footer_discover`) — e.g. *MyHormonz App*.
   - **Footer Legal Menu** (`footer_legal`) — e.g. *Privacy Policy*.
3. Optional: If you want a custom menu item inside **Primary Header Menu** to open the **Join Waitlist** popup, set its URL to `#waitlist` (or add the CSS class `waitlist-btn`).

## Customization

- **Appearance → Customize → MyHormonz Theme Options**:
  - **Waitlist & Cookie Banner**: Configure the Google Apps Script POST endpoint, card heading, social proof label, and cookie banner toggle/text.
  - **Header, Footer & Social**: Edit the header CTA label, footer tagline, Instagram/YouTube URLs, copyright, and medical disclaimer.
  - **Home Page Content**: Edit hero badge, subtitle, YouTube embed URL, and launch stats.
