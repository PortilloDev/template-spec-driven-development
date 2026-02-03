# Specifications Directory

This directory contains all feature specifications following the Spec-Driven Development (SDD) workflow.

## Structure

```
specs/
├── README.md                    # This file
├── templates/
│   └── feature-spec.mdc        # Template for new specs
├── api/
│   ├── auth/
│   │   ├── login.mdc
│   │   └── register.mdc
│   └── users/
│       └── user-crud.mdc
├── features/
│   └── task-management.mdc
└── examples/
    └── example-spec.mdc
```

## Spec File Naming

- Use kebab-case: `user-authentication.mdc`
- Be descriptive: `task-creation-with-validation.mdc`
- Group related specs in subdirectories

## Spec Lifecycle

1. **Draft**: Initial spec creation
2. **Review**: Under review by team
3. **Approved**: Ready for implementation
4. **Implemented**: Code matches spec
5. **Deprecated**: No longer valid

## Creating a New Spec

1. Copy `templates/feature-spec.mdc`
2. Fill in all sections
3. Place in appropriate subdirectory
4. Reference in PRs and commits

## Spec Template Usage

Use the template to ensure consistency:
- All specs should follow the same structure
- Makes specs easier to read and review
- Ensures nothing is missed

