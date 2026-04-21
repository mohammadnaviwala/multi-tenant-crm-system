# CRM SAAS - Multi-Tenant Customer Relationship Management System

A powerful, scalable, and secure multi-tenant CRM SAAS application built with Laravel 13. Perfect for businesses to manage leads, deals, contacts, and sales pipelines efficiently.

## 🚀 Features

### Core Features
- **Multi-Tenant Architecture** - Complete data isolation for each organization
- **Role-Based Access Control** - Admin, Manager, and Sales Representative roles
- **Lead Management** - Track, assign, and convert leads
- **Deal Management** - Manage sales pipeline with customizable stages
- **Contact Management** - Store and manage customer contacts
- **Activity Tracking** - Log calls, emails, meetings, and tasks
- **Follow-up System** - Schedule and track follow-ups
- **Real-time Dashboard** - Role-specific dashboards with analytics
- **API Ready** - RESTful API for mobile apps and third-party integrations

### User Roles & Permissions

| Role | Access Level | Key Features |
|------|-------------|--------------|
| **Admin** | Full System Control | User management, tenant management, role management, system reports |
| **Manager** | Team Management | Lead assignment, team performance, team management, reports |
| **Sales Rep** | Personal Sales | Lead/deal management, activities, follow-ups, personal dashboard |

## 📋 Prerequisites

- PHP >= 8.4
- Composer
- MySQL >= 8.0
- Node.js & NPM (optional, for frontend assets)
- Redis (recommended for caching)

## 🛠 Installation

### Step 1: Clone the Repository

```bash
git clone https://github.com/your-repo/crm-saas.git
cd crm-saas

Step 2: Install Dependencies
bash
composer install

Step 3: Environment Configuration
bash
cp .env.example .env

Update your .env file with database credentials:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crm_saas
DB_USERNAME=root
DB_PASSWORD=yourpassword

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=database

Step 4: Generate Application Key
bash
php artisan key:generate

Step 5: Run Migrations & Seeders
bash
php artisan migrate:fresh --seed

Step 6: Install Sanctum (for API Authentication)
bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate

Step 7: Create Storage Link
bash
php artisan storage:link

Step 8: Start the Application
bash
php artisan serve


🔐 Default Login Credentials
After running seeders, you can login with:

Role	Email	Password
Admin	admin@crm.com	password
Manager	manager@demo.com	password
Sales Rep	sales1@demo.com	password


crm-saas/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin controllers
│   │   │   ├── Manager/        # Manager controllers
│   │   │   ├── Sales/          # Sales controllers
│   │   │   ├── Api/            # API controllers
│   │   │   └── Auth/           # Authentication controllers
│   │   └── Middleware/         # Custom middleware
│   ├── Models/                 # Eloquent models
│   ├── Policies/               # Authorization policies
│   ├── Services/               # Business logic services
│   └── Enums/                  # PHP Enums
├── database/
│   ├── migrations/             # Database migrations
│   └── seeders/                # Database seeders
├── resources/
│   └── views/                  # Blade templates
│       ├── admin/              # Admin views
│       ├── manager/            # Manager views
│       ├── sales/              # Sales views
│       └── layouts/            # Layout templates
└── routes/
    ├── web.php                 # Web routes
    └── api.php                 # API routes



🚦 Usage Guide
Admin Panel (/admin)
Dashboard: View system-wide statistics and metrics

User Management:

Create, edit, delete users

Assign roles and tenants

Toggle user status

Role Management:

Create custom roles

Assign permissions

Manage role assignments

Tenant Management:

Create and manage organizations

Monitor subscription status

View tenant analytics



Manager Panel (/manager)
Lead Assignment:

View unassigned leads

Assign leads to sales reps

Auto-assign leads using round-robin

Bulk assign multiple leads

Team Management:

Create sales teams

Assign team members

Monitor team performance

Reports:

Team performance metrics

Lead conversion rates

Activity tracking


Sales Panel (/sales)
Leads:

Create and manage leads

Update lead status

Convert leads to deals

Track lead sources

Deals:

Create and manage deals

Update deal stages

Track deal values

Close won/lost deals

Activities:

Log calls, emails, meetings

Schedule tasks

Track activity status

Set reminders

Follow-ups:

Schedule follow-ups

Set priority levels

Mark as completed


🔌 API Documentation
Base URL
text
http://localhost:8000/api
Authentication Endpoints
Method	Endpoint	Description
POST	/register	Register new user/tenant
POST	/login	Login user
POST	/logout	Logout user
GET	/user	Get authenticated user
Lead Endpoints
Method	Endpoint	Description
GET	/leads	Get all leads
POST	/leads	Create lead
GET	/leads/{id}	Get lead details
PUT	/leads/{id}	Update lead
DELETE	/leads/{id}	Delete lead
POST	/leads/{id}/convert-to-deal	Convert lead to deal
Deal Endpoints
Method	Endpoint	Description
GET	/deals	Get all deals
POST	/deals	Create deal
GET	/deals/{id}	Get deal details
PUT	/deals/{id}	Update deal
DELETE	/deals/{id}	Delete deal
POST	/deals/{id}/update-stage	Update deal stage
Activity Endpoints
Method	Endpoint	Description
GET	/activities	Get all activities
POST	/activities	Create activity
GET	/activities/{id}	Get activity details
PUT	/activities/{id}	Update activity
DELETE	/activities/{id}	Delete activity
POST	/activities/{id}/complete	Mark activity complete


👥 Authors
Mohammad Naviwala - Initial work - [Coder Kube]


🙏 Acknowledgments
Laravel Community

Bootstrap Team

Chart.js

All contributors