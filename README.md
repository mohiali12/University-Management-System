# Iqra University Management System (EduMate)

A modern, responsive web-based university management system built with HTML, CSS, JavaScript, PHP, and MySQL. This system provides authentication, student dashboard, and database management for Iqra University.

## Features

- **Modern UI/UX Design**: Mobile-first responsive design with beautiful gradients and animations
- **User Authentication**: Secure login and registration system with form validation
- **Student Dashboard**: Comprehensive dashboard showing academic overview, courses, attendance, and announcements
- **Database Integration**: Complete MySQL database with proper relationships and sample data
- **Security**: Password hashing, SQL injection prevention, and session management
- **Real-time Validation**: Client-side and server-side form validation

## Screenshots

The system includes:
1. **Onboarding Screen**: Welcome screen with university building background
2. **Login Page**: Clean login form with EduMate branding
3. **Registration Page**: Comprehensive signup form with validation
4. **Dashboard**: Feature-rich student dashboard with statistics and announcements

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Server**: Apache (XAMPP)
- **Icons**: Font Awesome 6.0
- **Fonts**: Google Fonts (Inter)

## Installation & Setup

### Prerequisites

- XAMPP (Apache + MySQL + PHP)
- Web browser (Chrome, Firefox, Safari, Edge)
- Text editor (optional, for modifications)

### Step 1: Setup XAMPP

1. Download and install XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Start Apache and MySQL services from XAMPP Control Panel

### Step 2: Database Setup

1. Open phpMyAdmin in your browser: `http://localhost/phpmyadmin`
2. Click on "Import" tab
3. Choose the file: `database/setup.sql`
4. Click "Go" to execute the SQL script

Alternatively, you can:
1. Create a new database named `iqra_university`
2. Copy and paste the contents of `database/setup.sql` into the SQL tab
3. Execute the script

### Step 3: Access the Application

1. Open your web browser
2. Navigate to: `http://localhost/university/`
3. You should see the onboarding screen

## Default Login Credentials

The system comes with pre-created test accounts:

### Admin Account
- **Student ID**: `ADMIN-2024-0001`
- **Password**: `admin123`

### Student Account
- **Student ID**: `IQRA-2024-0001`
- **Password**: `student123`

## File Structure

```
university/
├── index.html              # Onboarding/Welcome page
├── login.html              # Login page
├── signup.html             # Registration page
├── dashboard.html          # Student dashboard
├── css/
│   └── style.css          # Main stylesheet
├── js/
│   └── auth.js            # Authentication JavaScript
├── php/
│   └── auth.php           # Backend authentication handler
├── database/
│   └── setup.sql          # Database schema and sample data
└── README.md              # This file
```

## Database Schema

The system includes the following main tables:

- **users**: Student authentication and basic information
- **student_profiles**: Extended student information
- **departments**: University departments
- **programs**: Academic programs
- **courses**: Course information
- **enrollments**: Student course enrollments
- **attendance**: Attendance records
- **announcements**: System announcements
- **assignments**: Course assignments
- **assignment_submissions**: Student submissions

## Features in Detail

### Authentication System
- Secure password hashing using PHP's `password_hash()`
- Session management
- Form validation (client-side and server-side)
- Email format validation
- Student ID format validation
- Password strength requirements

### Dashboard Features
- Academic overview with CGPA and credit hours
- Current course enrollment display
- Attendance statistics
- Recent announcements
- Responsive design for mobile and desktop

### Security Features
- SQL injection prevention using prepared statements
- XSS protection
- CSRF protection ready
- Secure session handling
- Password complexity requirements

## Customization

### Changing University Information
1. Update the university name in HTML files
2. Modify the logo in the login/signup pages
3. Update database sample data in `setup.sql`

### Styling Modifications
1. Edit `css/style.css` for visual changes
2. Modify color scheme by updating CSS custom properties
3. Change fonts by updating Google Fonts imports

### Adding New Features
1. Create new PHP files in the `php/` directory
2. Add corresponding JavaScript in the `js/` directory
3. Update database schema as needed

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Ensure MySQL is running in XAMPP
   - Check database credentials in `php/auth.php`
   - Verify database name is `iqra_university`

2. **Login Not Working**
   - Check if database tables are created properly
   - Verify sample users exist in the database
   - Check browser console for JavaScript errors

3. **Styling Issues**
   - Clear browser cache
   - Check if CSS file is loading properly
   - Verify Font Awesome and Google Fonts are accessible

4. **Form Validation Not Working**
   - Enable JavaScript in your browser
   - Check browser console for errors
   - Verify `js/auth.js` is loading correctly

## Browser Compatibility

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance Optimization

- CSS and JavaScript are minification-ready
- Images are optimized for web
- Database queries use proper indexing
- Responsive images for different screen sizes

## Security Considerations

- Change default passwords before production use
- Update database credentials
- Enable HTTPS in production
- Implement rate limiting for login attempts
- Regular security updates

## Future Enhancements

- Email verification system
- Password reset functionality
- Advanced dashboard analytics
- Course management system
- Grade management
- Fee management
- Mobile app integration
- API development

## Support

For technical support or questions:
- Check the troubleshooting section
- Review browser console for errors
- Verify XAMPP services are running
- Check database connection and data

## License

This project is created for educational purposes. Feel free to modify and use according to your needs.

---

**Developed for Iqra University Management System**  
*A modern approach to university administration*