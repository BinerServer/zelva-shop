---
name: TokoSegar Fresh Commerce
colors:
  surface: '#f3fcf5'
  surface-dim: '#d3dcd6'
  surface-bright: '#f3fcf5'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#edf6ef'
  surface-container: '#e7f0e9'
  surface-container-high: '#e2eae4'
  surface-container-highest: '#dce5de'
  on-surface: '#151d19'
  on-surface-variant: '#3e4945'
  inverse-surface: '#2a322e'
  inverse-on-surface: '#eaf3ec'
  outline: '#6e7a75'
  outline-variant: '#bdc9c4'
  surface-tint: '#006b57'
  primary: '#00614f'
  on-primary: '#ffffff'
  primary-container: '#0e7c66'
  on-primary-container: '#bcffe9'
  inverse-primary: '#7bd7bd'
  secondary: '#54615e'
  on-secondary: '#ffffff'
  secondary-container: '#d5e3df'
  on-secondary-container: '#586562'
  tertiary: '#784c00'
  on-tertiary: '#ffffff'
  tertiary-container: '#996200'
  on-tertiary-container: '#ffefdf'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#97f4d9'
  primary-fixed-dim: '#7bd7bd'
  on-primary-fixed: '#002019'
  on-primary-fixed-variant: '#005141'
  secondary-fixed: '#d8e5e2'
  secondary-fixed-dim: '#bcc9c6'
  on-secondary-fixed: '#121e1c'
  on-secondary-fixed-variant: '#3d4947'
  tertiary-fixed: '#ffddb6'
  tertiary-fixed-dim: '#ffb959'
  on-tertiary-fixed: '#2a1800'
  on-tertiary-fixed-variant: '#643f00'
  background: '#f3fcf5'
  on-background: '#151d19'
  surface-variant: '#dce5de'
typography:
  headline-xl:
    fontFamily: Plus Jakarta Sans
    fontSize: 40px
    fontWeight: '800'
    lineHeight: 48px
    letterSpacing: -0.02em
  headline-xl-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 30px
    fontWeight: '800'
    lineHeight: 38px
    letterSpacing: -0.01em
  headline-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.02em
  headline-lg-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 24px
    fontWeight: '700'
    lineHeight: 32px
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 22px
    fontWeight: '700'
    lineHeight: 28px
  headline-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 18px
    fontWeight: '600'
    lineHeight: 24px
  body-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  body-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '400'
    lineHeight: 18px
  label-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.01em
  label-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.02em
  label-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 11px
    fontWeight: '700'
    lineHeight: 14px
    letterSpacing: 0.03em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  gutter: 1.25rem
  gutter-mobile: 0.75rem
  margin: 2rem
  margin-mobile: 1rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 1.5rem
  space-xl: 2rem
---

## Brand & Style

The design system establishes a modern, approachable, and high-trust marketplace environment tailored to everyday Indonesian commerce. Drawing visual cues from dominant regional platforms, it eliminates visual clutter and density traps in favor of disciplined breathing room, crisp visual hierarchy, and an unmistakable sense of farm-fresh reliability.

### Core Visual Principles
- **Amanah & Terpercaya (Trust & Integrity):** High legibility, grounded deep emerald hues, and clean white content surfaces evoke safety in transactions and handling.
- **Segar & Dekat (Fresh & Approachable):** Soft mint tints and organic rounded structures provide an inviting neighborhood marketplace warmth without feeling naive or juvenile.
- **Terorganisir & Efisien (Organized & Efficient):** Streamlined information density designed to scale seamlessly between fast consumer discovery and dense administrative inventory tracking.

### Design Movement
**Modern Commerce with Organic Softness**: A structured layout model combined with tonal layering, subtle emerald-tinted diffusion shadows, and clean typography. Functional accents like ratings, badges, and active countdown timers are treated with disciplined restraint.

## Colors

The palette balances the richness of natural foliage with functional digital clarity. Every hue is calculated to maintain WCAG AAA compliance for running text and high contrast for rapid product scanning.

