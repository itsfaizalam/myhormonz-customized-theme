# MyHormonz WordPress Theme

- **Theme Name:** `myhormonz`
- **Theme URI:** https://myhormonz.com/
- **Author:** Faiz Alam
- **Author URI:** https://faizalam.in
- **Version:** 1.1.0

1:1 WordPress theme conversion of [https://mh-website-black.vercel.app/](https://mh-website-black.vercel.app/).

## Installation

1. Upload `myhormonz.zip` via **WordPress Admin → Appearance → Themes → Add New → Upload Theme**, or copy the `myhormonz/` folder into `wp-content/themes/`.
2. Activate **myhormonz** under **Appearance → Themes** (or install and activate `myhormonz-child.zip` for safe customizations).

## Page Setup

1. Create a page with slug `how-it-works` (auto-uses `page-how-it-works.php`, or select **How It Works Page** in Page Attributes → Template).
2. Create a page with slug `about` (auto-uses `page-about.php`, or select **About Page** in Page Attributes → Template).
3. Create a page with slug `privacy-policy` (auto-uses `page-privacy-policy.php`, or select **Privacy Policy Page** in Page Attributes → Template).

## Customization

- **Appearance → Customize → MyHormonz Theme Options**:
  - **Waitlist & Cookie Banner**: Configure the Google Apps Script POST endpoint, card heading, social proof label, and cookie banner toggle/text.
  - **Header, Footer & Social**: Edit the header CTA label, footer tagline, Instagram/YouTube URLs, copyright, and medical disclaimer.
  - **Home Page Content**: Edit hero badge, subtitle, YouTube embed URL, and launch stats.
- **Appearance → Menus**: Assign optional menus to `Primary Header Menu`, `Footer Discover Menu`, and `Footer Legal Menu` (theme falls back to default links automatically if no menu is assigned).
