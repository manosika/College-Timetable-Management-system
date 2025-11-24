# College Timetable Management System

A comprehensive timetable management system for colleges built with PHP and Kudu.

## Features

- User Authentication (Admin, Faculty, Students)
- Course Management
- Room Management
- Faculty Management
- Timetable Generation
- Conflict Detection
- Timetable Viewing and Export
- Reports Generation

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx Web Server
- Composer (PHP Package Manager)

## Installation

1. Clone the repository
2. Create a MySQL database named `college_timetable`
3. Import the database schema from `database/schema.sql`
4. Configure database connection in `config/database.php`
5. Run `composer install` to install dependencies
6. Configure your web server to point to the `public` directory
7. Access the application through your web browser

## Directory Structure

```
├── config/             # Configuration files
├── database/          # Database schema and migrations
├── public/            # Publicly accessible files
├── src/               # Source code
│   ├── controllers/   # Controller classes
│   ├── models/        # Model classes
│   ├── views/         # View templates
│   └── helpers/       # Helper functions
├── assets/            # Static assets (CSS, JS, images)
└── vendor/            # Composer dependencies
```

## Security

- All user passwords are hashed using bcrypt
- Input validation and sanitization
- CSRF protection
- XSS prevention

## License

MIT License 