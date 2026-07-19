# AGC Xpress Project Structure

```
app/
  Http/
    Controllers/
      Admin/
      Api/
      Client/
      Driver/
    Middleware/
  Models/
  Repositories/
  Services/
bootstrap/
config/
database/
  migrations/
public/
  assets/
    css/
    js/
resources/
  views/
    admin/
    client/
    driver/
    layouts/
    public/
routes/
storage/
tests/
```

## Architecture Notes
- `Controllers` manage request/response and validation.
- `Services` hold domain logic (tracking ID generation, notifications, billing).
- `Repositories` isolate query patterns.
- `RoleMiddleware` enforces role permissions.
- Blade views are responsive and built with Tailwind + Alpine.
