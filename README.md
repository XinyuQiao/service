# Warehouse Services - Intelligent Storage Solutions

A modern, responsive website built with Statamic CMS showcasing warehouse services and sustainable infrastructure solutions. The site features a professional design with Tailwind CSS and full content management capabilities.

## Features

- **Responsive Design**: Mobile-first approach using Tailwind CSS
- **Content Management**: Full Statamic CMS integration with admin panel
- **Modern UI**: Professional warehouse/logistics themed design
- **Image Management**: Upload and manage images through the admin panel
- **SEO Friendly**: Optimized structure and meta tags
- **Sustainable Focus**: Highlighting eco-friendly warehouse solutions

## Design Sections

The website includes the following main sections:

1. **Hero Section**: Eye-catching banner with call-to-action buttons
2. **Smart Warehousing Ecosystem**: Three-column feature showcase
3. **Sustainable Infrastructure**: Multi-section layout with images and features
4. **Testimonial**: Customer quote section
5. **Engineering Resilience**: Two-column content and image layout
6. **Partnership Benefits**: Three-column benefits showcase
7. **Call-to-Action**: Final conversion section

## Installation

### Prerequisites

- PHP 8.1 or higher
- Composer
- Node.js and npm (for asset compilation)
- MySQL/MariaDB or SQLite

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd warehouse-statamic-site
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure your database**
   Edit `.env` file with your database credentials:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=warehouse_services
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Create database tables**
   ```bash
   php artisan migrate
   ```

6. **Create storage directories**
   ```bash
   mkdir -p public/assets
   mkdir -p storage/app/public
   php artisan storage:link
   ```

7. **Create admin user**
   ```bash
   php artisan make:user
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

## Content Management

### Accessing the Admin Panel

1. Visit `http://your-domain.com/cp` (or `http://localhost:8000/cp` for local development)
2. Login with the admin credentials you created
3. Navigate through the different sections to manage content

### Managing Content

#### Global Settings
- Go to **Globals > Site Settings**
- Update company name, description, contact information

#### Homepage Content
- Go to **Pages > Home**
- Edit all sections including:
  - Hero section (title, description, buttons, background image)
  - Ecosystem features (title, description, icons)
  - Sustainability sections (titles, features, images)
  - Testimonial (quote, author, position)
  - Partnership benefits
  - Call-to-action section

#### Image Management
- Go to **Assets**
- Upload images for different sections
- Images are automatically available in content fields

### Content Structure

The homepage content is organized into logical sections:

- **Hero Section**: Main banner content
- **Smart Warehousing Ecosystem**: Feature showcase
- **Sustainable Infrastructure**: Three subsections (Carbon-Negative, Closed-Loop, Zero-Waste)
- **Testimonial**: Customer testimonial
- **Engineering Resilience**: Company positioning
- **Partnership Benefits**: Why choose us
- **Call-to-Action**: Final conversion section

## Customization

### Colors
The site uses a custom color palette defined in Tailwind config:
- `warehouse-blue`: Primary blue color
- `warehouse-yellow`: Accent yellow color  
- `warehouse-gray`: Light gray backgrounds
- `warehouse-dark`: Dark text and backgrounds
- `warehouse-green`: Success/eco green color

### Layout
- Main layout: `resources/views/layouts/layout.antlers.html`
- Homepage template: `resources/views/home.antlers.html`

### Styling
The site uses Tailwind CSS loaded via CDN. For production, consider:
1. Installing Tailwind locally
2. Creating a custom build process
3. Purging unused styles

## File Structure

```
├── content/
│   ├── pages/home.md          # Homepage content
│   ├── globals/site.yaml      # Global site settings
│   └── assets/assets.yaml     # Asset container config
├── resources/
│   ├── views/
│   │   ├── layouts/layout.antlers.html  # Main layout
│   │   └── home.antlers.html            # Homepage template
│   └── blueprints/
│       ├── globals/site.yaml   # Global settings fields
│       └── pages/home.yaml     # Homepage content fields
├── config/
│   ├── statamic/              # Statamic configuration
│   └── filesystems.php        # File storage config
└── public/
    └── assets/                # Uploaded images and files
```

## Production Deployment

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Configure proper database credentials
4. Set up proper web server (Apache/Nginx)
5. Configure SSL certificate
6. Set up proper file permissions
7. Consider using a CDN for assets

## Support

For issues related to:
- **Statamic CMS**: Visit [Statamic Documentation](https://statamic.dev)
- **Tailwind CSS**: Visit [Tailwind Documentation](https://tailwindcss.com)
- **Laravel Framework**: Visit [Laravel Documentation](https://laravel.com/docs)

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).