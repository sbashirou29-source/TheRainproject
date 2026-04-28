# Home Finder Website User Guide

## 1. Introduction to TheRain Estate
Home Finder is a comprehensive real estate platform designed for Cameroon, specifically targeting the Northwest region. The platform connects property seekers with local agents and provides administrators with powerful management tools.

**Screenshot Location:** Take a screenshot of the homepage (index.php) showing the hero section with the slideshow, navigation menu, and main features. Place this screenshot at the top of this document.

## 2. User Registration and Login
Users can register as agents through the "Request to Register as Agent" button on the homepage. The admin must approve agent registrations through the dashboard.

**Screenshot Location:** Take a screenshot of the agent registration form (requested_agent.php) showing all the required fields. Place this screenshot in the agent management section.

## 3. Browsing Properties
The homepage displays featured properties in a grid layout. Users can browse properties by category (Residential, Commercial, Industrial, Land) and view detailed information.

**Screenshot Location:** Take a screenshot of the categories section on the homepage showing the four property type cards. Place this screenshot in the property browsing section.

## 4. Property Search Functionality
Users can search for properties using the search bar at the top of the page. The search includes filters for location, property type, price range, and number of bedrooms.

**Screenshot Location:** Take a screenshot of the search form in the hero section, showing all the filter options. Place this screenshot in the search functionality section.

## 5. Contact and Property Requests
The contact form allows users to submit property requests. This form collects user information, property preferences, budget, and location details.

**Screenshot Location:** Take a screenshot of the contact form section showing all form fields. Place this screenshot in the contact section.

## 6. Admin Dashboard Overview
Administrators access the dashboard through the "Admin Portal" link. The dashboard provides access to all management functions including properties, agents, and requests.

**Screenshot Location:** Take a screenshot of the main dashboard page (Dashboard.php) showing the sidebar navigation and main content area. Place this screenshot at the beginning of the admin section.

## 7. Property Management
Administrators can add, edit, and delete properties through the "Property listed" section. The interface allows uploading multiple images and setting property details.

**Screenshot Location:** Take a screenshot of the property listing page (listproperty.php) showing the property table and the "List New Property" button. Place this screenshot in the property management section.

## 8. Agent Management
The agents section allows administrators to register new agents, mark trusted agents, and manage agent profiles with photos.

**Screenshot Location:** Take a screenshot of the agents page (agent.php) showing the trusted agents grid and the full agent table. Place this screenshot in the agent management section.

## 9. Managing Property Requests
The demands section shows all property requests submitted through the contact form. Administrators can mark requests as contacted.

**Screenshot Location:** Take a screenshot of the demands page (demand-request.php) showing the pending and contacted requests tables. Place this screenshot in the requests management section.

## 10. Analytics and Reporting
The analysis section provides insights into property trends, user engagement, and regional statistics.

**Screenshot Location:** Take a screenshot of the analysis page (analysis.php) showing charts and statistics. Place this screenshot in the analytics section.

## 11. Live Map Integration
The map section displays properties on an interactive map, helping users visualize property locations.

**Screenshot Location:** Take a screenshot of the map section (map_section.php) showing the map interface. Place this screenshot in the map section.

## 12. Settings and Configuration
Administrators can modify theme settings, language preferences, and other system configurations.

**Screenshot Location:** Take a screenshot of the settings page (settings.php) showing the available configuration options. Place this screenshot in the settings section.

## 13. Mobile Responsiveness
The website is fully responsive and works seamlessly on mobile devices with a collapsible navigation menu.

**Screenshot Location:** Take a screenshot of the mobile navigation menu (hamburger menu expanded) on a mobile device. Place this screenshot in the mobile section.

## 14. Security and Data Management
The platform includes secure login systems, data validation, and proper session management. All user data is stored securely in the MySQL database.

**Screenshot Location:** Take a screenshot of the login page (login.php) showing the authentication form. Place this screenshot in the security section.

## Technical Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server
- Modern web browser with JavaScript enabled

## Database Setup
Run the setup.sql file to create all necessary database tables. The main tables include:
- admins (administrator accounts)
- agents (registered agents)
- property (property listings)
- demand_requests (user property requests)

## File Structure
```
/ (root directory)
├── index.php (homepage)
├── login.php (admin login)
├── Dashboard.php (admin dashboard)
├── agent.php (agent management)
├── listproperty.php (property management)
├── demand-request.php (request management)
├── setup.sql (database schema)
├── confi.php (database configuration)
├── uploads/ (file uploads)
│   ├── agents/ (agent photos)
│   └── [property images]
└── img/ (static images)
```

## Getting Started
1. Set up XAMPP or similar local server
2. Import setup.sql into MySQL database
3. Configure database connection in confi.php
4. Access the site through localhost
5. Create admin account through setup_db.php
6. Start adding properties and managing agents

## Support
For technical support or questions about using the platform, contact the development team or refer to the inline code comments for additional guidance.