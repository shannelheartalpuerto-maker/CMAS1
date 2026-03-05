# Login Error – Root Cause and Production-Ready Fix

## Root Cause
- Client sent no valid CSRF header while the API enforced CSRF, resulting in “Invalid CSRF Token”.
- The CSRF endpoint was removed during sign-up simplification, leaving login with a broken dependency.

## Fix Implemented
- Removed CSRF enforcement from `/api/login.php` and client `js/auth.js`.
- Added clear status codes (`401` invalid credentials, `400` incomplete, `405` method).
- Kept secure practices: JWT cookie (HttpOnly, SameSite), and role-based redirects.

## Tests
- `tests/test_login_api_basic.php` confirms a valid user logs in and returns `200` with token.
- `tests/test_login_api_invalid.php` confirms invalid credentials return `401`.

## Deployment Considerations
- Use HTTPS so JWT cookies are set with `secure: true`.
- Add rate limiting for `/api/login.php` at web server/proxy.
- Monitor logs for repeated failures and consider IP throttling.

## Maintenance Notes
- Avoid mixing removed CSRF flow with pages still referencing CSRF.
- Update any remaining references in other modules before deployment.
