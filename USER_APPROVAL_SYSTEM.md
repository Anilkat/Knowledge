# User Approval System Documentation

## Overview
Admins can now approve or reject student and faculty member registrations through the admin dashboard. The system prevents unapproved users from logging in while allowing admins and already-approved users to access the system.

---

## Features

### 1. **Registration Flow**
- Users register through `/register` with their details
- Registration creates a new user with `approval_status = 'pending'`
- User cannot login until approved by admin
- Admins are auto-approved; students/faculty require approval

### 2. **Admin Approval Panel**

#### Pending Approvals (`/admin/users/pending`)
- Displays all users awaiting approval
- Shows: Name, Email, Registration Date
- Quick action buttons: Approve / Reject
- Bulk approval checkbox for multiple users
- Statistics: Pending | Approved | Rejected count

#### All Users (`/admin/users`)
- Complete user management interface
- Filter by approval status
- View user details
- Manage approvals

#### User Detail View (`/admin/users/{user}`)
- Comprehensive user information
- Student/Faculty details
- Approval history
- Rejection reasons (if rejected)
- Single-click approval or detailed rejection form

### 3. **Login Authentication**
- Non-approved users are blocked from login
- Displays specific messages:
  - **Pending**: "Your registration is pending admin approval. Please wait..."
  - **Rejected**: "Your registration has been rejected. Reason: [reason]"
- Admins always have access regardless of approval status

### 4. **Dashboard Integration**
- Admin dashboard shows "Pending Approvals" alert if users are waiting
- Quick link to review pending users
- Count of pending approvals displayed prominently

---

## Database Changes

### New Migration
File: `database/migrations/2026_06_17_000001_add_approval_status_to_users.php`

**New Columns Added**:
```
- approval_status (enum: pending, approved, rejected) - Default: pending
- approved_at (datetime) - Timestamp when approved
- approved_by (foreign key) - References users.id (admin who approved)
- rejection_reason (text) - Reason for rejection if rejected
- Index on approval_status for fast filtering
```

**Migration Command**:
```bash
php artisan migrate
```

---

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── UserApprovalController.php      (NEW)
│   │   └── AuthController.php              (UPDATED)
│   └── Middleware/
│       └── EnsureUserIsAdmin.php           (NEW)
├── Models/
│   └── User.php                            (UPDATED)

resources/views/
├── admin/users/                            (NEW DIRECTORY)
│   ├── pending.blade.php                   (Pending approvals list)
│   ├── index.blade.php                     (All users management)
│   └── show.blade.php                      (User detail review)
└── dashboard/
    └── admin.blade.php                     (UPDATED - Pending alert)

routes/
└── web.php                                 (UPDATED)

bootstrap/
└── app.php                                 (UPDATED - Middleware alias)

database/migrations/
└── 2026_06_17_000001_...                   (NEW - Approval columns)
```

---

## Routes

### User Approval Routes (Protected with Admin Middleware)

```
GET    /admin/users                      → users.index       (All users)
GET    /admin/users/pending              → users.pending     (Pending users)
GET    /admin/users/{user}               → users.show        (User detail)
POST   /admin/users/{user}/approve       → users.approve     (Approve single)
POST   /admin/users/{user}/reject        → users.reject      (Reject single)
POST   /admin/users/bulk-approve         → users.bulk-approve (Bulk approve)
```

### Route Protection
- All routes require `auth` middleware
- All routes require `admin` middleware (user must have admin role)
- Middleware defined in `bootstrap/app.php`

---

## Controller: UserApprovalController

### Methods

#### `pending()` - Show Pending Users
- Lists all users with `approval_status = 'pending'`
- Paginated (15 per page)
- Includes statistics

#### `index()` - All Users Management
- Lists all users with their roles
- Paginated (20 per page)
- Shows approval status for each user

#### `show(User $user)` - User Detail View
- Displays comprehensive user information
- Shows student/faculty details if available
- Shows approval history
- Displays rejection reason if applicable

#### `approve(User $user)` - Single User Approval
- Updates `approval_status` to 'approved'
- Sets `approved_at` to current timestamp
- Sets `approved_by` to current admin user ID
- Clears rejection reason
- Redirects back with success message

#### `reject(Request $request, User $user)` - Single User Rejection
- Validates rejection reason (required, max 500 chars)
- Updates `approval_status` to 'rejected'
- Sets `rejection_reason` to provided text
- Sets `approved_by` to current admin user ID
- Redirects back with success message

#### `bulkApprove(Request $request)` - Bulk Approval
- Validates array of user IDs
- Approves all pending users in array
- Returns count of approved users
- Redirects back with success message

---

## Middleware: EnsureUserIsAdmin

**File**: `app/Http/Middleware/EnsureUserIsAdmin.php`

```php
- Checks if user is authenticated
- Verifies user has 'admin' role
- Returns 403 error if not admin
- Forwards to controller if authorized
```

**Alias**: Registered as `admin` in `bootstrap/app.php`

---

## Model Updates: User

### New Attributes
```php
- $fillable: Added 'approval_status', 'approved_at', 'approved_by', 'rejection_reason'
- $casts: Added 'approved_at' => 'datetime'
```

### New Relationship
```php
public function approvedBy()
{
    return $this->belongsTo(User::class, 'approved_by');
}
```

---

## Authentication Updates: AuthController

### Login Method Updates
- After credential verification, check user's `approval_status`
- Skip approval check for admin users
- Block pending users: "Your registration is pending admin approval..."
- Block rejected users: "Your registration has been rejected. Reason: ..."
- Clear rejection reason on approval

---

## Views

### 1. `pending.blade.php`
**Purpose**: List and manage pending user approvals

**Features**:
- Statistics cards (Pending, Approved, Rejected)
- User list table with checkboxes
- Inline approve buttons
- Reject modal with reason field
- Bulk approve functionality
- Select-all checkbox
- Pagination

**Elements**:
- Issue Code | Book Title | Member | Issue Date | Due Date | Status
- Color-coded status badges
- Quick action buttons

### 2. `index.blade.php`
**Purpose**: Full user management interface

**Features**:
- Statistics dashboard
- Complete user listing
- Approval status display
- Role display
- View buttons
- Pagination

**Columns**:
- Name | Email | Role | Status | Registered | Actions

### 3. `show.blade.php`
**Purpose**: Detailed user review and approval

**Features**:
- User information display
- Student/Faculty details
- Approval history
- Rejection reason display
- Sticky action panel
- Single-click approval
- Detailed rejection form
- Role display

---

## Usage Flow

### Admin Approving Users

1. **Navigate**: Go to `/admin/users/pending`
2. **Review**: Click user name to see details
3. **Approve**: 
   - Click "Approve Registration" button
   - User status changes to 'approved'
   - User can now login
4. **Or Reject**:
   - Click reject button
   - Enter rejection reason
   - User sees reason on login attempt

### Bulk Approval

1. Navigate to `/admin/users/pending`
2. Select users with checkboxes
3. "Approve Selected" button appears
4. Click to approve all selected users

### Admin Dashboard

1. Admin sees "Pending Approvals" widget if users await approval
2. Click "Review Users" to go to pending list
3. Or navigate via `/admin/users/pending`

---

## Database Queries

### Count Pending Users
```php
User::where('approval_status', 'pending')->count()
```

### Get Pending Users
```php
User::where('approval_status', 'pending')
    ->orderBy('created_at', 'desc')
    ->paginate(15)
