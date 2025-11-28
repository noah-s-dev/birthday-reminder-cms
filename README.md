# 🎂 Birthday Reminder CMS

A comprehensive web application for managing birthday reminders and celebrations. Built with modern web technologies, this CMS provides an intuitive interface for tracking important dates and never missing a birthday celebration.

## 🚀 Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Styling**: Custom CSS with modern design principles
- **Icons**: Font Awesome 6.0
- **Server**: Apache/Nginx (XAMPP/WAMP/LAMP)
- **Security**: PDO prepared statements, password hashing
- **Responsive Design**: Mobile-first approach

## 📋 Project Overview

The Birthday Reminder CMS is a web-based application designed to help users manage and track birthday celebrations for friends, family, and colleagues. It features a clean, modern interface with robust functionality for adding, editing, and organizing birthday information.

The system provides intelligent reminders, search capabilities, and a comprehensive dashboard to keep users informed about upcoming celebrations. Built with security and user experience in mind, it offers both basic and advanced features for effective birthday management.

## ✨ Key Features

### 🎯 Core Functionality
- **Birthday Management**: Add, edit, and delete birthday entries
- **Smart Reminders**: Configurable reminder notifications
- **User Authentication**: Secure login and registration system
- **Profile Management**: User profile customization
- **Search & Filter**: Advanced search with multiple criteria

### 🎨 User Experience
- **Responsive Design**: Works seamlessly on all devices
- **Modern UI**: Clean, intuitive interface with smooth animations
- **Dashboard**: Comprehensive overview of upcoming birthdays
- **Quick Actions**: Easy access to common functions
- **Visual Feedback**: Interactive elements with hover effects

### 🔒 Security Features
- **Password Hashing**: Secure password storage using bcrypt
- **SQL Injection Protection**: PDO prepared statements
- **Session Management**: Secure user sessions
- **Input Validation**: Comprehensive data sanitization
- **XSS Protection**: Output encoding and validation

## 👥 User Roles

### **Regular User**
- Manage personal birthday entries
- View upcoming birthdays
- Search and filter birthday data
- Update profile information
- Change password

### **System Administrator**
- All regular user capabilities
- Database management
- System configuration
- User management (future enhancement)

## 📁 Project Structure

```
birthday-reminder-cms/
├── 📁 assets/
│   ├── 📁 css/
│   │   └── style.css          # Main stylesheet
│   ├── 📁 js/
│   │   └── script.js          # JavaScript functionality
│   └── 📁 images/             # Image assets
├── 📁 config/
│   ├── config.php             # Application configuration
│   └── database.php           # Database connection
├── 📁 includes/
│   ├── User.php               # User management class
│   └── Birthday.php           # Birthday management class
├── 📁 sql/
│   └── setup.sql              # Database setup script
├── 📄 index.php               # Entry point
├── 📄 login.php               # User authentication
├── 📄 register.php            # User registration
├── 📄 dashboard.php           # Main dashboard
├── 📄 birthdays.php           # Birthday listing
├── 📄 add_birthday.php        # Add new birthday
├── 📄 edit_birthday.php       # Edit birthday
├── 📄 delete_birthday.php     # Delete birthday
├── 📄 profile.php             # User profile management
├── 📄 search.php              # Search functionality
├── 📄 logout.php              # User logout
└── 📄 README.md               # Project documentation
```

## 🛠️ Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Modern web browser

### Installation Steps

1. **Clone or Download the Project**
   ```bash
   # If using Git
   git clone https://github.com/noah-s-dev/birthday-reminder-cms.git
   # Or download and extract the ZIP file
   ```

2. **Set Up Web Server**
   - Place the project in your web server directory
   - Ensure PHP and MySQL are properly configured

3. **Database Setup**
   ```sql
   # Create a new MySQL database
   CREATE DATABASE birthday_reminder_cms;
   
   # Import the setup script
   mysql -u username -p birthday_reminder_cms < sql/setup.sql
   ```

4. **Configuration**
   - Edit `config/database.php`
   - Update database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'birthday_reminder_cms');
     define('DB_USER', 'your_username');
     define('DB_PASS', 'your_password');
     ```

5. **Access the Application**
   - Open your web browser
   - Navigate to: `http://localhost/birthday-reminder-cms`
   - Register a new account or use demo credentials
   - **Note**: If you're redirected to port 8080, the application will automatically redirect to the correct URL

### Demo Account
- **Username**: `demo_user`
- **Password**: `demo123`

## 📖 Usage

### Getting Started
1. **Registration**: Create a new account or use demo credentials
2. **Login**: Access your personalized dashboard
3. **Add Birthdays**: Start adding birthday entries for friends and family
4. **Manage Entries**: Edit, delete, and organize your birthday data
5. **Set Reminders**: Configure notification preferences

### Key Functions
- **Dashboard**: View upcoming birthdays and quick statistics
- **Birthday Management**: Add, edit, and organize birthday entries
- **Search**: Find specific birthdays using various criteria
- **Profile**: Update personal information and preferences
- **Responsive Design**: Use on desktop, tablet, or mobile devices

## 🎯 Intended Use

### **Personal Use**
- Track family and friend birthdays
- Personal reminder system
- Gift planning and preparation
- Social calendar management

### **Small Business**
- Employee birthday tracking
- Client relationship management
- Team building activities
- Customer appreciation programs

### **Educational Institutions**
- Student birthday management
- Faculty and staff tracking
- Event planning
- Community building

### **Non-Profit Organizations**
- Volunteer birthday recognition
- Donor appreciation
- Community engagement
- Relationship building

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---