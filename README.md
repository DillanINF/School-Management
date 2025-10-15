# School Management System Pro

🎓 A comprehensive, modern school management system built with PHP native and Tailwind CSS. This system provides complete solutions for managing all aspects of school operations including students, teachers, classes, attendance, exams, fees, library, and more.

## ✨ Key Features

### 👥 User Management
- Multi-role authentication (Admin, Teachers, Students, Parents, Staff)
- Secure login with password hashing
- Session management and access control
- User profile management

### 📚 Academic Management
- **Student Management**: Complete student lifecycle management with detailed profiles
- **Teacher Management**: Staff records, qualifications, and specializations
- **Class Management**: Classes, sections, and subject assignments
- **Subject Management**: Curriculum and subject allocation
- **Academic Year Management**: Year tracking and transitions

### 📊 Attendance System
- Daily attendance marking with multiple statuses (Present, Absent, Late, Half-day)
- Class-wise attendance tracking
- Student attendance reports and analytics
- Teacher attendance management
- Automated attendance percentages

### 📝 Examination & Grading
- Multiple exam types (Mid-term, Final, Unit tests, etc.)
- Exam scheduling and management
- Grade entry and management
- Report card generation
- Performance analytics

### 💰 Fee Management
- Fee type configuration (Tuition, Library, Lab, etc.)
- Fee assignment to students
- Payment collection with multiple methods
- Receipt generation with unique numbers
- Pending fees tracking
- Payment history and reports

### 📖 Library Management
- Book inventory management
- ISBN tracking
- Book issue and return system
- Fine calculation for overdue books
- Book availability tracking
- Issue history

### 📋 Assignment & Homework
- Homework assignment by teachers
- Student submission tracking
- Grading and feedback system
- Due date management
- File attachments support

### 📅 Events & Announcements
- School event calendar
- Event categorization (Academic, Cultural, Sports, etc.)
- Announcement system with priorities
- Target audience selection
- Event reminders

### 📈 Reports & Analytics
- Comprehensive student reports
- Attendance analytics
- Academic performance reports
- Financial reports
- Custom report generation
- Data visualization with charts

### 🎨 Modern UI/UX
- Responsive design for all devices
- Modern sidebar navigation
- Interactive dashboard with real-time statistics
- Beautiful color-coded cards and layouts
- FontAwesome icons
- Smooth transitions and animations

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+ (Native, no frameworks)
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **CSS Framework**: Tailwind CSS (CDN)
- **Icons**: FontAwesome 6.4
- **Architecture**: MVC Pattern with PDO

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx Web Server
- mod_rewrite enabled (for Apache)
- PDO MySQL extension
- 50MB minimum disk space

## 🚀 Installation

### Step 1: Clone/Download the Project
```bash
cd d:/laragon/www/
git clone [repository-url] native
```

### Step 2: Database Setup
1. Open phpMyAdmin or MySQL command line
2. Create a new database (or use existing `school_management`)
3. Import the complete database:
```bash
mysql -u root -p school_management < school_management_complete.sql
```

### Step 3: Configure Database Connection
Open `config/database.php` and update credentials:
```php
private $host = "localhost";
private $db_name = "school_management";
private $username = "root";
private $password = "";
```

### Step 4: Set Permissions (Linux/Mac)
```bash
chmod -R 755 /path/to/native
chmod -R 777 /path/to/native/uploads # if uploads directory exists
```

### Step 5: Access the System
1. Start your web server (Laragon/XAMPP/WAMP)
2. Navigate to: `http://localhost/native`
3. Login with default credentials:
   - **Email**: admin@school.com
   - **Password**: admin123

⚠️ **Important**: Change the default password after first login!

## 📁 Directory Structure