### Palette Architecture
- **Primary (`#0E7C66`):** The signature emerald green. Used for key call-to-actions, active navigational markers, conversion paths, and positive affirmation states.
- **Secondary / Surface Tint (`#E6F4F0`):** Soft mint surface container. Applied to highlight containers, active table rows, promo ribbon backdrops, and active chip states.
- **Highlight / Tertiary Accent (`#E8A13A`):** Warm amber used strictly for flash sales (*Kejar Diskon*), promotional tags, loyalty tier emblems, and product star ratings.
- **Admin Deep Green (`#0D2B23`):** High-contrast background for merchant dashboards, desktop navigation rails, and administrative sidebars.
- **Neutral Surface Canvas (`#F8FAF9`):** A soft, cool grayish-green canvas tint that reduces ocular fatigue and makes pure white `#FFFFFF` product cards elevate naturally.
- **Text Tiers:**
  - Primary text: `#1C2420` (high-contrast off-black with subtle organic green undertone).
  - Secondary/Supporting text: `#64748B` (slate neutral for specs, timestamps, and breadcrumbs).
  - Subtle/Border neutral: `#E2E8F0` for structural lines and card perimeter definitions.

## Typography

Typography is set exclusively in **Plus Jakarta Sans**, offering a clean geometric stance softened by humanist terminals. This balances numeric precision for pricing and tabular accounting with an approachable customer-facing demeanor.

### Regional Formatting Rules
- **Currency:** Indonesian Rupiah amounts must always adhere to the standard `Rp` token convention followed by a space and period thousand-separators (e.g., `Rp 45.000` or `Rp 1.250.000`).
- **Discount & Strikethroughs:** Original prices use `body-sm` strikethrough in `#64748B`, positioned adjacent to bold emerald active prices (`label-lg` or `headline-sm`).
- **Hierarchy Rules:** Marketing banners and section headers utilize tight letter spacing (`-0.01em` to `-0.02em`) to maintain compactness across longer Bahasa Indonesia terms (e.g., *Gratis Ongkir*, *Rekomendasi Minggu Ini*).

## Layout & Spacing

The layout employs a responsive 12-column grid system on desktop, an 8-column layout on tablet viewports, and a 4-column fluid layout on mobile devices.

### Grid Rhythm & Responsive Behaviors
- **Desktop (>= 1200px):** 1200px max-width container, 12 columns, `1.25rem` gutters, and `2rem` outer margins. Merchant portals bypass fixed container widths to allow fluid data density with a fixed 260px administrative navigation sidebar.
- **Tablet (768px - 1199px):** 8 columns, `1rem` gutters, `1.5rem` margins. Category rails transition to horizontal gesture carousels.
- **Mobile (< 768px):** 4 columns, `0.75rem` gutters, `1rem` canvas margins. Product listing cards arrange into a standard 2-column grid with horizontal aspect ratio consistency.

### Spacing Scale Intent
- `space-xs` (4px): Micro-gaps between status badges, rating star icons, and inline text counters.
- `space-sm` (8px): Padding inside chips, small buttons, and margins between price tags and item titles.
- `space-md` (16px): Standard inner card padding, table cell vertical rhythm, and input field horizontal spacing.
- `space-lg` (24px): Separation between section headers and card grids; padding inside administrative modal dialogues.
- `space-xl` (32px): Major vertical page section divisions (e.g., *Kategori Pilihan* to *Flash Sale Terbatas*).

## Elevation & Depth

Visual hierarchy relies on clean surface layering paired with custom emerald-tinted ambient shadows rather than harsh grey drop-shadows.

### Elevation Hierarchy
- **Level 0 (Flat Canvas):** `#F8FAF9` background. Serves as the bedrock layer for page canvases and layout skeletons.
- **Level 1 (Card & Content Surface):** Pure `#FFFFFF` surface accompanied by a hairline border (`1px solid #E2E8F0`) and subtle dual shadow:
  - `0 2px 6px -1px rgba(0, 0, 0, 0.04)`
  - `0 4px 20px -2px rgba(14, 124, 102, 0.06)`
  This distinct green undertone gives cards an organic, crisp lift over the base canvas.
