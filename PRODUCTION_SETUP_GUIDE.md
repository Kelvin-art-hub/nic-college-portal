# NIC Portal - Production/Online Setup Guide

## 🚀 For Online Deployment (NOT Local)

This guide explains how to set up the portal for production with proper data storage and admin access.

---

## 📊 Option 1: Firebase (Recommended - Easiest)

### Why Firebase?
✅ No server management needed
✅ Automatic backups
✅ Real-time database
✅ Built-in authentication
✅ Free tier available
✅ Scales automatically

### Step 1: Create Firebase Project

1. Go to: https://console.firebase.google.com/
2. Click "Create a project"
3. Project name: `nic-college-portal`
4. Enable Google Analytics (optional)
5. Create project

### Step 2: Enable Firestore Database

1. In Firebase Console → "Firestore Database"
2. Click "Create database"
3. Start in **Production mode**
4. Choose region: `asia-south1` (India)
5. Create

### Step 3: Set up Authentication

1. Firebase Console → "Authentication"
2. Click "Get started"
3. Enable "Email/Password" provider
4. Add your admin email manually

### Step 4: Get Firebase Credentials

1. Firebase Console → Project Settings (gear icon)
2. Click "Your apps" section
3. Create a new Web App
4. Copy the config object
5. Paste into `firebase-config.js`

### Step 5: Update Database Security Rules

1. Go to Firestore → Rules tab
2. Replace with these rules:

```javascript
rules_version = '2';
service cloud.firestore {
  match /databases/{database}/documents {
    
    // Users can only read their own inquiries
    match /inquiries/{inquiryId} {
      allow create: if true;  // Anyone can submit
      allow read, update, delete: if request.auth.uid == resource.data.adminId 
                                   || request.auth.email == "admin-email@gmail.com";
    }
    
    // Admin only
    match /admin/{document=**} {
      allow read, write: if request.auth.email == "admin-email@gmail.com";
    }
  }
}
```

---

## 🛠️ Option 2: Custom Backend (PHP + MySQL)

### For Shared Hosting (GoDaddy, Bluehost, etc.)

#### Step 1: Upload Files to Server

1. Use FTP/File Manager
2. Upload to `public_html` folder:
   - `index.html`
   - `user-data-handler.js`
   - `api/` folder (create new)

#### Step 2: Create Database

```sql
-- Create database
CREATE DATABASE nic_college;

-- Create inquiries table
CREATE TABLE inquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  stream VARCHAR(50),
  message TEXT,
  ip_address VARCHAR(45),
  user_agent TEXT
);

-- Create admin users table
CREATE TABLE admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

#### Step 3: Create API Endpoints

Create file: `api/save-inquiry.php`

```php
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Database connection
$db = new mysqli('localhost', 'username', 'password', 'nic_college');

if ($db->connect_error) {
    die(json_encode(['error' => 'Database connection failed']));
}

// Get JSON data
$data = json_decode(file_get_contents('php://input'), true);

// Validate
if (!isset($data['name']) || !isset($data['email']) || !isset($data['phone'])) {
    http_response_code(400);
    die(json_encode(['error' => 'Missing required fields']));
}

// Sanitize
$name = $db->real_escape_string($data['name']);
$email = $db->real_escape_string($data['email']);
$phone = $db->real_escape_string($data['phone']);
$stream = $db->real_escape_string($data['stream'] ?? '');
$message = $db->real_escape_string($data['message'] ?? '');
$ip = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];

// Insert
$sql = "INSERT INTO inquiries (name, email, phone, stream, message, ip_address, user_agent) 
        VALUES ('$name', '$email', '$phone', '$stream', '$message', '$ip', '$user_agent')";

if ($db->query($sql)) {
    echo json_encode(['success' => true, 'message' => 'Data saved successfully']);
} else {
    echo json_encode(['success' => false, 'error' => $db->error]);
}

$db->close();
?>
```

Create file: `api/get-inquiries.php`

```php
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

session_start();

// Check admin authentication
if (!isset($_SESSION['admin_email'])) {
    http_response_code(401);
    die(json_encode(['error' => 'Unauthorized']));
}

// Database connection
$db = new mysqli('localhost', 'username', 'password', 'nic_college');

// Get all inquiries
$sql = "SELECT * FROM inquiries ORDER BY timestamp DESC LIMIT 1000";
$result = $db->query($sql);

$inquiries = [];
while ($row = $result->fetch_assoc()) {
    $inquiries[] = $row;
}

echo json_encode(['success' => true, 'data' => $inquiries]);

$db->close();
?>
```

Create file: `api/admin-login.php`

```php
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

session_start();

$data = json_decode(file_get_contents('php://input'), true);
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

// Database connection
$db = new mysqli('localhost', 'username', 'password', 'nic_college');

