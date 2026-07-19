# Worker Onboarding System - Admin User Manual

## Overview
The Worker Onboarding System is designed for AGC Xpress administrators to efficiently register, verify, and manage delivery workers who will handle orders for Flipkart and Amazon.

---

## Table of Contents
1. [Access & Navigation](#access--navigation)
2. [Registering Workers](#registering-workers)
3. [Document Management](#document-management)
4. [Worker Verification](#worker-verification)
5. [Worker Status Management](#worker-status-management)
6. [Searching & Filtering](#searching--filtering)
7. [Best Practices](#best-practices)
8. [FAQ](#faq)

---

## Access & Navigation

### How to Access the Worker Module
1. Login to your AGC Xpress admin dashboard
2. Look for **"Workers"** in the left sidebar menu (or main navigation)
3. Click to access the Worker Management panel

### Required Permissions
You must have one of these roles:
- **Super Admin** - Full access to all functions
- **Operations Manager** - Full access to all functions
- **Hub Manager** - Can view, approve, and reject workers

### Worker Module URL
Direct URL: `https://yourdomain.com/admin/workers`

---

## Registering Workers

### Step 1: Start Registration
1. Click **"Register New Worker"** button (top right of dashboard)
2. You'll be taken to the registration form

### Step 2: Fill Personal Information
**Required fields** (*marked with red asterisk):

| Field | Details |
|-------|---------|
| **Full Name*** | Worker's complete name (e.g., "Raj Kumar Singh") |
| **Phone Number*** | 10-digit mobile number (unique, no duplicates allowed) |
| **Email*** | Valid email address (unique) |
| **Address*** | Complete residential address |
| **City*** | City name (e.g., "Bangalore", "Mumbai") |

**Example:**
```
Full Name: Rajesh Kumar
Phone: 9876543210
Email: rajesh.kumar@email.com
Address: 123 Main Street, Apartment 4B
City: Bangalore
```

### Step 3: Enter Government Documents
**Required fields:**

| Field | Details | Format |
|-------|---------|--------|
| **Aadhar Number*** | 12-digit unique identifier | Digits only (e.g., 123456789012) |
| **Driving License*** | License number | As per government format (e.g., DL1234567890) |

⚠️ **Important:** These numbers must be unique. The system won't allow duplicates.

### Step 4: Vehicle Information
**Required fields:**

| Field | Options |
|-------|---------|
| **Vehicle Type*** | Bike, Scooter, Cycle, Auto, or Car |
| **Vehicle Number*** | Registration number (e.g., DL01AB1234) |

### Step 5: Assignment & Dates
**Required fields:**

| Field | Required? | Details |
|-------|-----------|---------|
| **Assigned Hub** | Optional | Hub name (e.g., "Bangalore Hub 1") |
| **Assigned Area** | Optional | Area served (e.g., "Whitefield") |
| **Joining Date*** | Required | Date of onboarding |
| **Status*** | Required | Select from dropdown (usually "Pending Verification") |

### Step 6: Submit Registration
1. Review all entered information
2. Click **"Register Worker"** button (blue)
3. You'll see confirmation: "Worker registered successfully!"
4. You'll be redirected to the worker's profile page

---

## Document Management

### Uploading Documents

Worker documents must be uploaded for verification. Four documents are required:

#### 1. **Aadhar Card**
- File formats: PDF, JPG, PNG
- Maximum size: 5MB
- Contains: Full name, photo, address, ID number

#### 2. **Driving License**
- File formats: PDF, JPG, PNG
- Maximum size: 5MB
- Contains: Name, photo, license number, validity

#### 3. **Vehicle RC (Registration Certificate)**
- File formats: PDF, JPG, PNG
- Maximum size: 5MB
- Contains: Vehicle number, owner name, vehicle type

#### 4. **Profile Photo**
- File formats: JPG, PNG (preferred)
- Maximum size: 5MB
- Requirements: Clear face photo, recent, professional

### How to Upload Documents

1. **Go to Worker Profile**
   - Click worker's name in the list
   - Or click the **Eye icon** (👁️) on the worker row

2. **Scroll to "Document Upload"** section (bottom of left column)

3. **Select Document Type**
   - Dropdown shows available documents to upload
   - Documents already uploaded won't appear in dropdown

4. **Choose File**
   - Click "Choose file..." button
   - Select file from your computer
   - File will appear in the label

5. **Submit Upload**
   - Click **"Upload Document"** button (green)
   - Wait for confirmation
   - Document will appear in "Uploaded Documents" section

### Replacing Documents

If you need to upload a new version:
1. The system automatically replaces old document with new one
2. Delete old document first (optional)
3. Upload new document

### Downloading Documents

To download a document:
1. Click **Download icon** (⬇️) next to document name
2. File will be saved to your downloads folder

### Deleting Documents

To delete a document:
1. Click **Delete icon** (🗑️) next to the document
2. Confirm deletion
3. Document will be removed

---

## Worker Verification

### Document Verification Checklist

In the right column of worker profile, you'll see a verification checklist:

```
✓ Aadhar Card        (Verified)
⏱ Driving License    (Pending)
✗ Vehicle RC         (Missing)
✗ Profile Photo      (Missing)
```

Legend:
- ✓ Green checkmark = Verified
- ⏱ Clock icon = Pending verification
- ✗ Red X = Missing document

### How to Verify Documents

1. **View Document**
   - In "Uploaded Documents" section
   - Documents show upload date and status

2. **Check Document Status**
   - Pending = Needs verification
   - Verified = Already approved
   - Rejected = Needs resubmission

3. **If Status is "Pending":**
   - This section is managed by super admin/operations manager only
   - Document verification happens in separate admin panel

### Automatic Status Updates

Once **ALL documents are verified:**
- Worker status automatically updates to **"Approved"**
- System sends notification to worker
- Email confirmation sent

---

## Worker Status Management

### Status Workflow

```
Pending Verification → Approved → Active
        ↓                           ↕
      (Documents           (Toggle between)
      not verified)         Active/Inactive
        ↓
      Rejected
```

### Status Definitions

| Status | Meaning | Action Needed |
|--------|---------|---------------|
| **Pending Verification** | Initial state after registration | Upload documents |
| **Approved** | All documents verified by admin | Can be activated or kept pending |
| **Active** | Worker can deliver orders | Monitor performance |
| **Inactive** | Temporarily disabled | Can be reactivated when ready |
| **Rejected** | Application rejected with reason | Worker reapplies or appeals |

### How to Change Worker Status

1. **Go to Worker Profile**
   - Click on worker name in list

2. **In Status & Actions section (right column)**

3. **If Status is "Pending Verification":**
   - Click **"Approve Worker"** (Green button)
   - Worker moves to "Approved" status

4. **If Status is "Pending Verification":**
   - Click **"Reject Worker"** (Red button)
   - Modal appears asking for rejection reason
   - Enter reason and click "Reject Worker"
   - Status changes to "Rejected"

5. **If Status is "Active":**
   - Click **"Deactivate Worker"** (Yellow button)
   - Status changes to "Inactive"

6. **If Status is "Inactive":**
   - Click **"Activate Worker"** (Green button)
   - Status changes back to "Active"

### Rejection Workflow

If a document is invalid:

1. **Reject the document**
   - Add note explaining why (e.g., "Blurry photo" or "Expired license")

2. **Worker Sees Rejection**
   - Document shows "Rejected" status
   - Rejection note is visible to worker

3. **Worker Resubmits**
   - Uploads new document
   - Status changes back to "Pending"

4. **You Verify Again**
   - Review new document
   - Verify if acceptable

---

## Searching & Filtering

### Quick Search

Four search options available in the search bar:

1. **Search by Name**
   - Partial name search works
   - Example: "Raj" finds "Rajesh", "Raj Kumar"

2. **Search by Phone**
   - Exact number or partial match
   - Example: "9876" finds "9876543210"

3. **Filter by Hub**
   - Dropdown list of all hubs
   - Shows only workers assigned to that hub

4. **Filter by Status**
   - All Status
   - Pending Verification
   - Approved
   - Active
   - Inactive
   - Rejected

### How to Search

1. Enter your search criteria
2. Adjust filters as needed
3. Click **"Search"** button (Blue)
4. Results will update with matching workers

### Clear Filters

To reset all filters:
- Click **"Clear"** button (Gray)
- Shows all workers again

### Pagination

Results display **15 workers per page**
- Use page numbers at bottom to navigate
- Jump to specific page number

---

## Best Practices

### 1. Document Verification
- [ ] Check document quality (not blurry or cut off)
- [ ] Verify Aadhar number matches entered number
- [ ] Check license expiry date
- [ ] Confirm name consistency across documents
- [ ] Verify vehicle number on RC matches entered number

### 2. Worker Registration
- [ ] Ensure phone number is in correct format
- [ ] Verify unique Aadhar and License numbers
- [ ] Confirm hub assignment is correct
- [ ] Double-check vehicle type matches actual vehicle

### 3. Status Management
- [ ] Don't activate without all documents verified
- [ ] Keep rejection reasons specific and helpful
- [ ] Monitor inactive workers for inactivity period
- [ ] Archive rejected applications after 6 months

### 4. Data Quality
- [ ] Use consistent hub naming (e.g., "Bangalore Hub 1")
- [ ] Keep area names standardized
- [ ] Regular data audit (monthly)
- [ ] Remove duplicate workers if found

### 5. Security
- [ ] Don't share worker documents
- [ ] Log out when away from computer
- [ ] Use strong password for admin account
- [ ] Report unauthorized access immediately

---

## FAQ

### Q: Can I edit worker details?
**A:** Yes! Click the **Edit icon** (✏️) next to worker name to edit details. Cannot edit once documents are uploaded without admin intervention.

### Q: What if worker already exists?
**A:** System prevents duplicate phone numbers and Aadhar numbers. You'll see an error message. Verify if worker already registered in system.

### Q: How long does verification take?
**A:** Typically 24-48 hours. Depends on document quality and verification queue.

### Q: Can I delete a worker?
**A:** Yes, click **Delete icon** (🗑️). This removes worker and all documents. Cannot be undone! Use only for test/duplicate entries.

### Q: What if document upload fails?
**A:** Check:
- File is not larger than 5MB
- File type is PDF, JPG, or PNG
- File is not corrupted
- Try different file format if JPG fails

### Q: Can worker upload documents themselves?
**A:** Currently, only admins upload documents in this version. Future enhancement may add self-service portal.

### Q: How do I handle rejected workers?
**A:** Rejected workers can:
- Resubmit documents if issues can be fixed
- Contact admin to explain or appeal
- Keep record for 6 months then archive

### Q: What are duplicate Aadhar/License errors?
**A:** System prevents same ID from being registered twice. If error appears:
- Check if worker already in system
- Contact super admin to merge records
- Consider if data entry error

### Q: Can I export worker list?
**A:** Feature coming in future update. Currently can print or take screenshots.

### Q: How many workers can system handle?
**A:** Tested and optimized for 10,000+ workers. Performance may vary based on server specs.

### Q: What happens to submitted data?
**A:** All worker and document data encrypted and stored securely. Only admins with proper access can view. Complies with data protection regulations.

---

## Common Issues & Solutions

### Issue: "Phone number already exists"
**Solution:** That phone is already registered. Check if worker record exists or use different number.

### Issue: Document upload stuck
**Solution:**
1. Refresh browser (F5)
2. Try uploading again
3. Check file size (max 5MB)
4. Try different file format

### Issue: Status won't update to "Active"
**Solution:** Ensure ALL documents are verified first. Can't activate without complete verification.

### Issue: Can't find worker in search
**Solution:**
1. Check spelling of name
2. Clear all filters and try again
3. Use exact phone number
4. Check if worker status is "Rejected" or "Inactive"

### Issue: Page loading slow
**Solution:**
1. Clear browser cache
2. Try different browser
3. Check internet connection
4. Contact IT support if issue persists

---

## Contact & Support

For help or issues:
- **Email:** admin@agcxpress.com
- **Phone:** [Support number]
- **Hours:** Monday-Friday, 9 AM - 6 PM IST
- **Ticket System:** [Support portal link]

---

**Last Updated:** March 11, 2026
**Version:** 1.0
**Status:** ✅ Ready for Use
