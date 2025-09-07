# 📡 EcoPoint API Documentation v1.0

**Base URL:** `https://api.ecopoint.com/api/v1`  
**Content-Type:** `application/json`  
**Authentication:** Bearer Token (Laravel Sanctum)

---

## 🔐 Authentication

### Login
Authenticate user and get access token.

```http
POST /auth/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password"
}
```

**Response Success (200):**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "user@example.com",
            "role": "nasabah",
            "phone": "081234567890",
            "balance": 125000,
            "points": 1250,
            "email_verified_at": "2025-01-15T10:30:00Z"
        },
        "token": "1|abcdefghijklmnopqrstuvwxyz123456789",
        "token_type": "Bearer",
        "expires_in": 525600
    }
}
```

### Register
Create new user account.

```http
POST /auth/register
Content-Type: application/json

{
    "name": "Jane Doe",
    "email": "jane@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "081234567891",
    "address": "Jl. Contoh No. 123, Jakarta"
}
```

### Logout
Invalidate current token.

```http
POST /auth/logout
Authorization: Bearer {token}
```

---

## 💰 Transactions

### Get User Transactions
```http
GET /transactions?page=1&status=completed&date_from=2025-01-01&date_to=2025-01-31
Authorization: Bearer {token}
```

**Query Parameters:**
- `page` (integer): Page number
- `per_page` (integer): Items per page
- `status` (string): pending|approved|completed|cancelled
- `date_from` (date): Start date (YYYY-MM-DD)
- `date_to` (date): End date (YYYY-MM-DD)

### Create Transaction
```http
POST /transactions
Authorization: Bearer {token}
Content-Type: application/json

{
    "waste_bank_id": 1,
    "transaction_date": "2025-01-15",
    "notes": "Sampah sudah dipilah dengan baik",
    "details": [
        {
            "waste_category_id": 1,
            "weight": 5.0
        },
        {
            "waste_category_id": 2,
            "weight": 10.0
        }
    ]
}
```

---

## 🎁 Reward System

### Get Available Rewards
```http
GET /rewards?category=voucher&is_active=true
Authorization: Bearer {token}
```

### Redeem Reward
```http
POST /rewards/redeem
Authorization: Bearer {token}
Content-Type: application/json

{
    "reward_id": 1,
    "quantity": 1,
    "delivery_address": "Jl. Thamrin No. 123, Jakarta Pusat",
    "phone": "081234567890"
}
```

---

## ❌ Error Handling

### Standard Error Response
```json
{
    "success": false,
    "message": "Validation failed",
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password field is required."]
    },
    "error_code": "VALIDATION_ERROR",
    "timestamp": "2025-01-15T14:30:00Z"
}
```

### HTTP Status Codes
| Code | Meaning | Description |
|------|---------|-------------|
| 200 | OK | Request successful |
| 201 | Created | Resource created successfully |
| 400 | Bad Request | Invalid request data |
| 401 | Unauthorized | Authentication required |
| 403 | Forbidden | Insufficient permissions |
| 404 | Not Found | Resource not found |
| 422 | Unprocessable Entity | Validation failed |
| 429 | Too Many Requests | Rate limit exceeded |
| 500 | Internal Server Error | Server error |

---

**API Version:** 1.0  
**Last Updated:** September 7, 2025  
**Support:** api-support@ecopoint.com
