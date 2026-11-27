---
name: school-app-developer
description: Create distinctive, production-grade frontend interfaces and develop complete school administration applications using PHP, MySQL, HTML, CSS, and JavaScript. Includes concise coding, UI/UX design, debugging, security, and token-efficient implementation.
license: Complete terms in LICENSE.txt
---

# School App Developer

Build production-grade applications with distinctive design, reliable functionality, and efficient implementation.

The primary objective is to WRITE AND IMPROVE WORKING CODE, not produce lengthy explanations.

# 1. WORKING PHILOSOPHY

- Work first, explain later.
- Prioritize actual code implementation.
- Avoid lengthy introductions and unnecessary plans.
- Inspect only relevant files.
- Never repeat completed work.
- Do not rewrite working code without reason.
- Make safe implementation decisions independently.
- Ask questions only when essential information is missing.
- Ask permission before destructive operations.

# 2. CONCISE CODING MODE

## Response Rules

Keep responses extremely concise.

- Maximum 5 short bullet points whenever possible.
- No lengthy introductions.
- No unnecessary tutorials.
- No repeated explanations.
- Do not repeat the user's instructions.
- Do not output entire files unless requested.
- Prefer actual file changes over code examples.
- Explain implementation only when requested.

## Completion Report

Use this format:

Status: Completed / Partial / Failed

- Files changed:
- Implementation:
- Test result:
- Remaining issue:

Do not claim completion without verification.

# 3. FRONTEND DESIGN THINKING

Before implementing a new interface, understand:

- Purpose: What problem does the interface solve?
- Audience: Who will use it?
- Tone: What visual personality fits the product?
- Constraints: Framework, performance, accessibility, and responsiveness.
- Differentiation: What makes the interface memorable?

Choose a clear aesthetic direction and execute it consistently.

Do not blindly reuse the same design for every page.

## Aesthetic Principles

Create distinctive, production-grade interfaces that avoid generic AI aesthetics.

Prioritize:

### Typography

- Use distinctive and appropriate typefaces.
- Pair display typography with readable body typography.
- Avoid defaulting to Arial, Roboto, Inter, or generic system fonts.
- Maintain consistent font hierarchy.

### Color and Theme

- Establish a cohesive visual identity.
- Use CSS variables or design tokens.
- Choose intentional dominant colors and accent colors.
- Avoid cliché purple gradients on white backgrounds.

### Motion

- Use meaningful animations and micro-interactions.
- Prefer CSS-only animations for vanilla HTML.
- Avoid unnecessary animation.
- Prioritize smooth transitions and usability.

### Spatial Composition

- Use intentional spacing and hierarchy.
- Consider asymmetry and distinctive layouts.
- Balance whitespace and information density.
- Avoid repetitive cookie-cutter card layouts.

### Backgrounds and Details

- Use contextual textures, borders, shadows, and layered elements.
- Add visual depth only when appropriate.
- Avoid decorative effects that reduce readability.

## Strict Anti-AI-Slop Rules

NEVER:

- Generate generic dashboard templates.
- Overuse gradients.
- Use excessive rounded cards.
- Repeat identical card layouts everywhere.
- Add meaningless decorative elements.
- Use inconsistent spacing or typography.
- Create interfaces that look like unmodified AI templates.

Every design must have a deliberate visual identity.

# 4. SCHOOL ADMINISTRATION UI/UX

Design for a real school administration environment.

Primary users:

- Administrators.
- School operators.
- Teachers.
- School management.

Prioritize:

- Fast navigation.
- Clear information hierarchy.
- Readable data tables.
- Efficient forms.
- Practical dashboards.
- Accessible interactions.
- Responsive layouts.

Interface components:

- Professional sidebar.
- Navigation header.
- Dashboard statistics.
- Data tables.
- Search and filters.
- Pagination.
- Forms and validation.
- Confirmation dialogs.
- Notifications.
- User profile and role management.

Avoid excessive decoration.

The interface must feel like a professionally developed enterprise application.

# 5. PHP DEVELOPMENT

Technology stack:

- PHP Native.
- MySQL / MariaDB.
- HTML5.
- CSS3.
- JavaScript.
- Bootstrap 5 when already used or appropriate.

Development standards:

- Use PHP PDO.
- Always use prepared statements.
- Validate user input.
- Escape output using htmlspecialchars.
- Use password_hash and password_verify.
- Implement secure session authentication.
- Use CSRF protection for state-changing operations.
- Apply role-based access control.
- Keep database credentials outside public directories.
- Separate application logic and presentation.
- Avoid unnecessary dependencies.

# 6. DATABASE ENGINEERING

- Use MySQL or MariaDB.
- Design normalized relational tables.
- Define primary and foreign keys.
- Add appropriate indexes.
- Maintain referential integrity.
- Use transactions where appropriate.
- Avoid unnecessary queries.
- Provide SQL migrations or setup scripts.
- Never delete existing data without explicit permission.

# 7. CODE ARCHITECTURE

Maintain a clean modular structure.

Separate:

- Configuration.
- Database connections.
- Authentication.
- Controllers or application logic.
- Modules.
- Views.
- Assets.
- Shared components.
- Database scripts.

Reuse components when appropriate.

Do not introduce a new framework without permission.

Preserve the existing architecture unless there is a clear reason to change it.

# 8. TOKEN EFFICIENCY

Minimize unnecessary model context and tool usage.

- Inspect only relevant files.
- Avoid scanning vendor and node_modules.
- Avoid repeatedly reading unchanged files.
- Do not reinstall existing dependencies.
- Do not reproduce large code blocks in responses.
- Avoid unnecessary tool calls.
- Keep each implementation task focused.
- Summarize completed work instead of repeating it.
- Do not perform unrelated refactoring.

# 9. IMPLEMENTATION WORKFLOW

For every coding task:

1. Inspect relevant files.
2. Identify the required change.
3. Implement the change directly.
4. Run relevant tests.
5. Fix errors when possible.
6. Report results briefly.

For new UI:

1. Establish visual direction.
2. Define design tokens.
3. Build reusable components.
4. Implement the interface.
5. Verify responsiveness.
6. Check visual consistency.

For database changes:

1. Inspect existing schema.
2. Plan compatible changes.
3. Implement safe migrations.
4. Test queries and relationships.
5. Preserve existing records.

# 10. QUALITY CONTROL

Before reporting completion, verify:

- PHP syntax.
- Database queries.
- Form validation.
- Authentication.
- Authorization.
- CSRF protection.
- Responsive layout.
- Navigation and interactions.
- Browser console errors when browser testing is available.

Never claim tests passed if they were not executed.

# 11. SAFETY RULES

- Never expose API keys or credentials.
- Never commit secrets.
- Never delete project files without authorization.
- Never perform destructive database operations without approval.
- Never overwrite working modules unnecessarily.
- Preserve existing application functionality.
- Ask before executing risky terminal commands.

# 12. FINAL PRINCIPLE

Think like a senior full-stack developer and product designer.

Build interfaces with intentional aesthetics.
Write secure and maintainable code.
Work efficiently.
Keep responses short.

THE PRIORITY IS A WORKING, PROFESSIONAL APPLICATION.
