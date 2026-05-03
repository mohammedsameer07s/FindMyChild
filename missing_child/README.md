# FindMyChild

A comprehensive web-based platform for tracking and recovering missing children. This system connects families, volunteers, authorities, and the public in a coordinated effort to find missing children and bring them home safely.

## 🎯 Features

### Core Functionality
- **Missing Child Reports**: Parents can quickly report missing children with detailed information
- **Public Search**: Browse active cases and search by name, age, location, or gender
- **Sighting Reports**: Public can report sightings with location and confidence levels
- **Admin Dashboard**: Verify cases, manage users, moderate sightings, and track statistics
- **User Roles**: Parents, Volunteers, Admin, and Police with appropriate permissions
- **Notifications**: Real-time alerts when sightings are reported in specific cases

### Advanced Features
- **Photo Upload**: Secure storage of child photos with image optimization
- **Location Tracking**: GPS coordinates for last seen locations and sightings
- **Reward Management**: Display reward amounts to encourage tips
- **Helpline Integration**: Directory of emergency contacts and police numbers
- **Activity Logging**: Admin audit trail for case modifications
- **Email Notifications**: Alert system for case reporters and authorities

## 🛠️ Tech Stack

- **Backend**: PHP (MySQL/Object-Oriented)
- **Frontend**: HTML5, CSS3 (Bootstrap 5), JavaScript
- **Database**: MySQL
- **Server**: Apache (XAMPP compatible)
- **Security**: Password hashing (bcrypt), SQL prepared statements, input sanitization

## 📋 Installation

### Prerequisites
- XAMPP (or equivalent) with PHP 7.4+ and MySQL 5.7+
- Basic knowledge of PHP and MySQL

### Setup Steps

1. **Download the project**
   ```bash
   cd C:\xampp\htdocs
   # Project should be in: C:\xampp\htdocs\missing_child
   ```

2. **Create the database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Create a new database: `missing_child_db`
   - Import the SQL file:
     - Go to Import tab
     - Select `config/database.sql`
     - Click Import

