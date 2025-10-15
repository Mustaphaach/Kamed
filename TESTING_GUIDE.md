# 🧪 TESTING GUIDE - Transport Categories

## ✅ **WHAT TO TEST:**

---

## 🎯 **TEST 1: Admin Dashboard Categories**

### **Steps:**
1. Open browser: `http://localhost:8000/admin/login`
2. Login:
   - Email: `admin@kamed.com`
   - Password: `password123`
3. Click on **"Catégories"** in sidebar

### **Expected Results:**
✅ You should see **6 categories**:
- Lubrifiants (Blue - #144586)
- Batteries (Orange - #f59e0b)
- Liquides (Green - #10b981)
- **Carburant (Red - #ef4444)** ← NEW
- **Location (Purple - #8b5cf6)** ← NEW
- **Acier (Gray - #6b7280)** ← NEW

---

## 🎯 **TEST 2: Admin Dashboard Products**

### **Steps:**
1. From admin dashboard, click **"Produits"**
2. You should see **16 total products**

### **Filter by Category:**
- Click "Carburant" → Shows 3 products
- Click "Location" → Shows 3 products
- Click "Acier" → Shows 3 products

### **Expected Products:**

**Carburant (3):**
1. Transport Diesel
2. Transport Essence
3. Citerne de Carburant

**Location (3):**
1. Camion 3.5T (250 MAD/jour)
2. Semi-Remorque 40T (450 MAD/jour)
3. Fourgon Frigorifique (350 MAD/jour)

**Acier (3):**
1. Transport de Poutrelles
2. Transport de Tôles
3. Transport de Structures Métalliques

---

## 🎯 **TEST 3: Services Page Links**

### **Steps:**
1. Open: `http://localhost:8000/services`
2. You should see **6 service cards**
3. Click on **"Kamed Transport"** tab

### **Test Each Link:**

**Test Carburant:**
1. Click "En savoir plus" on Carburant card
2. Should redirect to: `/produits?category=carburant`
3. Should show 3 carburant products

**Test Location:**
1. Go back to services page
2. Click "En savoir plus" on Location card
3. Should redirect to: `/produits?category=location`
4. Should show 3 location products

**Test Acier:**
1. Go back to services page
2. Click "En savoir plus" on Acier card
3. Should redirect to: `/produits?category=acier`
4. Should show 3 acier products

---

## 🎯 **TEST 4: Kamed Transport Page**

### **Steps:**
1. Open: `http://localhost:8000/kamed-transport`
2. Scroll down to products section

### **Expected:**
✅ Should show **ONLY** transport products (9 products)
✅ Products from: Carburant, Location, Acier
✅ Should NOT show: Lubrifiants, Batteries, Liquides

---

## 🎯 **TEST 5: Kamed Distribution Page**

### **Steps:**
1. Open: `http://localhost:8000/kamed-distribution`
2. Scroll down to products section

### **Expected:**
✅ Should show **ONLY** distribution products (7 products)
✅ Products from: Lubrifiants, Batteries, Liquides
✅ Should NOT show: Carburant, Location, Acier

---

## 🎯 **TEST 6: Product Details Page**

### **Steps:**
1. From services page, click Carburant → "En savoir plus"
2. Click on "Transport Diesel" product
3. Should open product detail page

### **Expected:**
✅ Product name: Transport Diesel
✅ Category: Carburant
✅ Description visible
✅ "Related Products" shows other Carburant products

---

## 🎯 **TEST 7: Category Filtering**

### **Test URL Patterns:**

**By Slug (NEW):**
- `http://localhost:8000/produits?category=carburant` ✅
- `http://localhost:8000/produits?category=location` ✅
- `http://localhost:8000/produits?category=acier` ✅

**By ID (Still Works):**
- `http://localhost:8000/produits?category=4` (Carburant)
- `http://localhost:8000/produits?category=5` (Location)
- `http://localhost:8000/produits?category=6` (Acier)

---

## 🎯 **TEST 8: Admin Dashboard Statistics**

### **Steps:**
1. Go to: `http://localhost:8000/admin/dashboard`
2. Check statistics cards

### **Expected Stats:**
- **Total Categories:** 6
- **Total Products:** 16
- **Active Products:** 16
- **Total Actualités:** 3
- **Published Actualités:** 3

### **Check Charts:**
✅ Doughnut Chart should show 6 categories
✅ Each category with its product count

---

## 🎯 **TEST 9: Mobile Responsiveness**

### **Steps:**
1. Open services page
2. Resize browser to mobile size (375px)
3. Check if cards stack properly
4. Test tab switching

### **Expected:**
✅ Cards stack vertically on mobile
✅ Tabs still work
✅ Links still clickable
✅ Text remains readable

---

## 🎯 **TEST 10: Search & Filter**

### **Test Product Search:**
1. Go to: `http://localhost:8000/produits`
2. Search: "Transport"

### **Expected:**
Should show 5 products:
- Transport Diesel
- Transport Essence
- Transport de Poutrelles
- Transport de Tôles
- Transport de Structures Métalliques

---

## ✅ **CHECKLIST:**

- [ ] All 6 categories visible in admin
- [ ] All 16 products created
- [ ] Services page shows all 6 cards
- [ ] Carburant link works
- [ ] Location link works
- [ ] Acier link works
- [ ] Kamed Transport shows only transport products
- [ ] Kamed Distribution shows only distribution products
- [ ] Product details page works
- [ ] Category filtering by slug works
- [ ] Admin dashboard stats correct
- [ ] Mobile responsive
- [ ] Search functionality works

---

## 🐛 **COMMON ISSUES:**

### **Issue 1: Categories not showing**
**Solution:** Run `php artisan migrate:fresh --seed`

### **Issue 2: Links return 404**
**Solution:** Clear route cache:
```bash
php artisan route:clear
php artisan route:cache
```

### **Issue 3: Products not filtered**
**Solution:** Check if category slug is correct in URL

### **Issue 4: Images not loading**
**Solution:** Create storage link:
```bash
php artisan storage:link
```

---

## 📞 **QUICK LINKS:**

- Admin Dashboard: `http://localhost:8000/admin/dashboard`
- Services Page: `http://localhost:8000/services`
- Kamed Transport: `http://localhost:8000/kamed-transport`
- Kamed Distribution: `http://localhost:8000/kamed-distribution`
- Products: `http://localhost:8000/produits`

---

## 🎉 **SUCCESS CRITERIA:**

All tests pass ✅ = Categories fully integrated and working!
