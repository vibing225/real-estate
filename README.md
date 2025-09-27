# ImmoZen - Real Estate Agency Website

A simple, modern real estate agency website built with HTML, CSS, JavaScript, and PHP.

## Features

### 🏠 Homepage (index.html)
- **Header**: Logo and navigation menu (Home, Listings, Contact)
- **Hero Section**: Welcome message with call-to-action button
- **Featured Properties**: 3 property cards with images, descriptions, and prices
- **Footer**: Contact information and quick links

### 🎨 Styling (style.css)
- **Modern Design**: Clean, professional layout with gradient backgrounds
- **Responsive**: Mobile-friendly design that works on all devices
- **Color Palette**: Neutral colors (white, gray, blue) as requested
- **Hover Effects**: Interactive property cards with smooth animations
- **Typography**: Clean, readable fonts with proper hierarchy

### ⚡ JavaScript (script.js)
- **Alert Function**: Shows "Thank you for your interest!" when buttons are clicked
- **Smooth Scrolling**: Navigation links scroll smoothly to sections
- **Header Animation**: Header background changes on scroll
- **Card Animations**: Property cards animate into view when scrolling
- **Form Validation**: Client-side validation for the contact form

### 📧 Contact Form (contact.php)
- **Form Fields**: Name, Email, and Message inputs
- **PHP Processing**: Collects and displays submitted form data
- **Validation**: Server-side validation with error handling
- **User Feedback**: Success/error messages displayed to users
- **No Database**: Simple display of submitted data (as requested)

## File Structure
```
ImmoZen/
├── index.html          # Main homepage
├── contact.php         # Contact form page
├── style.css          # All styling and responsive design
├── script.js          # JavaScript functionality
└── README.md          # This file
```

## How to Run

### Prerequisites
- XAMPP (or any PHP server) installed and running
- Files placed in `htdocs/Immozen/` directory

### Steps
1. Start XAMPP Control Panel
2. Start Apache server
3. Open your browser and navigate to:
   - Homepage: `http://localhost/Immozen/`
   - Contact: `http://localhost/Immozen/contact.php`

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
