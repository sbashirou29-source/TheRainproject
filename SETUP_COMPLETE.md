# APEX HOME FINDER - COMPLETE SYSTEM SETUP GUIDE

## 📋 SYSTEM OVERVIEW
Apex Home Finder is a professional real estate management system with:
- **Frontend**: Public property listings, property request form
- **Backend**: Admin dashboard with toggle forms, settings management
- **Database**: MySQL with Apex_homfinder database
- **Features**: Image galleries, map integration, responsive design

---

## 🚀 QUICK START

### STEP 1: Import the Database
1. Open your browser and go to: **http://localhost/Home%20finder/test_db.php**
2. Wait for the import to complete
3. You should see: "✓ Database setup completed!"

### STEP 2: Admin Login
1. Go to: **http://localhost/Home%20finder/login.php**
2. Use credentials:
   - **Username**: El bashire
   - **Password**: mouhamed72$
3. You'll be directed to the admin dashboard

### STEP 3: Explore the System

**Frontend Pages:**
- Homepage: http://localhost/Home%20finder/index.php
- Property Listings: http://localhost/Home%20finder/listing.php
- Property Details: http://localhost/Home%20finder/property-details.php?id=1

**Admin Dashboard:**
- Dashboard Home: http://localhost/Home%20finder/Dashboard.php?page=dashboard_home
- Listed Properties: http://localhost/Home%20finder/Dashboard.php?page=listedproperty
- Add Admin: http://localhost/Home%20finder/Dashboard.php?page=add-admin
- Agent Profile: http://localhost/Home%20finder/Dashboard.php?page=agent
- Requested Properties: http://localhost/Home%20finder/Dashboard.php?page=requested_properties
- Demand Requests: http://localhost/Home%20finder/Dashboard.php?page=demand-request
- Settings: http://localhost/Home%20finder/Dashboard.php?page=settings
- Map Section: http://localhost/Home%20finder/Dashboard.php?page=map_section

---

## 📁 FILE STRUCTURE

### Core Files
```
/Home finder/
├── index.php                 # Homepage with property request form
├── listing.php               # All properties listing page
├── property-details.php      # Single property detail page
├── login.php                 # Admin login page
├── Dashboard.php             # Admin main dashboard
├── confi.php                 # Database configuration (PDO)
├── test_db.php               # Database import script
├── database_clean.sql        # Clean database schema
│
├── admin pages (in Dashboard.php via ?page=):
├── dashboard_home.php        # Dashboard home with stats
├── listedproperty.php        # Property management (table + form)
├── add-admin.php             # Admin user management
├── agent.php                 # Agent profile management
├── requested_properties.php  # View customer requests
├── demand-request.php        # View demand requests
├── settings.php              # Theme & language settings
├── map_section.php           # Map with markers
│
└── /uploads/                 # Directory for property & agent images
```

---

## 🗄️ DATABASE SCHEMA

### Tables
1. **admins** - Admin users with roles (super/admin)
   - Fields: id, username, password, role, region, location, agent_image

2. **properties** - Property listings with 7 image slots
   - Fields: id, title, category, price_fr, location, quarter, region, bedrooms, img1-img7

3. **property_requests** - Customer property viewing requests
   - Fields: id, property_id, customer_name, customer_phone, move_in_date, status

4. **requested_properties** - Same as above (admin dashboard view)

5. **agents** - Real estate agents
   - Fields: id, name, email, phone, region, quarter, image, is_trusted

6. **demanded_request** - General property requirement requests
   - Fields: id, name, email, phone, requirements, status

7. **notifications** - System notifications
   - Fields: id, title, message, type, is_read

8. **visitors** - Analytics tracking
   - Fields: id, ip_address, visited_at

---

## ✨ KEY FEATURES

### Frontend
- ✓ Sticky professional navbar with hamburger menu (mobile)
- ✓ Hero section with CTA buttons
- ✓ Featured properties grid (responsive)
- ✓ Property request form with validation
- ✓ Property details page with:
  - 7-image lightbox gallery
  - Original specifications
  - Amenities list
  - "View All Photos" button
  - Request visit form (sticky sidebar)
  - WhatsApp chat button

