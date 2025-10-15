# 📄 PDF DATASHEET UPLOAD - UPDATE

## ✅ PDF Upload Feature Added!

You can now **upload PDF files directly** in the admin panel instead of just entering URLs!

---

## 🎯 How It Works

### **Option 1: Upload PDF File** (Recommended)
1. Go to admin product form
2. In the **"Fiche Technique (PDF)"** section
3. Click **"Télécharger un Fichier PDF"**
4. Select your PDF file from your computer
5. The file will be automatically uploaded to `storage/datasheets/`
6. The download link will be automatically generated

### **Option 2: Enter URL**
1. If you have the PDF hosted elsewhere
2. Enter the URL in the **"URL de la Fiche Technique"** field
3. Example: `https://example.com/datasheets/product.pdf`

---

## 📂 File Storage

Uploaded PDF files are stored in:
```
storage/app/public/datasheets/
```

And accessed via:
```
http://localhost:8000/storage/datasheets/[filename].pdf
```

---

## 🎨 Admin Form Features

### **Visual Layout:**
```
╔══════════════════════════════════════════════════════════╗
║            FICHE TECHNIQUE (PDF)                         ║
╠══════════════════════════════════════════════════════════╣
║  📤 Télécharger un Fichier PDF                          ║
║  [Choose File] _____________________                     ║
║  Téléchargez le fichier PDF de la fiche technique       ║
║                                                          ║
║  ─────────────────── OU ───────────────────             ║
║                                                          ║
║  🔗 URL de la Fiche Technique                           ║
║  [https://example.com/datasheet.pdf____________]        ║
║  Ou entrez l'URL d'un PDF hébergé ailleurs              ║
║                                                          ║
║  ℹ️ Conseil: Si vous téléchargez un fichier PDF,       ║
║     il sera automatiquement stocké sur votre serveur.   ║
║     Sinon, vous pouvez entrer une URL externe.          ║
╚══════════════════════════════════════════════════════════╝
```

---

## 💾 What Was Updated

### **1. Admin Form** (`resources/views/admin/products/create.blade.php`)
- ✅ Added PDF file upload input
- ✅ Added "OR" divider between upload and URL
- ✅ Added helpful tips
- ✅ Beautiful UI with icons

### **2. ProductController** (`app/Http/Controllers/Admin/ProductController.php`)
**Store Method:**
```php
// Handle datasheet PDF file upload (priority over URL)
if ($request->hasFile('datasheet_file')) {
    $pdfPath = $request->file('datasheet_file')->store('datasheets', 'public');
    $validated['datasheet_url'] = asset('storage/' . $pdfPath);
}
```

**Update Method:**
```php
// Handle datasheet PDF file upload (priority over URL)
if ($request->hasFile('datasheet_file')) {
    // Delete old datasheet if it exists and is stored locally
    if ($product->datasheet_url && str_contains($product->datasheet_url, 'storage/datasheets')) {
        $oldPath = str_replace(asset('storage/'), '', $product->datasheet_url);
        \Storage::disk('public')->delete($oldPath);
    }
    
    $pdfPath = $request->file('datasheet_file')->store('datasheets', 'public');
    $validated['datasheet_url'] = asset('storage/' . $pdfPath);
}
```

### **3. Validation Rules**
```php
'datasheet_file' => 'nullable|file|mimes:pdf|max:10240',
```
- Accepts only PDF files
- Max size: 10MB (10240 KB)
- Optional field

---

## 🎯 Priority System

**If BOTH file and URL are provided:**
- ✅ **File upload takes priority**
- The uploaded file will be used
- The URL field will be ignored

**Logic:**
```
User uploads PDF file?
  ├─ YES → Store file, generate URL from file path
  └─ NO → Use URL from input field (if provided)
```

---

## 🔧 Usage Examples

### **Example 1: Upload PDF**
1. Create/Edit product
2. Upload PDF file: `brake-fluid-dot4-datasheet.pdf`
3. System stores it: `storage/datasheets/xyz123.pdf`
4. Generated URL: `http://localhost:8000/storage/datasheets/xyz123.pdf`
5. Button displays: "📄 Télécharger la Fiche Technique"

