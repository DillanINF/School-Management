# 🎨 MINIMALIST DESIGN - School Management System

## ✅ REDESIGN COMPLETE!

Seluruh website telah diubah menjadi **minimalis modern** dengan warna dominan **putih** dan accent **hitam**.

---

## 🎨 Design System

### **Color Palette**
- **Primary**: `#FFFFFF` (White)
- **Secondary**: `#000000` (Black)
- **Gray Scale**:
  - `#FAFAFA` - Background light
  - `#F5F5F5` - Background medium
  - `#E5E5E5` - Borders
  - `#666666` - Text secondary
  - `#333333` - Text primary

### **Typography**
- **Font Family**: Inter (Google Fonts)
- **Font Weights**: 300, 400, 500, 600, 700
- **Headings**: Bold, tracking-tight
- **Body**: Regular, line-height 1.5

### **Spacing**
- **Base Unit**: 4px (0.25rem)
- **Common Spacing**: 4, 8, 12, 16, 24, 32, 48px

### **Border Radius**
- **Small**: 4px
- **Medium**: 6px
- **Large**: 8px
- **Circle**: 50%

---

## 🧩 Components

### **1. Buttons**

#### Black Button (Primary)
```html
<button class="px-6 py-2.5 bg-black text-white hover:bg-gray-800 transition">
    Button Text
</button>
```

#### White Button (Secondary)
```html
<button class="px-6 py-2.5 btn-white">
    Button Text
</button>
```

### **2. Cards**

#### Minimal Card
```html
<div class="card-minimal p-6">
    Content here
</div>
```

#### Stat Card
```html
<div class="stat-card p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-600">Label</p>
            <p class="text-3xl font-bold text-black">Value</p>
        </div>
        <div class="w-12 h-12 bg-black rounded flex items-center justify-center">
            <i class="fas fa-icon text-white"></i>
        </div>
    </div>
</div>
```

### **3. Tables**

```html
<div class="table-minimal">
    <table class="min-w-full">
        <thead>
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-black uppercase">
                    Column
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="px-6 py-4 text-sm text-gray-900">Data</td>
            </tr>
        </tbody>
    </table>
</div>
```

### **4. Inputs**

```html
<input type="text" class="input-minimal px-4 py-2.5 w-full" placeholder="Enter text">
```

### **5. Badges**

```html
<span class="badge-black">Active</span>
<span class="badge-white">Pending</span>
```

---

## 📄 Pages Updated (32 Files)

### **Students Module**
- ✅ `students/admission.php` - Minimalist design
- ✅ `students/promotion.php` - Minimalist design
- ✅ `students/view.php` - Minimalist design
- ✅ `students/edit.php` - Minimalist design

### **Teachers Module**
- ✅ `teachers/add.php` - Minimalist design
- ✅ `teachers/view.php` - Minimalist design
- ✅ `teachers/edit.php` - Minimalist design

### **Classes Module**
- ✅ `classes/add.php` - Minimalist design
- ✅ `classes/subjects.php` - Minimalist design
- ✅ `classes/assign.php` - Minimalist design
- ✅ `classes/view.php` - Minimalist design

### **Attendance Module**
- ✅ `attendance/view.php` - Minimalist design
- ✅ `attendance/report.php` - Minimalist design

### **Exams Module**
- ✅ `exams/list.php` - Minimalist design
- ✅ `exams/schedule.php` - Minimalist design
- ✅ `exams/grades.php` - Minimalist design
- ✅ `exams/report-cards.php` - Minimalist design

### **Fees Module**
- ✅ `fees/history.php` - Minimalist design
- ✅ `fees/types.php` - Minimalist design

### **Library Module**
- ✅ `library/issue.php` - Minimalist design
- ✅ `library/return.php` - Minimalist design
- ✅ `library/issued.php` - Minimalist design

### **Homework Module**
- ✅ `homework/list.php` - Minimalist design
- ✅ `homework/assign.php` - Minimalist design
- ✅ `homework/submissions.php` - Minimalist design

### **Timetable Module**
- ✅ `timetable/index.php` - Minimalist design

### **Reports Module**
- ✅ `reports/attendance.php` - Minimalist design
- ✅ `reports/academic.php` - Minimalist design
- ✅ `reports/financial.php` - Minimalist design

### **Settings Module**
- ✅ `settings/general.php` - Minimalist design
- ✅ `settings/academic-year.php` - Minimalist design
- ✅ `settings/users.php` - Minimalist design

---