```
native/
├── auth/                      # Authentication modules
│   ├── login.php
│   └── logout.php
├── config/                    # Configuration files
│   └── database.php          # Database connection
├── models/                    # Data models (MVC)
│   ├── Student.php
│   ├── Teacher.php
│   ├── ClassModel.php
│   └── Attendance.php
├── includes/                  # Reusable components
│   ├── header.php
│   └── sidebar.php
├── students/                  # Student management
│   ├── list.php
│   ├── add.php
│   ├── edit.php
│   └── view.php
├── teachers/                  # Teacher management
│   ├── list.php
│   └── add.php
├── classes/                   # Class management
│   ├── list.php
│   └── add.php
├── attendance/                # Attendance system
│   ├── mark.php
│   └── view.php
├── exams/                     # Examination module
├── fees/                      # Fee management
│   ├── collect.php
│   ├── pending.php
│   └── history.php
├── library/                   # Library module
│   ├── books.php
│   └── issue.php
├── homework/                  # Assignment module
├── events/                    # Events management
│   └── index.php
├── announcements/            # Announcements
│   └── index.php
├── reports/                   # Reporting system
│   ├── students.php
│   ├── attendance.php
│   └── financial.php
├── settings/                  # System settings
├── index.php                  # Login page
├── dashboard.php              # Main dashboard
├── school_management_complete.sql  # Complete database
└── README.md                  # Documentation
```

## 🔐 Security Features

1. **Password Security**
   - Passwords hashed using `password_hash()` with bcrypt
   - Secure password verification

2. **SQL Injection Prevention**
   - All queries use PDO prepared statements
   - Parameter binding for all user inputs

3. **XSS Protection**
   - All outputs escaped using `htmlspecialchars()`
   - Input validation and sanitization

4. **Session Security**
   - Session-based authentication
   - Automatic session timeout
   - Secure session handling

5. **Access Control**
   - Role-based access control (RBAC)
   - Page-level authentication checks
   - Unauthorized access prevention

## 👤 Default User Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@school.com | admin123 |

## 🎯 Quick Start Guide

### For Administrators:
1. Login to dashboard
2. Set up academic year in Settings
3. Add subjects in Classes → Subjects
4. Add teachers in Teachers → Add Teacher
5. Create classes in Classes → Add Class
6. Add students in Students → Add Student
7. Assign students to classes
8. Start marking attendance!

### Daily Operations:
- Mark attendance: Attendance → Mark Attendance
- Collect fees: Fees → Collect Fee
- Post announcements: Announcements → New Announcement
- Create events: Events → New Event
- Issue library books: Library → Issue Book

## 📊 Database Schema

The system includes **20+ tables** covering:
- Users and authentication
- Students, Teachers, Parents
- Classes and Subjects
- Attendance (Students & Teachers)
- Exams and Grades
- Fee Management
- Library System
- Homework/Assignments
- Events and Announcements
- Notifications
- Leave Requests

Full schema available in `school_management_complete.sql`

## 🔧 Configuration

### Database Configuration
`config/database.php` - Update database credentials

### Adding New Features
1. Create model in `models/` directory
2. Create views in respective module directory
3. Update sidebar navigation in `includes/sidebar.php`
4. Add necessary database tables

## 🐛 Troubleshooting

### Common Issues:

**Login not working:**
- Check database connection in `config/database.php`
- Verify user exists in database
- Clear browser cookies/cache

**Pages showing errors:**
- Enable error reporting in `index.php`
- Check PHP error logs
- Verify database tables exist

**Attendance not saving:**
- Check database connection
- Verify class has students enrolled
- Check browser console for errors

## 🤝 Contributing

Contributions are welcome! Please:
1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📝 License

This project is licensed under the MIT License.

## 🙏 Acknowledgments

- TailwindCSS for the beautiful UI framework
- FontAwesome for the comprehensive icon set
- PHP community for excellent documentation

## 📧 Support

For issues, questions, or suggestions:
- Create an issue on GitHub
- Contact: support@schoolmanagement.com

## 🔄 Version History

### v2.0.0 (Current)
- Complete system redesign
- Modern UI with Tailwind CSS
- Comprehensive module additions
- Enhanced security features
- Advanced reporting system
- Library management
- Fee collection system
- Event and announcement system

---

**Made with ❤️ for educational institutions worldwide**