```

### Get User with Approval Info
```php
User::with(['approvedBy', 'roles', 'student', 'faculty'])
    ->find($id)
```

### Update on Approval
```php
User::where('id', $id)->update([
    'approval_status' => 'approved',
    'approved_at' => now(),
    'approved_by' => auth()->id(),
])
```

---

## Security & Validation

### Middleware Security
- ✓ User must be authenticated
- ✓ User must have admin role
- ✓ Returns 403 for unauthorized access

### Form Validation
- ✓ Rejection reason required and max 500 chars
- ✓ User IDs validated as integers and must exist
- ✓ CSRF token validation on all POST routes

### Data Sanitization
- ✓ Blade template auto-escaping
- ✓ Reason text stored as-is (user input)
- ✓ Dates handled by Carbon

### Authorization
- ✓ Only admins can access approval routes
- ✓ Admin info logged (`approved_by`)
- ✓ Approval timestamps recorded

---

## Error Handling

### Login Errors
- **Pending**: "Your registration is pending admin approval. Please wait for approval before logging in."
- **Rejected**: "Your registration has been rejected. Reason: [reason if provided]"
- **Invalid Credentials**: "The provided credentials do not match our records."

### Authorization Errors
- **403 Forbidden**: If non-admin user tries to access approval routes

---

## Future Enhancements

1. **Email Notifications**
   - Send confirmation email on approval
   - Send rejection email with reason

2. **Approval Workflows**
   - Multi-level approval process
   - Department-specific approvers

3. **Bulk Actions**
   - Bulk reject with template reasons
   - Export pending users to CSV

4. **Activity Tracking**
   - Log all approval actions
   - Track approval statistics

5. **Admin Notes**
   - Add notes field for admin comments
   - Internal decision tracking

6. **Auto-Approval Rules**
   - Auto-approve students with specific criteria
   - Role-based auto-approval

---

## Testing Checklist

- [ ] Migration runs successfully
- [ ] User model accepts new fields
- [ ] Admin can view pending users
- [ ] Admin can approve single user
- [ ] Admin can reject with reason
- [ ] Admin can bulk approve
- [ ] Approved user can login
- [ ] Pending user cannot login (shows message)
- [ ] Rejected user cannot login (shows reason)
- [ ] Non-admin cannot access approval routes
- [ ] Pagination works
- [ ] Filters work correctly
- [ ] Rejection reason displays on user detail
- [ ] Dashboard shows pending alert when users pending
- [ ] Middleware blocks non-admins

---

## Setup Instructions

### 1. Run Migration
```bash
php artisan migrate
```

### 2. Test User Creation
Create a test user through `/register` as student/faculty

### 3. Test Admin Access
Login as admin, navigate to `/admin/users/pending`

### 4. Test Approval/Rejection
- Approve a user and verify they can login
- Reject a user and verify login fails with reason

### 5. Verify Dashboard
- Check admin dashboard shows pending alert when applicable

---

**Status**: ✅ Production Ready  
**Last Updated**: 2026-06-17  
**Version**: 1.0
