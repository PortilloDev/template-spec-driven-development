# Commands Directory

This directory contains all custom command definitions for the Spec-Driven Development workflow.

## Structure

All command files follow the naming convention: `cmd-{command-name}.mdc`

- `00-index.mdc` - Main index and mental map of all commands
- `cmd-plan.mdc` - Planning phase command
- `cmd-spec.mdc` - Specification phase command
- `cmd-implement.mdc` - Implementation phase command
- `cmd-test.mdc` - Testing phase command
- `cmd-refactor.mdc` - Code quality command
- `cmd-audit.mdc` - Comprehensive audit command
- `cmd-docs.mdc` - Documentation command
- `cmd-git-flow.mdc` - Version control command

## Command Format

Each command file must include:

1. **Title**: `# /command-name Command`
2. **Activation Phrase**: `**Activar con `/command`**` (the magic word)
3. **Purpose**: What the command does
4. **Usage**: Examples of how to use it
5. **Behavior**: What happens when activated
6. **Instructions for AI**: How the AI should respond

## Development Lifecycle

Commands are organized by development lifecycle phase:

```
Planning → Specification → Implementation → Testing → Quality → Documentation → Version Control
```

## Adding New Commands

1. Create `cmd-{name}.mdc` file
2. Include "Activar con `/{name}`" phrase
3. Document purpose, usage, behavior, and AI instructions
4. Add to `00-index.mdc`
5. Update workflow diagram if needed

## Usage

Reference `00-index.mdc` for a complete overview of all available commands and their purposes.

