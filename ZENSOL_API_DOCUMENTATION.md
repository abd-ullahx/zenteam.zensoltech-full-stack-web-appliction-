# ZenTeams Public API Documentation
## For Zensol Website Integration

---

## 🚀 Overview

This API provides public access to ZenTeams job postings and handles job application redirects. No authentication required.

**Base URL:** `http://192.168.1.6:8000/api/public` (Development)
**Production URL:** `https://zenteams.com/api/public` (When live)

---

## 📡 Available Endpoints

### 1. Get All Open Jobs
```http
GET /api/public/jobs
```

**Response:**
```json
{
    "success": true,
    "user_status": {
        "authenticated": false,
        "profile_complete": false,
        "user_id": null
    },
    "data": [
        {
            "id": 1,
            "title": "Laravel Web Developer",
            "department": "Engineering",
            "location": "City Square, Khadim Ali Road, Sialkot.",
            "employment_type": "full_time",
            "salary": "30000.00",
            "description": "We are looking for a passionate Laravel Developer...",
            "requirements": "Basic to intermediate experience with Laravel...",
            "posted_date": "2026-04-25",
            "status": "open",
            "apply_action": {
                "type": "conditional_redirect",
                "method": "POST",
                "endpoint": "/api/public/jobs/1/apply-click",
                "button_text": "Apply Now"
            },
            "company_info": {
                "name": "ZenTeams",
                "logo": "https://zenteams.com/images/zenteams.png",
                "website": "https://zenteams.com"
            }
        }
    ]
}
```

### 2. Get Single Job Details
```http
GET /api/public/jobs/{id}
```

**Parameters:**
- `id` (integer) - Job ID

**Response:** Same format as above but single job object

### 3. Track Apply Click
```http
POST /api/public/jobs/{id}/apply-click
```

**Parameters:**
- `id` (integer) - Job ID

**Headers:**
```
Content-Type: application/json
X-Requested-With: XMLHttpRequest
```

**Body:** Empty JSON object `{}`

**Response:**
```json
{
    "success": true,
    "user_status": {
        "authenticated": false,
        "profile_complete": false,
        "user_id": null
    },
    "redirect_url": "http://192.168.1.6:8000/login?redirect=http%3A%2F%2F192.168.1.6%3A8000%2Fjobs%2F1%2Fapply",
    "message": "Please login or register to continue with your application",
    "tracking_id": "zensol_1_1714600000",
    "redirect_type": "login"
}
```

---

## 🔄 Complete Integration Flow

### Step 1: Fetch and Display Jobs
```javascript
async function fetchJobs() {
    try {
        // Development URL (change to production when ZenTeams goes live)
        const response = await fetch('http://192.168.1.6:8000/api/public/jobs');
        const data = await response.json();
        
        if (data.success) {
            displayJobs(data.data);
        }
    } catch (error) {
        console.error('Failed to fetch jobs:', error);
    }
}
```

### Step 2: Handle Apply Button Click
```javascript
async function handleApplyClick(jobId, endpoint) {
    try {
        const response = await fetch(`https://zenteams.com${endpoint}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Show message to user
            showMessage(data.message);
            
            // Redirect to ZenTeams
            window.location.href = data.redirect_url;
        }
    } catch (error) {
        console.error('Apply click failed:', error);
    }
}
```

---

## 🎯 User Flow Explanation

### For New Users (Not Logged In)
1. User clicks "Apply Now" on Zensol
2. API tracks click and returns login URL
3. User redirected to ZenTeams login page
4. User registers/logs in
5. User completes profile (if needed)
6. User redirected to job application form
7. User submits application

### For Existing Users (Logged In)
1. User clicks "Apply Now" on Zensol
2. API checks authentication status
3. If profile complete → Direct to application form
4. If profile incomplete → Redirect to profile completion
5. After profile complete → Redirect to application form

---

## 🌐 Environment Setup

### Development (Current)
- **API URL:** `http://192.168.1.6:8000/api/public`
- **Server:** Local development machine
- **Access:** Available during development hours

### Production (Future)
- **API URL:** `https://zenteams.com/api/public`
- **Server:** Live production server
- **Access:** 24/7 availability

**⚠️ Important:** When ZenTeams goes live, Zensol team needs to update API URLs from local to production.

## 📨 Contact & Support

**Development Support:**
- **Server Status:** Available when development server is running
- **IP Address:** 192.168.1.6 (local network)
- **Contact:** [your-phone-number] for server status

**Technical Questions:**
- API is rate limited to 100 requests per minute
- All endpoints return JSON responses
- No authentication required for public endpoints
- CORS enabled for cross-origin requests

---

## 🚨 Important Notes

- **No Authentication Required** for public endpoints
- **Rate Limiting:** 100 requests/minute per IP
- **SSL Required:** Use HTTPS in production
- **CORS:** Enabled for cross-origin requests
- **Tracking:** All apply clicks are logged for analytics

---

## 📊 Example HTML Structure

```html
<div class="job-card" data-job-id="1">
    <h3>Laravel Web Developer</h3>
    <p>Engineering • Sialkot • Full Time</p>
    <p>PKR 30,000</p>
    <p>We are looking for a passionate Laravel Developer...</p>
    <button class="btn-apply" data-endpoint="/api/public/jobs/1/apply-click">
        Apply Now
    </button>
</div>
```

---

*Last Updated: May 2, 2026*
*Version: 1.0*
