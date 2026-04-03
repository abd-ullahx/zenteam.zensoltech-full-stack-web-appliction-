# GovPortal Mobile API Documentation

## Base URL
```
http://your-server.com/api
```

## Authentication
All endpoints (except `/login` and `/health`) require a Bearer token in the Authorization header:
```
Authorization: Bearer {your_token_here}
```

## Rate Limits
- **Login**: 5 attempts per minute
- **General API**: 60 requests per minute per user

---

## Endpoints

### 1. Health Check (Smoke Test)
**GET** `/health`

Public endpoint to verify API is running.

**Response:**
```json
{
  "status": "ok",
  "timestamp": "2025-04-02 14:30:00",
  "version": "1.0.0"
}
```

---

### 2. Login
**POST** `/login`

Authenticate user and receive access token.

**Request Body:**
```json
{
  "email": "user@example.com",
  "password": "password123",
  "device_name": "iPhone 15"  // optional
}
```

**Validation Rules:**
- `email`: Required, valid email format, max 255 characters
- `password`: Required, min 6 characters, max 128 characters
- `device_name`: Optional, max 100 characters

**Success Response (200):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "token": "1|laravel_sanctum_token...",
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "user@example.com",
      "role": "employee"
    }
  }
}
```

**Error Responses:**
- `401 Unauthorized`: Invalid credentials
- `403 Forbidden`: User is not an employee
- `422 Validation Error`: Invalid input format

---

### 3. Check In
**POST** `/attendance/check-in`

Record employee check-in with optional GPS location.

**Request Body:**
```json
{
  "latitude": 33.6844,       // optional, -90 to 90
  "longitude": 73.0479,      // optional, -180 to 180
  "attendance_type": "on_site" // optional: "on_site" or "remote"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Check-in successful",
  "data": {
    "attendance_id": 123,
    "check_in_time": "2025-04-02 09:00:00",
    "date": "2025-04-02"
  }
}
```

**Error Responses:**
- `400 Bad Request`: Already checked in today
- `422 Validation Error`: Invalid GPS coordinates
- `500 Server Error`: Database error

---

### 4. Check Out
**POST** `/attendance/check-out`

Record employee check-out and calculate total hours.

**Request Body:** None

**Success Response (200):**
```json
{
  "success": true,
  "message": "Check-out successful",
  "data": {
    "attendance_id": 123,
    "check_in_time": "2025-04-02 09:00:00",
    "check_out_time": "2025-04-02 17:30:00",
    "total_hours": 8.5,
    "total_minutes": 510
  }
}
```

**Error Responses:**
- `400 Bad Request`: Not checked in yet or already checked out
- `500 Server Error`: Database error

---

### 5. Get Today's Attendance
**GET** `/attendance/today`

Retrieve current day's attendance status.

**Success Response (200):**
```json
{
  "success": true,
  "message": "Attendance record retrieved",
  "data": {
    "status": "checked_in",  // or "checked_out", "not_checked_in"
    "attendance_id": 123,
    "check_in_time": "2025-04-02 09:00:00",
    "check_out_time": "2025-04-02 17:30:00",  // null if not checked out
    "total_hours": 8.5,
    "attendance_type": "on_site",
    "location": {
      "latitude": 33.6844,
      "longitude": 73.0479
    }
  }
}
```

---

### 6. Apply for Leave
**POST** `/leaves/apply`

Submit a leave application.

**Request Body:**
```json
{
  "leave_type_id": 1,           // required, must exist in leave_types table
  "start_date": "2025-04-10",     // required, today or future, max 1 year ahead
  "end_date": "2025-04-15",       // required, must be >= start_date
  "reason": "Family vacation"     // required, min 10, max 500 characters
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Leave application submitted successfully",
  "data": {
    "leave_request_id": 456,
    "days_requested": 6,
    "status": "pending",
    "submitted_at": "2025-04-02 14:30:00"
  }
}
```

**Error Responses:**
- `422 Validation Error`: Invalid dates or reason too short/long
- `500 Server Error`: Database error

---

### 7. Apply for Manual Attendance
**POST** `/manual-attendance/apply`

Request manual attendance correction (for forgotten check-in/out).

**Request Body:**
```json
{
  "request_date": "2025-04-01",      // required, max 30 days back, not future
  "requested_check_in": "09:00",     // required, HH:MM format (24h)
  "requested_check_out": "17:30",    // required, must be after check-in
  "reason": "Forgot to check in due to emergency meeting"  // min 20 chars
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Manual attendance request submitted for approval",
  "data": {
    "correction_id": 789,
    "request_date": "2025-04-01",
    "status": "pending",
    "submitted_at": "2025-04-02 14:30:00"
  }
}
```

**Error Responses:**
- `400 Bad Request`: Pending request already exists for this date
- `422 Validation Error`: Invalid date, time format, or reason too short
- `500 Server Error`: Database error

---

### 8. Get User Profile
**GET** `/user`

Retrieve authenticated user's basic information.

**Success Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "user@example.com",
    "role": "employee"
  }
}
```

