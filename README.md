# 🏗️ TemplateModule - Laravel Module System Template

[![Laravel](https://img.shields.io/badge/Laravel-8.x+-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-7.4+-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Module System](https://img.shields.io/badge/Module%20System-Compatible-brightgreen.svg)](#)

> **A comprehensive Laravel module template that demonstrates all aspects of a modern module system. Perfect for developers creating new modules for Laravel applications with modular architecture.**

## 🌟 Features

- ✅ **Complete Module Lifecycle** - Install, Enable, Disable, Uninstall
- ✅ **Database Integration** - Migrations, Models, Seeders, Relationships
- ✅ **HTTP Layer** - Controllers, Middleware, Resources, API Routes
- ✅ **Background Processing** - Jobs, Events, Listeners, Notifications
- ✅ **Security & Authorization** - Policies, Permissions, Access Control
- ✅ **Console Commands** - Custom Artisan commands with options
- ✅ **Service Layer** - Business logic encapsulation
- ✅ **Event-Driven Architecture** - Decoupled event system
- ✅ **Comprehensive Documentation** - Detailed README and code comments
- ✅ **Production Ready** - Error handling, logging, validation

## 📁 Module Structure

```
TemplateModule/
├── Console/
│   └── Commands/
│       └── TemplateProcessCommand.php     # Console command example
├── Database/
│   ├── Migrations/
│   │   └── create_template_items_table.php # Database migration
│   └── Seeders/
│       └── TemplateModuleSeeder.php       # Database seeder
├── Events/
│   └── TemplateItemCreated.php            # Event example
├── Http/
│   ├── Controllers/
│   │   └── TemplateController.php         # HTTP controller
│   ├── Middleware/
│   │   └── TemplateAccessMiddleware.php   # Custom middleware
│   ├── Requests/
│   └── Resources/
│       └── TemplateItemResource.php       # API resource
├── Jobs/
│   └── ProcessTemplateItemJob.php         # Background job
├── Listeners/
│   └── SendTemplateItemNotification.php   # Event listener
├── Mail/
├── Models/
│   ├── TemplateItem.php                   # Main model with relationships
│   └── TemplateLog.php                    # Related model
├── Notifications/
│   └── TemplateItemCreatedNotification.php # Notification
├── Policies/
│   └── TemplateItemPolicy.php             # Authorization policy
├── Providers/
│   └── TemplateModuleServiceProvider.php  # Service provider
├── Resources/
│   ├── Assets/
│   │   ├── css/
│   │   └── js/
│   └── Views/
├── Routes/
│   ├── api.php                            # API routes
│   └── web.php                            # Web routes
├── Services/
│   └── TemplateService.php                # Business logic service
├── TemplateModule.php                     # Main module class
├── module.json                            # Module manifest
└── README.md                              # This file
```

## 🚀 Features Demonstrated

### 1. **Module Lifecycle Management**
- ✅ **Install/Uninstall**: Complete installation and cleanup
- ✅ **Enable/Disable**: Runtime module control
- ✅ **Dependencies**: Module dependency management
- ✅ **Permissions**: Module-specific permissions
- ✅ **Compatibility**: Version checking

### 2. **Database Layer**
- ✅ **Migrations**: Database schema management
- ✅ **Models**: Eloquent models with relationships
- ✅ **Seeders**: Sample data creation
- ✅ **Factories**: Model factories for testing

### 3. **HTTP Layer**
- ✅ **Controllers**: RESTful API controllers
- ✅ **Middleware**: Custom middleware for access control
- ✅ **Resources**: API resource transformers
- ✅ **Requests**: Form request validation

### 4. **Background Processing**
- ✅ **Jobs**: Queueable background jobs
- ✅ **Events**: Event-driven architecture
- ✅ **Listeners**: Event handling
- ✅ **Notifications**: Email and database notifications

### 5. **Security & Authorization**
- ✅ **Policies**: Authorization policies
- ✅ **Permissions**: Role-based permissions
- ✅ **Middleware**: Access control middleware

### 6. **Console Commands**
- ✅ **Artisan Commands**: Custom console commands
- ✅ **Batch Processing**: Command-line batch operations

### 7. **Service Layer**
- ✅ **Services**: Business logic encapsulation
- ✅ **Dependency Injection**: Service container integration

## 📋 Module Interface Implementation

The `TemplateModule` class implements the `ModuleInterface` with:

```php
// Lifecycle methods
public function install(): bool
public function uninstall(): bool
public function enable(): bool
public function disable(): bool

// Information methods
public function getModuleInfo(): array
public function getVersion(): string
public function getRequiredSystemVersion(): string

// Dependency and permission methods
public function getDependencies(): array
public function getPermissions(): array

// Compatibility checking
public function isCompatible(): bool
```

## 🔧 Usage Examples

### Creating a Template Item
```php
$templateService = app(TemplateService::class);
$item = $templateService->createItem([
    'name' => 'New Template Item',
    'description' => 'Item description',
    'type' => 'standard',
    'priority' => 5
]);
```

### Processing Items
```php
// Process single item
$templateService->processItem($item);

// Queue for background processing
$templateService->queueItemForProcessing($item);

// Get statistics
$stats = $templateService->getStatistics();
```

### Console Commands
```bash
# Process template items
php artisan template:process --batch-size=50

# Dry run (see what would be processed)
php artisan template:process --dry-run

# Force processing
php artisan template:process --force
```

## 🗄️ Database Schema

### template_items Table
- `id` - Primary key
- `name` - Item name
- `description` - Item description
- `type` - Item type (standard, priority, batch)
- `status` - Item status (pending, active, completed, cancelled)
- `priority` - Priority level (1-10)
- `data` - JSON data field
- `metadata` - JSON metadata field
- `customer_id` - Foreign key to customers
- `assigned_to` - Foreign key to users
- `due_date` - Due date timestamp
- `completed_at` - Completion timestamp
- `created_at`, `updated_at`, `deleted_at` - Timestamps

### template_logs Table
- `id` - Primary key
- `template_item_id` - Foreign key to template_items
- `action` - Action performed
- `data` - JSON data
- `user_id` - User who performed action
- `ip_address` - IP address
- `user_agent` - User agent string
- `created_at`, `updated_at` - Timestamps

## 🔐 Permissions

The module defines these permissions:
- `template.create` - Create template items
- `template.read` - View template items
- `template.update` - Update template items
- `template.delete` - Delete template items
- `template.export` - Export template data

## 📦 Dependencies

This module depends on:
- `Customer` module (v1.0.0)
- `Settings` module (v1.0.0)

## 🧪 Testing

To test the module:

1. **Install the module**:
   ```bash
   php artisan module:install TemplateModule
   ```

2. **Enable the module**:
   ```bash
   php artisan module:enable TemplateModule
   ```

3. **Run migrations**:
   ```bash
   php artisan migrate
   ```

4. **Seed sample data**:
   ```bash
   php artisan db:seed --class=TemplateModuleSeeder
   ```

5. **Test console command**:
   ```bash
   php artisan template:process --dry-run
   ```

## 📚 Best Practices Demonstrated

1. **Separation of Concerns**: Business logic in services, data access in models
2. **Event-Driven Architecture**: Using events and listeners for decoupling
3. **Background Processing**: Using jobs for long-running tasks
4. **Authorization**: Proper permission checking and policies
5. **Error Handling**: Comprehensive error handling and logging
6. **Documentation**: Well-documented code and README
7. **Testing**: Structure ready for unit and integration tests
8. **API Design**: RESTful API with proper resources
9. **Database Design**: Proper relationships and indexing
10. **Module Lifecycle**: Complete install/uninstall/enable/disable cycle

## 🎯 Use as Template

To use this as a template for new modules:

1. Copy the entire `TemplateModule` directory
2. Rename to your module name
3. Update namespaces throughout
4. Modify the business logic for your use case
5. Update the database schema
6. Customize permissions and dependencies
7. Update documentation

This template provides a solid foundation for any module in the system!
