# KOMPRESA Signature Refined — Header Design & Interaction Specification

## Design direction

**Corporate editorial.** The header should communicate a specialist cooling-components supplier with restraint and clarity: a white primary navigation surface, the existing KompresorNusa navy/blue identity, precise spacing, crisp typography, and minimal shadows. The official logo and brand palette remain unchanged.

The animated strip is an information/identity device, not a flashing promotion. It repeats product categories (compressors, AC spare parts, cooling components) at a slow pace; it pauses on hover and becomes static when `prefers-reduced-motion: reduce` is active.

## Desktop architecture

The header has three aligned zones:
1. Official brand logo.
2. Primary navigation: Home, one Catalog mega-menu, Articles, Contact.
3. Search, Cart, and ID/EN/ZH language switch.

The single mega-menu is anchored to the full header row rather than a fixed negative left offset. Its structure:
- Editorial introduction and all-products link.
- Catalog: Products, Categories, Brands.
- Needs & delivery: Bundling and Delivery Areas.
- Information: CMS pages dynamically configured for navigation.

The previous separate desktop Information dropdown is intentionally removed. CMS pages remain accessible within the Catalog mega-menu's Information column. The header contains no favorite/love icon or WhatsApp button.

## Tablet and mobile architecture

At `max-width: 1199px`, desktop navigation and desktop search are replaced by a dedicated right-side navigation drawer. The drawer contains:
- Brand lockup and a visible close control.
- Product search.
- Home, Articles, and Contact.
- One accordion for Catalog routes.
- One accordion for dynamic CMS Information pages (when configured).
- Cart and language switch.

The drawer uses a fixed viewport layer and scrim instead of a dropdown panel attached under the header. At small phone widths it expands to the full viewport.

## Brand and contrast

The design keeps the existing logo-derived palette:
- Navy: `#0A2550`
- Blue: `#0D47A1`
- Main surface: `#FFFFFF`
- Secondary surface: `#F8FAFC`
- Body/nav text: `#244364`
- Muted text: `#5E748F`

Calculated contrast ratios for key combinations:
- `#D7E5F5` on `#0A2550`: **11.78:1**
- `#D6E4F3` on `#0A2550`: **11.66:1**
- `#244364` on `#FFFFFF`: **10.18:1**
- `#0D47A1` on `#FFFFFF`: **8.63:1**
- `#5E748F` on `#FFFFFF`: **4.80:1**

These are color-pair calculations, not a claim of a complete WCAG audit of every site component.

## Interaction and accessibility

- Native `details/summary` for Catalog and mobile accordions.
- JavaScript registers every open menu through `querySelectorAll`; one menu remains open at a time.
- Outside click closes menus; Escape closes the open dropdown first, then the drawer.
- Drawer semantics: `role=dialog`, `aria-modal`, `aria-hidden`, `inert`, visible close button, focus on search when opened, Tab/Shift+Tab focus trap, and focus restoration.
- The burger button label and drawer labels follow the active language.
- Focus-visible indicators, safe-area padding, and reduced-motion behavior are retained.
- No framework or external animation dependency is added.

## Compatibility contract

The redesign preserves:
- Routes: `/`, `/produk`, `/kategori`, `/merek`, `/bundling`, `/area-layanan`, `/artikel`, `/kontak`, and configured `/halaman/{slug}`.
- Desktop autocomplete: `#dq`, `#suggest`.
- Cart count: `#cartBadge`.
- Drawer controls: `#burger`, `#mobileNav`, `#mobileNavClose`, `#navScrim`.
- Sticky header state: `#siteHeader`.

Favorite actions inside product cards and WhatsApp actions in page content are outside the header and are not removed by this redesign.

## Responsive breakpoints

- Desktop: `min-width: 1200px`.
- Tablet / mobile drawer: `max-width: 1199px`.
- Compact phones: `max-width: 760px`.
- Small phones: `max-width: 420px`.

## Quality assurance

Run before and after release:
- PHP lint and JavaScript syntax checks for source and dist.
- JSON validation and maintenance security regression checks.
- CI header assertions use literal string checks for the ribbon, exactly one desktop mega-menu, drawer, core routes/hooks, and absence of header favorite/WhatsApp controls.
- Browser visual checks at 1440, 1366, 1280, 1200, 1180, 1024, 820, 768, 390, and 360px.
- Interaction checks: mega-menu alignment, outside click, Escape, language labels, drawer close/scrim, keyboard focus trap, route navigation, search autocomplete and cart count.
- Validate production rendering after cPanel deployment. Static CI checks do not substitute for screenshot-based browser review.
