# A110-PMS (Print Management System)

A web-based print management system built with Kirby CMS for educational institutions. This system manages print orders, materials, products, and email notifications with a focus on streamlined workflow management.

## Features

- **Order Management**: Complete order lifecycle from submission to completion
- **Product Catalog**: Manage products, materials, and formats
- **User Authentication**: Secure access with automatic login redirection
- **Email Integration**: Automated email notifications and tracking
- **Admin Panel**: Multi-tab interface for comprehensive system management
- **Order Contexts**: Configurable contexts for different departments/areas
- **Global Notifications**: System-wide alerts with customizable styling

## Requirements

- PHP 8.1, 8.2, 8.3, or 8.4
- Composer
- PHP Extensions: curl, zip, fileinfo

## Installation

1. Clone the repository:
```bash
git clone <repository-url> a110-pms
cd a110-pms
```

2. Install dependencies:
```bash
composer install
```

3. Start the development server:
```bash
composer start
```

The application will be available at `http://localhost:8000`.

## System Architecture

### Technology Stack
- **Backend**: PHP with Kirby CMS 5.0
- **Content Management**: File-based storage system
- **Authentication**: Session-based with custom login flow
- **Admin Interface**: Kirby Panel with custom blueprints

### Key Components

#### Models
- **OrderPage**: Handles order processing, status formatting, and user relationships
- **MaterialPage**: Manages material specifications and properties
- **ProductFormatPage**: Defines product formats and configurations

#### Templates
- Order management interfaces (`orders.php`, `order.php`)
- Product and material catalogs (`products.php`, `materials.php`)
- Email templates for notifications
- Authentication templates (`login.php`)

#### Admin Panel Structure
- **Orders Tab**: Order management and processing
- **Products Tab**: Product catalog administration
- **Materials Tab**: Material specifications
- **Emails Tab**: Email configuration and templates
- **Options Tab**: System settings and global configurations

## Configuration

### Order Contexts
The system supports configurable order contexts through the admin panel:
- Define contexts (e.g., Studies, Department, Student Groups)
- Set available areas within each context
- Allow custom/freetext areas when needed

### Global Notifications
Configure system-wide alerts with:
- Custom message content
- Selectable background colors
- Automatic display when content is present

### Authentication
- Custom login page with institutional messaging
- Automatic redirection to intended destinations after login
- User-specific order filtering and access control

## Development

### Directory Structure
```
site/
├── blueprints/     # Admin panel configurations
├── config/         # Application configuration
├── controllers/    # Page controllers
├── models/         # Page models
├── templates/      # Frontend templates
├── snippets/       # Reusable components
└── utils/          # Utility functions

content/            # File-based content storage
├── orders/         # Order entries
├── products/       # Product catalog
├── materials/      # Material specifications
└── emails/         # Email records

assets/             # Static assets (CSS, JS, fonts, images)
```

### Common Development Tasks

**Starting Development Server**:
```bash
composer start
```

**Adding New Order States**: Modify the `orderStatus` field options in the relevant blueprint files.

**Customizing Email Templates**: Edit templates in `site/templates/emails/` directory.

**Modifying Admin Interface**: Update blueprint files in `site/blueprints/` to change panel structure.

## Security Features

- Authentication required for all order and product management pages
- User-specific order filtering (`belongsToUser()` method)
- Session-based access control
- Automatic login redirection for protected resources

## Timezone Configuration

The system is configured for `Europe/Berlin` timezone. This can be modified in `site/config/config.php`.

## Contributing

When contributing to this project:

1. Follow existing code patterns and naming conventions
2. Test authentication flows thoroughly
3. Ensure email templates render correctly in both HTML and text formats
4. Update relevant blueprints when adding new fields or sections
5. Consider multilingual support (German/English) for new features

## License

This project is built on Kirby CMS. Please refer to Kirby's licensing terms for commercial usage requirements.

## Support

For technical support or questions about this implementation, contact the development team or refer to the [Kirby CMS documentation](https://getkirby.com/docs) for framework-specific guidance.