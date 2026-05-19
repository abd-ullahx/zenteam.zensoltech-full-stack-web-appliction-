# 📱 ZenTeams Mobile API Documentation

This documentation is for the mobile app integration with the ZenTeams backend. All endpoints require **Bearer Token Authentication** via Laravel Sanctum.

---

## 🔑 Authentication
- **Base URL**: `http://192.168.18.57:8000/api`
- **Auth Header**: `Authorization: Bearer {YOUR_TOKEN}`
- **Accept Header**: `Accept: application/json`

---

## 📍 Attendance API

> **Developer Note:** All endpoints below expect `Authorization: Bearer <TOKEN>` and `Accept: application/json` headers.

### 1. Check-in (Mark Attendance)
Marks the user as present. This endpoint uses Geofencing validation (50m radius).
- **HTTP Method**: `POST`
- **Endpoint**: `/attendance/check-in`
- **Body (JSON)**:
```json
{
    "attendance_type": "on_site", // Accepts: "on_site" or "remote"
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

### 2. Check-out
Ends the current work session. Automatically calculates the total hours worked today.
- **HTTP Method**: `POST`
- **Endpoint**: `/attendance/check-out`
- **Success Response (200)**:
```json
{
    "status": "success",
    "message": "Check-out successful. You worked for 8 hours today.",
    "data": { "hours_worked": 8, "check_out_time": "18:00:00" }
}
```

### 3. Attendance History
Fetches a paginated list of all past attendance records for the user. 
> **Developer Note:** Look for the `"status"` field in the response data. It is dynamically calculated by the backend and will return `"present"`, `"late"`, or `"absent"` which you can use directly for your UI badges.
- **HTTP Method**: `GET`
- **Endpoint**: `/attendance/history`
- **Success Response (200)**:
```json
{
    "status": "success",
    "message": "Attendance history retrieved.",
    "data": { 
        "data": [
            {
               "date": "2026-05-08",
               "check_in": "...",
               "status": "late" // Use this for UI badges!
            }
        ], 
        "current_page": 1, 
        "total": 50 
    }
}
```

### 4. Submit Manual Attendance OR Correction (Unified)
This is a powerful, unified endpoint. You can use this SINGLE endpoint for two screens in the app:
1. **Manual Attendance**: When the user completely forgot to mark attendance on a past day.
2. **Correction**: When the user marked attendance but wants to fix the times.
The backend automatically detects which scenario it is.
- **HTTP Method**: `POST`
- **Endpoint**: `/attendance/correction`
- **Body (JSON)**:
```json
{
    "date": "2026-05-08",
    "check_in_time": "09:00",
    "check_out_time": "18:00",
    "attendance_type": "on_site", // "on_site" or "remote"
    "reason": "Forgot to check in on time"
}
```
- **Success Response (200)**:
```json
{
    "status": "success",
    "message": "Attendance request submitted successfully.",
    "data": { "id": 1, "status": "pending" }
}
```

### 5. Correction & Manual Request History
Gets a paginated list of all pending, approved, and rejected manual attendance/correction requests.
- **HTTP Method**: `GET`
- **Endpoint**: `/attendance/correction`
- **Success Response (200)**:
```json
{
    "status": "success",
    "message": "Correction history retrieved.",
    "data": { "data": [...], "current_page": 1, "total": 10 }
}
```

### 6. Cancel a Pending Correction/Manual Request
Allows the user to delete a request *only if* it is still marked as `pending`. 
> **Developer Note:** You must pass the ID of the specific correction request in the URL.
- **HTTP Method**: `DELETE`
- **Endpoint**: `/attendance/correction/{id}`
- **Success Response (200)**:
```json
{
    "status": "success",
    "message": "Deleted successfully"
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
