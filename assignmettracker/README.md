# 📚 University Assignment, Task & Exam Tracker

A modern, elegant, and intuitive web application for tracking your university assignments, exams, and tasks. Built with pure PHP, MySQL, vanilla JavaScript, and CSS - no frameworks required.

## ✨ Features

- **📋 Task Management**: Create, edit, and delete assignments, exams, and general tasks
- **📊 Dashboard**: View summary statistics (Total, Pending, Completed, Overdue, Upcoming)
- **🔍 Smart Filtering**: Filter by type, course, priority, and status
- **🔎 Live Search**: Real-time search across all tasks
- **⏰ Countdown Timers**: See how much time is left until deadlines
- **✅ Status Toggle**: Mark tasks as completed with AJAX (no page reload)
- **🌙 Dark Mode**: Toggle between light and dark themes (saved in localStorage)
- **📱 Responsive Design**: Works beautifully on desktop, tablet, and mobile
- **🎨 Modern UI**: Minimal, elegant design with smooth animations

## 🛠️ Tech Stack

- **Backend**: Raw PHP (no frameworks)
- **Database**: MySQL
- **Frontend**: HTML5, Vanilla JavaScript, Pure CSS
- **Architecture**: MVC-like structure

## 📂 Project Structure

```
/tracker
│
├── config/
│   └── database.php          # Database configuration
│
├── models/
│   └── Task.php              # Task model (database operations)
│
├── controllers/
│   └── TaskController.php    # Task controller (request handling)
│
├── public/
│   ├── css/
│   │   └── styles.css        # All styles
│   ├── js/
│   │   └── app.js            # All JavaScript functionality
│   └── index.php             # Entry point
│
├── views/
│   ├── header.php            # Header template
│   ├── footer.php            # Footer template
│   ├── dashboard.php         # Main dashboard view
│   ├── create.php            # Create task page
│   └── edit.php              # Edit task page
│
├── database.sql              # Database schema
└── README.md                 # This file
```

## 🚀 Setup Instructions (XAMPP)

### Step 1: Install XAMPP

1. Download and install [XAMPP](https://www.apachefriends.org/) if you haven't already
2. Start Apache and MySQL services from the XAMPP Control Panel

### Step 2: Setup Database

1. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
2. Click on "New" to create a new database
3. Import the `database.sql` file:
   - Click on the database you just created
   - Go to the "Import" tab
   - Choose the `database.sql` file from the project folder
   - Click "Go"

**OR** run the SQL file directly:
- Open phpMyAdmin
- Go to the "SQL" tab
- Copy and paste the contents of `database.sql`
- Click "Go"

### Step 3: Configure Database Connection

1. Open `config/database.php`
2. Update the database credentials if needed (default XAMPP settings):
   ```php
   private $host = 'localhost';
   private $db_name = 'assignment_tracker';
   private $username = 'root';
   private $password = '';  // Empty by default in XAMPP
   ```

### Step 4: Place Project in XAMPP

1. Copy the entire `tracker` folder (or the project folder) to:
   - **Windows**: `C:\xampp\htdocs\`
   - **Mac**: `/Applications/XAMPP/htdocs/`
   - **Linux**: `/opt/lampp/htdocs/`

2. Rename the folder to `tracker` (or keep your folder name)

### Step 5: Access the Application

1. Open your web browser
2. Navigate to: `http://localhost/tracker/public/`
   - Or if you renamed the folder: `http://localhost/[your-folder-name]/public/`

3. You should see the Assignment Tracker dashboard!

## 📝 Usage

### Creating a Task

1. Click the **"+ Create New Task"** button
2. Fill in the required fields:
   - Title (required)
   - Course (required)
   - Type: Assignment, Exam, or Task
   - Priority: Low, Medium, or High
   - Due Date (required)
   - Description (optional)
   - Status: Pending or Completed
3. Click **"Save Task"**

### Editing a Task

1. Click the **✏️** (edit) icon on any task card
2. Modify the fields as needed
3. Click **"Update Task"**

### Deleting a Task

1. Click the **🗑️** (delete) icon on any task card
2. Confirm the deletion in the modal

### Filtering Tasks

- Use the **search bar** to search by title, course, or description
- Use the **filter dropdowns** to filter by:
  - Type (Assignment, Exam, Task)
  - Course
  - Priority (Low, Medium, High)
  - Status (Pending, Completed)
- Click **"Clear Filters"** to reset all filters

### Toggle Task Status

- Use the **toggle switch** on any task card to mark it as completed/pending
- The status updates instantly via AJAX

### Dark Mode

- Click the **🌙/☀️** button in the header to toggle dark mode
- Your preference is saved and will persist on your next visit

## 🔒 Security Features

- **CSRF Protection**: All forms include CSRF tokens
- **Prepared Statements**: All database queries use PDO prepared statements
- **Input Sanitization**: All user input is sanitized and escaped
- **Output Escaping**: All output is properly escaped to prevent XSS

## 🎨 Customization

### Colors

Edit the CSS variables in `public/css/styles.css` to customize the color scheme:

```css
:root {
    --primary-color: #6366f1;
    --accent-color: #8b5cf6;
    /* ... more variables */
}
```

### Database Configuration

Edit `config/database.php` to change database settings.

## 🐛 Troubleshooting

### Database Connection Error

- Make sure MySQL is running in XAMPP
- Verify database credentials in `config/database.php`
- Ensure the database `assignment_tracker` exists

### Page Not Found (404)

- Make sure you're accessing `http://localhost/tracker/public/`
- Check that the folder is in the correct `htdocs` directory
- Verify Apache is running

### Styles/JavaScript Not Loading

- Check browser console for errors
- Verify file paths in `views/header.php` and `views/footer.php`
- Ensure files are in the correct directories

### Permission Errors

- On Linux/Mac, you may need to set proper permissions:
  ```bash
  chmod -R 755 /path/to/tracker
  ```

## 📄 License

This is a personal project for individual use.

## 🤝 Support

If you encounter any issues:
1. Check the troubleshooting section above
2. Verify all setup steps were followed correctly
3. Check PHP error logs in XAMPP

---

**Enjoy tracking your assignments! 📚✨**

