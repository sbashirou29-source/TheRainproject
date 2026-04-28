# Bamenda Estates Admin Dashboard - Setup Guide

## Overview
A professional, enterprise-grade Real Estate Admin Dashboard for Bamenda Estates built with PHP, MySQL, Tailwind CSS, and Leaflet.js.

## Files Created
1. **Dashboard.php** - Main admin dashboard (single-file solution with all HTML, CSS, JavaScript)
2. **config.php** - Database configuration and CRUD operations
3. **database_setup.sql** - Database initialization script

## Features Implemented

### Authentication
- Login overlay modal with session management
- Demo credentials: 
  - Email: `admin@bamendaestates.com`
  - Password: `admin123`
- Secure session handling

### UI/UX Design
- **Color Scheme**:
  - Primary Red: #DD183B
  - Slate Grey: #1A1A1B
  - Success Green: #4ADE80
  - Muted Grey: #6B7280
  - Background: #fff7f7
  
- **Layout**:
  - Fixed sidebar navigation (responsive)
  - Top navigation bar with user profile
  - Clean, modern enterprise design
  - Full responsive support (mobile, tablet, desktop)

### Dashboard Features

#### 1. Statistics Dashboard
- Total Visitors metric
- Active Agents counter
- Properties Sold tracker
- Active Properties display
- Real-time statistics updates

#### 2. Properties Management
- **CRUD Operations**:
  - Create new properties
  - Read/view properties
  - Update property details
  - Delete properties
  - Mark properties as sold (removes from public listings)
  
- **Properties Table Columns**:
  - Property Name
  - Location (Bamenda Quarters)
  - Category (Rent/Sale)
  - Price (XAF)
  - Status (Active/Sold)
  - Actions (Edit, Delete, Mark as Sold)

- **Filtering**:
  - Filter by period (All, Last 24 Hours, Weekly, Monthly)
  - Filter by status (All, Active, Sold)

#### 3. Agent Management
- Add new agent profiles
- Edit agent information
- Delete agents
- Agent details: Name, Email, Phone, Specialization

#### 4. Analytics & Insights
- **Charts**:
  - Visitor trends (24-hour line chart)
  - Property distribution (doughnut chart)
  - Sales performance (bar chart)
  
- **Live Visitor Tracking**:
  - IP address logging
  - Page tracking
  - Time tracking
  - Activity status

#### 5. Interactive Map
- Leaflet.js integration
- Office location marker (red) - Bamenda City Center
- Admin live location marker (green) - Field Operations
- Full map controls and zoom functionality
- Pop-up information cards

### Technical Implementation

#### Frontend
- **Tailwind CSS** - Utility-first CSS framework
- **FontAwesome 6.4.0** - Icon library
- **Chart.js** - Data visualization
- **Leaflet.js** - Interactive mapping
- Vanilla JavaScript (no jQuery dependency)

#### Backend
- **PHP** - Server-side logic
- **MySQLi** - Database operations
- **RESTful API** - AJAX endpoints for dynamic operations
- **Session Management** - Secure user authentication

#### Database
- MySQL with 3 main tables:
  - `properties` - Property listings
  - `agents` - Agent profiles
  - `visitors` - Visitor tracking

## Setup Instructions

### Step 1: Database Setup
1. Open phpMyAdmin or MySQL command line
2. Import the `database_setup.sql` file:
   ```sql
   Source /path/to/database_setup.sql;
   ```
   OR copy-paste the SQL commands from `database_setup.sql`

3. Verify tables created:
   - `bamenda_estates` database created
   - `properties`, `agents`, `visitors` tables populated with sample data

### Step 2: File Placement
1. Place these files in your web root (e.g., `htdocs/` for XAMPP):
   - `Dashboard.php`
   - `config.php`

2. Files location: `c:\xampp\htdocs\yourfolder\` or similar

### Step 3: Configure Database Connection
Edit `config.php` and update these lines if needed:
```php
define('DB_HOST', 'localhost');      // Your database host
define('DB_USER', 'root');           // Your MySQL username
define('DB_PASS', '');               // Your MySQL password
define('DB_NAME', 'bamenda_estates'); // Database name
```

### Step 4: Access Dashboard
1. Open your browser
2. Navigate to: `http://localhost/yourfolder/Dashboard.php`
3. Login with demo credentials:
   - Email: `admin@bamendaestates.com`
   - Password: `admin123`

