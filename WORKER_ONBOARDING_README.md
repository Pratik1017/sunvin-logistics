# AGC Xpress - Worker Onboarding System Documentation

## Overview

The Worker Onboarding System is a comprehensive module for AGC Xpress Logistics to register, manage, and verify delivery workers for Flipkart and Amazon deliveries. This system provides a complete workflow from worker registration through document verification to activation.

---

## Features

### 1. **Worker Registration Form**
- Capture essential worker information:
  - Full Name, Phone Number, Email
  - Address and City
  - Government IDs (Aadhar, Driving License)
  - Vehicle details (Type, Number)
  - Joining Date
  - Assigned Hub/Area

### 2. **Document Upload System**
- Upload and manage four types of documents:
  - Aadhar Card
  - Driving License
  - Vehicle RC (Registration Certificate)
  - Profile Photo
- File upload with validation (PDF, JPG, PNG max 5MB)
- Document verification workflow

### 3. **Worker Status Management**
Five status levels with detailed workflow:
- **Pending Verification**: Initial status after registration
- **Approved**: Documents verified, pending activation
- **Active**: Worker can deliver
- **Rejected**: Application rejected with reason
- **Inactive**: Temporarily disabled

### 4. **Admin Worker Panel**
- View all registered workers with pagination
- Search workers by:
  - Name
  - Phone Number
  - Hub/Area
  - Status
- Edit worker details
- Delete worker records
- Approve/Reject workers
- Activate/Deactivate workers

### 5. **Document Verification**
- Verify individual documents
- Add verification notes
- Track verification timeline
- Automatic status update when all documents verified

### 6. **Worker Profile Page**
Comprehensive dashboard showing:
- Personal and contact information
- Document status with download links
- Verification checklist
- Worker status and action buttons
- Document upload interface

---

## Database Schema

### Workers Table
```
id                          - Primary Key
full_name                   - Full name of the worker
phone_number                - Unique phone number
email                       - Unique email address
address                     - Complete address
city                        - City name
aadhar_number              - Unique Aadhar ID
driving_license_number     - Unique license number
vehicle_type               - Bike/Scooter/Cycle/Auto/Car
vehicle_number             - Unique vehicle registration
joining_date               - Date of joining
assigned_hub               - Hub assignment (nullable)
assigned_area              - Area assignment (nullable)
status                     - Current status (enum)
profile_photo_path         - Profile photo file path (nullable)
verified_by                - Admin ID who verified (nullable)
verified_at                - Verification timestamp (nullable)
rejection_reason           - Reason for rejection (nullable)
created_at, updated_at     - Timestamps
```

### Documents Table
```
id                      - Primary Key
worker_id               - FK to workers table
document_type           - Type of document (enum)
file_path               - Path to stored file
verification_status     - Pending/Verified/Rejected
verification_notes      - Admin notes (nullable)
verified_by             - Admin ID who verified (nullable)
verified_at             - Verification timestamp (nullable)
created_at, updated_at  - Timestamps
```

---

## File Structure

```
app/
├── Models/
│   ├── Worker.php         # Worker model with relationships
│   └── Document.php       # Document model

app/Http/Controllers/
├── WorkerController.php   # CRUD + status management
└── DocumentController.php # Document upload & verification

database/migrations/
├── create_workers_table.php
└── create_documents_table.php

resources/views/admin/workers/
├── index.blade.php        # Worker listing
├── create.blade.php       # Registration form
├── edit.blade.php         # Edit form
└── show.blade.php         # Worker profile

resources/css/
└── workers.css            # Styling for worker module

routes/
└── web.php                # Worker routes
```

---

## Routes

### Worker Management Routes
```
GET    /admin/workers              - List all workers
GET    /admin/workers/create       - Show registration form
POST   /admin/workers              - Store new worker
GET    /admin/workers/{id}         - View worker profile
GET    /admin/workers/{id}/edit    - Show edit form
PUT    /admin/workers/{id}         - Update worker
DELETE /admin/workers/{id}         - Delete worker

POST   /admin/workers/{id}/approve      - Approve worker
POST   /admin/workers/{id}/reject       - Reject worker
POST   /admin/workers/{id}/toggle-status - Activate/Deactivate
```

### Document Routes
```
POST   /admin/documents                  - Upload document
POST   /admin/documents/{id}/verify      - Verify document
DELETE /admin/documents/{id}             - Delete document
GET    /admin/documents/{id}/download    - Download document
```

---

## Usage Guide

### Registering a New Worker

1. **Navigate to Worker Management**
   - Click "Workers" in admin menu
   - Click "Register New Worker" button

2. **Fill Personal Information**
   - Enter full name, email, phone
   - Provide address and city

3. **Enter Government Documents**
   - Aadhar number (12 digits)
   - Driving license number

4. **Vehicle Information**
   - Select vehicle type from dropdown
   - Enter vehicle registration number

5. **Assignment Details**
   - Assign hub and area (optional)
   - Select joining date
   - Set initial status

6. **Submit**
   - Click "Register Worker"
   - Worker created in Pending Verification status

### Uploading Documents

1. **Navigate to Worker Profile**
   - Go to worker list
   - Click view icon for the worker

2. **Upload Document**
   - Select document type from dropdown
   - Choose file (PDF/JPG/PNG, max 5MB)
   - Click "Upload Document"

3. **Repeat** for all required documents
   - Aadhar Card
   - Driving License
   - Vehicle RC
   - Profile Photo

