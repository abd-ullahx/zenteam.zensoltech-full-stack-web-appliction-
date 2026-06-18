# Test Complaint Workflow - Complete Instructions

## 🎯 Quickest Way (Use Seeder - 5 minutes total)

### Step 1: Seed Test Data
```bash
php artisan db:seed --class=ComplaintTestSeeder
```

**Expected Output:**
```
✅ Employee: Test Employee (testemployee@zenteams.com)
✅ Manager: Test Manager (testmanager@zenteams.com)
✅ HR: Test HR (testhr@zenteams.com)
✅ Complaint 1 (Employee → Manager): Harassment [PENDING]
✅ Complaint 2 (Manager → Employee): Workload [PENDING]
✅ Complaint 3 (Example - Salary): [RESOLVED]
```

---

## 🔐 Test Account Credentials

After seeding, use these to login:

| Role | Email | Password |
|------|-------|----------|
| Employee | `testemployee@zenteams.com` | `password` |
| Manager | `testmanager@zenteams.com` | `password` |
| HR | `testhr@zenteams.com` | `password` |

---

## 📍 Test URLs

Open these URLs in browser (you must be logged in with correct role):

### Employee Panel
- My Complaints: `http://localhost:8000/employee/complaints`
- File New: `http://localhost:8000/employee/complaints/create`
- View Complaint: `http://localhost:8000/employee/complaints/1`

### Manager Panel  
- My Complaints: `http://localhost:8000/project_manager/complaints`
- File New: `http://localhost:8000/project_manager/complaints/create`
- View Complaint: `http://localhost:8000/project_manager/complaints/2`

### HR Dashboard
- All Complaints: `http://localhost:8000/hr/complaints`
- Review One: `http://localhost:8000/hr/complaints/1`

---

## 🧪 Test Scenarios (Follow in Order)

### Scenario 1: Employee Views Their Complaint

**Steps:**
1. Go to: `http://localhost:8000/login`
2. Login: `testemployee@zenteams.com` / `password`
3. Navigate to: `http://localhost:8000/employee/complaints`

**Expected:**
- ✅ See 2 complaints filed by you (Harassment + Salary)
- ✅ Harassment shows "Pending" status
- ✅ Salary shows "Resolved" status with HR response visible
- ✅ Click "View" to see full details

---

### Scenario 2: Manager Views Their Complaint

**Steps:**
1. Logout: Click profile → Logout
2. Login: `testmanager@zenteams.com` / `password`
3. Navigate to: `http://localhost:8000/project_manager/complaints`

**Expected:**
- ✅ See 1 complaint (Workload about employee)
- ✅ Cannot see employee's harassment complaint (private)
- ✅ Status shows "Pending"
- ✅ Click "View" to see details

---

### Scenario 3: HR Reviews All Complaints

**Steps:**
1. Logout
2. Login: `testhr@zenteams.com` / `password`
3. Navigate to: `http://localhost:8000/hr/complaints`

**Expected:**
- ✅ See **3 complaints** (all complaints in system)
  - Complaint 1: Employee → Harassment (Pending)
  - Complaint 2: Manager → Workload (Pending)
  - Complaint 3: Employee → Salary (Resolved)
- ✅ See filter options: Status, Priority, Type
- ✅ Can sort by priority/date

---

### Scenario 4: HR Assigns & Responds

**Steps:**
1. In HR dashboard, click "View" on Complaint 1 (Harassment)
2. Right panel - "Assign to Staff":
   - Select: "Test HR"
   - Click: "Assign"
3. Status should change from "Pending" → "Under Review"
4. Right panel - "Send Response":
   - Response field: Type "We are investigating this matter..."
   - Status: Select "✅ Resolved"
   - Click: "Send Response"

**Expected:**
- ✅ Status changes to "Resolved"
- ✅ HR Response section shows your response
- ✅ Shows "Assigned to: Test HR"
- ✅ Shows "Resolution Date: Today"

---

### Scenario 5: Employee Sees HR Response

**Steps:**
1. Logout
2. Login: `testemployee@zenteams.com` / `password`
3. Go to: `http://localhost:8000/employee/complaints`
4. Click "View" on the Harassment complaint (now Resolved)

**Expected:**
- ✅ Status shows "Resolved"
- ✅ HR Response section visible with:
  - Message from HR
  - Assigned to: Test HR
  - Resolution date
- ✅ Employee can read what HR decided

---

## ✅ Verification Checklist

After completing all scenarios, verify:

