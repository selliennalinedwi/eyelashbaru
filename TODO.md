# TODO: Grant Superadmin Full Access

## Completed Steps

1. Added CRUD methods for leaves in SuperAdminController.php
2. Added CRUD methods for payments in SuperAdminController.php
3. Added routes for leaves and payments in routes/web.php
4. Fixed role hierarchy in RoleMiddleware.php to allow superadmin access to all routes
5. Fixed booking status validation in AdminController.php and SuperAdminController.php
6. Updated booking views (create and edit) to use correct status options

## Next Steps

- Test the application to ensure superadmin can access all views and perform CRUD on all tables.
- Verify that the role hierarchy allows access to admin and owner routes.
