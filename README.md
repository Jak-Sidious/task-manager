# Task Manager Laravel Application

A sophisticated task management web application built with Laravel 11, featuring drag-and-drop functionality, project organization, and priority-based task sorting. This application demonstrates modern Laravel development practices with clean architecture and responsive design.

## 🚀 Features

### Core Functionality

-   **Task Management**: Create, read, update, and delete tasks
-   **Drag-and-Drop Reordering**: Intuitive task reordering with automatic priority updates
-   **Project Organization**: Group tasks by projects with filtering capabilities
-   **Priority System**: Three-tier priority system (High, Medium, Low) with visual indicators
-   **Responsive Design**: Mobile-first Bootstrap 5 interface

### Advanced Features

-   **Project Filtering**: Dropdown filter to view tasks by specific project
-   **Visual Priority Indicators**: Color-coded borders and badges for task priorities
-   **Real-time Updates**: AJAX-powered interactions for seamless user experience
-   **Breadcrumb Navigation**: Intuitive navigation with context awareness
-   **Flash Messaging**: User feedback for all CRUD operations

## 🛠 Technology Stack

-   **Backend**: Laravel 11.x
-   **Frontend**: Bootstrap 5, jQuery, SortableJS
-   **Database**: MySQL 8.0
-   **Icons**: Font Awesome 6
-   **Styling**: Custom CSS with Bootstrap utilities

## 📋 Requirements Met

### Coalition Technologies Requirements ✅

-   ✅ Create task (info to save: task name, priority, timestamps)
-   ✅ Edit task functionality
-   ✅ Delete task functionality
-   ✅ Reorder tasks with drag and drop (priority auto-updates based on position)
-   ✅ Tasks saved to MySQL database
-   ✅ **BONUS**: Project functionality with dropdown filtering

### Laravel Best Practices ✅

-   ✅ Proper MVC architecture
-   ✅ Eloquent ORM with relationships
-   ✅ RESTful routes and controllers
-   ✅ Blade templating with layouts
-   ✅ Form validation and CSRF protection
-   ✅ Clean, well-documented code

## 🔧 Installation & Setup

### Prerequisites

-   PHP 8.2 or higher
-   Composer 2.x
-   MySQL 8.0 or higher
-   Node.js & NPM (for asset compilation, optional)

### Step 1: Clone the Repository

```bash
git clone https://github.com/Jak-Sidious/task-manager.git
cd task-manager
```

### Step 2: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies (optional)
npm install
```

### Step 3: Environment Setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Configuration

Update your `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Step 5: Create Database

```sql
-- In MySQL command line or phpMyAdmin
CREATE DATABASE task_manager;
```

### Step 6: Run Migrations and Seeders

```bash
# Run database migrations
php artisan migrate

# Populate with sample data
php artisan db:seed
```

### Step 7: Start Development Server

```bash
php artisan serve
```

Visit `http://localhost:8000` to access the application.

## 🏗 Development Workflow

This project was built following professional Git workflow practices with feature branching:

### Branch Structure

```
main
├── feature/projects_table          # Database schema and models
├── feature/create_controllers       # Controller implementation
├── feature/create_frontend_assets   # Frontend views and layouts
└── chore/test_data                 # Database seeders and test data
```

### Git Workflow Used

1. **Feature Branching**: Each feature developed in isolated branches
2. **Descriptive Commits**: Clear, actionable commit messages
3. **Incremental Development**: Small, focused commits for better tracking
4. **Clean History**: Organized branches for easy code review

### Sample Development Process

```bash
# Create feature branch
git checkout -b "feature/projects_table"

# Development work
php artisan make:migration create_projects_table
php artisan make:model Project

# Commit changes
git add .
git commit -m "Creation of Project and Task models with their accompanying Migrations"

# Push to remote
git push --set-upstream origin feature/projects_table
```

## 🏛 Architecture Overview

### Database Schema

```
projects
├── id (Primary Key)
├── name (String)
├── description (Text, nullable)
├── created_at (Timestamp)
└── updated_at (Timestamp)

tasks
├── id (Primary Key)
├── name (String)
├── priority (Enum: high/medium/low)
├── sort_order (Integer)
├── project_id (Foreign Key → projects.id)
├── created_at (Timestamp)
└── updated_at (Timestamp)
```

### Key Relationships

-   **Project → Tasks**: One-to-Many relationship with cascade deletion
-   **Tasks**: Indexed on `project_id` and `sort_order` for optimal performance

### Controller Structure

```php
TaskController
├── index()          # Dashboard with project filtering
├── create()         # Task creation form
├── store()          # Save new task
├── show()           # Task details view
├── edit()           # Task editing form
├── update()         # Update existing task
├── destroy()        # Delete task
└── reorder()        # Drag-and-drop reordering

ProjectController
├── index()          # Projects overview
├── create()         # Project creation form
├── store()          # Save new project
├── show()           # Project details with tasks
├── edit()           # Project editing form
├── update()         # Update existing project
└── destroy()        # Delete project with cascade
```

## 🎨 User Interface

### Design Philosophy

-   **Mobile-First**: Responsive design optimized for all screen sizes
-   **Intuitive UX**: Drag-and-drop functionality with visual feedback
-   **Color Coding**: Priority-based visual indicators for quick recognition
-   **Clean Layout**: Organized information hierarchy with clear navigation

### Key UI Components

-   **Task Cards**: Priority-colored borders with action buttons
-   **Project Filtering**: Dropdown with real-time task filtering
-   **Drag Handles**: Visual cues for interactive elements
-   **Flash Messages**: Auto-dismissing notifications for user feedback
-   **Breadcrumb Navigation**: Context-aware navigation assistance

