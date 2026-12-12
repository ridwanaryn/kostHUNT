# Design System Specification: Warm Hospitality Teal (kostHUNT)

## 1. Overview & Brand Identity
- **Product**: **kostHUNT** — A modern boarding house (kost) search, instant booking, and rental management platform for students and young professionals.
- **Aesthetic Direction**: **Modern Hospitality / PropTech** — photo-first, calm, warm, trustworthy, and effortless to scan.
- **Key Principles**:
  - Let room photography and transparent pricing lead the hierarchy.
  - Crisp sentence-case typography with generous breathing room and clear visual hierarchy.
  - Soft warm surfaces, hairline stone borders, and subtle elevation instead of heavy strokes or neon fills.
  - Role-tailored shells: unified sticky top navigation across public discovery & tenant stay management, and a dedicated sidebar workspace for property owners.

---

## 2. Color Palette & Tokens

### Surfaces & Ink
| Token Name | Hex Code | Tailwind / Role | Usage |
|---|---|---|---|
| `canvas` | `#FAF9F6` | `bg-canvas` | Main page background (warm stone/ivory) |
| `surface` | `#FFFFFF` | `bg-surface` / `bg-white` | Elevated cards, inputs, drawers, modals |
| `ink` | `#18181B` | `text-ink` | Primary headings and body copy |
| Secondary ink | `#57534E` | `text-stone-600` | Captions, metadata, helper labels |
| Subtle border | `#E7E5E4` | `border-stone-200` | Card dividers, structural hairlines |

### Brand & Semantic Accents
| Color Name | Hex Code | Tailwind Class | Usage |
|---|---|---|---|
| **Hospitality Teal** | `#0F766E` | `bg-brand-700` / `text-brand-700` | Primary CTAs, active nav highlights, focus states |
| **Deep Teal Hover** | `#115E59` | `hover:bg-brand-800` | Button hover states |
| **Forest Teal** | `#134E4A` | `bg-brand-900` | Auth editorial panel, Owner callout banners |
| **Soft Mint Tint** | `#F0FDFA` | `bg-brand-50` | Subtle active row/pill highlights |
| **Warm Amber** | `#D97706` | `text-amber-500` / `bg-amber-50` | Star ratings, upcoming/unpaid badges, highlights |
| **Emerald** | `#047857` | `bg-emerald-50 text-emerald-700` | Available, Active, Paid, Resolved pills |
| **Rose** | `#BE123C` | `bg-rose-50 text-rose-700` | Overdue, Open maintenance, Termination, Errors |

---

## 3. Typography System
- **Primary & Display Font**: **Plus Jakarta Sans** (`400`, `500`, `600`, `700`, `800`).
- **Scale & Tone**:
  - **Hero H1**: `text-3xl sm:text-5xl font-extrabold tracking-tight text-ink` (sentence-case).
  - **Page Title H1/H2**: `text-2xl sm:text-3xl font-bold tracking-tight text-ink`.
  - **Section Heading**: `text-lg font-bold text-ink`.
  - **Form Labels**: `text-sm font-medium text-stone-700`.
  - **Badges & Meta**: `text-xs font-semibold` with semantic ring pills.

---

## 4. Elevation, Borders & Components
- **Cards**: `bg-white border border-stone-200/90 rounded-2xl shadow-card`. Interactive cards transition smoothly to `hover:shadow-card-hover hover:-translate-y-0.5`.
- **Inputs**: `rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20`.
- **Buttons**:
  - Primary: `bg-brand-700 hover:bg-brand-800 text-white rounded-xl font-semibold shadow-sm`.
  - Secondary: `bg-white hover:bg-stone-50 border border-stone-300 text-ink rounded-xl font-semibold shadow-sm`.
  - Danger: `bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-semibold shadow-sm`.
- **Status Pills**: `inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset`.

---

## 5. Layout Architecture
- **Public & Tenant Navigation**: Sticky translucent top bar (`bg-white/90 backdrop-blur-md border-b border-stone-200`) keeping `Browse rooms` and stay management 1 click away, with notification & unread message indicators.
- **Owner Workspace**: Collapsible fixed left sidebar (`w-64 bg-white border-r border-stone-200`) grouping Overview, Properties, Insights, and Communication, paired with a quick link to preview the public catalog.
