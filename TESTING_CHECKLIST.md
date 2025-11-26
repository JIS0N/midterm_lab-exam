# Testing Checklist

Use this checklist to verify all features are working correctly.

## 🔐 User Authentication (10 points)

### Registration
- [ ] Navigate to `/register`
- [ ] Fill in name, email, and password
- [ ] Password confirmation works
- [ ] Submit creates new user account
- [ ] Password is hashed in database (not plain text)
- [ ] Redirects to home page after registration
- [ ] User is automatically logged in

### Login
- [ ] Navigate to `/login`
- [ ] Enter valid credentials
- [ ] Submit logs user in
- [ ] Redirects to home page
- [ ] Invalid credentials show error message
- [ ] "Remember me" checkbox works

### Logout
- [ ] Click logout button in dropdown
- [ ] User is logged out
- [ ] Redirects to home page
- [ ] Cannot access protected routes after logout

### Protected Routes
- [ ] Guests cannot access tweet creation form
- [ ] Guests cannot like tweets
- [ ] Guests can view tweets (read-only)
- [ ] Authenticated users can access all features

---

## 📝 Tweet Management (15 points)

### Create Tweet (4 points)
- [ ] Tweet form visible only to authenticated users
- [ ] Character counter shows 0/280 initially
- [ ] Counter updates in real-time as you type
- [ ] Counter turns red when over 280 characters
- [ ] Cannot submit empty tweet (validation)
- [ ] Cannot submit tweet over 280 characters
- [ ] Successfully created tweet appears at top of feed
- [ ] Shows success message after posting
- [ ] Tweet shows correct author name
- [ ] Tweet shows "just now" or similar timestamp

### Display Tweets (3 points)
- [ ] All tweets from all users are visible
- [ ] Tweets ordered by newest first
- [ ] Each tweet shows:
  - [ ] Author name (clickable)
  - [ ] Tweet content
  - [ ] Timestamp (human-readable)
  - [ ] Like count
  - [ ] Like button/heart icon
- [ ] Own tweets show Edit and Delete buttons
- [ ] Other users' tweets don't show Edit/Delete
- [ ] Empty state shows "No tweets yet" message

### Edit Tweet (4 points)
- [ ] Click "Edit" on own tweet
- [ ] Redirects to edit page
- [ ] Form pre-filled with current content
- [ ] Character counter shows current length
- [ ] Can modify content
- [ ] Cannot edit if over 280 characters
- [ ] Click "Update Tweet" saves changes
- [ ] Redirects back to home page
- [ ] Tweet shows "(edited)" indicator
- [ ] Original timestamp preserved
- [ ] Shows success message
- [ ] Cannot edit other users' tweets (403 error)

### Delete Tweet (4 points)
- [ ] Click "Delete" on own tweet
- [ ] Confirmation dialog appears
- [ ] Clicking "Cancel" keeps tweet
- [ ] Clicking "OK" deletes tweet
- [ ] Tweet removed from feed
- [ ] Shows success message
- [ ] Associated likes also deleted (cascade)
- [ ] Cannot delete other users' tweets (403 error)

---

## ❤️ Like System (8 points)

### Like Functionality
- [ ] Heart icon visible on all tweets
- [ ] Click heart to like tweet
- [ ] Heart fills with red color when liked
- [ ] Like count increases by 1
- [ ] Shows success message
- [ ] Page refreshes and keeps like state

### Unlike Functionality
- [ ] Click filled heart to unlike
- [ ] Heart becomes outline again
- [ ] Like count decreases by 1
- [ ] Shows success message
- [ ] Page refreshes and keeps unlike state

### Like Constraints
- [ ] Can like own tweets
- [ ] Can like other users' tweets
- [ ] Cannot like same tweet twice (database constraint)
- [ ] Multiple users can like same tweet
- [ ] Like count shows total from all users

### Visual Feedback
- [ ] Unliked: outline heart icon
- [ ] Liked: filled red heart icon
- [ ] Hover effect on heart icon
- [ ] Like count displays correctly (including 0)

---

## 👤 User Profile (7 points)

### Profile Access
- [ ] Click on any username
- [ ] Redirects to that user's profile
- [ ] Click "My Profile" in navigation
- [ ] Redirects to own profile

### Profile Information
- [ ] Displays user's name prominently
- [ ] Shows total tweet count
- [ ] Shows total likes received across all tweets
- [ ] Shows join date (Month Year format)

### Profile Tweets
- [ ] Lists all tweets by that user
- [ ] Ordered by newest first
- [ ] Each tweet shows same details as main feed
- [ ] Can like/unlike from profile page
- [ ] Can edit/delete own tweets from profile
- [ ] "No tweets yet" if user hasn't posted

