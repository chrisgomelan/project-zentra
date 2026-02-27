# Zentra Child Theme

A premium, custom-built WordPress child theme designed for **Zentra**, a modern digital banking platform. This theme focuses on high-end aesthetics, smooth user interactions, and a modular block-based architecture.

## 🚀 Key Features

- **Premium Design System**: Built with a curated color palette (Zentra Deep Blue, Lemon, and Electric Blue) and modern typography (Poppins & Inter).
- **Custom Block Library**: 15+ bespoke WordPress blocks built from scratch for maximum flexibility.
- **Micro-Animations**: Integrated Scroll Reveal system for smooth, staggered entry animations.
- **Premium UX Elements**:
  - **Dynamic Preloader**: Sophisticated loading state for a polished first impression.
  - **Scroll-to-Top**: Floating functional button with smooth glide-back action.
  - **Premium "Coming Soon" Page**: High-impact feature teaser with glassmorphism and animated backgrounds.
- **Responsive & Optimized**: Mobile-first design using Bootstrap 5 grid system and custom flex layouts.

## 🧱 Custom Blocks

The theme includes a powerful library of custom blocks located in the `/blocks` directory:

| Block Name | Description |
| :--- | :--- |
| **Coming Soon** | High-impact feature teaser with glassmorphism and animated backgrounds. |
| **Hero** | Advanced dynamic slider with radial gradients and curve overlays. |
| **Neobank Section** | Multi-card layout for showcasing digital banking services. |
| **Effortless Banking** | Interactive feature showcase with custom icon lists. |
| **Scroll Reveal** | A wrapper block that adds entrance animations to any content. |
| **About Banner** | Brand-focused header for internal pages with mission statements. |
| **Contact Section** | Premium contact form with integrated contact method cards. |
| **Office Address** | Clean layout for physical locations with Google Maps integration. |
| **Stay Safe** | Security-focused educational section with prominent imagery. |
| **Testimonials** | Customer trust section with slide-in feedback cards. |
| **Core Values** | Grid layout for highlighting company principles. |
| **Info Box** | Versatile heading + description block with optional design accents. |
| **Modern Banking CTA** | High-conversion call-to-action sections. |

## 📂 Project Structure

```text
child-zentra/
├── assets/
│   ├── css/          # Modular CSS (header, preloader, scroll-top, etc.)
│   ├── js/           # Custom functional logic
│   └── images/       # Theme-specific SVGs and assets
├── blocks/           # Individual custom block definitions (JSON + PHP + CSS)
├── parts/            # Pattern template parts (header, footer)
├── templates/        # Full page templates (front-page, about, contact, feature)
├── functions.php     # Asset enqueuing and block registration
└── style.css         # Theme metadata and global variables
```

## 🛠 Installation

1. Upload the `child-zentra` folder to your WordPress `wp-content/themes/` directory.
2. Ensure you have the **Zentra Parent Theme** (or the required parent theme specified in `style.css`) installed.
3. Activate the theme through the WordPress Dashboard under **Appearance > Themes**.
4. The custom blocks will automatically appear in the Gutenberg editor under the "Zentra" category.

## 💻 Tech Stack

- **Core**: WordPress (Block API)
- **Framework**: Bootstrap 5.3.3 (Layout & Utilities)
- **Logic**: Vanilla JavaScript
- **Styling**: Vanilla CSS (Custom components)
- **Fonts**: Google Fonts (Poppins, Inter)
- **Icons**: FontAwesome 6.5.1

---

Developed for **Zentra Digital Bank** — *Banking, Reimagined.*
