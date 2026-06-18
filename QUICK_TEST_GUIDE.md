# Complaint Workflow - Quick Start Testing (15 min)

## 🚀 Start Here

### Prerequisites (Do Once)
```bash
# 1. Make sure you have test users (check in HR dashboard > Employees)
# 2. Server running
php artisan serve

# 3. Database migrated (complaints table exists)
# Open: http://localhost:8000/hr/employees
```

---

## 📋 Quick Test Flow (Follow Steps 1-5)

### Step 1️⃣ : Employee Files Complaint (3 min)
```
1. Login: employee@test.com / password
2. Go to: http://localhost:8000/employee/complaints/create
3. Fill form:
   - Type: "Harassment" ✓
   - Against: Pick "Sarah Manager" ✓
   - Priority: "🔴 High" ✓
   - Description: "Manager is very harsh with me" ✓
4. Click "Submit Complaint"
✅ VERIFY: Complaint appears in /employee/complaints
```

### Step 2️⃣ : Manager Files Complaint (2 min)
```
1. Logout, then Login: manager@test.com / password
2. Go to: http://localhost:8000/project_manager/complaints/create
3. Fill form:
   - Type: "Workload" ✓
   - Against: Pick an employee ✓
   - Priority: "🟡 Medium" ✓
   - Description: "Employee not meeting deadlines" ✓
4. Click "Submit Complaint"
✅ VERIFY: Complaint appears in /project_manager/complaints
```

### Step 3️⃣ : HR Sees All Complaints (2 min)
```
1. Logout, then Login: hr@test.com / password
2. Go to: http://localhost:8000/hr/complaints
✅ VERIFY: You see BOTH complaints (employee's + manager's)
✅ VERIFY: Both show "Pending" status
```

### Step 4️⃣ : HR Assigns & Reviews (4 min)
```
1. Click "View" on Employee's complaint (Harassment)
2. Right side panel - "Assign to Staff":
   - Select: Your name (Test HR)
   - Click: "Assign"
   ✅ VERIFY: Status changes to "Under Review"

3. Right side panel - "Send Response":
   - Response: "We have reviewed. Investigation ongoing..."
   - Status: "✅ Resolved"
   - Click: "Send Response"
   ✅ VERIFY: Response shows below complaint
```

### Step 5️⃣ : Employee Sees Resolution (2 min)
```
1. Logout & Login: employee@test.com / password
2. Go to: http://localhost:8000/employee/complaints
3. Click on your complaint
✅ VERIFY: Status = "Resolved"
✅ VERIFY: HR Response section shows:
   - Assigned to: Test HR
   - Resolution Date: Today
   - Your response text
```

---

## 🎯 All URLs at a Glance

| Role | Action | URL |
|------|--------|-----|
| Employee | File Complaint | `/employee/complaints/create` |
| Employee | View My Complaints | `/employee/complaints` |
| Employee | View One | `/employee/complaints/{id}` |
| Manager | File Complaint | `/project_manager/complaints/create` |
| Manager | View My Complaints | `/project_manager/complaints` |
| Manager | View One | `/project_manager/complaints/{id}` |
| HR | View All | `/hr/complaints` |
| HR | Review One | `/hr/complaints/{id}` |

---

## ✅ Success Criteria

After testing, you should see:

- [ ] 2 complaints created (1 employee, 1 manager)
- [ ] HR can see both
- [ ] Employee can only see their own
- [ ] Manager can only see theirs
- [ ] HR can assign & respond
- [ ] Status changes: pending → under_review → resolved
- [ ] Employee/Manager receives notification
- [ ] All form validations work
- [ ] File uploads (if tested)

---

## 🔴 Common Issues

| Problem | Fix |
|---------|-----|
| Can't find complaint routes | Restart: `php artisan serve` |
| "404 Not Found" on `/employee/complaints` | Make sure you're logged in as employee |
| "403 Unauthorized" | You're logged in as wrong role |
| Form shows red errors | Check description is 20+ characters |
| Can't upload file | Folder exists: `storage/app/public/complaints` |

---

## 💡 Testing Tips

1. **Open browser tabs**: Keep one tab logged in as Employee, another as HR for quick switching
2. **Notifications**: Check database: `SELECT * FROM notifications WHERE type='complaint'`
3. **Test all statuses**: Create multiple complaints to test pending → under_review → resolved
4. **Test priorities**: Try Low, Medium, High to see if filtering works in HR dashboard
5. **Test without respondent**: Some complaints don't need to specify "Against Whom"

---

## 📱 Sample Complaint Ideas

```
Employee Complaint Examples:
- "Manager assigned me too many tasks"
- "I'm not getting paid on time"
- "Coworker is bullying me"
- "My attendance was marked wrongly"

Manager Complaint Examples:
- "Employee is frequently absent"
- "Team member not completing tasks"
- "Office equipment damaged"
- "Communication breakdown with HR"
```

---

## ⏱️ Timeline

- **Step 1**: 3 min (Employee files)
- **Step 2**: 2 min (Manager files)
- **Step 3**: 2 min (HR sees all)
- **Step 4**: 4 min (HR assigns & responds)
- **Step 5**: 2 min (Employee sees resolution)

**Total: ~15 minutes for complete workflow test**
