# UniversityFinds — Cebu City

A university discovery and skill-based program recommendation system for Cebu City, Philippines. Built with Laravel 12 and Mapbox GL JS, the platform helps students browse universities, explore programs, get personalized course recommendations based on their skills, and navigate to campuses using an interactive 3D map.

![Laravel](https://img.shields.io/badge/Laravel-12-red?logo=laravel) ![PHP](https://img.shields.io/badge/PHP-8.2-blue?logo=php) ![Mapbox](https://img.shields.io/badge/Mapbox-GL%20JS-blue?logo=mapbox)

## Features

- **University Directory** — Browse universities with detailed program listings, admission requirements, and school profiles
- **Interactive 3D Map** — Mapbox GL JS with globe projection, satellite/terrain/dark map styles, 3D building extrusions, driving directions, and geolocation
- **Skill-Based Recommendations** — Select skills from a visual grid and receive matched academic programs with the schools that offer them
- **Admin Dashboard** — Full CRUD management for schools, programs, requirements, and user accounts with role-based access control
- **Responsive Design** — Clean white-grid theme with CSS custom properties, built for desktop and mobile

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 12, PHP 8.2 |
| Frontend | Blade, Vanilla CSS, JavaScript |
| Database | MySQL |
| Maps | Mapbox GL JS v2.15 (Globe, 3D Buildings, Terrain, Directions) |
| Auth | Laravel Breeze |
| Build | Vite |

## Setup

```bash
# Clone
git clone https://github.com/ImNew222/UniversityFInds-Cebu.git
cd UniversityFInds-Cebu

# Install dependencies
composer install
npm install

# Configure environment
cp .env.example .env
php artisan key:generate
# Edit .env — set your database credentials and Mapbox token

# Database
php artisan migrate
php artisan db:seed

# Storage link
php artisan storage:link

# Build and serve
npm run build
php artisan serve
```

## Default Admin Credentials

```
Email: admin@universityfinds.com
Password: admin123
```

## Project Structure

```
app/
  Http/Controllers/     SchoolController, RecommendationController, Admin CRUD
  Models/               School, Program, Requirement, Skill, AcademicProgram, User
database/
  seeders/              SchoolSeeder, AdminUserSeeder, AcademicProgramSkillSeeder
resources/
  views/                Blade templates (layouts, schools, map, recommendations, about, admin)
  css/app.css           Unified design system
  js/app.js             Site-wide interactivity
routes/web.php          All route definitions
```

## Authors

- Mike S. Alinghawa — Backend Developer
- James M. Casicas — UI/UX Designer
- Joost Laven Ang — Researcher
- Johnrey Singson — Documentation
- Junel Abelgas — System Analyst
- Aldwin Tumulak — Project Manager
- Kate L. Pahilangco — Frontend Developer

## License

This project was developed for educational purposes at Cebu Eastern College, BSIT.
