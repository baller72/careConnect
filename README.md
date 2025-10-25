# Care Connect Physiotherapy Management System

A comprehensive web application for managing physiotherapy clinics built with PHP and MySQL.

## Project Structure

```
careConnect/
├── includes/           # Shared components and utilities
│   ├── auth.php        # Authentication check
│   ├── db.php          # Database connection
│   ├── footer.php      # Page footer and closing tags
│   ├── header.php      # HTML head and opening body tags
│   ├── header_section.php # Main content area header
│   └── sidebar.php     # Navigation sidebar
├── assets/             # Static assets (CSS, JS, images)
├── config.php          # Application configuration
├── db.sql              # Database schema and initial data
├── index.php           # Dashboard (main page)
├── login.php           # User login page
├── logout.php          # User logout handler
├── install.php         # Database installation script
├── patients.php        # Patient management
├── appointments.php    # Appointment scheduling
├── evaluation.php      # Clinical evaluation
├── sessions.php        # Treatment sessions
├── followup.php        # Patient follow-up and progress tracking
├── billing.php         # Invoice and billing management
└── reports.php         # Reports and analytics
```

## Installation

1. Place the project files in your web server directory (e.g., `www/careConnect`)
2. Create a MySQL database
3. Update the database configuration in `config.php` if needed
4. Run the installation script by visiting `http://localhost/careConnect/install.php`
5. Access the application at `http://localhost/careConnect/login.php`

## Default Login Credentials

- Email: `dr.dubois@careconnect.fr`
- Password: `password`

## Features

- Patient management
- Appointment scheduling
- Clinical evaluations
- Treatment sessions tracking
- Progress monitoring
- Billing and invoicing
- Reporting and analytics
- Responsive design

## Technologies Used

- PHP 7.4+
- MySQL 5.7+
- HTML5, CSS3, JavaScript
- Tailwind CSS
- Chart.js for data visualization
- Font Awesome icons

## Database Schema

The database includes tables for:
- Users (therapists)
- Patients
- Appointments
- Clinical evaluations
- Diagnoses
- Treatment plans
- Treatment sessions
- Progress measurements
- Final assessments
- Medical documents
- Invoices
- Therapist availability
- Holidays
- Notes and reminders
- Activity logs
- System settings

## Security Features

- Password hashing
- Session management
- SQL injection prevention
- XSS protection
- CSRF protection (implemented in forms)
- Secure authentication

## Customization

To customize the application:
1. Modify the database connection settings in `config.php`
2. Update the clinic information in the `system_settings` table
3. Add or modify features as needed
4. Customize the UI by editing the template files in `includes/`

## License

This project is for educational and demonstration purposes.