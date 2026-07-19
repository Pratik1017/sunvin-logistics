# Worker Onboarding System - Quick Setup Guide

## Installation & Setup Steps

### 1. Database Migration
The migrations have already been run. To verify:

```bash
php artisan migrate:status
```

You should see:
- ✓ 2026_03_11_052532_create_workers_table
- ✓ 2026_03_11_052538_create_documents_table

### 2. Storage Link
Ensure the storage is accessible for document uploads:

```bash
php artisan storage:link
```

This creates a symlink at `public/storage` → `storage/app/public`

### 3. Configuration
The following configuration files are important:

**config/filesystems.php**
- Default disk: `public`
- Documents stored in: `storage/app/public/workers/documents/`

**routes/web.php**
- Worker routes registered under `/admin/workers`
- Document routes registered under `/admin/documents`

### 4. Access Control
Required roles for worker management:
- `super_admin` - Full access
- `operations_manager` - Full access
- `hub_manager` - Can approve/reject workers

Update user roles in your authentication system.

### 5. Test the System

#### Access the Worker Management Page
1. Login with admin account
2. Navigate to `/admin/workers`
3. Click "Register New Worker"

#### Test Worker Registration
```
Name: John Doe
Phone: 9876543210
Email: john@example.com
City: Bangalore
Aadhar: 123456789012
License: DL1234567890
Vehicle: Bike
Number: DL01AB1234
Joining: 2026-03-11
Hub: Bangalore Hub
Status: Pending Verification
```

#### Test Document Upload
1. View worker profile
2. Upload documents (Aadhar, License, Vehicle RC, Photo)
3. Admin can verify documents
4. Worker status auto-updates when all documents verified

### 6. File Permissions
Ensure proper permissions for storage:

```bash
chmod -R 755 storage/app/public
chmod -R 755 public/storage
```

## Troubleshooting

### Storage Link Not Working
```bash
# Remove and recreate
rm public/storage
php artisan storage:link
```

### Permission Denied on Upload
```bash
# Fix permissions
chmod -R 777 storage/app/public
chmod -R 777 bootstrap/cache
```

### Memory Exhausted (Large Files)
```bash
php -d memory_limit=-1 artisan command
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## Database Commands

### View Worker Data
```bash
php artisan tinker
>>> Worker::all();
>>> Worker::with('documents')->first();
```

### Reset Database (Development Only)
```bash
php artisan migrate:reset
php artisan migrate
```

### Backup Database
```bash
# Windows
mysqldump -u root -p agc_xpress > backup.sql

# Linux
mysqldump -u root -ppassword agc_xpress > backup.sql
```

## Performance Tips

1. **Index frequently searched columns:**
   ```sql
   ALTER TABLE workers ADD INDEX idx_phone (phone_number);
   ALTER TABLE workers ADD INDEX idx_status (status);
   ALTER TABLE workers ADD INDEX idx_hub (assigned_hub);
   ```

2. **Optimize storage:**
   - Compress uploaded images
   - Set up automated cleanup for old files

3. **Cache results:**
   ```php
   Cache::remember('worker_count', 3600, function() {
       return Worker::count();
   });
   ```

## API Endpoints (Future Enhancement)

Plan to add REST API endpoints for mobile app:

```
GET    /api/workers
GET    /api/workers/{id}
POST   /api/workers
PUT    /api/workers/{id}
DELETE /api/workers/{id}
POST   /api/workers/{id}/documents
```

## Security Checklist

- [ ] Validate all file uploads
- [ ] Restrict file access to authenticated users
- [ ] Encrypt sensitive data in database
- [ ] Use HTTPS in production
- [ ] Implement rate limiting
- [ ] Log all admin actions
- [ ] Regular security updates
- [ ] Backup sensitive documents

## Environment Variables

Add to `.env` file if needed:

```env
WORKER_MAX_FILE_SIZE=5242880        # 5MB in bytes
WORKER_ALLOWED_EXTENSIONS=pdf,jpg,jpeg,png
WORKER_STORAGE_PATH=workers/documents
WORKER_PAGINATION_LIMIT=15
```

## Menu Integration

To add to admin sidebar, update your navigation template:

```blade
<li class="nav-item">
    <a class="nav-link" href="{{ route('workers.index') }}">
        <i class="fas fa-users"></i>
        <span>Worker Management</span>
    </a>
</li>
```

## Email Notifications (Optional)

Could add email notifications for:
- Worker registration confirmation
- Document upload confirmation
- Verification status updates

```php
// Example in WorkerController
Mail::send('emails.worker-registered', ['worker' => $worker], function ($mail) {
    $mail->to($worker->email)->subject('Registration Successful');
});
```

## Monitoring & Logs

Monitor system health:

```bash
# Check recent errors
tail -f storage/logs/laravel.log

# Check storage usage
du -sh storage/app/public/

# Monitor worker count by status
php artisan tinker
>>> Worker::groupBy('status')->selectRaw('status, count(*) as count')->get();
```

## Support Resources

- Schema: See WORKER_ONBOARDING_README.md for full documentation
- Routes: Routes defined in routes/web.php under admin middleware
- Views: Located in resources/views/admin/workers/
- Styles: resources/css/workers.css

## Deployment Checklist

Before going to production:

- [ ] Run migrations: `php artisan migrate`
- [ ] Create storage link: `php artisan storage:link`
- [ ] Set proper permissions: `chmod -R 755 storage/public`
- [ ] Clear cache: `php artisan view:clear && php artisan cache:clear`
- [ ] Run tests: `php artisan test`
- [ ] Enable HTTPS and security headers
- [ ] Set up automated backups
- [ ] Configure email for notifications
- [ ] Monitor logs and disk usage

---

**Status**: ✅ Ready for Testing and Development
**Version**: 1.0
**Date**: March 11, 2026
