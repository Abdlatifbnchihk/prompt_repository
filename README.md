# PromptVault 🗂️

A modern, secure web application for managing and sharing AI prompts within teams. Built with PHP, MySQL, and Bootstrap 5, featuring a sleek dark UI and role-based access control.

## ✨ Features

### 🔐 Authentication & Authorization
- User registration and login system
- Session-based authentication
- Role-based access control (User, Admin, Moderator)
- Secure password hashing with PHP's `password_hash()`

### 📝 Prompt Management
- Create, read, update, and delete prompts
- Category-based organization
- Rich text content support
- Real-time character counting
- Search and filter by categories

### 👥 User Roles
- **Users**: Create and manage their own prompts
- **Admins**: Full access to all prompts and user management
- **Moderators**: Enhanced permissions for content moderation

### 🎨 Modern UI/UX
- Dark theme with custom CSS variables
- Responsive Bootstrap 5 design
- Animated transitions and hover effects
- Grid background pattern
- Mobile-friendly interface

## 🛠️ Technology Stack

### Backend
- **PHP 8.x** - Server-side scripting
- **MySQL** - Database management
- **PDO** - Database abstraction layer
- **Sessions** - User authentication state

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Custom styling with CSS variables
- **Bootstrap 5** - Responsive framework
- **Bootstrap Icons** - Icon library
- **Google Fonts** - Typography (Space Mono, Syne)

### Development Tools
- **Git** - Version control
- **VS Code** - Development environment

## 📁 Project Structure

```
Prompt Repository/
├── index.php              # Landing page
├── db.php                 # Database configuration
├── README.md              # Project documentation
├── Auth/                  # Authentication module
│   ├── log in.php        # User login page
│   ├── register.php      # User registration page
│   └── log out.php       # Logout handler
├── Prompts/               # Main application
│   ├── index.php         # Prompt library (dashboard)
│   ├── create.php        # Create new prompt
│   ├── edit.php          # Edit existing prompt
│   └── delete.php        # Delete prompt
└── Admin/                 # Administrative features
    ├── dashboard.php     # Admin dashboard
    └── Categories.php    # Category management
```

## 🗄️ Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Categories Table
```sql
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Prompts Table
```sql
CREATE TABLE prompts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);
```

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Composer (optional, for dependency management)

### 1. Clone the Repository
```bash
git clone <repository-url>
cd "Prompt Repository"
```

### 2. Database Setup
1. Create a MySQL database named `prompt_repository`
2. Import the schema from the SQL files above, or run:
```sql
-- Run these SQL commands in your MySQL client
-- (Copy the CREATE TABLE statements from above)
```

### 3. Configure Database Connection
Edit `db.php` with your database credentials:
```php
$host = 'localhost';
$dbname = 'prompt_repository';
$username = 'your_username';
$password = 'your_password';
```

### 4. Web Server Configuration
- Place the project in your web server's document root
- Ensure PHP has proper permissions for session handling
- Configure URL rewriting if using clean URLs

### 5. Initial Data (Optional)
Insert some sample categories:
```sql
INSERT INTO categories (name) VALUES
('Code'), ('SQL'), ('Marketing'), ('DevOps'), ('Documentation');
```

## 🔧 Configuration

### PHP Settings
Ensure these PHP extensions are enabled:
- `pdo_mysql`
- `mbstring` (for Unicode support)
- `session`

### Security Considerations
- Change default database credentials
- Use HTTPS in production
- Implement CSRF protection for forms
- Add rate limiting for authentication endpoints
- Sanitize all user inputs

## 📱 Usage

### For Regular Users
1. **Register**: Create an account with username, email, and password
2. **Login**: Access your account
3. **Browse Prompts**: View all shared prompts in the library
4. **Create Prompts**: Add new prompts with titles, content, and categories
5. **Edit/Delete**: Modify your own prompts

### For Administrators
1. **Dashboard Access**: Navigate to `/Admin/dashboard.php`
2. **User Management**: View and manage all users
3. **Category Management**: Add/edit/delete prompt categories
4. **Content Moderation**: Oversee all prompts and user activity

## 🎨 UI Components

### Color Scheme
- **Background**: `#0a0d14` (Dark navy)
- **Surface**: `#111520` (Slightly lighter navy)
- **Accent**: `#00f5a0` (Bright green)
- **Secondary**: `#00b4d8` (Cyan)
- **Text**: `#e8eaf0` (Light gray)
- **Muted**: `#5a6380` (Medium gray)

### Key Features
- **Responsive Design**: Works on desktop, tablet, and mobile
- **Dark Theme**: Easy on the eyes for long sessions
- **Smooth Animations**: CSS transitions for better UX
- **Grid Background**: Subtle pattern for visual interest
- **Form Validation**: Client and server-side validation

## 🔒 Security Features

- **Password Hashing**: Uses `PASSWORD_DEFAULT` algorithm
- **SQL Injection Protection**: Prepared statements with PDO
- **XSS Prevention**: `htmlspecialchars()` for output escaping
- **Session Security**: Proper session handling
- **Role-Based Access**: Different permissions per user type

## 🚀 Deployment

### Production Checklist
- [ ] Update database credentials
- [ ] Enable HTTPS
- [ ] Configure error logging
- [ ] Set up backups
- [ ] Optimize PHP settings
- [ ] Enable opcode caching
- [ ] Set proper file permissions

### Environment Variables
Consider using environment variables for sensitive data:
```php
$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'prompt_repository';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 👨‍💻 Author

Built with ❤️ for efficient prompt management

---

**PromptVault** - Where great prompts are shared and organized.