## 🧪 Testing

### Manual Testing Checklist

-   [x] Create, edit, delete tasks
-   [x] Create, edit, delete projects
-   [x] Drag-and-drop task reordering
-   [x] Project filtering functionality
-   [x] Responsive design on mobile/desktop
-   [x] Form validation and error handling
-   [x] Database relationships and constraints

### Sample Data

The application includes comprehensive seed data with:

-   5 realistic projects (Website Redesign, Mobile App Development, etc.)
-   20+ tasks across different priorities
-   Proper sort ordering and relationships

## 🚀 Deployment

### Production Setup

```bash
# Optimize for production
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set environment
APP_ENV=production
APP_DEBUG=false
```

### Environment Variables

Ensure these are configured for production:

```env
APP_NAME="Task Manager"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=task_manager_prod
DB_USERNAME=prod_user
DB_PASSWORD=secure_password
```

### File Permissions

```bash
sudo chown -R www-data:www-data /path/to/task-manager
sudo chmod -R 755 /path/to/task-manager
sudo chmod -R 775 /path/to/task-manager/storage
sudo chmod -R 775 /path/to/task-manager/bootstrap/cache
```

## 📁 File Structure

```
task-manager/
├── .env                                    # Environment configuration
├── .env.example                           # Environment template
├── .gitignore                             # Git ignore rules
├── README.md                              # Project documentation
├── composer.json                          # PHP dependencies
├── package.json                           # JavaScript dependencies
├── artisan                                # Laravel command-line tool
├── vite.config.js                         # Frontend build configuration
├── phpunit.xml                            # Testing configuration
├── app/
│   ├── Http/Controllers/
│   │   ├── Controller.php                 # Base controller
│   │   ├── ProjectController.php          # Project CRUD operations
│   │   └── TaskController.php             # Task CRUD + reordering
│   ├── Models/
│   │   ├── Project.php                    # Project model with tasks relationship
│   │   ├── Task.php                       # Task model with project relationship
│   │   └── User.php                       # Default Laravel user model
│   └── Providers/
│       └── AppServiceProvider.php         # Application services
├── bootstrap/
│   ├── app.php                            # Application bootstrap
│   └── providers.php                     # Service providers bootstrap
├── config/                                # Laravel configuration files
│   ├── app.php
│   ├── database.php
│   └── ... (other config files)
├── database/
│   ├── factories/
│   │   └── UserFactory.php               # Model factories
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2025_11_28_153047_create_projects_table.php  # Projects schema
│   │   └── 2025_11_28_153149_create_tasks_table.php     # Tasks schema
│   └── seeders/
│       ├── DatabaseSeeder.php             # Master seeder
│       ├── ProjectSeeder.php              # Sample projects data
│       └── TaskSeeder.php                 # Sample tasks data
├── public/                                # Public web assets
│   ├── .htaccess                          # Apache configuration
│   ├── index.php                          # Application entry point
│   ├── favicon.ico
│   └── robots.txt
├── resources/
│   ├── css/
│   │   └── app.css                        # Application styles
│   ├── js/
│   │   ├── app.js                         # Main JavaScript
│   │   └── bootstrap.js                   # JavaScript bootstrap
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php              # Main layout template
│       ├── projects/
│       │   ├── index.blade.php            # Projects listing
│       │   ├── show.blade.php             # Project details
│       │   ├── create.blade.php           # Create project form
│       │   └── edit.blade.php             # Edit project form
│       ├── tasks/
│       │   ├── index.blade.php            # Task dashboard (main page)
│       │   ├── show.blade.php             # Task details
│       │   ├── create.blade.php           # Create task form
│       │   └── edit.blade.php             # Edit task form
│       └── welcome.blade.php              # Default Laravel welcome
├── routes/
│   ├── web.php                            # Web application routes
│   └── console.php                        # Artisan console routes
├── storage/                               # Application storage
│   ├── app/                               # File storage
│   ├── framework/                         # Framework cache/sessions
│   └── logs/                              # Application logs
└── tests/                                 # Testing suite
    ├── Feature/
    │   └── ExampleTest.php
    └── Unit/
        └── ExampleTest.php
```

## 🔧 API Endpoints

### RESTful Routes

```php
// Projects
GET    /projects              # List all projects
GET    /projects/create       # Show create form
POST   /projects              # Store new project
GET    /projects/{id}         # Show project details
GET    /projects/{id}/edit    # Show edit form
PUT    /projects/{id}         # Update project
DELETE /projects/{id}         # Delete project

// Tasks
GET    /                      # Task dashboard (index)
GET    /tasks/create          # Show create form
POST   /tasks                 # Store new task
GET    /tasks/{id}            # Show task details
GET    /tasks/{id}/edit       # Show edit form
PUT    /tasks/{id}            # Update task
DELETE /tasks/{id}            # Delete task
POST   /tasks/reorder         # Reorder tasks via drag-drop
```

## 🤝 Contributing

This project was developed as a technical assessment for Coalition Technologies. The codebase demonstrates:

1. **Clean Architecture**: Proper separation of concerns with MVC pattern
2. **Laravel Best Practices**: Following framework conventions and standards
3. **Professional Workflow**: Feature branch development with clear commit history
4. **Comprehensive Documentation**: Detailed README and inline code comments
5. **User Experience Focus**: Intuitive interface with modern web standards

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👤 Author

**Jakana Kiwanuka**

-   GitHub: [@Jak-Sidious](https://github.com/Jak-Sidious)
-   Laravel Developer | Full Stack Engineer
-   Specializing in modern PHP frameworks and web applications

---

Built with ❤️ using Laravel 11 and modern web technologies.
