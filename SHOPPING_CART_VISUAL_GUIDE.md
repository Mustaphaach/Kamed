# 🎯 QUICK USER GUIDE - Shopping Cart

## 📱 **WHAT YOU'LL SEE:**

### **1. HEADER WITH CART ICON** (When Logged In)

```
┌────────────────────────────────────────────────────────────────┐
│  [KAMED Logo]    [Menu Items]         🛒(3)  [User Menu ▼]    │
└────────────────────────────────────────────────────────────────┘
                                          ↑
                              Cart icon with item count badge
```

**After Login, you'll see:**
- Shopping cart icon 🛒
- Red badge with number of items
- Cart count updates when you add products
- Click to view your cart

---

### **2. PRODUCT PAGE - ADD TO CART**

```
┌─────────────────────────────────────────────────────┐
│  Product Image                                       │
│                                                       │
│  Product Name                                        │
│  €29.99                                              │
│                                                       │
│  Quantity: [ - ]  [1]  [ + ]                        │
│                                                       │
│  [🛒 Ajouter au Panier]  ← Click here!             │
│                                                       │
│  ✅ Stock disponible: 50                            │
└─────────────────────────────────────────────────────┘
```

**When you click "Add to Cart":**
- Button shows "✅ Ajouté!"
- Turns green
- Cart badge updates
- After 2 seconds, returns to normal

---

### **3. SHOPPING CART PAGE** (`/cart`)

```
┌─────────────────────────────────────────────────────────────────┐
│  🛒 Mon Panier                                                  │
│  3 article(s) dans votre panier                                 │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌───────────────────────────────┐  ┌─────────────────────┐   │
│  │ [IMG] Product 1               │  │ Résumé commande     │   │
│  │       €25.00 x 2 = €50.00     │  │                     │   │
│  │       [ - ] [2] [ + ] [✓]     │  │ Sous-total: €75.00  │   │
│  │       [🗑️ Retirer]            │  │ TVA (20%): €15.00   │   │
│  │                               │  │ ─────────────────   │   │
│  │ [IMG] Product 2               │  │ Total: €90.00       │   │
│  │       €25.00 x 1 = €25.00     │  │                     │   │
│  │       [ - ] [1] [ + ] [✓]     │  │ [Passer commande]   │   │
│  │       [🗑️ Retirer]            │  │                     │   │
│  └───────────────────────────────┘  │ [Continuer achats]  │   │
│                                      └─────────────────────┘   │
│  [🗑️ Vider le panier]                                         │
└─────────────────────────────────────────────────────────────────┘
```

**Features:**
- See all items with images
- Update quantities
- Remove items individually
- See live price calculations
- Clear entire cart
- Continue shopping
- Proceed to checkout

---

### **4. CHECKOUT PAGE** (`/orders/checkout`)

```
┌─────────────────────────────────────────────────────────────────┐
│  ✅ Finaliser la commande                                       │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Informations client          │  Récapitulatif                   │
│  ─────────────────────       │  ────────────────                │
│  Nom: [____________]          │  Sous-total: €75.00             │
│  Email: [__________]          │  TVA: €15.00                    │
│  Téléphone: [______]          │  Total: €90.00                  │
│  Adresse: [________]          │                                  │
│           [________]          │  [✅ Confirmer commande]        │
│  Notes: [__________]          │                                  │
│                               │  [← Retour au panier]           │
│  Articles commandés (3)       │                                  │
│  ───────────────────          │  🔒 Paiement sécurisé           │
│  [IMG] Product 1 x2 €50.00    │  🚚 Livraison 2-3 jours        │
│  [IMG] Product 2 x1 €25.00    │  📞 Support 24/7                │
└─────────────────────────────────────────────────────────────────┘
```

**Information Pre-filled:**
- Your name (from account)
- Your email
- Your phone (if set)

**You need to add:**
- Shipping address
- Any special notes

---

### **5. ORDER CONFIRMATION** (`/orders/{order}/confirmation`)

```
┌─────────────────────────────────────────────────────────────────┐
│                          ✅                                      │
│                                                                   │
│              Commande Confirmée!                                 │
│         Merci pour votre commande                                │
│                                                                   │
│         Numéro: ORD-67890ABCDEF                                  │
│                                                                   │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Détails de la commande                                          │
│  ─────────────────────                                           │
│                                                                   │
│  Client: John Doe                  Livraison:                    │
│  Email: john@email.com             123 Main Street               │
│  Tél: +216 XX XXX XXX              Tunis, 1000                   │
│                                                                   │
│  Articles commandés:                                              │
│  ─ Product 1 (x2) ............ €50.00                           │
│  ─ Product 2 (x1) ............ €25.00                           │
│                                                                   │
│  Sous-total .................. €75.00                            │
│  TVA (20%) ................... €15.00                            │
│  ─────────────────────────────────                               │
│  TOTAL ....................... €90.00                            │
│                                                                   │
│  [📄 Télécharger PDF]  [📋 Mes Commandes]  [🛍️ Achats]        │
└─────────────────────────────────────────────────────────────────┘
```

