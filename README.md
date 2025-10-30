# E-Learning System

A comprehensive web-based learning management system built with PHP, MySQL, and Bootstrap.

## Features

- **User Management**: Students, Instructors, and Administrators
- **Course Management**: Create, edit, and manage courses
- **Lesson System**: Organized lessons with video support
- **Quiz System**: Interactive quizzes with multiple question types
- **Enrollment System**: Student course enrollment and tracking
- **Progress Tracking**: Monitor learning progress and completion
- **File Uploads**: Support for course materials and attachments
- **Responsive Design**: Mobile-friendly interface using Bootstrap

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- GD extension for image processing
- PDO MySQL extension

## Installation

1. **Clone or download the project**
   ```bash
   git clone <repository-url>
   cd e-learning
   ```

2. **Database Setup**
   - Create a MySQL database named `e_learning`
   - Import the database schema:
     ```bash
     mysql -u root -p e_learning < database.sql
     ```

3. **Configuration**
   - Copy `.env` file and update database credentials:
     ```
     DB_HOST=localhost
     DB_NAME=e_learning
     DB_USER=your_username
     DB_PASS=your_password
     ```

4. **Permissions**
   - Set write permissions for uploads directory:
     ```bash
     chmod 755 public/uploads/
     ```

5. **Web Server Setup**
   - Point your web server document root to the `public` folder
   - Enable URL rewriting if needed

## Directory Structure

```
e-learning/
├── config/                 # Configuration files
│   ├── db.php             # Database connection
│   └── app.php            # Application settings
├── public/                # Web accessible files
│   ├── index.php          # Landing page
│   ├── login.php          # User authentication
│   ├── register.php       # User registration
│   ├── dashboard.php      # Role-based dashboard
│   ├── courses/           # Course management
│   │   ├── list.php       # Course catalog
│   │   ├── create.php     # Create new course
│   │   ├── edit.php       # Edit course
│   │   └── delete.php     # Delete course
│   ├── lessons/           # Lesson management
│   │   ├── list.php       # Lesson listing
│   │   ├── create.php     # Create lesson
│   │   ├── edit.php       # Edit lesson
│   │   └── delete.php     # Delete lesson
│   ├── enrollments/       # Student enrollments
│   │   ├── enroll.php     # Course enrollment
│   │   └── my-courses.php # Student's enrolled courses
│   ├── quizzes/           # Quiz system
│   │   ├── list.php       # Quiz listing
│   │   ├── take.php       # Take quiz
│   │   ├── results.php    # Quiz results
│   │   ├── create.php     # Create quiz
│   │   ├── edit.php       # Edit quiz
│   │   └── delete.php     # Delete quiz
│   ├── progress/          # Progress tracking
│   │   └── track.php      # Learning progress
│   ├── partials/          # Shared UI components
│   │   ├── header.php     # Page header
│   │   ├── nav.php        # Navigation menu
│   │   └── footer.php     # Page footer
│   └── uploads/           # File uploads directory
├── src/                   # Core application logic
│   ├── auth.php           # Authentication functions
│   ├── middleware.php     # Role-based access control
│   ├── helpers.php        # Utility functions
│   ├── validation.php     # Input validation
│   ├── uploads.php        # File upload handling
│   └── content.php        # Content management
├── database.sql           # Database schema
├── .env                   # Environment configuration
└── README.md             # This file
```

## Default Accounts

After importing the database, you can use these default accounts:

- **Admin**: admin@example.com / password
- **Instructor**: instructor@example.com / password  
- **Student**: student@example.com / password

⚠️ **Important**: Change these default passwords immediately in production!

## User Roles

### Student
- Browse and enroll in courses
- Access course lessons and materials
- Take quizzes and view results
- Track learning progress
- View enrolled courses

### Instructor
- Create and manage courses
- Add lessons to courses
- Create quizzes and assessments
- View student enrollment and progress
- Upload course materials

### Admin
- All instructor privileges
- Manage all users and courses
- System administration
- Access to all content

## Security Features

- Password hashing using PHP's `password_hash()`
- CSRF protection on forms
- Input sanitization and validation
- Role-based access control
- Session management
- Rate limiting for login attempts
- File upload security

## Configuration Options

Edit `.env` file to customize:

```env
# Application Settings
APP_NAME="E-Learning System"
APP_URL="http://localhost"
APP_ENV="development"
APP_DEBUG=true

# Database
DB_HOST="localhost"
DB_NAME="e_learning"
DB_USER="root"
DB_PASS=""

# Security
SESSION_LIFETIME=3600
MAX_LOGIN_ATTEMPTS=5
LOGIN_LOCKOUT_TIME=900

# File Uploads
UPLOAD_MAX_SIZE=10485760
```

## Development

### Adding New Features

1. Create new PHP files in appropriate directories
2. Follow the existing code structure and naming conventions
3. Use the provided authentication and validation functions
4. Implement proper error handling
5. Test with different user roles

### Database Changes

1. Update `database.sql` with new table structures
2. Create migration scripts for existing installations
3. Update relevant PHP models and functions

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in `.env`
   - Ensure MySQL server is running
   - Verify database exists

2. **File Upload Issues**
   - Check `uploads/` directory permissions
   - Verify PHP upload settings (`upload_max_filesize`, `post_max_size`)
   - Check disk space

3. **Login Issues**
   - Clear browser sessions/cookies
   - Check user account status in database
   - Verify password hash format

4. **Permission Denied**
   - Check user roles in database
   - Verify session data
   - Review middleware functions

## License

This project is open source and available under the [MIT License](LICENSE).

## Support

For support and questions, please create an issue in the project repository.

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

---

Built with ❤️ for education and learning.