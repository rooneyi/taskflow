
# TaskFlow

TaskFlow is a collaborative task management application built with Symfony 8.0 and PHP 8.4.

## Features
- Project creation and management
- User registration and authentication
- Assign projects to users
- Modern UI with Tailwind CSS
- Advanced security (encapsulation, asymmetric visibility)
- Uses Symfony UX and Twig Component (inspired by shadcn)

## Repository
[https://github.com/rooneyi/taskflow.git](https://github.com/rooneyi/taskflow.git)

## Requirements
- PHP >= 8.4
- Composer
- Symfony CLI (optional but recommended)
- Database (MySQL, PostgreSQL, SQLite, etc.)

## Installation
1. Clone the repository:
   ```bash
   git clone https://github.com/rooneyi/taskflow.git
   cd taskflow
   ```
2. Install dependencies:
   ```bash
   composer install
   ```
3. Configure your database in `config/packages/doctrine.yaml`.
4. Run migrations:
   ```bash
   php bin/console doctrine:migrations:migrate
   ```
5. Start the development server:
   ```bash
   symfony server:start
   # or
   php -S 127.0.0.1:8000 -t public
   ```

## Usage
- Access the app at [http://127.0.0.1:8000](http://127.0.0.1:8000)
- Register and log in to create and manage your projects

## Project Structure
- `src/Entity`: Doctrine entities (Project, User)
- `src/Controller`: Symfony controllers
- `src/Form`: Symfony forms
- `src/DTO`: Data Transfer Objects for security and encapsulation
- `templates/`: Twig views
- `assets/`: JS, CSS, Tailwind
- Uses Symfony UX and Twig Component for modern UI components (shadcn style)

## Best Practices
- Asymmetric visibility (private(set)) for entity security
- DTOs for safe entity hydration via forms
- Domain-Driven Design (DDD) for business logic
- Modern UI with Symfony UX and Twig Component

## Testing
Run tests with:
```bash
php bin/phpunit
```

## Branching Model
- Main development branch: `main`
- Feature branches: `feature/<feature-name>`
- Use pull requests for all changes to `main`

## Commit Style
- Conventional Commits (https://www.conventionalcommits.org/)
- Examples:
  - `feat: add project creation form`
  - `fix: correct user authentication bug`
  - `docs: update README`

## Contributing
See [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.

## Authors
- Rooneyi <22ki129@esisalama.org>

## License
This project is open-source under the MIT license.