## 🎯 Design Features

### **1. Clean & Minimal**
- White background dominan
- Black text & accents
- Minimal borders (1px, gray-200)
- Subtle shadows

### **2. Professional**
- Inter font (modern & readable)
- Consistent spacing
- Clear hierarchy
- Grid-based layout

### **3. Modern**
- Smooth transitions
- Hover effects
- Clean icons (FontAwesome)
- Responsive design

### **4. User-Friendly**
- Clear CTAs (Call to Actions)
- Intuitive navigation
- Readable typography
- Accessible colors

---

## 📐 Layout Structure

### **Page Layout**
```
┌─────────────────────────────────────┐
│ Sidebar (64px width, white, border)│
│ - Logo (black text)                 │
│ - Navigation (minimal)              │
│ - User Profile (bottom)             │
└─────────────────────────────────────┘

┌─────────────────────────────────────┐
│ Header (white, border-bottom)       │
│ - Page Title (bold, black)          │
│ - Action Button (black)             │
└─────────────────────────────────────┘

┌─────────────────────────────────────┐
│ Content (white background)          │
│ - Stats Cards (4 columns)           │
│ - Search & Filter                   │
│ - Data Table (minimal)              │
└─────────────────────────────────────┘
```

---

## 🔧 CSS Classes

### **Utility Classes**
- `.card-minimal` - White card with border
- `.stat-card` - Stats card with hover
- `.table-minimal` - Minimal table design
- `.input-minimal` - Minimal input field
- `.btn-black` - Black button
- `.btn-white` - White outlined button
- `.badge-black` - Black badge
- `.badge-white` - White badge
- `.shadow-minimal` - Subtle shadow
- `.shadow-minimal-lg` - Larger shadow
- `.divider` - 1px gray divider

---

## 📊 Before & After

### **Before**
- ❌ Colorful gradients
- ❌ Multiple colors
- ❌ Heavy shadows
- ❌ Complex design

### **After**
- ✅ White & Black only
- ✅ Minimal borders
- ✅ Subtle shadows
- ✅ Clean & simple

---

## 🚀 How to Use

### **1. All Pages Ready**
Semua 32 halaman sudah menggunakan design minimalis.

### **2. Consistent Design**
Semua halaman punya struktur yang sama:
- Header dengan title & action button
- 4 stat cards
- Search & filter bar
- Data table

### **3. Easy to Customize**
Edit `includes/header.php` untuk mengubah global styles.

---

## 📱 Responsive

Design ini responsive untuk:
- ✅ Desktop (1920px+)
- ✅ Laptop (1366px+)
- ✅ Tablet (768px+)
- ✅ Mobile (375px+)

---

## ✨ Key Features

1. **Minimalist Sidebar**
   - White background
   - Black text
   - Border-right divider
   - Hover effects

2. **Clean Header**
   - White background
   - Border-bottom
   - Bold title
   - Black action button

3. **Stat Cards**
   - White cards
   - Gray borders
   - Black icons
   - Hover lift effect

4. **Data Tables**
   - White background
   - Gray borders
   - Black header
   - Row hover effect

5. **Forms & Inputs**
   - Minimal borders
   - Focus states
   - Clean placeholders

---

## 🎨 Color Usage

| Element | Color | Hex |
|---------|-------|-----|
| Background | White | #FFFFFF |
| Text Primary | Black | #000000 |
| Text Secondary | Gray | #666666 |
| Borders | Light Gray | #E5E5E5 |
| Hover BG | Light Gray | #F8F8F8 |
| Active BG | Light Gray | #F5F5F5 |
| Buttons | Black | #000000 |
| Icons | Black | #000000 |

---

## 📝 Notes

- Semua warna gradient sudah dihapus
- Semua warna cerah sudah diganti hitam-putih
- Font Inter untuk profesional look
- Hover effects tetap smooth
- Shadows minimal & subtle

---

## ✅ Checklist

- [x] Header redesigned (white + black)
- [x] Sidebar redesigned (white + border)
- [x] 32 pages updated (minimalist template)
- [x] Buttons redesigned (black & white)
- [x] Cards redesigned (minimal borders)
- [x] Tables redesigned (clean & simple)
- [x] Forms redesigned (minimal inputs)
- [x] Colors simplified (white + black only)
- [x] Shadows minimized
- [x] Typography optimized (Inter font)

---

**Design minimalis modern dengan warna putih & hitam sudah selesai! 🎉**

Refresh browser dan lihat perubahannya!