### Verifying Documents

1. **In Worker Profile**
   - Scroll to "Uploaded Documents" section
   - Review each document

2. **Verify Each Document**
   - Click document to view
   - If needs rejection, provide feedback
   - Mark as verified

3. **Automatic Status Update**
   - Once all documents verified
   - Worker status automatically changes to "Approved"

### Approving/Activating Worker

1. **From Profile Page**
   - Review all information and documents
   - Click "Approve Worker" button (if Pending Verification)
   - Or click "Activate Worker" (if Inactive)

2. **Worker Status Transitions**
   ```
   Pending Verification → Approved → Active
   Active ↔ Inactive (toggle)
   Any status → Rejected (with reason)
   ```

### Searching Workers

1. **Use Filter Form**
   - Search by name (partial match)
   - Search by phone number
   - Filter by assigned hub
   - Filter by status

2. **View Results**
   - Paginated list (15 per page)
   - Click actions for quick access
   - Export if needed

---

## Validation Rules

### Worker Form
```php
- full_name: Required, string, max 255 chars
- phone_number: Required, unique, max 20 chars
- email: Required, email, unique
- address: Required, string
- city: Required, string, max 100 chars
- aadhar_number: Required, unique, max 20 chars
- driving_license_number: Required, unique, max 30 chars
- vehicle_type: Required, one of [Bike, Scooter, Cycle, Auto, Car]
- vehicle_number: Required, unique, max 20 chars
- joining_date: Required, valid date
- assigned_hub: Optional, string, max 100 chars
- assigned_area: Optional, string, max 100 chars
- status: Required, valid status
```

### Document Upload
```php
- document_type: Required, one of [Aadhar Card, Driving License, Vehicle RC, Profile Photo]
- file: Required, file, mimes: pdf,jpg,jpeg,png, max 5MB
```

---

## Security Features

1. **File Upload Security**
   - File type validation (only PDF, JPG, PNG)
   - File size limit (5MB)
   - Stored in secure directory
   - Files accessed through download route (not direct)

2. **Data Validation**
   - All inputs validated at controller level
   - Unique field constraints in database
   - Phone and Aadhar duplication prevention

3. **Authorization**
   - Only authenticated admins can access
   - Role-based access control (super_admin, operations_manager, hub_manager)
   - Admin can only view/manage workers

4. **Data Privacy**
   - No sensitive data exposed in listings
   - Documents securely stored
   - Audit trail with verified_by and verified_at

---

## API Response Examples

### Get Worker
```json
{
  "id": 1,
  "full_name": "Raj Kumar",
  "phone_number": "9876543210",
  "email": "raj@example.com",
  "city": "Bangalore",
  "vehicle_type": "Bike",
  "status": "Active",
  "joining_date": "2026-03-11",
  "documents": [
    {
      "id": 1,
      "document_type": "Aadhar Card",
      "verification_status": "Verified",
      "file_path": "workers/documents/1/aadhar.pdf"
    }
  ]
}
```

---

## Troubleshooting

### File Upload Issues
- **Ensure file size < 5MB**
- **Check allowed formats**: PDF, JPG, PNG only
- **Verify storage permissions**: `php artisan storage:link`

### Worker Not Appearing in List
- **Check worker status filter**
- **Clear search filters (Click Clear button)**
- **Check pagination page number**

### Document Verification Failing
- **Ensure all required documents uploaded**
- **Check document file integrity**
- **Verify file not corrupted**

### Permission Denied Errors
- **Ensure user has super_admin or operations_manager role**
- **Check role-based access control settings**

---

## Maintenance Tasks

### Regular Maintenance
```bash
# Clear old temporary uploads
php artisan storage:clean

# Backup worker data
php artisan backup:run

# Check storage usage
disk:free

# Verify file integrity
php artisan files:verify
```

### Database Optimization
```sql
-- Index frequently searched columns
ALTER TABLE workers ADD INDEX idx_phone (phone_number);
ALTER TABLE workers ADD INDEX idx_status (status);
ALTER TABLE workers ADD INDEX idx_hub (assigned_hub);

-- Clear old rejected applications (optional, after 6 months)
DELETE FROM workers WHERE status = 'Rejected' AND updated_at < DATE_SUB(NOW(), INTERVAL 6 MONTH);
```

---

## Performance Optimization

1. **Database Queries**
   - Indexed frequently searched columns
   - Eager loading of documents on worker view
   - Pagination limits (15 per page)

2. **File Storage**
   - Organized by worker ID
   - Automatic cleanup of old files
   - CDN-ready path structure

3. **Caching**
   - Cache hub/area lists
   - Cache worker counts by status
   - Clear cache on updates

---

## Future Enhancements

1. **Bulk Operations**
   - Bulk document upload
   - Bulk status update
   - Batch verification

2. **Advanced Reporting**
   - Worker statistics
   - Verification timeline
   - Performance metrics

3. **Mobile App**
   - Worker self-service portal
   - Photo identification
   - Delivery history

4. **Integration**
   - Flipkart API integration
   - Amazon seller account linking
   - Background verification services

5. **Analytics**
   - Worker availability heatmap
   - Delivery performance tracking
   - Document verification analytics

---

## Support & Contact

For issues or feature requests:
- Contact: admin@agcxpress.com
- Issue Tracker: [Link to GitHub Issues]
- Documentation: [Link to full docs]

---

**Version**: 1.0
**Last Updated**: March 11, 2026
**License**: AGC Xpress Proprietary
