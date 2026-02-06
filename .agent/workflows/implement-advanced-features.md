---
description: Implement Advanced Task Management Features
---

# Implementation Plan: Advanced Task Management Features

## 1. Assignation Interactive
- [x] Create AssignTaskController with assign/unassign methods
- [x] Add dropdown component in task cards (Kanban & List views)
- [x] Create Stimulus controller for assignment dropdown
- [x] Add AJAX endpoint for task assignment

## 2. Permissions & Roles
- [x] Create ProjectRole enum (OWNER, ADMIN, MEMBER, VIEWER)
- [x] Create ProjectMember entity (pivot table with role)
- [x] Update Project entity to use ProjectMember instead of direct members
- [x] Implement Voter for project/task permissions
- [ ] Add role management UI

## 3. Notifications
- [x] Install Symfony Mailer if not present
- [x] Create NotificationService
- [x] Create email templates (invitation, task assignment)
- [x] Send emails on invitation
- [x] Send emails on task assignment
- [ ] Add notification preferences

## 4. My Tasks Dashboard
- [x] Create MyTasksController
- [x] Create my_tasks/index.html.twig template
- [x] Add filter by status, project, due date
- [x] Add "My Tasks" link in navbar
- [x] Show task count badge

## 5. Pro Features (Paywall)
- [x] Create Subscription entity (merged into User)
- [x] Create SubscriptionPlan enum (FREE, PRO, ENTERPRISE)
- [x] Add isPro() method to User
- [x] Create middleware/voter for pro features (gated in templates)
- [ ] Create upgrade page
- [x] Gate advanced features behind pro check
