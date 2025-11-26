# Twitter-Like Social Media Application

A fully-featured social media application built with Laravel 11 that allows users to share short messages (tweets), interact with other users' content through likes, and manage their profiles.

## 📋 Project Description

This Twitter-like application is a social media platform where users can express their thoughts, follow what others are saying, and engage with content through likes. The application emphasizes simplicity, user experience, and modern web development practices.

## ✨ Features Implemented

### 🔐 User Authentication
- **User Registration**: New users can create accounts with name, email, and password
- **Secure Login/Logout**: Password hashing using Laravel's built-in bcrypt
- **Protected Routes**: Authentication middleware ensures only logged-in users can post and like tweets
- **Session Management**: Persistent login sessions with "remember me" functionality

### 📝 Tweet Management

#### Create Tweet
- Simple, intuitive form to create new tweets
- Real-time character counter (280 character limit)
- Visual feedback when approaching character limit
- Automatic timestamp recording
- User association with every tweet

#### Display Tweets
- Clean, Twitter-like feed showing all tweets from all users
- Tweets ordered by newest first
- Display includes:
  - Author name (clickable to view profile)
  - Tweet content
  - Timestamp (human-readable format like "2 hours ago")
  - Like count
  - Edit/Delete buttons (for own tweets only)
  - "Edited" indicator if modified

#### Edit Tweet
- Users can edit only their own tweets
- Preserves original creation timestamp
- Automatically marks tweet as "edited"
- Real-time character counter in edit form
- Validation ensures content meets requirements

#### Delete Tweet
- Users can delete only their own tweets
- Confirmation dialog prevents accidental deletion
- Cascade deletion removes associated likes
- Success notification after deletion

### ❤️ Like System
- **Toggle Functionality**: Click to like, click again to unlike
- **Visual Feedback**: Heart icon fills when liked, outlined when not
- **Like Counter**: Displays total likes for each tweet
- **Unique Constraint**: Database prevents duplicate likes from same user
- **Real-time Updates**: Like count updates on page refresh
- **Universal Liking**: Users can like any tweet, including their own

### 👤 User Profile
- **Profile Page**: Dedicated page for each user
- **User Statistics**:
  - Total number of tweets posted
  - Total likes received across all tweets
  - Account join date (month and year)
- **Tweet History**: Complete list of user's tweets in reverse chronological order
- **Profile Access**: Clickable usernames throughout the application
- **Own Profile Link**: Easy access to view your own profile from navigation

### 💾 Database Design
- **Users Table**: Stores user account information with hashed passwords
- **Tweets Table**: 
  - Foreign key relationship to users
  - Content field with 280 character limit
  - Boolean flag for edit tracking
  - Timestamps for created/updated dates
- **Likes Table**:
  - Foreign key relationships to both users and tweets
  - Unique composite constraint (user_id, tweet_id)
  - Cascade deletion for data integrity

### 🎨 UI/UX Design
- **Responsive Layout**: Works seamlessly on mobile, tablet, and desktop
- **Tailwind CSS Styling**: Modern, clean interface with consistent design
- **Color Scheme**: Professional blue and gray color palette
- **Interactive Elements**:
  - Hover effects on buttons and links
  - Visual feedback for all actions
  - Loading states and transitions
- **Accessibility**: 
  - Semantic HTML structure
  - Proper heading hierarchy
  - ARIA labels where appropriate
- **Navigation**:
  - Fixed top navigation bar
  - Logo links to home page
  - Quick access to profile and logout
  - Mobile-responsive hamburger menu

### 💻 Code Quality
- **MVC Architecture**: Proper separation of concerns
- **Eloquent Relationships**: 
  - User hasMany Tweets
  - User hasMany Likes
  - Tweet belongsTo User
  - Tweet hasMany Likes
  - Like belongsTo User and Tweet
- **Form Validation**:
  - Server-side validation for all inputs
  - Required field enforcement
  - Character limit validation
  - Email format validation
- **Authorization**: Middleware and policy checks for edit/delete actions
- **Clean Code**: 
  - Descriptive variable names
  - Organized file structure
  - Comments where needed
  - PSR-12 coding standards

## 🚀 Installation Instructions

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL or SQLite database

### Step-by-Step Setup

1. **Clone the Repository**
   ```bash
   git clone <repository-url>
   cd midterm-lab_lenon
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Install Node Dependencies**
   ```bash
   npm install
   ```

4. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Setup**
   
   Edit `.env` file and configure your database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=twitter_app
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

   Or use SQLite (simpler option):
   ```env
   DB_CONNECTION=sqlite
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=twitter_app
   # DB_USERNAME=root
   # DB_PASSWORD=
   ```

   If using SQLite, create the database file:
   ```bash
   touch database/database.sqlite
   ```

6. **Run Migrations**
   ```bash
   php artisan migrate
   ```

7. **Build Frontend Assets**
   ```bash
   npm run build
   ```

8. **Start Development Server**
   ```bash
   php artisan serve
   ```

9. **Access the Application**
   
   Open your browser and navigate to: `http://localhost:8000`

## 📸 Application Screenshots

### Home Page / Tweet Feed
The main feed displays all tweets from all users in reverse chronological order. Authenticated users see a tweet composition box at the top, while guests see a prompt to login or register.

### User Registration
New users can create an account by providing their name, email, and password. Passwords are securely hashed before storage.

### Tweet Creation
The tweet creation form includes a real-time character counter that turns red when approaching or exceeding the 280 character limit.

### Like Functionality
Users can like/unlike tweets with a single click. Liked tweets display a filled red heart icon, while unliked tweets show an outlined heart.