- [ ] Employee can file complaint
- [ ] Employee can only see own complaints
- [ ] Manager can file complaint
- [ ] Manager can only see own complaints
- [ ] HR can see ALL complaints
- [ ] HR can filter by status/priority
- [ ] HR can assign to staff
- [ ] HR can send response
- [ ] Status workflow: pending → under_review → resolved
- [ ] Employee gets notification (check DB)
- [ ] Form validation works (try empty fields)
- [ ] File upload works (try with evidence)

---

## 🗄️ Database Verification

### Check Created Users
```sql
SELECT id, name, email, role FROM users 
WHERE email LIKE 'test%@zenteams.com';
```

**Expected Result:**
```
3 rows: testemployee, testmanager, testhr (all with correct roles)
```

### Check Created Complaints
```sql
SELECT id, complainant_id, complaint_type, status, priority 
FROM complaints 
ORDER BY id DESC;
```

**Expected Result:**
```
3 rows:
1. Harassment (Pending, Priority 3)
2. Workload (Pending, Priority 2)
3. Salary (Resolved, Priority 3)
```

### Check Notifications Sent
```sql
SELECT * FROM notifications 
WHERE data LIKE '%complaint%' 
ORDER BY created_at DESC;
```

**Expected Result:**
- Notifications when complaints filed
- Notifications when HR assigns
- Notifications when HR responds

---

## 🐛 Troubleshooting

| Issue | Solution |
|-------|----------|
| Seeder says "table already exists" | That's OK - it uses `firstOrCreate()` |
| Can't login with test accounts | Restart server: `php artisan serve` |
| Page shows "403 Unauthorized" | Make sure you're logged in with correct role |
| HR dashboard is empty | Login as HR user, not employee/manager |
| Complaint form won't submit | Description must be 20+ characters |
| File upload not working | Run: `php artisan storage:link` |
| Don't see Resolved complaint example | Query DB: `SELECT * FROM complaints WHERE status='resolved'` |

---

## 🎮 Test New Complaint Flow (Manual)

If you want to test filing a NEW complaint after seeding:

**Employee Files New Complaint:**
1. Login as Employee
2. Go to: `/employee/complaints/create`
3. Fill form:
   - Type: "Behavior"
   - Against: "Test Manager"
   - Priority: "Medium"
   - Description: "Testing new complaint flow"
4. Submit
5. ✅ Should appear in employee's complaint list as "Pending"
6. ✅ HR should see it in dashboard

**Then test HR response** (see Scenario 4)

---

## 📊 Sample Test Report

```
COMPLAINT WORKFLOW TEST REPORT
==============================

Test Date: 2026-06-04
Tester: QA Team

✅ PASS: Employee can file complaint
✅ PASS: Employee sees own complaints
✅ PASS: Manager can file complaint
✅ PASS: Manager can't see employee complaints
✅ PASS: HR sees all complaints
✅ PASS: HR can filter complaints
✅ PASS: HR can assign complaint
✅ PASS: Status changes to "under_review"
✅ PASS: HR can send response
✅ PASS: Status changes to "resolved"
✅ PASS: Employee sees HR response
✅ PASS: Notifications sent

Result: WORKFLOW FULLY FUNCTIONAL ✅
```

---

## ⏱️ Time Estimates

- **Setup (Seeding)**: 1 min
- **Scenario 1 (Employee views)**: 2 min
- **Scenario 2 (Manager views)**: 2 min
- **Scenario 3 (HR sees all)**: 2 min
- **Scenario 4 (HR responds)**: 3 min
- **Scenario 5 (Employee reads response)**: 2 min

**Total: ~15 minutes for complete test**

---

## 💾 Save Test Results

Run these commands to save test data:

```bash
# Export complaints to CSV
mysql -u root -p zenteams -e "SELECT * FROM complaints" > complaints_test.csv

# Take screenshot of HR dashboard
# Print test results
```

---

## 🔄 Repeat Testing

To run tests again with fresh data:

```bash
# Option 1: Keep existing data (tests pass if data exists)
php artisan db:seed --class=ComplaintTestSeeder

# Option 2: Fresh database
php artisan migrate:refresh
php artisan db:seed --class=ComplaintTestSeeder
```

---

## 📝 Notes

- Seeder uses `firstOrCreate()` so it's safe to run multiple times
- Test accounts are created with email addresses so they won't conflict
- Sample complaints have realistic scenarios
- One complaint is pre-resolved as an example
- All test data uses `password` as password
