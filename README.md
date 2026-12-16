# Coffee House

A coffee shop website built with WordPress, featuring a custom WordPress Block Theme and a custom plugin for managing and displaying drinks.

The project demonstrates WordPress theme development, custom post types, custom taxonomies, dynamic content, responsive layouts, and frontend functionality.

## Features

- Custom WordPress Block Theme.
- WordPress Site Editor support.
- Custom `Drink` post type.
- Custom `Drink Category` taxonomy.
- Custom drink catalog.
- Drink search, filtering, and sorting.
- Pagination.
- Drink featured images and details.
- Responsive layouts for desktop, tablet, and mobile.
- Contact page with Contact Form 7 integration.
- Custom CSS and JavaScript.

## Technologies

- WordPress
- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- Gutenberg Block Editor
- WordPress Block Theme API
- WordPress Site Editor
- `theme.json`
- Docker
- DDEV

## Project Structure

The repository contains the custom WordPress development files.

```text
coffee-house-block-theme/
├── .ddev/
│   └── config.yaml
├── wp-content/
│   ├── themes/
│   │   └── coffee-house/
│   │       ├── assets/
│   │       │   ├── css/
│   │       │   ├── js/
│   │       │   └── images/
│   │       ├── inc/
│   │       ├── parts/
│   │       ├── patterns/
│   │       ├── styles/
│   │       ├── templates/
│   │       ├── functions.php
│   │       ├── style.css
│   │       └── theme.json
│   └── plugins/
│       └── coffee-house-core/
└── README.md
```

Some files and directories may differ depending on the current project version.

## Requirements

Before installing the project, make sure you have:

- Git
- Docker
- DDEV
- A code editor (for example, Visual Studio Code)

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/coffee-house-block-theme.git
```

Navigate to the project directory:

```bash
cd coffee-house-block-theme
```

### 2. Start the DDEV environment

```bash
ddev start
```

DDEV will start the local web server and database containers.

### 3. Download WordPress Core

If WordPress Core is not included in the repository, download it:

```bash
ddev wp core download
```

### 4. Open the website

```bash
ddev launch
```

Complete the WordPress installation in your browser if it has not been configured yet.

### 5. Activate the custom theme

```bash
ddev wp theme activate coffee-house
```

### 6. Activate the custom plugin

```bash
ddev wp plugin activate coffee-house-core
```

If the plugin is not found, check that its directory is located at:

```text
wp-content/plugins/coffee-house-core/
```

### 7. Install additional plugins

Open the WordPress admin dashboard:

```text
/wp-admin
```

Install and activate Contact Form 7 if it is not already installed.

Configure the contact form and add it to the Contact page.

### 8. Add website content

Create the content required by the website:

- Add drinks using the `Drink` post type.
- Create drink categories.
- Add featured images.
- Fill in the available drink details.
- Create the required pages, such as Home, Menu, About, and Contact.

The database and uploaded media are not included in this repository. Therefore, a fresh installation will require content to be added or imported separately.

## Useful Commands

Start the project:

```bash
ddev start
```

Stop the project:

```bash
ddev stop
```

Open the website:

```bash
ddev launch
```

Open the WordPress admin dashboard:

```bash
ddev launch /wp-admin
```

Check WordPress information:

```bash
ddev wp core version
```

List installed plugins:

```bash
ddev wp plugin list
```

List installed themes:

```bash
ddev wp theme list
```

## Development Notes

- The custom theme is located in `wp-content/themes/coffee-house`.
- The custom plugin is located in `wp-content/plugins/coffee-house-core`.
- WordPress Core and the database are not committed to the repository.
- Local development uses DDEV and Docker.
- Do not commit database credentials, passwords, or other sensitive configuration.

## Author

Developed as a personal portfolio project to demonstrate WordPress development skills.