### Navigation
- [ ] "Back to Home" link works
- [ ] Navigation bar still accessible

---

## 💾 Database Design (5 points)

### Migrations
- [ ] Users table exists
- [ ] Tweets table exists
- [ ] Likes table exists
- [ ] All timestamps fields present

### Foreign Keys
- [ ] Tweets.user_id references users.id
- [ ] Likes.user_id references users.id
- [ ] Likes.tweet_id references tweets.id
- [ ] All foreign keys have CASCADE delete

### Data Types
- [ ] tweets.content: VARCHAR(280)
- [ ] tweets.is_edited: BOOLEAN
- [ ] Unique constraint on (user_id, tweet_id) in likes

### Relationships
- [ ] User hasMany Tweets
- [ ] User hasMany Likes
- [ ] Tweet belongsTo User
- [ ] Tweet hasMany Likes
- [ ] Like belongsTo User
- [ ] Like belongsTo Tweet

---

## 💻 Code Quality (5 points)

### Controllers
- [ ] TweetController has CRUD methods
- [ ] LikeController has toggle method
- [ ] UserController has show method
- [ ] Authorization checks in place
- [ ] Validation implemented

### Models
- [ ] Tweet model has fillable properties
- [ ] Like model has fillable properties
- [ ] Relationships defined in all models
- [ ] isLikedBy() helper method in Tweet

### Views
- [ ] Clean Blade syntax
- [ ] No duplicate code
- [ ] Components used appropriately
- [ ] CSRF tokens on forms
- [ ] Proper HTML structure

### Routes
- [ ] RESTful naming conventions
- [ ] Proper middleware on protected routes
- [ ] Route names defined
- [ ] No unused routes

---

## 🎨 UI/UX Design (5 points)

### Responsive Design
- [ ] Works on desktop (1920px+)
- [ ] Works on laptop (1366px)
- [ ] Works on tablet (768px)
- [ ] Works on mobile (375px)
- [ ] Mobile menu (hamburger) works
- [ ] No horizontal scrolling
- [ ] Touch targets adequate on mobile

### Visual Design
- [ ] Consistent color scheme
- [ ] Readable font sizes
- [ ] Adequate spacing/padding
- [ ] Visual hierarchy clear
- [ ] Buttons look clickable
- [ ] Links have hover states

### User Experience
- [ ] Form feedback (errors, success)
- [ ] Loading states (if applicable)
- [ ] Empty states handled
- [ ] Error pages styled
- [ ] Intuitive navigation
- [ ] Clear call-to-action buttons
- [ ] Character counter helpful

### Accessibility
- [ ] Semantic HTML tags
- [ ] Proper heading hierarchy (h1, h2, h3)
- [ ] Form labels present
- [ ] Sufficient color contrast
- [ ] Keyboard navigation works

---

## 📄 Documentation (5 points)

### README.md
- [ ] Project description present
- [ ] Features list complete
- [ ] Installation instructions clear
- [ ] Database setup documented
- [ ] Screenshots section exists
- [ ] Credits/AI tools mentioned
- [ ] Technologies listed
- [ ] Routes documented

### Code Comments
- [ ] Complex logic commented
- [ ] Model relationships documented
- [ ] No excessive/obvious comments

---

## Bonus Features (Optional)

- [ ] Real-time updates (without page refresh)
- [ ] Tweet search functionality
- [ ] User avatars
- [ ] Tweet replies/comments
- [ ] Follow/unfollow users
- [ ] Hashtag support
- [ ] Media uploads (images)
- [ ] User mentions (@username)
- [ ] Direct messages
- [ ] Notifications

---

## Testing Summary

**Total Points: 60**

### Scoring
- Core Features: 40 points
- Technical Implementation: 15 points
- Documentation: 5 points

### Grade Calculation
- 54-60: Excellent (A)
- 48-53: Very Good (B+)
- 42-47: Good (B)
- 36-41: Satisfactory (C)
- Below 36: Needs Improvement

---

## Bug Report Template

If you find bugs, document them like this:

**Bug:** [Brief description]
**Steps to Reproduce:**
1. [Step 1]
2. [Step 2]
3. [Step 3]

**Expected Behavior:** [What should happen]
**Actual Behavior:** [What actually happens]
**Error Message:** [If any]
**Screenshot:** [If applicable]

---

## Notes

- Test with multiple user accounts
- Test edge cases (empty, maximum length, special characters)
- Test unauthorized access attempts
- Clear cache between tests if needed
- Use browser DevTools to check for console errors
