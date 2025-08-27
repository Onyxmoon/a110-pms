# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is **A110-PMS** (Print Management System), a web-based print management application built with **Kirby CMS 5.0**. It's designed for managing print orders, materials, products, and email notifications in an educational/institutional setting (appears to be for Hochschule Flensburg).

## Development Commands

### Starting the Development Server
```bash
composer start
```
This starts a PHP development server on `localhost:8000` using Kirby's built-in router.

### Installing Dependencies
```bash
composer install
```
Installs all PHP dependencies including Kirby CMS, CLI tools, and plugins.

## System Architecture

### Core Technology Stack
- **Backend**: PHP 8.1+ with Kirby CMS 5.0
- **Plugins**: 
  - `bnomei/kirby3-janitor` for maintenance tasks
  - `getkirby/cli` for command-line operations
- **Required Extensions**: curl, zip, fileinfo

### Directory Structure

#### Key Application Directories
- `site/` - Main application code
  - `blueprints/` - Kirby panel field definitions and admin interface structure
  - `templates/` - Frontend page templates (PHP/HTML)
  - `models/` - Page models with custom methods
  - `controllers/` - Page controllers for data processing
  - `config/` - Application configuration
  - `snippets/` - Reusable template components

#### Content Management
- `content/` - File-based content storage (Kirby's approach)
  - `orders/` - Order entries with individual directories
  - `products/` - Product catalog data
  - `materials/` - Material specifications
  - `emails/` - Email records and templates

#### Static Assets
- `assets/` - CSS, JavaScript, fonts, images
- `media/` - Generated media cache and file uploads

### Core Models

#### OrderPage (`site/models/order.php`)
- Handles order status formatting and timestamp display
- Manages relationships with emails and user associations
- Key methods: `formattedTimestamp()`, `formattedStatus()`, `getRelatedEmails()`, `belongsToUser()`

#### Other Models
- `Material` - Material specifications and properties
- `ProductFormat` - Product format definitions and configurations

### Authentication & Authorization

The system implements custom authentication with automatic login redirection:
- Protected routes automatically redirect to `/login` for unauthenticated users
- Session-based login state management
- User-specific order filtering (`belongsToUser()` method)
- Admin panel access control through Kirby's user system

### Panel Configuration

The admin panel (`site/blueprints/site.yml`) is organized into tabs:
- **Orders** - Order management interface
- **Products** - Product catalog management  
- **Materials** - Material specifications
- **Emails** - Email configuration and templates
- **Options** - System settings including:
  - Global alert notifications with color picker
  - Order context management (Study contexts, departments, etc.)
  - Order system enable/disable toggle

### Route Management

Custom routes in `site/config/config.php`:
- `/login` - Custom login page with institutional messaging
- `/logout` - User logout handling
- Panel redirects for collections to appropriate site tabs

### Content Organization

This system uses Kirby's file-based content approach:
- Each order, product, material is stored as a directory with `.txt` files
- Email records are automatically generated with unique IDs
- Content can be managed through the admin panel or directly via files

## Development Notes

- **Timezone**: System defaults to `Europe/Berlin`
- **PHP Version**: Requires PHP 8.1+ (supports up to 8.4)
- **Kirby Version**: Built for Kirby 5.0.0
- **Content Language**: Primarily German (`de`) with some English (`en`) support

## Common Development Patterns

When working with this codebase:
1. **Models** - Extend `Page` class for custom page behavior
2. **Templates** - Use PHP templating with Kirby's API for data access
3. **Blueprints** - YAML configuration for admin panel structure
4. **Controllers** - Handle form processing and data manipulation
5. **Hooks** - Use Kirby's hook system for automated actions (like order status updates)