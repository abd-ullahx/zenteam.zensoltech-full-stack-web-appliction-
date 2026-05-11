# 📱 ZenTeams Mobile API Documentation

This documentation is for the mobile app integration with the ZenTeams backend. All endpoints require **Bearer Token Authentication** via Laravel Sanctum.

---

## 🔑 Authentication
- **Base URL**: `http://192.168.18.57:8000/api`
- **Auth Header**: `Authorization: Bearer {YOUR_TOKEN}`
- **Accept Header**: `Accept: application/json`

---

## 📍 Attendance API

### 1. Check-in (Mark Attendance)
Marks the user as present. Uses Geofencing (50m radius).
- **Endpoint**: `POST /attendance/check-in`
- **Body (JSON)**:
```json
{
    "attendance_type": "on_site", // on_site or remote
    "latitude": 32.50663857,
    "longitude": 74.52075518
}
```
- **Success Response (200)**:
```json
{
    "status": "success",
    "message": "Attendance marked successfully. Have a productive day!",
    "data": { "id": 1, "date": "2026-05-08", "check_in": "2026-05-08 15:40:00" }
}
```
- **Error Response (403 - Out of Range)**:
```json
{
    "status": "error",
    "message": "You are outside the allowed office area (250m away).",
    "distance": 250.0
}
```

### 2. Check-out
Ends the current work session and calculates hours.
- **Endpoint**: `POST /attendance/check-out`
- **Success Response (200)**:
```json
{
    "status": "success",
    "message": "Check-out successful. You worked for 8 hours today.",
    "data": { "hours_worked": 8, "check_out_time": "18:00:00" }
}
```

### 3. Attendance History
Fetches a paginated list of all attendance records for the user.
- **Endpoint**: `GET /attendance/history`
- **Success Response (200)**:
```json
{
    "status": "success",
    "message": "Attendance history retrieved.",
    "data": { "data": [...], "current_page": 1, "total": 50 }
}
```

---

## 🏖️ Leaves API

### 1. Get Leave Types
Fetch available leave categories for the dropdown menu.
- **Endpoint**: `GET /leave-types`
- **Success Response (200)**:
```json
{
    "status": "success",
    "message": "Leave types retrieved successfully.",
    "data": [
        { "id": 1, "name": "Sick Leave" },
        { "id": 2, "name": "Casual Leave" }
    ]
}
```

### 2. Apply for Leave
Submit a new leave request.
- **Endpoint**: `POST /leaves`
- **Body (JSON)**:
```json
{
    "leave_type_id": 1,
    "start_date": "2026-05-10",
    "end_date": "2026-05-12",
    "reason": "Family function",
    "emergency_contact": "John Doe",
    "emergency_phone": "03001234567"
}
```

### 3. Leave History
View status of past and pending applications.
- **Endpoint**: `GET /leaves`

### 4. Cancel Leave
Cancel a pending leave request.
- **Endpoint**: `POST /leaves/{id}/cancel`
- **Body (JSON)**: `{ "reason": "Changed my mind" }`

---

## 🛠️ Unified Response Format
All responses from this API follow this structure:
- `status`: Either `"success"` or `"error"`.
- `message`: A user-friendly message to be shown in a Toast/Popup on the mobile app.
- `data`: The requested information or the newly created object.
- `debug`: (Only in 500 errors) Provides technical details for debugging.
