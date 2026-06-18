# Complaint Workflow - Complete Testing Guide

## Prerequisites
Before testing, ensure you have:
- ✅ Server running: `php artisan serve`
- ✅ Database migrated (complaints table created)
- ✅ Users with different roles:
  - At least 1 Employee
  - At least 1 Manager  
  - At least 1 HR Staff

---

## PART 1: Setup Test Data (5 minutes)

### Option A: Create Users via Database
Run in terminal (or use phpMyAdmin):
```sql
-- Create test employee (if not exists)
INSERT INTO users (name, email, password, role, created_at, updated_at) 
VALUES ('John Employee', 'employee@test.com', bcrypt('password'), 'employee', NOW(), NOW());

-- Create test manager (if not exists)
INSERT INTO users (name, email, password, role, created_at, updated_at) 
VALUES ('Sarah Manager', 'manager@test.com', bcrypt('password'), 'manager', NOW(), NOW());

-- Create test HR (if not exists)
INSERT INTO users (name, email, password, role, created_at, updated_at) 
VALUES ('Alex HR', 'hr@test.com', bcrypt('password'), 'hr', NOW(), NOW());
```

### Option B: Check Existing Users
Login to app with any admin/hr account and check Users list to see available accounts.

---

## PART 2: Test Employee Filing Complaint (10 minutes)

### Step 1: Login as Employee
- URL: `http://localhost:8000/login`
- Email: `employee@test.com` (or your employee email)
- Password: `password`

### Step 2: Navigate to Complaints
- Click **My Daily Tasks** or navigate to: `/employee/complaints`
- Click **"File New Complaint"** button

### Step 3: Fill Complaint Form
```
Complaint Type:    → Select "Harassment"
Against Whom:      → Select a Manager from dropdown
Priority Level:    → Select "🔴 High"
Description:       → Type a detailed complaint (min 20 chars)
                      "I have been experiencing uncomfortable comments from my manager..."
Evidence (Optional)→ Upload a file (PDF/DOC/JPG) - OPTIONAL for testing
```

### Step 4: Submit
- Click **"Submit Complaint"** button
- ✅ Verify: Success message appears
- ✅ Verify: Complaint appears in "My Complaints" list with "Pending" status

**Expected Result:**
- Employee sees complaint in their list
- Complaint status = "Pending"
- HR receives notification

---

## PART 3: Test Manager Filing Complaint (10 minutes)

### Step 1: Login as Manager
- Logout from employee account
- URL: `http://localhost:8000/login`
- Email: `manager@test.com` (or your manager email)
- Password: `password`

### Step 2: Navigate to Complaints
- Click navigation menu → **"My Complaints"**
- OR go to: `/project_manager/complaints`
- Click **"File New Complaint"** button

### Step 3: Fill Complaint Form
```
Complaint Type:    → Select "Workload"
Against Whom:      → Select an Employee from dropdown
Priority Level:    → Select "🟡 Medium"
Description:       → "Employee is taking excessive leave affecting project..."
Evidence:          → OPTIONAL
```

### Step 4: Submit
- Click **"Submit Complaint"** button
- ✅ Verify: Complaint appears in manager's list with "Pending" status

---

## PART 4: HR Reviews & Responds (15 minutes)

### Step 1: Login as HR
- Logout from manager account
- URL: `http://localhost:8000/login`
- Email: `hr@test.com` (or your HR email)
- Password: `password`

### Step 2: Navigate to Complaints Dashboard
- Click main menu → **"Complaints Management"**
- OR go to: `/hr/complaints`

### Step 3: View All Complaints
- You should see **2 complaints**:
  - ✅ Employee complaint (Pending)
  - ✅ Manager complaint (Pending)

### Step 4: Filter & Sort (Optional)
- Status filter: Try "Pending" only
- Priority filter: Try "High"
- Complainant filter: Try "Employee" or "Manager"

