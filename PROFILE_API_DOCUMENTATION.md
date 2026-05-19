# ZenTeams — Mobile Profile API Documentation

This document provides technical integration guidelines for the **Profile Retrieval API** for mobile application developers.

---

## 🔐 1. General Request Standards

All API requests must include the following standard HTTP headers:

| Header Name | Value | Description |
| :--- | :--- | :--- |
| `Accept` | `application/json` | **Mandatory.** Forces Laravel to return JSON responses instead of redirects. |
| `Authorization` | `Bearer {TOKEN}` | **Mandatory.** The access token obtained during a successful `/api/login` call. |

---

## 📌 2. API Endpoints

### 🟢 Get User Profile
Retrieves the logged-in employee's complete professional and personal details.

* **URL:** `/api/profile`
* **Method:** `GET`
* **Authentication Required:** Yes (Sanctum Bearer Token)

#### 📥 Request Example
```http
GET /api/profile HTTP/1.1
Host: zenteam.zensoltech.com
Accept: application/json
Authorization: Bearer 19|vVq58uB34hO5U9e...
```

#### 📤 Success Response (200 OK)
Returned when the user is authorized and the profile details are successfully fetched.

```json
{
    "success": true,
    "message": "Profile retrieved successfully",
    "user": {
        "id": 19,
        "name": "Subhan Shahid",
        "email": "subhanshahid839@gmail.com",
        "phone": "03352181666",
        "role": "employee",
        "status": "active",
        "profile_photo_url": "https://ui-avatars.com/api/?name=Subhan+Shahid&color=7F9CF5&background=EBF4FF"
    },
    "profile": {
        "employee_id": "TSM01",
        "department": "Software Engineering",
        "position": "Laravel Developer",
        "hire_date": "2026-05-19",
        "address": "G-11, Islamabad, Pakistan",
        "permanent_address": "Sialkot, Punjab, Pakistan",
        "gender": "male",
        "date_of_birth": "2000-01-01",
        "cnic": "3450285203854",
        "nationality": "Pakistani",
        "emergency_contact_name": "Shahid Mahmood",
        "emergency_contact_phone": "03001234567"
    }
}
```

#### 📤 Error Responses

##### ❌ 1. Unauthorized (401 Unauthorized)
Returned if the token is missing, expired, or invalid.

```json
{
    "message": "Unauthenticated."
}
```

##### ❌ 2. Candidate Role Blocked (403 Forbidden)
Returned if a user with a `candidate` role attempts to bypass mobile authentication and fetch profile details.

```json
{
    "success": false,
    "message": "Access denied. Candidates cannot access mobile profile endpoints."
}
```

##### ❌ 3. Profile Not Found (404 Not Found)
Returned if the authenticated user is an active employee but does not have a profile set up yet in the database.

```json
{
    "success": false,
    "message": "Employee profile not found. Please contact HR to create your profile."
}
```

---

## 💡 Mobile Integration Flow

1. The user logs in via the `POST /api/login` endpoint.
2. The mobile application stores the returned `token` securely (e.g., in Secure Storage).
3. Right after successful login, the mobile application makes a `GET /api/profile` request to fetch the authenticated employee's full details (such as `Employee ID`, `department`, and `position`) to set up the dashboard profile view and sidebar.
