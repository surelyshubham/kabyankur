# Kabyankur (কাব্যাঙ্কুর) — Official Design System (`design.md`)

> **Status:** LOCKED (Based on **Mockup V3 — Global Conservatory & Tiro Bangla**)
> **Rule:** Every public page, Student Portal view, Admin Panel view, modal, email template, and PDF (invoice/certificate) MUST strictly adhere to the tokens, typography, spacing, and responsive rules in this document.

---

## 1. Visual Identity & Color Tokens

All stylesheets (`public/css/style.css`, `public/css/portal.css`, `public/css/print.css`) must use these exact CSS custom properties:

```css
:root {
  /* Brand Primary (Marigold Gold) */
  --gold: #F5A623;
  --gold-bright: #FFB940;
  --gold-deep: #D48806;
  --gold-soft: #FEF6E6;

  /* Neutrals & Surfaces */
  --ink: #141517;
  --ink-secondary: #4B5058;
  --ink-muted: #6E7582;
  --charcoal: #191B1F;
  --paper: #FBF9F5;
  --surface: #FFFFFF;
  --border: #E6E0D4;

  /* Semantic Status */
  --success: #1F8A4C;
  --success-bg: #EAF8EF;
  --warning: #E67E22;
  --warning-bg: #FDF3E8;
  --danger: #C0392B;
  --danger-bg: #FDF0EE;
  --info: #2980B9;
  --info-bg: #EBF5FB;

  /* Typography */
  --font-bn: 'Tiro Bangla', Georgia, serif;
  --font-en: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;

  /* Radii & Elevation */
  --radius-sm: 8px;
  --radius-md: 14px;
  --radius-lg: 22px;
  --shadow-sm: 0 2px 10px rgba(20, 21, 23, 0.05);
  --shadow-md: 0 12px 32px rgba(20, 21, 23, 0.08);
  --shadow-lg: 0 24px 54px rgba(20, 21, 23, 0.14);
  --transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
```

### Brand Assets
- **Primary Logo (Light / Ivory Header):** `public/images/logo.png` (`height: 50px` desktop, `40px` mobile)
- **Light Variant Logo (Dark Footer / Dark Sidebar):** `public/images/logo_light.png` (or `logo.png` where contour contrast is needed)

---

## 2. Bilingual Typography Rules

- **Bangla (`lang="bn"`, Default):** `'Tiro Bangla', Georgia, serif`
  - Literary serif aesthetic for headlines, poetry titles, lyrics, and editorial body copy.
  - Line height: `1.65` for body, `1.24` for hero headlines, `1.9` for poem lyrics.
- **English (`lang="en"`, via `body.lang-en`):** `'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif`
  - Clean geometric sans-serif; headings use `font-weight: 700` / `800`.
- **UI Utility / Numeric Badges:** `font-family: var(--font-en)` for Latin numerals, prices (`₹800`), or Bengali numerals (`০-৯`) in `Tiro Bangla` depending on active language.

---

## 3. Layout, Navigation & Component Standards

### 3.1 Public Website Structure (Mockup V3 Pattern)
1. **Top Utility Ribbon (`.utility-bar`):** Charcoal `#191B1F` bar with `GLOBAL ONLINE ACADEMY` pill, announcement text, WhatsApp helpline, and the 1-click `বাংলা | English` pill toggle (`.lang-pill-switch`).
2. **Sticky Editorial Navbar (`.navbar`):** Translucent ivory (`rgba(251, 249, 245, 0.94)` with `backdrop-filter: blur(14px)`), logo on left, 5 nav links center, `Student Login` + `Enroll Now` on right.
3. **Hero Section:** Charcoal `#191B1F` backdrop with subtle atmospheric studio image + radial golden vignette, left editorial copy + trust pill + metrics strip, right elevated white `.finder-card` for instant slot filtering.
4. **Cards & Bento Grid:** White `#FFFFFF` surfaces with `1px solid var(--border)` (`#E6E0D4`), `--radius-md` (`14px`) or `--radius-lg` (`22px`), subtle lift on hover (`translateY(-5px)`).
5. **Buttons:**
   - Primary `.btn-gold`: `#F5A623` fill, `#141517` text, `#D48806` border, soft gold shadow.
   - Secondary `.btn-outline`: Transparent with `#C9C2B6` border.
   - Dark `.btn-dark`: `#141517` fill, `#FFFFFF` text.

### 3.2 Student Portal & Admin Panel Visual Rules
- **Sidebar / Shell:** Charcoal `#191B1F` navigation sidebar with `--gold` (`#F5A623`) active menu indicator; main content canvas in `--paper` (`#FBF9F5`) with `--surface` (`#FFFFFF`) cards.
- **15th-of-the-Month Fee Gate Banner:**
  - **Locked State (Unpaid after 15th):** `border-left: 5px solid var(--danger)` on `var(--danger-bg)` (`#FDF0EE`) with direct `Pay Now to Unlock Class Link` CTA. Google Meet URL is completely omitted from DOM.
  - **Unlocked / Paid State:** `border-left: 5px solid var(--gold)` on `var(--gold-soft)` (`#FEF6E6`) with active `Join Google Meet` button and `LIVE` badge.
- **Status Pills:**
  - `Paid / Delivered / Pass`: `--success-bg` + `--success` text
  - `Due (1st–15th) / Dispatched / Pending`: `--warning-bg` + `--warning` text
  - `Overdue / Cancelled / Locked`: `--danger-bg` + `--danger` text

---

## 4. Mandatory Responsive Rules (Playwright-Verified)

Every page built in the application MUST obey these breakpoints and constraints:
- `html, body { overflow-x: hidden; max-width: 100%; }`
- **Tablet (`<= 1024px`):**
  - Multi-column hero/split sections stack to `1fr`; 3/4-column grids step down to `repeat(2, 1fr)`; desktop nav hides and `.mobile-menu-btn` (`☰`) appears with `.mobile-drawer`.
- **Small Tablet (`<= 768px`):**
  - Container padding `0 18px`; section padding `52px 0`; course/testimonial/journey grids collapse to `1fr`.
- **Mobile (`<= 560px`):**
  - Container padding `0 16px`; logo height `40px`; footer collapses to `1fr`; all grid `minmax` rules use `minmax(min(100%, 280px), 1fr)`; zero horizontal overflow (`scrollWidth <= innerWidth`).

---

## 5. Bangla PDF Styling (Invoices & Certificates)

- **Engine:** Pure-PHP `mPDF` with `autoScriptToLang => true`, `autoLangToFont => true`, and `useOTL => 0xFF` for flawless Bengali conjuncts (*যুক্তাক্ষর*).
- **PDF Font:** `Hind Siliguri` / `Tiro Bangla` TTF bundled in `public/fonts/`.
- **Certificates:** Landscape A4, dual-line border in `--gold-deep` (`#D48806`) & `--ink` (`#141517`), faint Kabyankur logo watermark, QR code pointing to `/verify-certificate/{cert_no}`.
