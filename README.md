# 🚀 IAPT Internship Portal

**The Ultimate Internship Management System** - A powerful, feature-rich web portal designed to streamline internship programs with advanced task management, performance tracking, and comprehensive reporting capabilities.

🌐 **Live Website**: [iapt.free.nf](https://iapt.free.nf)

---

## ✨ Key Features

### 👨‍💼 **For Mentors** - Complete Management Suite
- 📋 **Task Assignment & Tracking** - Create, assign, and monitor intern tasks with real-time status updates
- 📊 **PDF Report Generation** - Generate comprehensive performance reports with one-click printing
- ⭐ **Advanced Evaluation System** - Rate interns with star ratings, scores, and detailed feedback
- 📈 **Performance Analytics** - View detailed statistics on task completion and intern progress
- 👥 **Intern Management** - Oversee multiple interns with individual progress tracking
- 🔄 **Real-time Task Updates** - Instantly mark tasks as completed or pending
- 📝 **Log Review System** - Monitor daily intern logs with GitHub repository links

### 👨‍🎓 **For Interns** - Streamlined Experience
- 📝 **Daily Log Submission** - Submit detailed daily progress logs with GitHub repo integration
- 🔗 **GitHub Integration** - Link your repositories directly to daily logs
- 📋 **Task Dashboard** - View assigned tasks with clear status indicators
- 💬 **Feedback System** - Receive and view mentor evaluations and comments
- 📊 **Progress Tracking** - Monitor your own performance and completion rates
- 🎯 **Goal Management** - Track task deadlines and completion status

### 👨‍💻 **For Administrators** - Full System Control
- 👥 **User Management** - Complete control over mentors, interns, and system users
- 📊 **System Analytics** - Overview of entire internship program performance
- 🔧 **System Configuration** - Manage system-wide settings and permissions
- 📈 **Comprehensive Reports** - Access to all logs, evaluations, and performance data
- 🛡️ **Security Management** - Role-based access control and user authentication

### 🎨 **Modern User Experience**
- 📱 **Fully Responsive Design** - Perfect on desktop, tablet, and mobile devices
- 🌈 **Beautiful Gradient UI** - Modern design with smooth animations and hover effects
- ⚡ **Lightning Fast** - Optimized performance with clean, efficient code
- 🎯 **Intuitive Navigation** - User-friendly interface with role-based dashboards
- 🖨️ **Print-Ready Reports** - Professional PDF generation for documentation
- 🔔 **Real-time Updates** - Instant feedback and status changes

---

## 🛠️ Advanced Technical Features

### 📊 **Comprehensive Reporting System**
- **PDF Report Generation** - Professional, print-ready performance reports
- **Real-time Analytics** - Live statistics on task completion rates
- **Performance Metrics** - Detailed tracking of intern progress and mentor efficiency
- **Export Capabilities** - Generate reports for external documentation

### 🔗 **GitHub Integration**
- **Repository Linking** - Direct integration with GitHub repositories in daily logs
- **Code Tracking** - Monitor intern coding progress through repo links
- **Version Control Integration** - Track project development alongside daily logs

### ⭐ **Advanced Evaluation System**
- **Star Rating System** - 5-star rating system for intern performance
- **Numerical Scoring** - Detailed numerical evaluations (1-10 scale)
- **Comment System** - Rich text feedback and mentoring notes
- **Historical Tracking** - Complete evaluation history for each intern

### 🔄 **Dynamic Task Management**
- **Real-time Status Updates** - Instant task status changes with AJAX
- **Bulk Operations** - Manage multiple tasks simultaneously
- **Task Analytics** - Completion rates and performance tracking
- **Deadline Management** - Task scheduling and deadline tracking

### 🎨 **Modern UI/UX Features**
- **Gradient Themes** - Beautiful color schemes for each user role
- **Hover Animations** - Smooth interactive elements
- **Responsive Tables** - Mobile-optimized data display
- **Loading States** - Professional loading indicators
- **Form Validation** - Client-side and server-side validation

---


## 🏗️ Project Structure

```
├── admin/                  # Admin panel files
│   ├── dashboard.php      # Admin dashboard
│   ├── interns.php        # Intern management
│   ├── logs.php           # Log management
│   ├── mentors.php        # Mentor management
│   └── tasks.php          # Task management
├── mentor/                # Mentor panel files
│   ├── assign_task.php    # Task assignment
│   ├── dashboard.php      # Mentor dashboard
│   ├── evaluations.php    # Evaluation system
│   ├── interns.php        # Intern overview
│   ├── logs.php           # View intern logs
│   ├── manage_tasks.php   # Task management
│   ├── tasks.php          # Task overview
│   └── update_task.php    # Task updates
├── intern/                # Intern panel files
│   ├── dashboard.php      # Intern dashboard
│   ├── feedback.php       # View feedback
│   ├── logs.php           # Submit daily logs
│   └── tasks.php          # View assigned tasks
├── includes/              # Shared components
│   ├── auth.php           # Authentication helper
│   ├── db.config.example.php # Database config template
│   ├── db.php             # Database configuration
│   ├── footer.php         # Common footer
│   ├── header.php         # Common header
│   └── sidebar.php        # Navigation sidebar
├── assets/                # Static assets
│   ├── admin.css          # Admin-specific styles
│   ├── app.js             # JavaScript functionality
│   ├── intern.css         # Intern-specific styles
│   ├── mentor.css         # Mentor-specific styles
│   └── style.css          # Main stylesheet
├── pdf/                   # PDF generation
│   └── print_report.php   # Report generation
├── sql/                   # Database files
│   └── database.sql       # Complete database schema
├── Screenshots/           # Application screenshots
├── .gitignore             # Git ignore rules
├── .htaccess              # Apache configuration
├── IAPT Logo.png          # Application logo
├── index.php              # Landing page
├── login.php              # Authentication page
├── logout.php             # Logout handler
└── README.md              # Project documentation
```

## 🚀 Quick Start Installation

### 💻 Prerequisites
- 🐍 **PHP 7.4+** - Server-side scripting
- 🗄️ **MySQL 5.7+** - Database management
- 🌐 **Web Server** - Apache/Nginx/XAMPP
- 🔧 **Git** - Version control (optional)

### ⚡ Lightning-Fast Setup

1. **📥 Get the Code**
   ```bash
   git clone <repository-url>
   cd iapt-internship-portal
   ```

2. **🗄️ Database Magic**
   - 📊 Import `sql/database.sql` into your MySQL database
   - 🔄 Copy `includes/db.config.example.php` → `includes/db.php`
   - ⚙️ Update your database credentials:
     ```php
     $host = 'localhost';              // 🏠 Your database host
     $dbname = 'iapt_portal';          // 📛 Your database name
     $username = 'your_username';      // 👤 Your database username
     $password = 'your_password';      // 🔐 Your database password
     ```

3. **🌐 Launch Your Server**
   - 📁 Place files in your web server's document root
   - 🔒 Ensure PHP has proper permissions
   - 🔧 Configure virtual host (if needed)

4. **🎉 Start Using!**
   - 🌍 Visit your domain/server URL
   - 🖘️ Click "Get Started" on the landing page
   - 🔑 Use the demo credentials below to explore

### 🔑 Demo Credentials

| Role | Username | Password | Access Level |
|------|----------|----------|-------------|
| 👨‍💼 **Admin** | `admin1` | `adminpass` | 🔧 Full System Control |
| 👨‍🏫 **Mentor** | `mentor1` | `mentorpass` | 📊 Reports & Evaluations |
| 👨‍🎓 **Intern** | `intern1` | `internpass` | 📝 Logs & Tasks |

## 🗄️ Database Schema

Powerful relational database design with optimized performance:
- 👤 **`users`** - Secure user accounts with role-based access control
- 📋 **`tasks`** - Comprehensive task assignments and progress tracking
- 📝 **`logs`** - Daily progress logs with GitHub repository integration
- ⭐ **`evaluations`** - Advanced assessment and feedback system
- 👨‍🏫 **`mentors`** - Mentor profiles and management data
- 👨‍🎓 **`interns`** - Intern profiles with mentor assignments

## 🔒 Enterprise-Grade Security

- 🔐 **SHA-256 Password Hashing** - Military-grade password protection
- 🎆 **Session Management** - Secure, timeout-based authentication
- 🚫 **Role-Based Access Control** - Granular permission system
- 🔒 **SQL Injection Prevention** - Prepared statements for all queries
- ✅ **Input Validation** - Comprehensive client and server-side validation
- 🔍 **XSS Protection** - HTML sanitization and output escaping

## 🛠️ Technology Stack

### Backend Powerhouse
- 🐍 **PHP 7.4+** - Robust server-side scripting
- 🗄️ **MySQL 5.7+** - Reliable relational database
- 🔄 **AJAX** - Seamless real-time updates

### Frontend Excellence
- 🌐 **HTML5** - Modern semantic markup
- 🎨 **CSS3** - Advanced styling with gradients and animations
- ⚡ **JavaScript** - Interactive user experience
- 📱 **Responsive Design** - Mobile-first approach

### Architecture
- 🏗️ **MVC-Inspired** - Clean separation of concerns
- 🔄 **Role-Based Modules** - Organized by user permissions
- 📁 **Modular Structure** - Easy maintenance and scaling

---

## 🎆 What Makes This Special?

✨ **Professional PDF Reports** - Generate beautiful, print-ready performance reports  
🔗 **GitHub Integration** - Seamlessly connect code repositories to daily logs  
⭐ **Advanced Rating System** - Comprehensive evaluation with stars and numerical scores  
📊 **Real-time Analytics** - Live performance tracking and statistics  
🎨 **Modern UI/UX** - Beautiful gradients and smooth animations  
📱 **Mobile Responsive** - Perfect experience on any device  

---

## 🤝 Contributing

We welcome contributions! Here's how to get started:

1. 🍴 **Fork** the repository
2. 🌱 **Create** a feature branch (`git checkout -b feature/amazing-feature`)
3. ✨ **Make** your changes
4. 🧪 **Test** thoroughly
5. 📤 **Submit** a pull request

## 🏆 Credits

**Developed with ❤️ by [Westuns](https://github.com/westuns)** for IAPT Internship Portal

---

## 📞 Support & Contact

Need help? We're here for you!

- 🐛 **Issues**: Report bugs via GitHub Issues
- 💬 **Discussions**: Join our community discussions
- 📧 **Email**: Contact the development team
- 📚 **Documentation**: Check our comprehensive guides

---

⭐ **Star this repository if you found it helpful!** ⭐
