# ImmoZen - Real Estate Agency Website

A simple, modern real estate agency website built with HTML, CSS, JavaScript, and PHP.

## Features

### 🏠 Homepage (`index.html`)
- **Header**: Logo and navigation (Accueil, À Propos, Recherche, Contact)
- **Hero**: Basic background image with text and two buttons: Services (À Propos) and Rechercher (Recherche)
- **Search Section**: Filters displayed as the first content section
- **Top Properties**: 4-5 meilleures propriétés en vente
- **Footer**: Contact info and quick links

### 🎨 Styling (`style.css`)
- **Modern Design**: Clean, professional layout
- **Hero Simplified**: Background image + text + 2 buttons (no glass/blur effect)
- **Responsive**: Mobile-first, works on all devices
- **Hover Effects**: Subtle animations on cards
- **Typography**: Clean, readable fonts

### ⚡ JavaScript (`script.js`)
- **Menu**: Burger menu and header scroll effect
- **Search Filters**: Filter by type, price range, location, bedrooms
- **Animations**: Cards animate into view
- **Forms**: Basic client-side validation

### 📄 Pages ajoutées
- **`a-propos.html`**: Objectifs, mission de l'agence et services (vente, location, financement…)
- **`recherche.html`**: Page de recherche avec la même barre de filtres en haut + toutes les propriétés listées
- **`contact.html`**: Page de contact 100% statique (HTML/CSS/JS) pour Netlify

Note: `contact.php` existe pour usage local (XAMPP), mais pour Netlify utilisez `contact.html` (aucun backend requis).

## File Structure
```
ImmoZen/
├── index.html          # Main homepage
├── a-propos.html       # À propos (mission + services)
├── recherche.html      # Recherche + toutes les propriétés
├── contact.html        # Contact statique (Netlify)
├── contact.php         # Contact PHP (en local)
├── style.css          # All styling and responsive design
├── script.js          # JavaScript functionality
└── README.md          # This file
```

## How to Run

### Prerequisites
- XAMPP (or any PHP server) installed and running
- Files placed in `htdocs/Immozen/` directory

### Steps (Local XAMPP)
1. Start XAMPP Control Panel
2. Start Apache server
3. Navigate:
   - Accueil: `http://localhost/Immozen/`
   - Contact (PHP): `http://localhost/Immozen/contact.php`

### Deploy on Netlify
- Le site est statique. Déployez tout le dossier `ImmoZen/`.
- Utilisez `contact.html` (pas de PHP sur Netlify).

## Testing the Features

### Homepage Features
1. **Navigation**: Click on navigation links to scroll to sections
2. **Hero Button**: Click "Explore Properties" to see the alert
3. **Property Cards**: Hover over cards to see animations
4. **View Details**: Click "View Details" buttons to trigger alerts

### Contact Form
1. Navigate to the contact page
2. Fill out the form with your information
3. Submit to see the PHP processing in action
4. Try submitting with missing fields to test validation

## Browser Compatibility
- Chrome, Firefox, Safari, Edge
- Mobile responsive design
- Works on tablets and smartphones

## Customization
- **Images**: Replace placeholder images with actual property photos
- **Content**: Update property descriptions, prices, and contact info
- **Colors**: Modify the CSS color variables for different themes
- **Properties**: Add more property cards by copying the existing structure

## Technologies Used
- **HTML5**: Semantic markup and structure
- **CSS3**: Modern styling with Flexbox and Grid
- **JavaScript**: Interactive functionality and animations
- **PHP**: Server-side form processing
- **Responsive Design**: Mobile-first approach

---

**ImmoZen** - Where your dream home becomes reality! 🏡
