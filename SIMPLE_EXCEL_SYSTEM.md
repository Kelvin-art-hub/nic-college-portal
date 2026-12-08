# NIC Portal - Simple Excel Data System

## 🎯 How It Works (Simple Version)

### For Users:
1. User fills form on `index.html`
2. Click "Submit & Get Guidance"
3. Data saved ✅

### For Admin:
1. Open `download-data.html`
2. Enter password: `admin123`
3. Click "Download All Data" button
4. Get Excel file (CSV)
5. Open in Excel
6. Done! 📊

---

## 📁 Files Structure

```
Your Website:
├─ index.html (main portal)
├─ download-data.html (admin download page)
├─ user-data-handler.js (form handling)
├─ api/
│  ├─ save-inquiry.php (saves user data)
│  └─ download-all.php (lets admin download)
└─ inquiries/ (folder with CSV files - auto-created)
   ├─ all_inquiries.csv (master file)
   └─ inquiries_2024-12-20.csv (daily files)
```

---

## 🌐 Online Setup (For Publishing)

### Upload These Files to Your Server:
1. `index.html`
2. `download-data.html`
3. `user-data-handler.js`
4. `api/save-inquiry.php`
5. `api/download-all.php`

### That's It! No database needed!

---

## 🔄 Data Flow

```
User fills form
      ↓
Submits inquiry
      ↓
Data saved to CSV file
      ↓
Admin opens download-data.html
      ↓
Enters password: admin123
      ↓
Clicks "Download All Data"
      ↓
Gets Excel file (CSV)
      ↓
Opens in Excel/Google Sheets
      ↓
Done!
```

---

## 📊 Available Downloads

### Admin Can Download:
1. **All Data** (master file)
   - All inquiries ever received
   - File: `all_inquiries.csv`

2. **Today's Data**
   - Only today's inquiries
   - File: `inquiries_2024-12-20.csv`

3. **Specific Date**
   - Any date you choose
   - File: `inquiries_YYYY-MM-DD.csv`

---

## 💾 CSV File Format

Data is stored in simple CSV format (Excel):

```
Timestamp,Name,Email,Phone,Stream,Message
2024-12-20 10:30:45,Raj Kumar,raj@example.com,9876543210,Engineering,Interested in CSE
2024-12-20 11:15:22,Priya Singh,priya@example.com,9988776655,Medical,MBBS query
```

**Opens in:**
- Microsoft Excel ✅
- Google Sheets ✅
- Libre Office ✅
- Any text editor ✅

---

## 🔐 Security

- Password protected (`admin123`)
- Change password in `download-data.html`
- Files stored on your server
- Only CSV files, no database

---

## ⚙️ Customization

### Change Admin Password:

Edit `download-data.html`:
```javascript
// Line 101
const ADMIN_PASSWORD = 'your-new-password';
```

Also edit `api/download-all.php`:
```php
// Line 2
$admin_password = 'your-new-password';
```

---

## 🚀 Quick Start

### Step 1: Upload Files
- Upload all files to your server

### Step 2: Test
- User submits form
- Check `inquiries/` folder for CSV files

### Step 3: Download Data
- Open `download-data.html`
- Password: `admin123`
- Click download

---

## ✅ Features

✓ No database needed
✓ Simple CSV files
✓ Opens in Excel
✓ Password protected
✓ Daily automatic backups (new file each day)
✓ Master file (all data)
✓ No dashboard - just download & open in Excel
✓ Works on any server with PHP
✓ FREE - no Firebase or complex setup

---

## 📱 After User Submits

**Automatically Created:**
1. `/inquiries/all_inquiries.csv` - Master file
2. `/inquiries/inquiries_YYYY-MM-DD.csv` - Daily file

**Admin Can:**
- Download anytime
- Open in Excel
- View, sort, filter, analyze
- Share with team
- Print reports
- Export to other systems

---

## 🎯 That's It!

No complex dashboard.
No Firebase.
No real-time updates.

Just simple:
1. User submits
2. Admin downloads
3. Opens in Excel

Done! 🎊

---

## 📋 Checklist

- [ ] Upload files to server
- [ ] Test form submission
- [ ] Check if CSV created in `/inquiries/` folder
- [ ] Open `download-data.html`
- [ ] Enter password: `admin123`
- [ ] Download file
- [ ] Open in Excel
- [ ] Done!

---

**Simple, effective, no fuss!** ✨

