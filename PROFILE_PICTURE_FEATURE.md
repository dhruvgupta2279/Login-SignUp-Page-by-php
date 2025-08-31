# Profile Picture Upload Feature

## Overview
The dashboard now includes the ability to change profile pictures directly from the user interface.

## Features Added

### 1. Profile Picture Upload Interface
- Hover over the profile picture to see a "Change Photo" button
- Click the button to open a file picker
- Supports JPG, PNG, and GIF image formats
- Maximum file size: 5MB

### 2. Real-time Preview
- Selected image is immediately shown as a preview
- Upload happens automatically when a file is selected
- All profile pictures on the page are updated after successful upload

### 3. Error Handling
- File size validation (5MB limit)
- File type validation (JPG, PNG, GIF only)
- Upload error handling with user feedback
- Automatic page reload if upload fails

## Technical Implementation

### Frontend Changes
- **dashboard.php**: Added file input and overlay for profile picture
- **dashboard.js**: Added profile picture upload functionality
- **style.css**: Added styles for profile picture overlay and change button

### Backend Support
- **api/profile.php**: Already had `upload_pic` action implemented
- **classes/User.php**: Already had `updateUser` method with profile picture support

## Usage
1. Log in to the dashboard
2. Hover over your profile picture in the left sidebar
3. Click "Change Photo" when the overlay appears
4. Select an image file (JPG, PNG, or GIF, max 5MB)
5. The image will be uploaded and displayed immediately

## File Structure
```
dashboard.php - Main dashboard with profile picture upload interface
assets/js/dashboard.js - JavaScript for handling file upload
assets/css/style.css - Styles for profile picture overlay
api/profile.php - Backend API for handling uploads
classes/User.php - User class with profile picture update methods
```