**What you can do:**
- Download PDF invoice/devis
- View all your orders
- Continue shopping

---

### **6. MY ORDERS PAGE** (`/orders`)

```
┌─────────────────────────────────────────────────────────────────┐
│  🛍️ Mes Commandes                                               │
│  Historique de vos commandes et devis                           │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌─────────────────────────────────────────────────────────┐   │
│  │ ORD-67890ABCDEF        [🟡 En attente]                  │   │
│  │ 11/10/2025 à 14:30                                       │   │
│  │                                                           │   │
│  │ 3 article(s)                                             │   │
│  │ €90.00                                                   │   │
│  │                                                           │   │
│  │ [👁️ Détails] [📄 PDF] [❌ Annuler]                      │   │
│  └─────────────────────────────────────────────────────────┘   │
│                                                                   │
│  ┌─────────────────────────────────────────────────────────┐   │
│  │ ORD-12345GHIJKL        [🔵 Confirmé]                    │   │
│  │ 10/10/2025 à 10:15                                       │   │
│  │                                                           │   │
│  │ 2 article(s)                                             │   │
│  │ €65.00                                                   │   │
│  │                                                           │   │
│  │ [👁️ Détails] [📄 PDF]                                   │   │
│  └─────────────────────────────────────────────────────────┘   │
│                                                                   │
│  ┌─────────────────────────────────────────────────────────┐   │
│  │ ORD-98765MNOPQR        [🟢 Terminé]                     │   │
│  │ 05/10/2025 à 09:00                                       │   │
│  │                                                           │   │
│  │ 5 article(s)                                             │   │
│  │ €150.00                                                  │   │
│  │                                                           │   │
│  │ [👁️ Détails] [📄 PDF]                                   │   │
│  └─────────────────────────────────────────────────────────┘   │
│                                                                   │
│  [← Previous]  [1] [2] [3]  [Next →]                            │
└─────────────────────────────────────────────────────────────────┘
```

**Order Status Colors:**
- 🟡 **En attente** (Pending) - Yellow
- 🔵 **Confirmé** (Confirmed) - Blue
- 🟣 **En traitement** (Processing) - Purple
- 🟢 **Terminé** (Completed) - Green
- 🔴 **Annulé** (Cancelled) - Red

**Actions:**
- View details
- Download PDF
- Cancel (only pending orders)

---

### **7. PDF INVOICE/DEVIS**

```
┌─────────────────────────────────────────────────────────────────┐
│                                                                   │
│           DEVIS / FACTURE PROFORMA                               │
│           N° ORD-67890ABCDEF                                     │
│           Date: 11/10/2025                                       │
│                                                                   │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  KAMED GROUPE              CLIENT                                │
│  Transport & Distribution  John Doe                              │
│  [Address]                 john@email.com                        │
│  [Phone]                   +216 XX XXX XXX                       │
│  contact@kamed.tn          123 Main Street, Tunis               │
│                                                                   │
│  Statut: [En attente]                                            │
│                                                                   │
│  ┌────────────────────────────────────────────────────────┐    │
│  │ PRODUIT           │ PRIX UNIT │ QTÉ │ TOTAL           │    │
│  ├────────────────────────────────────────────────────────┤    │
│  │ Product 1         │ €25.00    │ 2   │ €50.00          │    │
│  │ Product 2         │ €25.00    │ 1   │ €25.00          │    │
│  └────────────────────────────────────────────────────────┘    │
│                                                                   │
│                              Sous-total HT: €75.00               │
│                              TVA (20%):     €15.00               │
│                              ─────────────────────               │
│                              TOTAL TTC:     €90.00               │
│                                                                   │
│  Conditions de paiement: Paiement à la livraison                │
│  Délai de livraison: 2-3 jours ouvrables                        │
│  Validité du devis: 30 jours                                    │
│                                                                   │
│  ─────────────────────────────────────────────────────────      │
│  KAMED GROUPE - Transport & Distribution                        │
│  Merci de votre confiance | www.kamed.tn                        │
└─────────────────────────────────────────────────────────────────┘
```

**PDF Features:**
- Professional layout
- Company branding
- Complete order details
- Itemized list
- Tax breakdown
- Payment terms
- Auto-download with filename: `devis-ORD-XXXXX.pdf`

---

## 🎯 **COMPLETE USER FLOW:**

```
1. Login → 2. Browse Products → 3. Add to Cart → 4. View Cart → 
5. Checkout → 6. Confirm Order → 7. Download PDF → 8. Track Orders
```

---

## ✅ **EVERYTHING WORKS!**

Just:
1. **Login:** `http://localhost:8000/login`
2. **Browse:** `http://localhost:8000/produits`
3. **Add to cart** on any product
4. **See cart icon** update in header
5. **Click cart icon** or go to `/cart`
6. **Checkout** and enter shipping info
7. **Confirm** and get your order number
8. **Download PDF** devis
9. **Track** in "Mes Commandes"

**Enjoy your new shopping cart system! 🎉**