## Usage Guide

### Adding a Property
1. Go to "Properties" tab
2. Click "Add Property" button
3. Fill in:
   - Property Name
   - Location (Bamenda Quarters area)
   - Category (Rent or Sale)
   - Price in XAF
4. Click "Save Property"
5. Property appears in table with status "active" for public display

### Managing Properties
- **Edit**: Update property information
- **Mark as Sold**: Removes from active listings without deleting
- **Delete**: Permanently remove property

### Adding an Agent
1. Go to "Agents" tab
2. Click "Add Agent" button
3. Fill in agent details
4. Click "Save Agent"

### Viewing Analytics
1. Go to "Analytics" tab
2. View real-time charts:
   - Visitor trends
   - Property distribution
   - Sales performance
3. See live visitor tracking data

### Accessing Map
1. Go to "Map" tab
2. View Bamenda with two markers:
   - Red marker: Office location
   - Green marker: Admin live location
3. Click markers for location details

## API Endpoints

### GET Endpoints (Require Authentication)
- `Dashboard.php?action=get_properties` - Get all properties
- `Dashboard.php?action=get_agents` - Get all agents
- `Dashboard.php?action=get_stats` - Get dashboard statistics

### POST Endpoints (Require Authentication)

**Properties**:
- `action=create_property` - Create new property
- `action=update_property` - Update existing property
- `action=delete_property` - Delete property
- `action=mark_as_sold` - Mark property as sold

**Agents**:
- `action=create_agent` - Create new agent
- `action=update_agent` - Update agent
- `action=delete_agent` - Delete agent

**Authentication**:
- `action=login` - User login
- `action=logout` - User logout

## Customization

### Change Colors
Edit the `:root` CSS variables in Dashboard.php (around line 110):
```css
:root {
    --brand: #DD183B;      /* Primary red */
    --accent: #218D30;     /* Green accent */
    --slate: #1A1A1B;      /* Dark slate */
    --success: #4ADE80;    /* Success green */
    --muted: #6B7280;      /* Muted grey */
}
```

### Change Demo Credentials (In config.php)
Update the login validation:
```php
if ($email === 'your-email@domain.com' && $password === 'your-password') {
    // ...
}
```

### Add More Statistics
Edit the `loadDashboardData()` function in Dashboard.php to add custom metrics.

### Customize Map Location
Edit the `initMap()` function coordinates:
```javascript
map = L.map('map').setView([5.9631, 10.1591], 12); // [latitude, longitude, zoom]
```

## Security Recommendations

For production deployment:

1. **Password Hashing**: Use `password_hash()` and `password_verify()`
   ```php
   $hashed = password_hash($password, PASSWORD_BCRYPT);
   ```

2. **Input Validation**: Validate all user inputs
   ```php
   $input = htmlspecialchars($_POST['input']);
   $input = $conn->real_escape_string($input);
   ```

3. **CSRF Protection**: Add CSRF tokens
4. **HTTPS**: Enable SSL/TLS
5. **Environment Variables**: Store credentials in `.env` file
6. **SQL Injection Prevention**: Always use prepared statements (already implemented)

## Browser Compatibility
- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers

## Performance Features
- Optimized database queries with indexes
- Lazy loading of data
- Responsive design reduces page load
- Caching-friendly structure

## File Structure
```
your-folder/
├── Dashboard.php          # Main dashboard file
├── config.php            # Database configuration
└── database_setup.sql    # Database initialization
```

## Troubleshooting

### "Connection Failed" Error
- Check MySQL is running
- Verify credentials in config.php
- Ensure database name is correct

### Login Not Working
- Clear browser cache
- Check PHP session settings
- Verify demo credentials are correct

### Map Not Displaying
- Check Leaflet.js CDN is accessible
- Verify browser allows geolocation
- Check browser console for errors

### Database Tables Empty
- Import database_setup.sql file
- Or manually run SQL commands in phpMyAdmin

## License & Support
Built for Bamenda Estates Real Estate Management

## Version
1.0 - Initial Release

---

**Created**: 2026
**Framework**: PHP 7.4+
**Database**: MySQL 5.7+
**UI Framework**: Tailwind CSS
