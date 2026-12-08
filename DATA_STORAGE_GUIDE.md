# NIC Portal - User Data Collection & Storage Guide

## Overview
The NIC (NEXTSTEP IN CAREER) Portal now includes a complete user data collection and storage system with multiple backup options.

---

## 📊 Data Collection Features

### 1. **User Inquiry Form**
- **Location**: Hero section of the main page
- **Fields Collected**:
  - Full Name (required)
  - Email Address (required)
  - Phone Number (required)
  - Preferred Stream (optional)
  - Custom Query/Message (optional)

### 2. **Storage Methods**

#### **A. Browser Local Storage (Primary)**
- Data is automatically saved to the user's browser
- **Files**: 
  - `user-data-handler.js` - Handles all client-side storage
  - Data stored in browser's localStorage with key: `nicUserInquiries`

#### **B. Server Storage (Optional - Requires PHP)**
- **File**: `save_user_data.php`
- Saves data to CSV files on the server
- Files created:
  - `user_inquiries.csv` - Master file with all inquiries
  - `user_inquiries_YYYY-MM.csv` - Monthly archives

#### **C. Download as Excel**
- Click "Export to Excel" button in admin dashboard
- Downloads data as CSV file (opens in Excel/Google Sheets)

---

## 🔧 Setup Instructions

### **For Local Testing (No Server Required)**

1. **Files Included**:
   - `index.html` - Main portal with inquiry form
   - `user-data-handler.js` - Client-side data handling
   - `admin_dashboard.html` - View and manage collected data
   - `save_user_data.php` - Optional server backup

2. **Just Open & Use**:
   ```
   1. Open index.html in your browser
   2. Fill out the inquiry form
   3. Submit - data saves to your browser
   4. Open admin_dashboard.html to view all data
   ```

### **For Server Deployment (Advanced)**

1. **Install PHP** (if not already installed)
   - Windows: Use XAMPP, WAMP, or LAMP
   - Linux/Mac: Usually pre-installed

2. **Upload Files** to your web server:
   - `index.html`
   - `user-data-handler.js`
   - `save_user_data.php`
   - `admin_dashboard.html`

3. **Set Permissions**:
   ```bash
   chmod 755 save_user_data.php
   chmod 755 ./  # Make directory writable for CSV files
   ```

4. **Test**:
   - Open `http://your-domain.com/index.html`
   - Submit a test inquiry
   - Check if CSV files are created in the same directory

---

## 📈 Data Flow

```
User Fills Form
      ↓
Data Validated (Email, Phone)
      ↓
      ├─→ Saved to Browser (localStorage)
      └─→ Sent to Server (save_user_data.php)
            ├─→ CSV File Created (user_inquiries.csv)
            └─→ Monthly Archive (user_inquiries_YYYY-MM.csv)
      ↓
Success Message to User
      ↓
Admin Can View in Dashboard
      ├─→ View in admin_dashboard.html
      ├─→ Export to Excel
      └─→ Download CSV
```

---

## 🛡️ Data Security

- **Client-Side**: Data stored in browser, encrypted by browser security
- **Server-Side**: PHP sanitizes all inputs to prevent injection attacks
- **Files**: CSV files should be placed outside public directory on production
- **Backup**: Monthly CSV archives prevent data loss

---

## 📊 Admin Dashboard Usage

### **Access**:
Open `admin_dashboard.html` in your browser

### **Features**:
1. **View All Users**: Complete list with timestamps
2. **Statistics Dashboard**:
   - Total inquiries
   - Today's inquiries
   - This week's inquiries
   - This month's inquiries

3. **Export Options**:
   - Download as CSV (Excel format)
   - Delete individual users
   - Refresh data in real-time

---

## 📁 CSV File Format

The data is stored in CSV format for easy import into Excel:

```
Timestamp,Name,Email,Phone,Stream,Message
2024-12-20 10:30:45,Raj Kumar,raj@example.com,9876543210,Engineering,Interested in CSE
2024-12-20 11:15:22,Priya Singh,priya@example.com,9988776655,Medical,MBBS admission query
```

**Opening in Excel**:
1. Open Excel
2. File → Open
3. Select the CSV file
4. Click "Import" (if prompted)
5. Data appears in columns

---

## 🔄 Backup & Recovery

### **Automatic Backups**:
- Server creates monthly archives: `user_inquiries_YYYY-MM.csv`
- Browser localStorage persists until cleared

### **Manual Backup**:
1. Open admin dashboard
2. Click "Export to Excel"
3. Save the downloaded file to your computer

---

## ⚙️ Customization

### **Add More Fields**:
Edit `user-data-handler.js` and add input fields to the form.

### **Change Storage Location**:
Modify file path in `save_user_data.php`:
```php
$csv_file = '/secure/path/outside/webroot/user_inquiries.csv';
```

### **Enable Email Notifications**:
Uncomment this line in `save_user_data.php`:
```php
mail($to, $subject, $message_body, $headers_email);
```

---

## 🐛 Troubleshooting

### **Data Not Saving?**
- Check browser console (F12 → Console tab)
- Ensure localStorage is enabled in browser
- Check permissions on server directory

### **CSV Files Not Created?**
- Verify PHP is installed and working
- Check file permissions (755 on directory)
- Ensure write access to the web root

### **Can't Open CSV in Excel?**
- Rename `.csv` to `.xlsx` if needed
- Or open Excel first, then File → Open → CSV file
- Choose UTF-8 encoding when prompted

---

## 📱 Mobile Responsive

- Form is fully responsive
- Works on mobile, tablet, and desktop
- Touch-friendly buttons and inputs
- Quick form submission with validation

---

## 🎯 Next Steps

1. ✅ Test the inquiry form
2. ✅ Submit a test entry
3. ✅ View in admin dashboard
4. ✅ Export sample data to Excel
5. ✅ Deploy to your server when ready

---

## 📞 Support

For issues or customization needs:
- Check the HTML comments in the code
- Review the console for error messages (F12)
- Ensure all files are in the same directory

---

**Last Updated**: December 2024
**Version**: 1.0
