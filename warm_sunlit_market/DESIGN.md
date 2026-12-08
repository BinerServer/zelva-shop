---
name: Warm Sunlit Market
colors:
  surface: '#fff8f5'
  surface-dim: '#ffd1b1'
  surface-bright: '#fff8f5'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#fff1e9'
  surface-container: '#ffeadd'
  surface-container-high: '#ffe3d1'
  surface-container-highest: '#ffdcc4'
  on-surface: '#2f1400'
  on-surface-variant: '#514533'
  inverse-surface: '#4e2600'
  inverse-on-surface: '#ffede3'
  outline: '#837560'
  outline-variant: '#d5c4ac'
  surface-tint: '#7d5700'
  primary: '#7d5700'
  on-primary: '#ffffff'
  primary-container: '#ffb81c'
  on-primary-container: '#6c4b00'
  inverse-primary: '#ffba2c'
  secondary: '#904d00'
  on-secondary: '#ffffff'
  secondary-container: '#fd901e'
  on-secondary-container: '#633300'
  tertiary: '#8f4e00'
  on-tertiary: '#ffffff'
  tertiary-container: '#ffb575'
  on-tertiary-container: '#7c4300'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#ffdeaa'
  primary-fixed-dim: '#ffba2c'
  on-primary-fixed: '#271900'
  on-primary-fixed-variant: '#5f4100'
  secondary-fixed: '#ffdcc3'
  secondary-fixed-dim: '#ffb77d'
  on-secondary-fixed: '#2f1500'
  on-secondary-fixed-variant: '#6e3900'
  tertiary-fixed: '#ffdcc2'
  tertiary-fixed-dim: '#ffb77a'
  on-tertiary-fixed: '#2e1500'
  on-tertiary-fixed-variant: '#6d3a00'
  background: '#fff8f5'
  on-background: '#2f1400'
  surface-variant: '#ffdcc4'
typography:
  headline-xl:
    fontFamily: Rubik
    fontSize: 40px
    fontWeight: '700'
    lineHeight: 48px
  headline-xl-mobile:
    fontFamily: Rubik
    fontSize: 30px
    fontWeight: '700'
    lineHeight: 38px
  headline-lg:
    fontFamily: Rubik
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
  headline-lg-mobile:
    fontFamily: Rubik
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-md:
    fontFamily: Rubik
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-sm:
    fontFamily: Rubik
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  price-lg:
    fontFamily: Rubik
    fontSize: 24px
    fontWeight: '700'
    lineHeight: 28px
  price-md:
    fontFamily: Rubik
    fontSize: 18px
    fontWeight: '700'
    lineHeight: 24px
  label-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
  label-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '700'
    lineHeight: 16px
    letterSpacing: 0.02em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  gutter: 1rem
  gutter-desktop: 1.5rem
  margin: 1rem
  margin-desktop: 2.5rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 1.5rem
  space-xl: 2rem
---

## Brand & Style

This design system expresses a cheerful, inviting, and community-centered retail storefront. Anchored by radiant warmth and sunny hospitality, the interface creates an instant sense of security, delight, and intuitive comfort for family and everyday consumer shopping.

The visual style blends soft modern retail minimalism with tactile warmth. It rejects cold, clinical tech interfaces in favor of soft surfaces, rounded corners, clear sunny accents, and warm earthy contrast. Depth is communicated through warm tonal layering and soft, sunlit shadows rather than hard structural lines.

## Colors

The palette draws directly from the radiance of morning sunshine and baked earthen warmth:

- **Primary (`#FFB81C`)**: Sunny golden yellow used for primary call-to-actions, hero badges, star ratings, and celebratory accents.
- **Secondary (`#E67E00`)**: Deep warm orange reserved for promotional pricing, high-urgency interactive states, and active highlights.
- **Tertiary (`#FF8F00`)**: Supporting amber orange utilized for secondary indicators, secondary buttons, and promotional card accents.
- **Neutral / Text (`#7A3E00`)**: Deep toasted brown providing softer, richer contrast than pure black for typography, icons, and subtle structural outlines.
- **Surface Canvas (`#FFF8E1`)**: Warm soft cream base providing an eye-friendly, sun-drenched backdrop.
- **Surface Containers (`#FFFFFF`)**: Pure white cards and elevated dialogs to keep product imagery crisp and legible.

## Typography

