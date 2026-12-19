# Design

Reference images (build to match): `docs/design-reference/home-english.png` (primary, English) and `home-bengali.png` (Bangla variant, later).

## Tokens (extracted; refine against the images)
| Token | Light | Dark (to design) |
|---|---|---|
| Page background | `#f4f3ff` | deep navy `#0f0d24` |
| Surface/card | `#ffffff` | `#1a1740` |
| Text | `#161433` | `#f2f0ff` |
| Muted text | `#4b5470` | `#b9b6d6` |
| Primary | `#6d3ff2` | `#8b6bff` |
| Accent (headline highlight) | `#8a2be2` | `#b07bff` |
| Success | `#22a06b` | same |
Font: Plus Jakarta Sans (English); add Hind Siliguri / Noto Sans Bengali for Bangla.
Radius: cards 20px, buttons fully rounded. Soft purple shadows. Keep contrast at 4.5:1 minimum.

## Homepage sections (top to bottom)
Nav (logo, links, dark/light toggle, search, Get Started) -> Hero ("Build Smarter. Grow Bigger.", two buttons, hero art) -> stat row -> 5-item category strip -> Featured Projects (4 cards) -> Central Payment Gateway banner -> Latest Blog (3) + Digital Store card -> testimonial + CTA -> footer (links, social, newsletter).

## Motion
Subtle: card hover lift, fade/slide on scroll, smooth page transitions. GSAP only for hero/scroll-driven parts. Respect `prefers-reduced-motion`.

## Data
Stats, testimonial names, prices, blog titles in the mockups are placeholders. Use real data from the admin panel.