$email = $db->real_escape_string($email);
$sql = "SELECT * FROM admin_users WHERE email = '$email'";
$result = $db->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password_hash'])) {
        $_SESSION['admin_email'] = $email;
        echo json_encode(['success' => true, 'message' => 'Login successful']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid password']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Email not found']);
}

$db->close();
?>
```

---

## 🌐 Option 3: Cloud Platform (Recommended for Beginners)

### Easiest: Use Vercel + Firebase

1. **Sign up at Vercel**: https://vercel.com
2. **Connect your GitHub** (or upload files)
3. **Deploy automatically**
4. **Get free domain** (e.g., nic-portal.vercel.app)
5. **Use Firebase for database**

### Alternative: Heroku (With PHP)

1. Create `Procfile`:
   ```
   web: vendor/bin/heroku-php-apache2 public/
   ```
2. Push to Heroku
3. Database: Use Heroku Postgres

---

## 📱 Admin Access for Online

### With Firebase:

```
Login URL: yoursite.com/admin-panel.html
Email: your-email@gmail.com
Password: (Created in Firebase)
```

### With PHP Backend:

```
Login URL: yoursite.com/admin-login.html
Admin Email: admin@example.com
Password: Your secure password
```

---

## 🔒 Security Setup for Production

### 1. Environment Variables
Never put credentials in code. Use environment variables:

**Create `.env` file** (DO NOT upload to GitHub):
```
FIREBASE_API_KEY=your_api_key
DATABASE_URL=your_database_url
ADMIN_PASSWORD=your_secure_password
```

### 2. HTTPS
Always use HTTPS (encrypt data in transit)
- Most hosting providers provide free SSL
- Vercel/Heroku auto-enable HTTPS

### 3. Database Backups
- Firebase: Automatic daily backups
- MySQL: Use cPanel backups
- Manual: Export data weekly

### 4. Admin Password Security
Never use "admin123"
Use strong password:
- Min 16 characters
- Mix of letters, numbers, symbols
- Example: `Tr0p1cal$P@55w0rd!2024`

---

## 📊 Online Data Flow

```
User submits form
      ↓
Data sent to online server/Firebase
      ↓
Stored in cloud database
      ↓
Admin logs in from anywhere
      ↓
Sees all data in real-time
      ↓
Can export/manage anytime
```

---

## 🎯 Recommended Production Setup

### Best Option: Firebase + Vercel

**Pros:**
- ✅ No server management
- ✅ Auto-scales
- ✅ Free tier
- ✅ Real-time updates
- ✅ Automatic backups

**Cost:**
- Firebase: Free up to 50K reads/month
- Vercel: Free for static sites
- Domain: $10-15/year

**Setup Time:** 30 minutes

### Alternative: Shared Hosting + MySQL

**Pros:**
- ✅ Familiar technology
- ✅ Full control
- ✅ Cheap ($5-10/month)

**Cons:**
- ❌ Requires PHP knowledge
- ❌ Manual backups
- ❌ Limited scalability

**Cost:** $5-15/month

---

## 📈 Monitoring & Analytics

### Track Admin Access
- Who logged in
- When they accessed data
- What they exported
- Failed login attempts

### Track User Submissions
- How many inquiries/day
- Peak hours
- Most popular streams
- Conversion rates

---

## 🚨 Important for Production

### Before Going Live:

✅ Change all default passwords
✅ Enable HTTPS/SSL
✅ Set up regular backups
✅ Test admin login
✅ Test data export
✅ Monitor for errors
✅ Set up error logging
✅ Create admin documentation

### Weekly Tasks:

✅ Export data for backup
✅ Check for errors in logs
✅ Review new inquiries
✅ Follow up with users
✅ Monitor server performance

### Monthly Tasks:

✅ Full database backup
✅ Review security logs
✅ Update passwords
✅ Analyze statistics
✅ Plan improvements

---

## 📞 Deployment Checklist

- [ ] Choose hosting option
- [ ] Set up database
- [ ] Configure authentication
- [ ] Test form submission
- [ ] Test admin login
- [ ] Enable HTTPS
- [ ] Set up backups
- [ ] Configure email alerts
- [ ] Test data export
- [ ] Go live!

---

## 🆘 Troubleshooting

### Form not saving?
- Check server error logs
- Verify database connection
- Test API endpoint directly

### Admin can't login?
- Verify email in database
- Check password hash
- Clear browser cache

### Data not visible?
- Verify database permissions
- Check query limits
- Ensure user is logged in

---

## 📚 Next Steps

1. **Choose your hosting:**
   - Firebase (easiest)
   - Vercel (most scalable)
   - Shared hosting (cheapest)

2. **Configure database**

3. **Update API endpoints** in `user-data-handler.js`

4. **Test thoroughly**

5. **Go live!**

---

**Ready to deploy? Let me know which option you choose!**

---

Created: December 2024
Version: 1.0