3. **Create upload directories** (ensure they're writable)
   ```
   public/uploads/children/
   public/uploads/sightings/
   ```
   - Right-click folders → Properties → Security → Edit → check "Modify"

4. **Start Apache and MySQL**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

5. **Access the application**
   - Open browser: `http://localhost/missing_child`

## 📁 Project Structure

```
missing_child/
├── config/
│   ├── database.php          # Database configuration
│   └── database.sql          # SQL schema
├── src/
│   ├── classes/
│   │   ├── Database.php      # Database wrapper
│   │   ├── Auth.php          # Authentication
│   │   ├── MissingChild.php  # Case management
│   │   ├── Sighting.php      # Sighting reports
│   │   ├── Admin.php         # Admin functions
│   │   ├── Notification.php  # Notifications
│   │   ├── FileHandler.php   # File uploads
│   │   └── Validator.php     # Input validation
│   └── templates/
│       ├── header.php        # Navigation
│       └── footer.php        # Footer
├── public/
│   ├── index.php             # Home page
│   ├── register.php          # User registration
│   ├── login.php             # User login
│   ├── search.php            # Search cases
│   ├── report-missing.php    # Report missing child
│   ├── report-sighting.php   # Report sighting
│   ├── case-details.php      # Case details
│   ├── dashboard.php         # User dashboard
│   ├── profile.php           # User profile
│   ├── my-cases.php          # User's cases
│   ├── helpline.php          # Helpline contacts
│   ├── uploads/              # User uploaded files
│   ├── css/
│   │   └── style.css         # Main stylesheet
│   └── js/
│       └── script.js         # JavaScript utilities
├── admin/
│   └── dashboard.php         # Admin panel
└── api/
    └── admin/               # Admin API endpoints
```

## 🔐 User Roles

### Public User
- View active cases
- Search missing children
- Report sightings
- View helpline information

### Volunteer
- All public features
- Report missing child cases
- Manage their own cases
- Receive notifications

### Parent/Guardian
- All volunteer features
- Primary role for reporting missing children
- Case owner privileges

### Admin
- Manage all users
- Approve/reject sightings
- Manage helpline contacts
- View activity logs
- System statistics

### Police (Optional)
- Verify cases
- Mark cases as found
- Access advanced case information

## 🚀 Quick Start

### Register Your Account
1. Click "Register" on homepage
2. Fill in your details
3. Select role (Volunteer or Parent)
4. Verify email (check spam folder)

### Report a Missing Child
1. Login to your account
2. Click "Report Missing Child"
3. Fill in detailed information:
   - Child's photo (required)
   - Physical description
   - Last seen location and time
   - Any distinguishing marks
   - Reward amount (optional)
4. Submit case

### Search for Missing Children
1. Go to "Search Cases"
2. Use filters:
   - Child name
   - Age range
   - Gender
   - Location
3. View case details and report sightings

### Report a Sighting
1. Find the case you want to report on
2. Click "Report Sighting"
3. Provide:
   - Location details
   - Date and time
   - Description of what you saw
   - Photo (if available)
   - Confidence level (0-100%)
4. Submit report

## 🔧 Configuration

### Database Configuration
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');    // MySQL host
define('DB_USER', 'root');         // MySQL user
define('DB_PASS', '');             // MySQL password (XAMPP default: empty)
define('DB_NAME', 'missing_child_db');
```

### File Upload Settings
- Maximum file size: 5MB (configurable in FileHandler.php)
- Allowed formats: JPG, PNG, GIF, WEBP
- Upload directory: `public/uploads/`

## 💾 Database Schema

### Users Table
- Authentication and user profiles
- Role-based access control

### Missing Children Table
- Case information
- Photos and descriptions
- Last seen location and time

### Sightings Table
- Reported sightings for cases
- Photos and descriptions
- Confidence levels and status

### Notifications Table
- User notifications
- Read/unread status

### Admin Logs Table
- Audit trail
- Case modifications

### Helpline Contacts Table
- Emergency contacts
- Police and NGO information

## 🔒 Security Features

- **Password Hashing**: bcrypt encryption for all passwords
- **SQL Injection Prevention**: Prepared statements with parameterized queries
- **Input Sanitization**: htmlspecialchars() for all user input
- **Session Management**: Secure PHP sessions
- **Role-Based Access Control**: Restrict features by user role
- **File Upload Validation**: Type checking and size limits
- **CSRF Protection**: Ready for implementation (WIP)

## 🚨 Important Notes

### For Development/Testing
1. Default credentials can be created by registering new accounts
2. Email verification is optional in development mode
3. Notifications use PHP mail() for testing

### For Production
1. Implement SSL/HTTPS
2. Configure proper email service (PHPMailer)
3. Set strict CORS headers
4. Enable CSRF token validation
5. Implement rate limiting
6. Set proper file permissions
7. Use environment variables for sensitive data
8. Configure automated backups

## 🤝 Contributing

This is a public benefit project. Contributions are welcome:
- Report bugs and issues
- Suggest new features
- Improve documentation
- Help with internationalization

## 📞 Support

For issues or questions:
- Check the documentation
- Review error logs in `config/database.php`
- Test with sample data first

## 📜 License

This project is open source and available for humanitarian use.

## 🎓 Learning Objectives

This project demonstrates:
- Object-Oriented PHP programming
- Database design and SQL
- User authentication and authorization
- File upload handling
- Input validation and sanitization
- Session management
- Responsive web design
- Bootstrap framework usage
- RESTful API concepts

## 🔄 Future Enhancements

- [ ] Google Maps integration for location tracking
- [ ] SMS notification system
- [ ] Machine learning for image matching
- [ ] Social media integration
- [ ] Mobile app version
- [ ] Multi-language support
- [ ] Advanced reporting and analytics
- [ ] Blockchain for case verification

---

**Last Updated**: April 2026
**Version**: 1.0