The typography pairing unifies structural clarity with friendly geometric curves:

- **Display & Headings (Rubik)**: The rounded terminal shapes of Rubik echo the warm mascot nature of the shop, providing friendly authority across section banners, titles, and price points.
- **Body & Controls (Plus Jakarta Sans)**: Highly legible, open apertures, and modern humanist shapes ensure that long descriptions, specification lists, and form inputs remain effortlessly readable.
- **Price Hierarchy**: Prices always render in Rubik bold using the warm orange secondary color (`#E67E00`), separating numeric deal discovery from descriptive prose.

## Layout & Spacing

A balanced 12-column responsive fluid grid aligns product showcases and editorial promotions:

- **Mobile (< 768px)**: 4 columns, 16px (`margin`) outer edge gutters, and 16px (`gutter`) between item cards.
- **Tablet (768px – 1024px)**: 8 columns, 24px margins, and 20px gutters.
- **Desktop (> 1024px)**: 12 columns, 40px (`margin-desktop`) margins, and 24px (`gutter-desktop`) gutters, maxing out at 1280px total width for comfortable reading lines.

Vertical rhythms consistently increment in units of 8px (`space-sm`, `space-md`, `space-lg`, `space-xl`) to establish predictable cadence across merchandising modules.

## Elevation & Depth

Visual hierarchy relies on soft ambient warmth instead of cool desaturated dropshadows:

- **Flat / Ground**: The soft cream canvas (`#FFF8E1`) rests at bottom elevation.
- **Level 1 (Cards, Lists)**: White containers (`#FFFFFF`) cast a soft, warm tinted ambient shadow: `0 4px 12px rgba(122, 62, 0, 0.05)`.
- **Level 2 (Dropdowns, Cart Popovers, Hovered Cards)**: Elevated white cards lift with `0 8px 24px rgba(122, 62, 0, 0.08)`.
- **Level 3 (Modals, Sticky Floating Banners)**: High-prominence overlays float over a warm dark scrim (`rgba(122, 62, 0, 0.35)`) supported by `0 16px 36px rgba(122, 62, 0, 0.12)`.

## Shapes

The roundedness level of `2` anchors the cheerful and approachable personality:

- **Standard Containers & Cards**: Styled with `rounded` (0.5rem / 8px) or `rounded-lg` (1rem / 16px) to maintain a soft storefront touch.
- **Interactive Buttons & Badges**: Feature smooth rounded-lg (16px) or fully rounded pill styles for celebratory tags.
- **Decorative Elements**: Circular avatars, badge containers, and icon backgrounds complement the rounded mascot aesthetic.

## Components

### Buttons
- **Primary**: Background `#FFB81C`, text `#7A3E00`, font-weight 700. Hover transitions subtly into a richer warm tone with slight elevation.
- **Secondary**: Background `#E67E00` (or tinted cream `#FFE599`), text `#FFFFFF` or `#7A3E00`. Used for "Buy Now" or critical sub-actions.
- **Ghost / Outlined**: Transparent background, 1.5px solid `#FFB81C`, text `#7A3E00`.

### Chips & Promo Badges
- **Discount Badges**: Solid `#FFB81C` surface with bold `#7A3E00` typography (`label-sm`).
- **Filter Chips**: Soft white background with a faint warm border (`rgba(122, 62, 0, 0.15)`). Selected state turns solid `#FFB81C` with dark brown text.

### Cards (Product & Content)
- Surface is pure white (`#FFFFFF`) over the `#FFF8E1` base canvas, using `rounded-lg` (16px) curvature and warm ambient level 1 elevation.
- Displays price in bold Rubik warm orange (`#E67E00`) with strikethrough original prices in faded brown.

### Inputs & Form Controls
- **Fields**: Background `#FFFFFF`, 1.5px border in `rgba(122, 62, 0, 0.2)`. On focus, border deepens to `#E67E00` with an amber focus ring glow.
- **Checkboxes & Radios**: Checked state fills with `#FFB81C` featuring a `#7A3E00` checkmark indicator.

### Product Quantity Selectors & Banners
- **Stepper Controls**: Rounded pill-shaped containers enclosing soft warm icon buttons and bold numeric counters.
- **Hero Promo Banners**: Warm gradient transitions from `#FFB81C` into `#FF8F00` with dark brown `#7A3E00` messaging and high-contrast primary buttons.