### Step 5: Assign Complaint to HR Staff
- Click **"View"** on first complaint (Employee's harassment complaint)
- In right sidebar, find **"Assign to Staff"** section
- Select yourself (Alex HR) from dropdown
- Click **"Assign"** button
- ✅ Verify: Status changes to "Under Review"

### Step 6: Send Response & Resolution
- In the same right sidebar, find **"Send Response"** section
- Fill the form:
```
Your Response:     → "We have reviewed your complaint. Investigation shows..."
Resolution Status: → Select "✅ Resolved"
```
- Click **"Send Response"** button
- ✅ Verify: Page shows success message
- ✅ Verify: Status changes to "Resolved"
- ✅ Verify: "HR Response" section shows your response

---

## PART 5: Employee Views Resolution (5 minutes)

### Step 1: Logout as HR
- Logout and login back as **Employee**

### Step 2: Check Complaint Status
- Go to: `/employee/complaints`
- Click on the complaint you filed
- ✅ Verify: Status shows "Resolved"
- ✅ Verify: HR Response section shows:
  - Assigned to: "Alex HR"
  - Resolution Date: Today's date
  - Your response text

---

## PART 6: Manager Views Resolution (5 minutes)

### Step 1: Logout and Login as Manager
- Login as Manager account

### Step 2: Check Manager's Complaint
- Go to: `/project_manager/complaints`
- Click on the complaint manager filed about employee
- ✅ Verify: Status still shows "Pending" (because HR hasn't responded yet)
- **Note:** Only HR-assigned complaints show responses

### Step 3: (Optional) Have HR Respond to Manager's Complaint
- Login as HR again
- Find manager's complaint in dashboard
- Assign to yourself
- Send response: "We are monitoring this. Employee's attendance will be reviewed..."
- Resolution Status: "Closed"
- ✅ Verify: Manager sees the response when they login again

---

## VERIFICATION CHECKLIST

### Employee Experience
- [ ] Can file complaint
- [ ] Can see complaint in "My Complaints" list
- [ ] Can view complaint details
- [ ] Can see HR response once assigned
- [ ] Receives notification when HR responds
- [ ] Can view priority and status

### Manager Experience
- [ ] Can file complaint
- [ ] Can see own complaints (not employee complaints)
- [ ] Can view complaint details
- [ ] Can see HR response
- [ ] Receives notification when HR assigns

### HR Experience
- [ ] Can see ALL complaints (employee + manager)
- [ ] Can filter by status/priority/type
- [ ] Can assign complaints to staff
- [ ] Can send responses and set resolution status
- [ ] Sees status change: pending → under_review → resolved
- [ ] Can see complainant role (employee/manager)

---

## QUICK TEST SCRIPT (Copy & Paste)

If you want to create test users via Artisan tinker:

```bash
php artisan tinker

# Create Employee
$emp = new App\Models\User();
$emp->name = 'Test Employee';
$emp->email = 'emp@test.com';
$emp->password = bcrypt('password');
$emp->role = 'employee';
$emp->save();

# Create Manager
$mgr = new App\Models\User();
$mgr->name = 'Test Manager';
$mgr->email = 'mgr@test.com';
$mgr->password = bcrypt('password');
$mgr->role = 'manager';
$mgr->save();

# Create HR
$hr = new App\Models\User();
$hr->name = 'Test HR';
$hr->email = 'hr@test.com';
$hr->password = bcrypt('password');
$hr->role = 'hr';
$hr->save();

exit()
```

---

## TROUBLESHOOTING

| Issue | Solution |
|-------|----------|
| 404 error on complaint routes | Restart server: `php artisan serve` |
| Can't file complaint | Make sure you're logged in with correct role |
| HR can't see complaints | Verify you're logged in as 'hr' role user |
| Notifications not showing | Check `notifications` table in database |
| File upload fails | Check `/storage/complaints` folder exists |
| Form validation errors | Ensure description is 20+ characters |

---

## SUCCESS INDICATORS

After complete workflow test, you should see:

✅ 2+ complaints in HR dashboard
✅ Status workflow: pending → under_review → resolved
✅ Employee receives notification when HR responds
✅ Manager can view their own complaints only
✅ HR can see all complaints and respond
✅ Complaint details preserved (type, priority, respondent)
✅ Evidence files attachable and downloadable

---

## EXPECTED DATABASE STATE

After testing:

```
SELECT * FROM complaints;
-- Should show 2 rows: 1 from employee, 1 from manager

SELECT * FROM notifications;
-- Should show notifications for HR (new complaints)
-- Should show notifications for complainants (when resolved)

SELECT * FROM complaints WHERE status='resolved';
-- Should show 1+ resolved complaints with hr_response populated
```
