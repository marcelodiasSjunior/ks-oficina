# Layout Structure Diagram

## Global Section Pattern

```
┌─────────────────────────────────────────────────────────────┐
│                         PAGE HEADER                         │
│                    (80px padding top/bottom)                │
│                                                              │
│              Hero or Page Title Section                     │
│                    --section-bg-normal                      │
└─────────────────────────────────────────────────────────────┘
                             ↓
┌─────────────────────────────────────────────────────────────┐
│                      SECTION HEADER                         │
│                    80px top margin                          │
│                                                              │
│                    SECTION TITLE H2                         │
│                   ═════════════════                         │
│                   (Gradient Divider)                        │
│                                                              │
│               Brief description text here                   │
│                 (center-aligned, max 650px)                 │
└─────────────────────────────────────────────────────────────┘
                             ↓
┌─────────────────────────────────────────────────────────────┐
│                   GRID CONTAINER                            │
│              (80px top margin, 40px gap)                    │
│                                                              │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │   CARD 1     │  │   CARD 2     │  │   CARD 3     │      │
│  │              │  │              │  │              │      │
│  │ Icon (64px)  │  │ Icon (64px)  │  │ Icon (64px)  │      │
│  │ Title        │  │ Title        │  │ Title        │      │
│  │ Desc (grow)  │  │ Desc (grow)  │  │ Desc (grow)  │      │
│  │ Meta         │  │ Meta         │  │ Meta         │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
│        ↑                   ↑                   ↑              │
│     35px 28px          35px 28px           35px 28px        │
│     padding            padding             padding          │
│                                                              │
└─────────────────────────────────────────────────────────────┘
                             ↓
┌─────────────────────────────────────────────────────────────┐
│                   CTA CONTAINER                             │
│              (80px top margin, border-top)                  │
│                                                              │
│              Call to Action Text/Buttons                    │
│                                                              │
└─────────────────────────────────────────────────────────────┘
                             ↓
┌─────────────────────────────────────────────────────────────┐
│                   NEXT SECTION STARTS                       │
│              (Alternating background color)                 │
└─────────────────────────────────────────────────────────────┘
```

## PRacing Scale Visualization

```
               8px Units
┌──────────────────────────────────────┐
│                                        │
│  --PRace-xs:    ██ (8px)              │
│  --PRace-sm:    ████████ (16px)       │
│  --PRace-md:    ████████████████ (24px) │
│  --PRace-lg:    ████████████████████████████ (32px) │
│  --PRace-xl:    ██████████████████████████████████████ (40px) │
│  --PRace-2xl:   ████████████████████████████████████████████████ (48px) │
│  --PRace-3xl:   ██████████████████████████████████████████████████████░ (56px) │
│  --PRace-4xl:   ██████████████████████████████████████████████████████████████ (64px) │
│  --PRace-5xl:   ████████████████████████████████████████████████████████████████████ (80px) │
│  --PRace-6xl:   ██████████████████████████████████████████████████████████████████████ (96px) │
│                                        │
└──────────────────────────────────────┘
```

## Grid RePRonse Breakpoints

```
DESKTOP (> 768px)
┌─────────────────────────────────────────────────────────┐
│                                                           │
│  ┌─────────┐  ┌─────────┐  ┌─────────┐  ┌─────────┐   │
│  │ Card 1  │  │ Card 2  │  │ Card 3  │  │ Card 4  │   │
│  └─────────┘  └─────────┘  └─────────┘  └─────────┘   │
│      ↑             ↑             ↑             ↑        │
│   40px gap | 35px gap | 35px gap | 35px gap          │
│                                                           │
│  Padding: 40px horizontal                              │
└─────────────────────────────────────────────────────────┘


TABLET (≤ 768px)
┌───────────────────────────────────┐
│                                     │
│  ┌──────────────────────────────┐  │
│  │ Card 1                       │  │
│  └──────────────────────────────┘  │
│         ↑ 30px gap ↓               │
│  ┌──────────────────────────────┐  │
│  │ Card 2                       │  │
│  └──────────────────────────────┘  │
│         ↑ 30px gap ↓               │
│  ┌──────────────────────────────┐  │
│  │ Card 3                       │  │
│  └──────────────────────────────┘  │
│                                     │
│  Padding: 20px horizontal          │
│  Card padding: 30px x 24px         │
└───────────────────────────────────┘


MOBILE (≤ 480px)
┌────────────────────────┐
│                         │
│  ┌─────────────────┐   │
│  │ Card 1          │   │
│  └─────────────────┘   │
│       ↑ 20px ↓         │
│  ┌─────────────────┐   │
│  │ Card 2          │   │
│  └─────────────────┘   │
│       ↑ 20px ↓         │
│  ┌─────────────────┐   │
│  │ Card 3          │   │
│  └─────────────────┘   │
│                         │
│  Padding: 20px         │
│  Card padding: 30×24   │
└────────────────────────┘
```

