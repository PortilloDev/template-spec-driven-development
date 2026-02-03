<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About This Project

This is a **Spec-Driven Development (SDD)** skeleton project built with Laravel. The project follows a structured workflow where specifications drive all development work, ensuring clear contracts, better testing, and maintainable code.

### Spec-Driven Development Workflow

The project follows a **simplified, agile workflow** that reduces cognitive load and maintenance:

1. **Design** (`/design`) - Create specification + technical plan + tasks in one step
2. **Build** (`/build`) - Read spec, implement step by step with automatic testing and refactoring

### Simplified Project Structure

```
.cursor/
├── rules/                    # Development rules and guidelines
│   ├── tech-stack.mdc       # Technology stack (Laravel 11, Pest, etc.)
│   ├── architecture.mdc     # Architecture principles and patterns
│   └── workflow.mdc         # SDD workflow with mandatory rules
└── commands/                 # Custom command definitions (macros)
    ├── 00-index.mdc         # Main command index and reference
    ├── cmd-design.mdc       # Design phase: creates spec + plan
    ├── cmd-build.mdc        # Build phase: implements with auto-testing
    ├── cmd-audit.mdc        # Comprehensive audit (optional)
    ├── cmd-docs.mdc         # API documentation (optional)
    └── cmd-git-flow.mdc     # Version control (optional)

specs/                        # Feature specifications
├── templates/               # Spec templates
│   └── feature-spec.mdc     # Template for new specs
└── examples/                # Example specifications
    └── example-spec.mdc     # Example: User Authentication
```

### Main Commands (Macros)

**Design Phase:**
- `/design feature-name` - Creates complete spec with technical plan
  - Interactive mode: AI interviews you and generates everything
  - Generates `specs/feature-X.md` with spec + plan integrated

**Build Phase:**
- `/build @specs/feature-X.md` - Implements from spec step by step
  - **Automatic testing** after each step (mandatory rule)
  - **Automatic refactoring** after each step (mandatory rule)
  - Updates spec with progress
  - Optional: `--commit` for automatic final commit

### Support Commands (Optional)

- `/audit` - Comprehensive code audit
- `/docs` - Generate/update API documentation
- `/git-flow` - Git workflow and branch management

### Mandatory Rules (Automatic)

These rules are defined in `.cursor/rules/workflow.mdc` and apply automatically during `/build`:

- **Mandatory Testing**: Tests run automatically after each implementation step
- **Mandatory Refactoring**: Laravel Pint and linter checks run automatically
- **Mandatory Documentation**: Spec and API docs updated automatically

### Quick Start

1. **Design your feature**: 
   ```
   /design user-authentication
   ```
   AI will interview you and create `specs/user-authentication.md` with complete spec + technical plan

2. **Build from spec**:
   ```
   /build @specs/user-authentication.md
   ```
   AI will:
   - Read the spec and technical plan
   - Implement Step 1 → Run tests → Refactor → Mark complete
   - Implement Step 2 → Run tests → Refactor → Mark complete
   - Repeat until all steps are done
   - Update spec status to "Implemented"

3. **Optional: Auto-commit**:
   ```
   /build @specs/user-authentication.md --commit
   ```
   Creates final commit with conventional message

### Workflow Benefits

**Before (Complex):**
- `/plan` → `/spec` → `/implement` → `/test` → `/refactor` → manual commit
- Multiple commands, easy to forget steps
- High cognitive load

**Now (Simplified):**
- `/design` → `/build`
- Testing and refactoring are automatic (mandatory rules)
- Lower cognitive load, faster workflow

### Detailed Documentation

- **Commands**: See `.cursor/commands/00-index.mdc` for complete command reference
- **Rules**: See `.cursor/rules/` for architecture, stack, and workflow guidelines
- **Specs**: See `specs/README.md` for specification guidelines

### Technology Stack

- **Laravel 11.x** with PHP 8.2+
- **Pest PHP** for testing
- **Laravel Pint** for code formatting
- **L5-Swagger** for API documentation
- **Laravel Sanctum** for authentication

See `.cursor/rules/tech-stack.mdc` for complete stack details.
