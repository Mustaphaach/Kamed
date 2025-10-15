# Contact Page - Modern Design Update ✅

## 🎉 What's New

The **Contact page** has been completely redesigned to match the modern style of your Distribution and Transport pages!

---

## ✨ New Features

### **1. Hero Section** 🎯
- Full-width gradient background (#144586)
- Large, bold "Contactez-Nous" title
- Animated floating background elements
- GSAP fade-in animations

### **2. Contact Info Cards** 📇
- 3 modern card layout:
  - **Address Card** 📍
  - **Phone Card** ☎️
  - **Email Card** ✉️
- Gradient circular icons
- Hover effects (lift + shadow)
- Scroll-triggered animations

### **3. Main Contact Section** 📋

#### **Left Column:**
- **"Parlons Ensemble" card** with detailed info
- Contact details with icons:
  - Office location
  - Business hours
- **Social Media card** with gradient background:
  - Facebook
  - LinkedIn
  - Instagram
  - TikTok
- Hover effects on all elements

#### **Right Column:**
- **Modern contact form** with:
  - Name (with user icon)
  - Email (with envelope icon)
  - Phone (with phone icon)
  - Company/Society field
  - **Subject dropdown** (Distribution, Transport, Devis, etc.)
  - Message textarea (5 rows)
  - Gradient submit button with plane icon
- Focus effects on all inputs
- Modern border styling
- Slide-in animation from right

### **4. Map Section** 🗺️
- Full-width Google Maps iframe
- Rounded corners (border-radius: 24px)
- Scale-in animation
- Shadow effects
- Header with section divider

### **5. CTA Section** 🚀
- Gradient background matching hero
- "Prêt à démarrer votre projet ?" heading
- Two action buttons:
  - **Call button** (white background)
  - **Email button** (transparent with border)
- Hover scale effects
- Animated background circles

---

## 🎨 Design Elements

### **Color Scheme:**
```css
Primary Blue: #144586
Hover Blue: #0d3461
Light Blue: #1a5aa8
Secondary Beige: #b6b4ad
White: #ffffff
Gray Background: from-gray-50 to-white
Text Gray: #6b7280
```

### **Typography:**
```
Hero Title: 5xl-7xl (responsive)
Section Titles: 5xl (extrabold)
Card Titles: 2xl-3xl (bold)
Body Text: lg-xl
Labels: sm (semibold)
```

### **Spacing:**
```
Section Padding: py-24 (96px top/bottom)
Container: max-w-7xl with responsive padding
Card Padding: p-8 to p-10
Gap between elements: gap-6 to gap-16
```

### **Rounded Corners:**
```
Cards: rounded-2xl (16px)
Map: rounded-3xl (24px)
Inputs: rounded-xl (12px)
Buttons: rounded-xl (12px)
Icons: rounded-full (circular)
```

### **Shadows:**
```
Cards: shadow-xl
Hover: shadow-2xl with custom colors
Buttons: shadow-lg
```

---

## 🎬 Animations

### **GSAP Scroll Animations:**

1. **Hero Title** - Slides down from top
2. **Hero Subtitle** - Slides up from bottom
3. **Contact Cards** - Fade in with stagger effect
4. **Left Column** - Slides in from left
5. **Right Column (Form)** - Slides in from right
6. **Map Header** - Fades in with upward motion
7. **Map Container** - Scales up from 90%
8. **CTA Section** - Fades in with upward motion

### **Hover Effects:**

- **Cards**: Lift up + increased shadow
- **Social Icons**: Lift + scale 1.1
- **Form Inputs**: Lift + focus shadow
- **Buttons**: Lift + gradient change + shadow
- **Info Boxes**: Background overlay fade-in

### **Floating Animation:**
```css
Background circles float up/down over 6 seconds
Infinite loop with ease-in-out timing
```

---

## 📱 Responsive Design

### **Desktop (> 768px):**
- 2-column layout (Info left, Form right)
- 3-column contact cards
- Full-size social icons
- Side-by-side CTA buttons

### **Tablet (768px):**
- Stacked layout
- 2-3 column cards
- Medium social icons
- Stacked CTA buttons

### **Mobile (< 768px):**
- Single column layout
- Stacked contact cards
- Compact form (2-column grid for name/email)
- Stacked CTA buttons
- Reduced padding and font sizes

---

## 📋 Form Fields

### **Fields Included:**

1. **Nom complet** (Full Name)
   - Text input
   - Required field
   - User icon

2. **Email**
   - Email input
   - Required field
   - Envelope icon
   - Email validation

3. **Téléphone** (Phone)
   - Tel input
   - Required field
   - Phone icon
   - Format: +212 6XXXXXXXX

4. **Société** (Company)
   - Text input
   - Optional field
   - Building icon

5. **Sujet** (Subject)
   - Dropdown select
   - Required field
   - Tag icon
   - Options:
     - Distribution
     - Transport
     - Demande de devis
     - Partenariat
     - Autre

6. **Message**
   - Textarea (5 rows)
   - Required field
   - Comment icon
   - Non-resizable

### **Submit Button:**
- Full width
- Gradient background
- White text
- Paper plane icon
- Hover effects (lift + shadow + darker gradient)

---

## 🗺️ Google Maps Integration

### **Map Details:**
```
Location: N1, Belfaa, Morocco
Latitude: 30.05052387492049
Longitude: -9.56706782435453
Width: 100%
Height: 500px
Border: None
Border Radius: 24px (rounded-3xl)
Loading: Lazy
```

### **Map Features:**
- Embedded Google Maps iframe
- Allows fullscreen
- French language
- Marker at exact location
- Zoom enabled
- Street view available

---

## 📞 Contact Information

### **Address:**
```
N1, Belfaa
Maroc
```

### **Phone:**
```
+212 50000000
```

### **Email:**
```
contact@kamedgroupe.com
```

### **Business Hours:**
```
Lundi - Vendredi: 8h00 - 18h00
Samedi: 9h00 - 13h00
Dimanche: Fermé
```

### **Social Media:**
- Facebook
- LinkedIn
- Instagram
- TikTok

---

## 🎯 Call-to-Action Buttons

### **CTA Section Buttons:**

**1. Call Button**
```html
Phone: +212 50000000
Style: White bg, blue text
Icon: Phone alt
Hover: Beige bg, white text
```

**2. Email Button**
```html
Email: contact@kamedgroupe.com
Style: Transparent, white border
Icon: Envelope
Hover: White bg, blue text
```

---

## 💻 Technical Implementation

### **Dependencies:**
```html
GSAP 3.12.5
ScrollTrigger plugin
Font Awesome 6.5.1
Tailwind CSS 3
Laravel Vite
```

### **CSS Classes Added:**
```css
.hero-gradient - Gradient background
.section-divider - Horizontal line
.contact-card - Card with hover effects
.form-input - Input with focus effects
.social-icon - Social media icon
.animate-float - Floating animation
.btn-primary-custom - Gradient button
.info-box - Info card with overlay
```

### **GSAP Triggers:**
```javascript
data-gsap="hero-title"
data-gsap="hero-subtitle"
data-gsap="contact-cards"
data-gsap="contact-info"
data-gsap="contact-form"
data-gsap="map-header"
data-gsap="map-container"
data-gsap="cta-section"
```

---

## 🚀 Performance

### **Optimizations:**
✅ Lazy loading for Google Maps  
✅ Hardware-accelerated animations (transform, opacity)  
✅ Efficient GSAP ScrollTrigger  
✅ CDN-loaded libraries  
✅ Optimized gradient backgrounds  
✅ No layout shifts  

### **Load Times:**
- GSAP: ~50KB
- Font Awesome: ~80KB
- Google Maps: On-demand
- Total: Fast & smooth

---

## 🎨 Icon Usage

### **Font Awesome Icons:**

**Contact Cards:**
- `fa-map-marker-alt` - Address
- `fa-phone-alt` - Phone
- `fa-envelope` - Email

**Form Labels:**
- `fa-user` - Name
- `fa-envelope` - Email
- `fa-phone` - Phone
- `fa-building` - Company
- `fa-tag` - Subject
- `fa-comment-dots` - Message

**Info Section:**
- `fa-map-marker-alt` - Location
- `fa-clock` - Hours

**Social Media:**
- `fab fa-facebook-f` - Facebook
- `fab fa-linkedin-in` - LinkedIn
- `fab fa-instagram` - Instagram
- `fab fa-tiktok` - TikTok

**Buttons:**
- `fa-paper-plane` - Submit
- `fa-phone-alt` - Call
- `fa-envelope` - Email

---

## 📝 Code Structure

### **File:** `contact.blade.php`

**Sections:**
1. **Header & Dependencies** (Lines 1-50)
2. **Custom Styles** (Lines 15-90)
3. **Hero Section** (Lines 92-115)
4. **Contact Info Cards** (Lines 117-155)
5. **Main Contact Section** (Lines 157-300)
   - Left Column: Info & Social (Lines 160-230)
   - Right Column: Form (Lines 232-295)
6. **Map Section** (Lines 302-325)
7. **CTA Section** (Lines 327-365)
8. **GSAP Scripts** (Lines 367-440)
9. **Footer** (Lines 442-443)

---

## 🔧 Customization

### **To Change Contact Info:**

Edit lines ~120-150:
```php
<p class="text-gray-600 text-lg">N1, Belfaa<br>Maroc</p>
<p class="text-gray-600 text-lg">+212 50000000</p>
<p class="text-gray-600 text-lg">contact@kamedgroupe.com</p>
```

### **To Change Business Hours:**

Edit lines ~195-200:
```php
<p class="text-gray-600">Lun - Ven: 8h00 - 18h00<br>Sam: 9h00 - 13h00</p>
```

### **To Add Form Options:**

Edit lines ~270-280:
```html
<option value="new-option">New Option</option>
```

### **To Change Map Location:**

Edit line ~320:
```html
src="https://www.google.com/maps/embed?pb=..."
```

---

## ✅ Testing Checklist

Visit the page:
```
http://localhost:8000/contact
```

**Test these features:**

- [ ] Hero section displays with gradient
- [ ] Title animates on page load
- [ ] Contact cards appear with stagger effect
- [ ] Info section slides in from left
- [ ] Form slides in from right
- [ ] All form fields are functional
- [ ] Subject dropdown has all options
- [ ] Social icons have hover effects
- [ ] Map loads correctly
- [ ] Map is interactive (zoom, pan)
- [ ] CTA buttons work (call, email)
- [ ] CTA buttons have hover effects
- [ ] Page is responsive on mobile
- [ ] No console errors
- [ ] All animations smooth

---

## 🎉 Summary

The Contact page now has:

✅ Modern hero section with gradient  
✅ 3 contact info cards with icons  
✅ Enhanced contact form with icons  
✅ Social media section with gradient  
✅ Interactive Google Maps  
✅ Powerful CTA section  
✅ GSAP scroll animations  
✅ Hover effects everywhere  
✅ Fully responsive design  
✅ Consistent with Distribution/Transport pages  

**Ready to receive customer inquiries!** 🚀

---

**File:** `resources/views/contact.blade.php`  
**Lines:** ~445 total  
**Last Updated:** October 9, 2025  
**Status:** ✅ Complete & Modern