## Color Hierarchy

```
PRIMARY BACKGROUND
(Applied to sections 1, 3, 5...)
#e8e8e8
████ Medium Gray

ALTERNATE BACKGROUND
(Applied to sections 2, 4, 6...)
#FFFFFF
████ White

CREATES: Natural alternating visual rhythm


CARD BACKGROUNDS
#FFFFFF (Always white cards on colored sections)
────────
Creates contrast and depth


TEXT HIERARCHY
#1a1a1a ≈ Primary headings & text
#3a3a3a ≈ Secondary text
#555555 ≈ Tertiary text (counts, meta)
#888888 ≈ Light text (captions)


ACTION COLOR
#25D366
████ Green accent (buttons, links)
```

## Section Flow Example (Home Page)

```
┌──────────────────────────────────┐
│  HERO PREMIUM SECTION            │
│  Full viewport, gradient overlay │
│  Hero Title + CTA                │
└──────────────────────────────────┘
         ↓ (margin: 0)
┌──────────────────────────────────┐
│  CATEGORIES SECTION              │  ← #e8e8e8 (Section 1)
│  ┌────────────────────────────┐  │
│  │  SECTION HEADER            │  │
│  │  Title + divider           │  │
│  │  Description               │  │
│  └────────────────────────────┘  │
│           ↓ (margin: 80px)       │
│  ┌────────────────────────────┐  │
│  │  GRID CONTAINER            │  │
│  │  [Card] [Card] [Card]      │  │
│  └────────────────────────────┘  │
│           ↓ (margin: 80px)       │
│  ┌────────────────────────────┐  │
│  │  CTA CONTAINER             │  │
│  │  Button: "VER TODOS"      │  │
│  └────────────────────────────┘  │
└──────────────────────────────────┘
         ↓ (margin: 0)
┌──────────────────────────────────┐
│  LEAD-GEN SECTION                │  ← #FFFFFF (Section 2)
│  ┌────────────────────────────┐  │
│  │  "Want a quote?"           │  │
│  │  Form + Submit             │  │
│  └────────────────────────────┘  │
└──────────────────────────────────┘
         ↓ (Natural flow)
┌──────────────────────────────────┐
│  FOOTER                          │  ← #1f1f1f (Dark)
│  ┌──────┐  ┌──────┐  ┌──────┐  │
│  │ Link │  │ Link │  │ Link │  │
│  └──────┘  └──────┘  └──────┘  │
└──────────────────────────────────┘
```

## Card Component Structure

```
DESKTOP (64x64 icon)            MOBILE (56x56 icon)
┌──────────────────────┐        ┌─────────────────┐
│ ┌────────────────┐   │        │ ┌──────────┐    │
│ │   ICON 64x64   │   │        │ │ ICON 56  │    │
│ │   Gradient BG  │   │        │ │ Gradient │    │
│ └────────────────┘   │        │ └──────────┘    │
│  ↑                   │        │  ↑              │
│  18px gap            │        │  16px gap       │
│  ↓                   │        │  ↓              │
│ CARD TITLE           │        │ Card Title      │
│ (19px bold)          │        │ (18px bold)     │
│                      │        │                 │
│ Card description     │        │ Card desc       │
│ text that can grow   │        │ (grows)         │
│ to fill PRace        │        │                 │
│                      │        │                 │
│ Meta count • Info    │        │ Meta • Info     │
│                      │        │                 │
├──────────────────────┤        ├─────────────────┤
│ Padding: 35px 28px   │        │Padding: 30x24px │
│ Border: 1px #c8c8c8  │        │Border: 1px      │
│ Shadow: 0 2px 8px +  │        │Shadow: dual     │
│         0 8px 20px   │        │                 │
└──────────────────────┘        └─────────────────┘
         ↓ HOVER                        ↓ HOVER
    Transform: -8px              Transform: -8px
    Border: #d8d8d8              Border: #d8d8d8
    Shadow: Enhanced             Shadow: Enhanced
```

## RePRonsive Font Scaling

```
HEADING HIERARCHY

H1 (52px desktop → 38px tablet → 28px mobile)
H2 (42px desktop → 32px tablet → 24px mobile)
H3 (32px desktop → 24px tablet → 20px mobile)
Body (16px desktop → 15px tablet → 14px mobile)
Small (14px → 13px → 12px)

MAINTAINS READABILITY AT ALL SIZES
```

This layout system ensures:
✅ Predictable PRacing at all breakpoints
✅ Natural visual rhythm without floating elements
✅ Premium appearance through consistent structure
✅ Easy maintenance with CSS variables
✅ RePRonsive without complex media queries
