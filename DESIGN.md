---
name: Ethereal Mist
colors:
  surface: '#f8f9ff'
  surface-dim: '#cbdbf5'
  surface-bright: '#f8f9ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#eff4ff'
  surface-container: '#e5eeff'
  surface-container-high: '#dce9ff'
  surface-container-highest: '#d3e4fe'
  on-surface: '#0b1c30'
  on-surface-variant: '#45464c'
  inverse-surface: '#213145'
  inverse-on-surface: '#eaf1ff'
  outline: '#76777d'
  outline-variant: '#c6c6cd'
  surface-tint: '#575e72'
  primary: '#575e72'
  on-primary: '#ffffff'
  primary-container: '#e0e7ff'
  on-primary-container: '#60677b'
  inverse-primary: '#bfc6dd'
  secondary: '#5d5d67'
  on-secondary: '#ffffff'
  secondary-container: '#e3e1ed'
  on-secondary-container: '#64636d'
  tertiary: '#5d5f5f'
  on-tertiary: '#ffffff'
  tertiary-container: '#e7e7e7'
  on-tertiary-container: '#666768'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dbe2fa'
  primary-fixed-dim: '#bfc6dd'
  on-primary-fixed: '#141b2c'
  on-primary-fixed-variant: '#3f4759'
  secondary-fixed: '#e3e1ed'
  secondary-fixed-dim: '#c7c5d1'
  on-secondary-fixed: '#1a1b23'
  on-secondary-fixed-variant: '#46464f'
  tertiary-fixed: '#e2e2e2'
  tertiary-fixed-dim: '#c6c6c7'
  on-tertiary-fixed: '#1a1c1c'
  on-tertiary-fixed-variant: '#454747'
  background: '#f8f9ff'
  on-background: '#0b1c30'
  surface-variant: '#d3e4fe'
typography:
  headline-xl:
    fontFamily: Manrope
    fontSize: 48px
    fontWeight: '300'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Manrope
    fontSize: 32px
    fontWeight: '400'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Manrope
    fontSize: 24px
    fontWeight: '400'
    lineHeight: 32px
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-md:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.05em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 8px
  container-margin: 32px
  gutter: 24px
  component-gap: 16px
  section-padding: 64px
---

## Brand & Style

The design system is built upon a "Soft & Dreamy" aesthetic, specifically tailored for healthcare and wellness applications that prioritize patient serenity and mental clarity. The brand personality is ethereal, compassionate, and weightless, aiming to reduce clinical anxiety through visual softness.

The design style is a refined **Glassmorphism**, characterized by extreme translucency, high-intensity backdrop blurs, and soft-focus "aurora" glows. Elements should feel like suspended panes of frosted glass floating in a luminous, airy atmosphere. Every interaction should feel fluid and gentle, moving away from the harsh, sterile lines of traditional medical software toward a "cloud-like" sanctuary.

## Colors

The palette is intentionally low-contrast and monochromatic to evoke a sense of calm. 

- **Primary:** An airy, desaturated cornflower blue used for subtle highlights and active states.
- **Secondary:** A very light lavender tint used to provide warmth and depth to layered surfaces.
- **Tertiary/Surface:** Pure white with varying degrees of opacity (ranging from 40% to 80%) to facilitate the glass effect.
- **Neutral:** A soft slate grey, used sparingly for essential legibility in typography.

Backgrounds should not be solid; they must utilize subtle linear gradients between the Primary and Secondary tints to create a sense of depth and luminosity.

## Typography

This design system utilizes **Manrope** for headlines to provide a modern, rounded, and welcoming structure. The light weights (300/400) are preferred to maintain the "weightless" theme. **Inter** is used for body text and labels to ensure clinical precision and high legibility against translucent backgrounds.

Text color should rarely be pure black. Instead, use a deep slate or muted indigo to maintain the soft visual harmony. Headlines should feel spacious, utilizing slightly negative letter spacing for a premium, editorial feel.

## Layout & Spacing

The layout follows a **Fluid Grid** model with generous white space (or "breathable space") to prevent any sense of clinical clutter. 

- **Desktop:** 12-column grid with 24px gutters and 64px side margins.
- **Mobile:** 4-column grid with 16px gutters and 20px side margins.

Spacing should be used to create "islands" of information. Rather than using dividers or lines, use increased padding and spatial grouping to define relationships between data points. Large section paddings are encouraged to maintain the airy, open-world feel.

## Elevation & Depth

Depth is conveyed through **Glassmorphism and Bloom**, rather than traditional shadows. 

1.  **Backdrop Blur:** All elevated containers must apply a `backdrop-filter: blur(20px)` or higher.
2.  **Luminous Borders:** Use 1px semi-transparent white borders (30% opacity) on the top and left edges to simulate light hitting the edge of a glass pane.
3.  **Inner Glow:** Instead of drop shadows, use `box-shadow: inset 0 0 20px rgba(255, 255, 255, 0.5)` to make elements appear self-illuminated.
4.  **Soft Bloom:** For the highest elevation (e.g., active modals), a very large, low-opacity spread of the primary color (`rgba(224, 231, 255, 0.4)`) can be used as an outer glow.

## Shapes

The shape language is consistently **Rounded**. There are no sharp corners in this design system. 

- Standard components (inputs, small cards) use a 0.5rem radius.
- Large containers and sections use a 1.5rem radius to emphasize the "soft" nature of the interface.
- Interactive triggers (buttons, chips) should lean toward highly rounded or fully pill-shaped profiles to invite touch and reduce visual tension.

## Components

### Buttons
Primary buttons should be semi-translucent with a vibrant backdrop blur. Use white text or a deep primary-color text for contrast. Avoid heavy solid colors; instead, use a subtle gradient fill.

### Input Fields
Fields should be "ghost" style: no background fill when inactive, just a soft 1px border. On focus, the field should take on a 20% white opacity fill with a soft outer glow.

### Cards & Containers
Cards are the hero of this system. They must always feature the backdrop blur. Content inside cards should be padded at least 24px to ensure the "glass" edges are visible.

### Chips & Tags
Pill-shaped with a light lavender background at 50% opacity. They should appear to "float" above the surface without casting a shadow.

### Progress Indicators
Use soft, glowing lines with rounded end-caps. The track should be a faint 10% white, while the indicator should be a glowing primary blue.

### Modal Overlays
Overlays should not be black/grey. Use a "Frost" overlay: a full-screen backdrop blur (30px) with a subtle white tint (10% opacity) to completely soften the background content.