### Edit Tweet
Users can edit their own tweets. The edit form pre-fills with the current content and maintains the character counter. Successfully edited tweets are marked with an "(edited)" label.

### User Profile
Profile pages display user statistics (total tweets, total likes received, join date) and a complete list of that user's tweets.

### Responsive Design
The application adapts to different screen sizes, with a mobile-friendly hamburger menu and responsive grid layouts.

## 🗄️ Database Schema

### Users Table
- `id`: Primary key
- `name`: User's display name
- `email`: Unique email address
- `password`: Hashed password
- `created_at`: Account creation timestamp
- `updated_at`: Last modification timestamp

### Tweets Table
- `id`: Primary key
- `user_id`: Foreign key to users table (CASCADE on delete)
- `content`: Tweet text (max 280 characters)
- `is_edited`: Boolean flag indicating if tweet was modified
- `created_at`: Tweet creation timestamp
- `updated_at`: Last modification timestamp

### Likes Table
- `id`: Primary key
- `user_id`: Foreign key to users table (CASCADE on delete)
- `tweet_id`: Foreign key to tweets table (CASCADE on delete)
- `created_at`: Like timestamp
- `updated_at`: Last modification timestamp
- **Unique Constraint**: (user_id, tweet_id) - prevents duplicate likes

## 🛠️ Technologies Used

- **Backend Framework**: Laravel 11
- **Frontend**: Blade Templates
- **Styling**: Tailwind CSS 3
- **JavaScript**: Alpine.js (via Laravel Breeze)
- **Authentication**: Laravel Breeze
- **Database**: MySQL / SQLite
- **Build Tool**: Vite
- **Dependency Management**: Composer, NPM

## 📚 API Routes

### Public Routes
- `GET /` - Home page (tweet feed)
- `GET /users/{user}` - User profile page

### Authentication Routes (Laravel Breeze)
- `GET /login` - Login form
- `POST /login` - Process login
- `POST /logout` - Logout user
- `GET /register` - Registration form
- `POST /register` - Process registration

### Protected Routes (Require Authentication)

#### Tweets
- `POST /tweets` - Create new tweet
- `GET /tweets/{tweet}/edit` - Edit tweet form
- `PUT /tweets/{tweet}` - Update tweet
- `DELETE /tweets/{tweet}` - Delete tweet

#### Likes
- `POST /tweets/{tweet}/like` - Toggle like/unlike

#### Profile
- `GET /profile` - Edit profile
- `PATCH /profile` - Update profile
- `DELETE /profile` - Delete account

## 🎯 Features Checklist

### Core Features (40 points)
- ✅ User Authentication
  - ✅ Registration with name, email, password
  - ✅ Login and logout functionality
  - ✅ Protected routes for authenticated users
  - ✅ Password hashing and security

- ✅ Tweet Management
  - ✅ Create Tweet
    - ✅ Form with max 280 characters
    - ✅ Character count display
    - ✅ Store with user_id and timestamp
  - ✅ Display Tweets
    - ✅ Show all tweets from all users
    - ✅ Display content, author, timestamp
    - ✅ Order by newest first
  - ✅ Edit Tweet
    - ✅ Users can edit only their own tweets
    - ✅ Update tweet content
    - ✅ Show "edited" indicator
  - ✅ Delete Tweet
    - ✅ Users can delete only their own tweets
    - ✅ Confirmation prompt
    - ✅ Remove from database

- ✅ Like System
  - ✅ Like any tweet
  - ✅ Unlike tweets
  - ✅ Display like count
  - ✅ Visual indicator for liked tweets
  - ✅ One like per user per tweet
  - ✅ Updates on page refresh

- ✅ User Profile
  - ✅ Display user's profile page
  - ✅ Show name and join date
  - ✅ List all user's tweets
  - ✅ Show tweet count and total likes received

### Technical Implementation
- ✅ Database Design
  - ✅ Proper migrations
  - ✅ Foreign key relationships
  - ✅ Appropriate data types
  - ✅ Timestamps

- ✅ Code Quality
  - ✅ Proper Controllers
  - ✅ Eloquent models with relationships
  - ✅ Clean, organized code
  - ✅ Blade components
  - ✅ Form validation

- ✅ UI/UX Design
  - ✅ Responsive design
  - ✅ Clean, user-friendly interface
  - ✅ Tailwind CSS styling
  - ✅ Consistent styling

### Documentation
- ✅ README.md file
  - ✅ Project description
  - ✅ Features implemented
  - ✅ Installation instructions
  - ✅ Database setup steps
  - ✅ Screenshots section
  - ✅ Credits and AI tools

## 🤖 AI Tools & Credits

### AI Assistance Used
This project was developed with the assistance of **GitHub Copilot** and **Claude AI**:

- **Code Generation**: AI assisted in generating boilerplate code for controllers, models, and migrations
- **Problem Solving**: AI provided guidance on Laravel best practices and Eloquent relationships
- **Debugging**: AI helped identify and resolve issues during development
- **Documentation**: AI assisted in creating comprehensive README documentation
- **Code Optimization**: AI suggested improvements for code quality and performance

### Learning Outcomes
While AI tools were used extensively, the developer:
- Understood and reviewed all generated code
- Made decisions about architecture and implementation
- Customized code to meet specific requirements
- Debugged and tested all functionality
- Gained deeper understanding of Laravel framework

## 📝 License

This project is open-source and available for educational purposes.

## 👨‍💻 Developer

Developed as part of a web development course midterm project.

---

**Note**: This application is a learning project and should not be used in production without additional security hardening and features such as email verification, password reset, rate limiting, and proper error handling.