### **Example 2: Use External URL**
1. Create/Edit product
2. Leave file upload empty
3. Enter URL: `https://example.com/files/product-sheet.pdf`
4. System uses external URL
5. Button displays: "📄 Télécharger la Fiche Technique"

---

## 🎨 Product Detail Page

The download button on the product detail page works automatically:

```html
@if($product->datasheet_url)
    <div class="download-section">
        <a href="{{ $product->datasheet_url }}" 
           class="download-btn" 
           download 
           target="_blank">
            📄 Télécharger la Fiche Technique
        </a>
    </div>
@endif
```

**Features:**
- ✅ Shows only if PDF is available
- ✅ Works with uploaded files
- ✅ Works with external URLs
- ✅ Opens in new tab
- ✅ Triggers download
- ✅ Beautiful button design

---

## 📁 File Management

### **Automatic Cleanup:**
When editing a product with an uploaded PDF:
- Old PDF is automatically deleted when uploading new one
- Only deletes locally stored files (in `storage/datasheets/`)
- External URLs are not affected

### **Storage Structure:**
```
storage/
└── app/
    └── public/
        └── datasheets/
            ├── abc123xyz.pdf
            ├── def456uvw.pdf
            └── ghi789rst.pdf
```

---

## 🔒 Security Features

### **File Validation:**
- ✅ Only PDF files accepted (`.pdf`)
- ✅ MIME type validation
- ✅ Maximum size: 10MB
- ✅ Laravel's built-in file validation

### **Storage Security:**
- ✅ Files stored in Laravel's storage
- ✅ Public access via `/storage` symlink
- ✅ No direct filesystem access

---

## 🧪 Testing

### **Test PDF Upload:**
1. Go to: `http://localhost:8000/admin/products/create`
2. Fill in basic product info
3. Scroll to "Fiche Technique (PDF)" section
4. Click "Choose File" under "📤 Télécharger un Fichier PDF"
5. Select a PDF file (max 10MB)
6. Fill in other required fields
7. Click "Créer le Produit"
8. Visit product detail page
9. Verify "📄 Télécharger la Fiche Technique" button appears
10. Click button - PDF should download/open

### **Test External URL:**
1. Go to: `http://localhost:8000/admin/products/create`
2. Fill in basic product info
3. Scroll to "Fiche Technique (PDF)" section
4. Leave file upload empty
5. Enter URL: `https://example.com/sample.pdf`
6. Fill in other required fields
7. Click "Créer le Produit"
8. Visit product detail page
9. Verify button appears
10. Click button - external PDF should open

---

## 💡 Tips

### **Best Practices:**
- ✅ **Upload files directly** - Better performance, no external dependencies
- ✅ **Name PDFs descriptively** - Before uploading (e.g., `dot4-brake-fluid-specs.pdf`)
- ✅ **Keep files under 5MB** - For faster downloads
- ✅ **Use external URLs** - Only for files hosted on CDN or other services

### **File Naming:**
Laravel automatically generates unique filenames:
```
Original: brake-fluid-datasheet.pdf
Stored as: abc123xyz456.pdf
```

---

## 🎉 Summary

### **What You Can Do Now:**

✅ **Upload PDF files** directly in admin panel
✅ **Store PDFs** on your server automatically
✅ **OR use external URLs** if preferred
✅ **Automatic cleanup** when replacing files
✅ **Secure validation** (PDF only, max 10MB)
✅ **Beautiful UI** with clear options
✅ **Works perfectly** with product detail page

---

## 🚀 Ready to Use!

The PDF upload feature is **complete and ready**!

Try uploading a product datasheet now:
1. Create a new product
2. Upload a PDF file
3. View the product page
4. Click the download button
5. Enjoy! ✨

---

**Status:** ✅ COMPLETE
**Date:** October 11, 2025
**Feature:** PDF Datasheet Upload
