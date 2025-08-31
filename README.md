# Social Network Web Application

A modern social network web application built with PHP, MySQL, and JavaScript. Users can create profiles, share posts, upload images, and interact with other users through likes and dislikes.

## Features

- **User Authentication**: Sign up and login functionality
- **Profile Management**: Edit profile pictures and user levels
- **Post Creation**: Create text posts with image uploads
- **Social Interactions**: Like and dislike posts
- **Responsive Design**: Works on desktop and mobile devices
- **Real-time Updates**: Dynamic content updates without page refresh

## Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript (jQuery)
- **Server**: Apache (XAMPP)
- **File Upload**: Image handling and storage

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/social-network.git
   cd social-network
   ```

2. **Set up your web server**
   - Install XAMPP or similar local server
   - Place the project in your `htdocs` folder

3. **Configure the database**
   - Create a MySQL database
   - Import the schema from `database/schema.sql`
   - Update `config/database.php` with your database credentials

4. **Set up file permissions**
   - Ensure the `uploads/` directory is writable
   - Set appropriate permissions for file uploads

5. **Access the application**
   - Open your browser and navigate to `http://localhost/WebProject`

## Project Structure

```
WebProject/
├── api/                 # API endpoints
│   ├── posts.php       # Post management
│   └── profile.php     # Profile updates
├── assets/             # Static assets
│   ├── css/           # Stylesheets
│   ├── js/            # JavaScript files
│   └── images/        # Images and icons
├── auth/               # Authentication
│   ├── login.php      # Login page
│   ├── signup.php     # Signup page
│   └── logout.php     # Logout functionality
├── classes/            # PHP classes
│   ├── User.php       # User management
│   └── Post.php       # Post management
├── config/             # Configuration files
│   └── database.php   # Database connection
├── database/           # Database files
│   └── schema.sql     # Database schema
├── uploads/            # User uploaded files
├── dashboard.php      # Main dashboard
├── index.php          # Landing page
└── setup.php          # Initial setup
```

## Database Schema

The application uses the following main tables:
- `users`: User accounts and profiles
- `posts`: User posts and content
- `likes`: Post interaction tracking
- `dislikes`: Post interaction tracking

## API Endpoints

### Posts API (`api/posts.php`)
- `POST /api/posts.php?action=create` - Create a new post
- `DELETE /api/posts.php?action=delete&id={post_id}` - Delete a post
- `POST /api/posts.php?action=like&id={post_id}` - Like a post
- `POST /api/posts.php?action=dislike&id={post_id}` - Dislike a post

### Profile API (`api/profile.php`)
- `POST /api/profile.php?action=update` - Update profile fields
- `POST /api/profile.php?action=upload_pic` - Upload profile picture

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Support

For support and questions, please open an issue on GitHub or contact the development team.

## Screenshots

[Add screenshots of your application here]

## Changelog

### Version 1.0.0
- Initial release
- Basic social network functionality
- User authentication
- Post creation and interaction
- Profile management