### Admin Dashboard
- ✓ Session-based authentication
- ✓ Dashboard with stats (visitors, properties, sold, requests)
- ✓ **Table-First Toggle Forms** - Show table first, toggle to add/edit form
  - Listed Properties: Property table with image upload form
  - Add Admin: Admin table with registration form
  - Agent Profile: Profile display with image upload
- ✓ Settings with functional dark mode & language switching
- ✓ Leaflet map with:
  - Super Admin marker (red) - Fixed in Bamenda
  - Regional Admin markers (blue)
  - Live GPS location (blue dot)
- ✓ Responsive design on mobile

### Technical Implements
- ✓ MySQLi consistently used for database
- ✓ Prepared statements for security
- ✓ Session persistence via $_GET parameters
- ✓ HTML form-based (no AJAX)
- ✓ Image handling via file upload
- ✓ Bootstrap 5.3 & Tailwind CSS
- ✓ FontAwesome icons
- ✓ Leaflet.js for maps

---

## 🔧 CONFIGURATION

### Database Connection (confi.php)
```php
$host = 'localhost';
$db = 'Apex_homfinder';
$user = 'root';
$pass = '';
```

### Admin Credentials (After Import)
```
Username: El bashire
Password: mouhamed72$
```

---

## 📸 IMAGE UPLOAD WORKFLOW

1. **Property Images** (listedproperty.php)
   - 7 image fields (img1-img7)
   - Upload to `/uploads/` directory
   - Filenames stored in database

2. **Agent/Admin Images** (agent.php, add-admin.php)
   - Upload to `/uploads/`
   - Stored in `agent_image` field

**Note**: Ensure `/uploads/` directory has write permissions (755)

---

## 🧪 TESTING CHECKLIST

- [ ] Database imports successfully
- [ ] Admin login works with provided credentials
- [ ] Homepage loads and shows properties
- [ ] Property details page displays all 7 images
- [ ] Lightbox gallery navigation works
- [ ] Request form submission saves to database
- [ ] Admin dashboard shows all requests
- [ ] Toggle forms work (show/hide)
- [ ] Settings dark mode toggles content
- [ ] Map displays markers correctly
- [ ] Mobile responsive on all pages
- [ ] Image uploads save to correct locations

---

## 🆘 TROUBLESHOOTING

### Database Import Fails
- Check MySQL is running: `netstat -ano | findstr :3306`
- Verify write permissions on `/Home finder/` folder
- Check `/xampp/mysql/` access

### Login Not Working
- Verify `Apex_homfinder` database exists
- Check `admins` table has data
- Clear browser cookies/cache

### Images Not Showing
- Verify image files in `/uploads/` directory
- Check file paths in database match actual files
- Ensure proper URL encoding in queries

### Maps Not Loading
- Check Leaflet.js CDN is reachable
- Verify browser location permissions
- Check Leaflet CSS/JS imports in map_section.php

---

## 📝 NOTES FOR DEVELOPERS

1. **Database Naming**: All files use `Apex_homfinder` - maintain consistency
2. **Forms**: All forms use POST/GET with page persistence
3. **Security**: Use prepared statements for all queries
4. **Responsive**: Test on mobile, tablet, desktop breakpoints
5. **Sessions**: Ensure `session_start()` comes before any output
6. **Images**: Always sanitize file inputs and validate extensions

---

## 🎯 NEXT DEVELOPMENT PRIORITIES

1. Password hashing (replace plain text passwords)
2. Email verification for admin accounts
3. Advanced property filters (price range, bedrooms, etc.)
4. Payment integration for premium listings
5. Bulk image upload functionality
6. Advanced analytics dashboard
7. Email notifications for requests
8. SMS integration for WhatsApp-like functionality

---

**System Ready for Production Testing!** 🚀
