# Policies

Authorisation policies are enforced server-side in `app/Services/AuthService.php` (role permissions + organisation/company/branch scoping + employee self-service restrictions) and checked in every controller via `app/Middleware/AuthMiddleware.php`.
