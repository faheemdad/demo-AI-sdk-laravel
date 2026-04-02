# Claude Code Guide for Demo AI SDK

This document provides guidelines for Claude Code and AI agents working on this Laravel + Vue 3 + Claude AI project.

## Project Overview

**Demo AI SDK** is a Laravel 13 full-stack application demonstrating AI agent integration with a web framework. It includes:
- User authentication (Laravel Sanctum)
- CRUD car management system
- AI-powered chat interface using Claude
- Vue 3 frontend with Inertia.js

## Tech Stack

- **Backend**: Laravel 13, PHP 8.3+
- **Frontend**: Vue 3, Inertia.js, Tailwind CSS v3
- **Build**: Vite (for frontend), Laravel Mix patterns
- **Testing**: Pest PHP
- **Database**: SQLite (development), configurable in `.env`
- **AI**: Laravel AI package (Anthropic Claude)

## Project Structure

```
demo-ai-sdk/
├── app/
│   ├── Agents/
│   │   └── ChatAgent.php              # AI agent for chat interactions
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AgentChatController.php # Chat endpoints
│   │   │   ├── CarController.php      # Car CRUD
│   │   │   └── Auth/                  # Auth controllers
│   │   ├── Requests/                  # Form requests (validation)
│   │   └── Middleware/
│   ├── Models/
│   │   ├── Car.php
│   │   └── User.php
│   └── Providers/
├── resources/
│   ├── views/                         # Inertia Vue components
│   ├── css/                           # Tailwind styles
│   └── js/                            # Vue components
├── routes/
│   ├── web.php                        # Web routes
│   ├── auth.php                       # Auth routes (Breeze)
│   └── api.php
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── tests/
│   ├── Feature/                       # Feature tests
│   └── Unit/                          # Unit tests
└── config/                            # Configuration files
```

## Key Conventions

### Routing
- Public routes: Welcome page (unauthenticated)
- Protected routes: Use `middleware(['auth', 'verified'])` group
- API pattern: RESTful routes use `Route::resource('cars', CarController::class)`

### Controllers
- Form requests for validation: `UpdateCarRequest`, `StoreCarRequest`
- Inertia responses: `Inertia::render('Component', $data)`
- Always validate input using Form Requests or `validate()`

### Models
- Use Eloquent ORM for database queries
- Models use conventions: `Car` model → `cars` table
- Relationships defined in model classes

### Frontend (Vue 3 + Inertia)
- Components in `resources/views/` (Inertia components)
- Props passed from Laravel controllers via `Inertia::render()`
- Tailwind CSS for styling
- Form handling via Inertia's form helper

### Authentication
- Built on Laravel Sanctum for API / web authentication
- User model: `App\Models\User`
- Auth middleware available for route groups

### Testing
- Test framework: Pest PHP
- Test locations: `tests/Feature/`, `tests/Unit/`
- Run with: `composer test`

## Development Workflow

### Initial Setup
```bash
composer setup    # Install dependencies, create .env, migrate DB
```

### Development Server
```bash
composer dev      # Runs Laravel, queue, logs, and Vite concurrently
```

### Building for Production
```bash
npm run build     # Build frontend assets for production
composer install --no-dev  # Remove dev dependencies
```

### Running Tests
```bash
composer test     # Run all tests
```

### Database
```bash
php artisan migrate              # Run migrations
php artisan migrate:rollback     # Rollback migrations
php artisan db:seed             # Run seeders
```

## Working with AI Features

### ChatAgent (`app/Agents/ChatAgent.php`)
- Handles Claude AI interactions
- Called by `AgentChatController`
- Receives user messages and returns AI responses
- Configure API keys in `.env` (ANTHROPIC_API_KEY)

### Common Tasks

#### Adding a New Feature
1. Create migration: `php artisan make:migration create_table_name`
2. Create model: `php artisan make:model ModelName`
3. Create controller: `php artisan make:controller ModelController -r`
4. Add routes in `routes/web.php`
5. Create Vue components in `resources/views/`
6. Add tests in `tests/Feature/`

#### Modifying Validation
- Edit form requests in `app/Http/Requests/`
- Update controller validation logic
- Test with feature tests

#### Frontend Changes
- Edit Vue components in `resources/views/`
- Use Tailwind classes for styling
- Frontend auto-reloads via Vite dev server

## Important Files

| File | Purpose |
|------|---------|
| `.env` | Environment variables (API keys, DB config) |
| `.env.example` | Template for `.env` |
| `config/anthropic.php` | Claude AI configuration |
| `composer.json` | PHP dependencies |
| `package.json` | Node dependencies |
| `phpunit.xml` | Test configuration |
| `routes/web.php` | Web routes |

## Configuration

### Environment Variables
Key variables in `.env`:
- `APP_DEBUG=true|false` - Debug mode
- `APP_URL` - Application URL
- `DB_CONNECTION` - Database type (sqlite, mysql, etc.)
- `DB_DATABASE` - Database file/name
- `ANTHROPIC_API_KEY` - Claude API key

## Code Quality

- **Linting**: Run `php artisan pint` for PHP code style
- **Testing**: Aim for >70% test coverage
- **Type Hints**: Use PHP 8+ type hints in models and controllers
- **Documentation**: Add PHPDoc for complex logic

## Common Issues & Solutions

### Database Not Found
```bash
touch database/database.sqlite
php artisan migrate
```

### Node Module Issues
```bash
rm -rf node_modules package-lock.json
npm install
```

### Vite Not Starting
```bash
npm run dev    # Run Vite separately
```

## Git Workflow

- Main branch represents production-ready code
- Create feature branches: `git checkout -b feature/description`
- Write descriptive commit messages
- Submit PRs for reviews before merging

## Performance Tips

- Use Query caching where appropriate
- Eager load relationships: `Car::with('user')->get()`
- Use pagination for large datasets: `Car::paginate(15)`
- Minimize Vue component re-renders with Inertia

## Security Considerations

- Always validate user input using Form Requests
- Sanitize database queries (Eloquent handles this)
- Use CSRF protection (Laravel middleware enabled)
- Keep `.env` and `database/database.sqlite` in `.gitignore`
- Rotate API keys regularly

## Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Inertia.js Documentation](https://inertiajs.com)
- [Vue 3 Documentation](https://vuejs.org)
- [Tailwind CSS Documentation](https://tailwindcss.com)
- [Pest PHP Documentation](https://pestphp.com)

## Questions for Claude

When asking Claude for help, provide:
1. The specific file(s) you're working on
2. What you're trying to accomplish
3. Any error messages or unexpected behavior
4. Current code if relevant

Example: "I want to add a `status` field to the Car model and update the UI to display it. The migration is ready but I need help updating the controller and Vue component."
