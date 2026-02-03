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

The project follows a structured lifecycle-driven workflow:

1. **Plan** (`/plan`) - Generate implementation plan without writing code
2. **Spec** (`/spec`) - Create detailed requirement specifications
3. **Implement** (`/implement`) - Execute plan step by step, tracking progress
4. **Test** (`/test`) - Generate and run tests based on specs
5. **Refactor** (`/refactor`) - Ensure code quality and standards
6. **Audit** (`/audit`) - Comprehensive code review
7. **Docs** (`/docs`) - Update API documentation
8. **Git Flow** (`/git-flow`) - Version control and conventional commits

### Project Structure

```
.cursor/
├── rules/                    # Development rules and guidelines
│   ├── architecture.mdc      # Architecture principles and patterns
│   ├── stack.mdc            # Technology stack and tools
│   └── workflow.mdc         # SDD workflow and processes
└── commands/                 # Custom command definitions
    ├── 00-index.mdc         # Main command index and reference
    ├── cmd-plan.mdc         # Planning phase command
    ├── cmd-spec.mdc         # Specification phase command
    ├── cmd-implement.mdc    # Implementation phase command
    ├── cmd-test.mdc         # Testing phase command
    ├── cmd-refactor.mdc     # Code quality command
    ├── cmd-audit.mdc        # Comprehensive audit command
    ├── cmd-docs.mdc         # Documentation command
    └── cmd-git-flow.mdc     # Version control command

specs/                        # Feature specifications
├── templates/               # Spec templates
│   └── feature-spec.mdc     # Template for new specs
└── examples/                # Example specifications
    └── example-spec.mdc     # Example: User Authentication

.cursorignore                # Files to ignore in Cursor
```

### Custom Commands

All commands are organized by development lifecycle phase. See `.cursor/commands/00-index.mdc` for complete documentation.

**Lifecycle Commands:**
- `/plan` - Generate `plan.md` with step-by-step implementation approach
- `/spec` - Create detailed specs in `specs/` directory
- `/implement` - Execute `plan.md` step by step, update `tasks.md`

**Support Commands:**
- `/test` - Generate test scaffolding
- `/refactor` - Code quality audit and fixes
- `/audit` - Comprehensive code analysis
- `/docs` - Generate/update API documentation
- `/git-flow` - Git workflow and branch management

### Quick Start

1. **Plan your feature**: Use `/plan` to generate an implementation plan
2. **Create specification**: Use `/spec create feature-name` to create detailed specs
3. **Implement**: Use `/implement` to execute the plan step by step
4. **Test**: Use `/test` to generate tests based on specs
5. **Quality check**: Use `/refactor` and `/audit` before committing
6. **Document**: Use `/docs` to update API documentation
7. **Commit**: Use `/git-flow` for proper version control

For detailed command usage, see `.cursor/commands/00-index.mdc`.