---

## Error Response Format

All errors follow this consistent format:

```json
{
  "success": false,
  "message": "Human-readable error description",
  "errors": {  // only for validation errors
    "field_name": ["Error message"]
  }
}
```

**HTTP Status Codes:**
- `200` - Success
- `400` - Bad Request (business logic error)
- `401` - Unauthorized (invalid credentials)
- `403` - Forbidden (not an employee)
- `422` - Validation Error (invalid input)
- `429` - Too Many Requests (rate limit exceeded)
- `500` - Server Error

---

## Testing Checklist for QA

### Functionality Tests
- [ ] Login with valid credentials
- [ ] Login with invalid credentials (should fail with 401)
- [ ] Login with non-employee account (should fail with 403)
- [ ] Boundary test: Email > 255 characters
- [ ] Boundary test: Password < 6 characters
- [ ] Check-in with valid GPS coordinates
- [ ] Boundary test: Latitude > 90 or < -90
- [ ] Boundary test: Longitude > 180 or < -180
- [ ] Check-in when already checked in (should fail)
- [ ] Check-out without check-in (should fail)
- [ ] Check-out when already checked out (should fail)
- [ ] Apply leave with past start date (should fail)
- [ ] Apply leave > 1 year in advance (should fail)
- [ ] Apply leave with end_date < start_date (should fail)
- [ ] Apply manual attendance > 30 days back (should fail)
- [ ] Apply manual attendance for future date (should fail)
- [ ] Apply manual attendance with duplicate pending request (should fail)

### Security Tests
- [ ] Access protected endpoint without token (should fail with 401)
- [ ] Access with invalid token format
- [ ] SQL injection attempt in email field (should be sanitized)
- [ ] XSS attempt in reason field (should be sanitized)

### Performance Tests
- [ ] Rate limit: 6 login attempts in 1 minute (should fail with 429)
- [ ] Rate limit: 61 API calls in 1 minute (should fail with 429)
- [ ] Concurrent check-in requests (only one should succeed)

### Database Tests
- [ ] Verify attendance record created after check-in
- [ ] Verify check_out and total_hours updated after check-out
- [ ] Verify leave request created with correct days_requested
- [ ] Verify manual attendance correction created with pending status

---

## Example Mobile Implementation (React Native)

```javascript
// API Client
const API_BASE = 'http://your-server.com/api';

async function login(email, password) {
  const response = await fetch(`${API_BASE}/login`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, password }),
  });
  const data = await response.json();
  if (data.success) {
    await AsyncStorage.setItem('token', data.data.token);
  }
  return data;
}

async function checkIn(latitude, longitude) {
  const token = await AsyncStorage.getItem('token');
  const response = await fetch(`${API_BASE}/attendance/check-in`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`,
    },
    body: JSON.stringify({ latitude, longitude }),
  });
  return response.json();
}

async function checkOut() {
  const token = await AsyncStorage.getItem('token');
  const response = await fetch(`${API_BASE}/attendance/check-out`, {
    method: 'POST',
    headers: {
      'Authorization': `Bearer ${token}`,
    },
  });
  return response.json();
}
```

---

## Support

For issues or questions:
1. Check the logs at `storage/logs/laravel.log`
2. Verify the health endpoint: `GET /api/health`
3. Contact the backend team with the error message and timestamp
