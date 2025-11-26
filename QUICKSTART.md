# Quick Start Guide

## First Time Setup

1. **Run the setup script (PowerShell)**
   ```powershell
   .\setup.ps1
   ```

   OR manually:

2. **Copy environment file**
   ```bash
   cp .env.example .env
   ```

3. **Generate application key**
   ```bash
   php artisan key:generate
   ```

4. **Create SQLite database** (if using SQLite)
   ```bash
   touch database/database.sqlite
   # Or on Windows PowerShell:
   New-Item database\database.sqlite -ItemType File
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

## Running the Application

1. **Start the development server**
   ```bash
   php artisan serve
   ```

2. **Open your browser**
   Navigate to: `http://localhost:8000`

## First Steps

1. **Register a new account**
   - Click "Register" in the top right
   - Fill in your name, email, and password
   - Submit the form

2. **Create your first tweet**
   - You'll be redirected to the home page
   - Use the "What's happening?" form at the top
   - Type your tweet (max 280 characters)
   - Click "Tweet" button

3. **Explore features**
   - Like/unlike tweets by clicking the heart icon
   - Edit your own tweets by clicking "Edit"
   - Delete your own tweets by clicking "Delete"
   - View any user's profile by clicking their name
   - Check your own profile by clicking "My Profile" in navigation

## Troubleshooting

### Database errors
If you see database-related errors:
```bash
php artisan migrate:fresh
```

### Cache issues
Clear the application cache:
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Frontend not loading properly
Rebuild the assets:
```bash
npm run build
```

## Default Accounts for Testing

You can create test accounts with these credentials (after registration):
- Email: test@example.com, Password: password
- Email: john@example.com, Password: password
- Email: jane@example.com, Password: password

## Features to Test

✅ **Authentication**
- Register new account
- Login with existing account
- Logout
- Access protected routes

✅ **Tweets**
- Create a tweet
- View all tweets
- Edit your own tweet
- Delete your own tweet
- See "edited" indicator

✅ **Likes**
- Like a tweet (yours or others')
- Unlike a tweet
- See like count
- See visual feedback (filled/outlined heart)

✅ **Profile**
- View your own profile
- View other users' profiles
- See tweet count
- See total likes received
- See join date

✅ **Responsive Design**
- Test on desktop
- Test on mobile (use browser DevTools)
- Test tablet view

## Environment Variables

Key variables in `.env`:
```env
APP_NAME="Twitter Clone"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=sqlite

SESSION_DRIVER=file
```

## Security Notes

⚠️ This is a development/learning project. Before deploying to production:
- Set `APP_DEBUG=false`
- Use a stronger `APP_KEY`
- Configure proper database credentials
- Enable HTTPS
- Add rate limiting
- Implement email verification
- Add CSRF protection for forms (already included in Laravel)
- Set up proper logging and monitoring