- **Level 2 (Hover & Active Interactive Cards):** Elevates to `0 8px 24px -4px rgba(14, 124, 102, 0.12)` with a slight translateY (-2px) transition.
- **Level 3 (Sticky Headers, Popovers & Floating Bars):** `0 12px 32px -6px rgba(13, 43, 35, 0.10)`. Provides stark separation for bottom-sheet navigation on mobile checkout and top search navigation.
- **Level 4 (Modals & Checkout Drawer overlays):** Centered high-impact elevation with a frosted tint overlay: `rgba(13, 43, 35, 0.45)` backdrop blur (4px) with high diffuse drop-shadows.

## Shapes

The design system maintains an organic, welcoming geometry defined by balanced curves (`roundedness: 2`). Sharp geometries are completely avoided to reinforce approachability, while excessive pill shapes are restricted to interactive chips and CTAs.

### Radius Scale Applications
- **Base `rounded` (0.5rem / 8px):** Input fields, inline badges, table row selection outlines, and small action buttons.
- **`rounded-lg` (1rem / 16px):** Product cards, category spotlight tiles, admin KPI metric cards, and checkout summary containers.
- **`rounded-xl` (1.5rem / 24px):** Promotional banners, merchant onboarding panels, modal dialog windows, and mobile bottom sheets.
- **Full Pill (`rounded-full`):** Category pill filters, search bars, counter badges, and avatar frames.

## Components

### Buttons
- **Primary Button:** Emerald solid (`#0E7C66`) background with pure white typography (`label-lg`), height 44px (48px on mobile), radius `rounded-lg`. Hover brings background to `#095C4B` with smooth 150ms cubic-bezier transition.
- **Secondary Button:** Surface tint (`#E6F4F0`) background with primary emerald label (`#0E7C66`). Hover transitions to `#D2EBE4`.
- **Outline Button:** Transparent background, `1.5px solid #0E7C66`, label `#0E7C66`.
- **Destructive Button:** Soft red tint background (`#FEF2F2`) with deep red text (`#991B1B`), for admin order cancellations or product deletion.

### Cards & Marketplace Tiles
- **Product Listing Card:** Pure white background, `1px solid #E2E8F0`, `rounded-lg` (16px), Level 1 elevation. 1:1 aspect ratio image container with subtle inner border. Card body includes product name (`body-md` in `#1C2420`), city/merchant location tag (`body-sm` in `#64748B`), bold pricing in emerald (`label-lg`), and an optional badge for rating or fast shipping (*Bebas Ongkir*).
- **Merchant KPI Metric Card:** White container featuring deep mint icon containers (`#E6F4F0`), bold tabular figures, and comparative growth micro-chips.

### Input Fields & Controls
- **Search Bar:** Large pill-shaped (`rounded-full`) or 12px rounded input with subtle `#E2E8F0` border and `#F8FAF9` background. On focus, background transitions to white with an active `#0E7C66` border ring (2px) and no harsh default browser outline.
- **Form Controls:** 44px height, text in `#1C2420`, placeholder text in `#94A3B8`.
- **Checkboxes & Radios:** 20px square/circular controls. Unchecked: `#CBD5E1` border. Checked: solid `#0E7C66` with pure white checkmark / center dot.

### Chips & Filter Pills
- **Filter Chip:** Unselected: `#FFFFFF` background, `1px solid #E2E8F0`, text `#1C2420`. Selected: `#E6F4F0` background, `1.5px solid #0E7C66`, text `#0E7C66`, font weight 600.
- **Flash Sale & Promo Badges:** Solid `#E8A13A` or gradient amber badge with white uppercase text (`label-sm`), placed on the top-left of promotional images.

### Lists & Tables (Admin Portal)
- Row items spaced with 16px vertical padding. Alternating rows rely on pure white and subtle `#F8FAF9` hover highlights. Active or selected orders highlight with `#E6F4F0`.

### Localized Elements
- **Location Selector Pill:** Pinpoint icon followed by "Dikirim ke: **Pancoran, Jakarta Selatan**", styled in a subtle rounded pill button with drop-down carets.
- **Status Badges:**
  - *Siap Dikirim* (Ready to ship): Soft blue tint (`#EBF5FF`, text `#1E40AF`).
  - *Selesai* (Completed): Soft emerald tint (`#E6F4F0`, text `#0E7C66`).
  - *Dibatalkan* (Cancelled): Soft crimson tint (`#FEE2E2`, text `#991B1B`).