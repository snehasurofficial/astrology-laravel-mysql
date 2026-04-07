# Mobile API Documentation

## Base URL
```
https://yourdomain.com/api/v1
```

## Authentication
All protected endpoints require Bearer token authentication using Laravel Sanctum.

**Headers:**
```
Authorization: Bearer {your_token}
Content-Type: application/json
Accept: application/json
```

## Rate Limiting
- Public endpoints: 60 requests per minute
- Authenticated endpoints: 120 requests per minute

---

## Authentication Endpoints

### Register
**POST** `/register`

**Request:**
```json
{
  "first_name": "John",
  "last_name": "Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "+1234567890"
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user": {
      "id": 1,
      "first_name": "John",
      "last_name": "Doe",
      "email": "john@example.com"
    },
    "token": "1|laravel_sanctum_token..."
  }
}
```

### Login
**POST** `/login`

**Request:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {...},
    "token": "2|laravel_sanctum_token..."
  }
}
```

### Get User Profile
**GET** `/user` 🔒

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "first_name": "John",
    "last_name": "Doe",
    "email": "john@example.com",
    "phone": "+1234567890"
  }
}
```

### Update Profile
**PUT** `/profile` 🔒

**Request:**
```json
{
  "first_name": "John",
  "last_name": "Smith",
  "phone": "+1234567890",
  "address": "123 Main St"
}
```

### Change Password
**POST** `/change-password` 🔒

**Request:**
```json
{
  "current_password": "oldpass123",
  "password": "newpass123",
  "password_confirmation": "newpass123"
}
```

### Logout
**POST** `/logout` 🔒

**Response (200):**
```json
{
  "success": true,
  "message": "Logout successful"
}
```

---

## Products

### Get All Products
**GET** `/products`

**Query Parameters:**
- `search` - Search by name or description
- `category_id` - Filter by category
- `brand_id` - Filter by brand
- `min_price` - Minimum price
- `max_price` - Maximum price
- `page` - Page number (default: 1)

**Example:** `/products?search=astrology&min_price=100&page=1`

**Response (200):**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "name": "Product Name",
        "price": 999.99,
        "description": "...",
        "stock_quantity": 50,
        "image": "...",
        "category": {...},
        "brand": {...}
      }
    ],
    "total": 100
  }
}
```

### Get Product Details
**GET** `/products/{id}`

### Get Featured Products
**GET** `/products/featured/list`

### Get Categories
**GET** `/categories`

### Get Brands
**GET** `/brands`

---

## Bookings

### Get User Bookings
**GET** `/bookings` 🔒

**Response (200):**
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "astrologer_id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "phone": "+1234567890",
        "date": "2026-01-15",
        "time": "10:00 AM",
        "rate": 500,
        "status": "pending",
        "astrologer": {...}
      }
    ]
  }
}
```

### Create Booking
**POST** `/bookings` 🔒

**Request:**
```json
{
  "astrologer_id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "+1234567890",
  "date": "2026-01-15",
  "time": "10:00 AM",
  "birth_date": "1990-01-01",
  "birth_time": "08:30 AM",
  "birth_place": "New York",
  "query": "Career guidance"
}
```

### Get Booking Details
**GET** `/bookings/{id}` 🔒

### Cancel Booking
**POST** `/bookings/{id}/cancel` 🔒

### List Astrologer Abuse Reports
**GET** `/astrologer-abuse-reports` 🔒

For authenticated astrologers only. Returns the abuse reports submitted by the logged-in astrologer.

**Query Parameters:**
- `status` - Optional status filter such as `submitted`
- `per_page` - Optional page size, max `100`

**Response (200):**
```json
{
  "status": true,
  "message": "Abuse reports fetched successfully.",
  "data": [
    {
      "id": 1,
      "appointment_id": 123,
      "astrologer_id": 10,
      "customer_id": 45,
      "appointment_status": "completed",
      "astrologer_name": "Astro John",
      "customer_name": "Jane Doe",
      "customer_email": "jane@example.com",
      "customer_phone": "+911234567890",
      "customer_user_code": "CUS001",
      "reason": "Abusive language",
      "details": "Customer used abusive language during the call.",
      "status": "submitted",
      "reported_at": "2026-04-07T12:00:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 1
  },
  "filters": {
    "status": "submitted"
  }
}
```

### Submit Astrologer Abuse Report
**POST** `/astrologer-abuse-reports` 🔒

For authenticated astrologers only. The appointment must belong to the logged-in astrologer.

**Request:**
```json
{
  "appointment_id": 123,
  "reason": "Abusive language",
  "details": "Customer used repeated abusive language during the consultation."
}
```

**Response (201):**
```json
{
  "status": true,
  "message": "Abuse report submitted successfully.",
  "data": {
    "id": 1,
    "appointment_id": 123,
    "astrologer_id": 10,
    "customer_id": 45,
    "reason": "Abusive language",
    "details": "Customer used repeated abusive language during the consultation.",
    "status": "submitted",
    "reported_at": "2026-04-07T12:00:00.000000Z"
  }
}
```

**Possible Errors:**
- `403` when the authenticated user is not an astrologer
- `403` when the appointment belongs to another astrologer
- `422` when the appointment was already reported

### Get Astrologers
**GET** `/astrologers`

### Get Astrologer Details
**GET** `/astrologers/{id}`

---

## Help And Support

### List Support Tickets
**GET** `/support-tickets` 🔒

Returns support tickets created by the authenticated user.

**Query Parameters:**
- `status` - Optional ticket status filter
- `category` - Optional category filter. Allowed values: `return`, `refund`, `cancellation`, `payment_issue`, `delivery_issue`, `consultation`, `account`, `payments`, `technical`, `other`
- `context` - Optional context filter: `user`, `student`, `astrologer`
- `per_page` - Optional page size, max `100`

**Response (200):**
```json
{
  "status": true,
  "message": "Support tickets fetched successfully.",
  "data": [
    {
      "id": 15,
      "category": "other",
      "subject": "Need help with my account",
      "description": "I need assistance with my profile settings.",
      "reason": "Profile issue",
      "status": "open",
      "context": "user",
      "model_type": "App\\Models\\User",
      "model_id": 7,
      "attachments": []
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 1
  }
}
```

### Get Support Ticket Details
**GET** `/support-tickets/{supportTicket}` 🔒

Returns one support ticket if it belongs to the authenticated user.

### Create Support Ticket
**POST** `/support-tickets` 🔒

Creates a general help and support ticket for a `user`, `student`, or `astrologer` context.

**Allowed categories:**
- `return`
- `refund`
- `cancellation`
- `payment_issue`
- `delivery_issue`
- `consultation`
- `account`
- `payments`
- `technical`
- `other`

**Request:**
```json
{
  "context": "astrologer",
  "category": "consultation",
  "subject": "Need help with consultation issue",
  "description": "I need support regarding a consultation workflow issue.",
  "reason": "Consultation support"
}
```

**Multipart attachments:**
- `attachments[]` optional files, up to 5 files

**Response (201):**
```json
{
  "status": true,
  "message": "Support ticket submitted successfully.",
  "data": {
    "id": 16,
    "category": "consultation",
    "subject": "Need help with consultation issue",
    "description": "I need support regarding a consultation workflow issue.",
    "reason": "Consultation support",
    "status": "open",
    "context": "astrologer",
    "model_type": "App\\Models\\Astrologer",
    "model_id": 3,
    "attachments": []
  }
}
```

---

## Orders

### Get User Orders
**GET** `/orders` 🔒

**Response (200):**
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "order_number": "ORD-ABC123",
        "total_amount": 1999.99,
        "payment_status": "paid",
        "order_status": "processing",
        "items": [...]
      }
    ]
  }
}
```

---

## Reviews

### Get Reviews For An Item
**GET** `/reviews`

Public endpoint for fetching approved reviews for a product, course, or astrologer.

**Query Parameters:**
- `reviewable_type` - Required. One of `product`, `course`, `astrologer`
- `reviewable_id` - Required. Target item ID
- `sort_by` - Optional. One of `recent`, `helpful`, `rating_high`, `rating_low`
- `rating` - Optional. Filter by exact rating from `1` to `5`
- `verified_only` - Optional. Filter verified purchase reviews only
- `per_page` - Optional. Items per page, `1` to `50`

**Example:** `/reviews?reviewable_type=product&reviewable_id=12&sort_by=helpful&verified_only=1`

**Response (200):**
```json
{
  "status": true,
  "message": "Reviews fetched successfully.",
  "data": [
    {
      "id": 10,
      "rating": 5,
      "title": "Excellent product",
      "comment": "Very good experience with the product quality, packaging, and delivery time.",
      "is_verified_purchase": true,
      "helpful_count": 8,
      "not_helpful_count": 1,
      "helpfulness_score": 88.9,
      "created_at": "2026-04-07T10:30:00.000000Z",
      "user": {
        "id": 5,
        "name": "John Doe"
      }
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 1,
    "per_page": 10,
    "total": 1
  },
  "filters": {
    "reviewable_type": "product",
    "reviewable_id": 12,
    "sort_by": "helpful",
    "rating": null,
    "verified_only": true
  }
}
```

### Get Review Summary
**GET** `/reviews/summary` 🔒

Returns total approved reviews and average rating for a product, course, or astrologer.

**Query Parameters:**
- `reviewable_type` - Required. One of `product`, `course`, `astrologer`
- `reviewable_id` - Required. Target item ID

### Submit Review
**POST** `/reviews` 🔒

Creates a new review for a product, course, or astrologer after eligibility checks.

**Request:**
```json
{
  "reviewable_type": "product",
  "reviewable_id": 12,
  "rating": 5,
  "title": "Excellent product",
  "comment": "Very good experience with the product quality, packaging, and delivery time."
}
```

**Response (201):**
```json
{
  "status": true,
  "message": "Review submitted successfully and is pending approval.",
  "data": {
    "id": 1,
    "user_id": 5,
    "reviewable_type": "App\\Models\\Product",
    "reviewable_id": 12,
    "rating": 5,
    "title": "Excellent product",
    "comment": "Very good experience with the product quality, packaging, and delivery time.",
    "is_verified_purchase": true,
    "status": "pending"
  }
}
```

### Create Order
**POST** `/orders` 🔒

**Request:**
```json
{
  "items": [
    {
      "product_id": 1,
      "quantity": 2
    },
    {
      "product_id": 3,
      "quantity": 1
    }
  ],
  "shipping_address": "123 Main St, City, State 12345",
  "payment_method": "cod"
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Order placed successfully",
  "data": {
    "id": 1,
    "order_number": "ORD-ABC123",
    "total_amount": 1999.99,
    "items": [...]
  }
}
```

### Get Order Details
**GET** `/orders/{id}` 🔒

### Track Order
**GET** `/orders/track/{orderNumber}` 🔒

---

## Courses

### Get All Courses
**GET** `/courses`

**Query Parameters:**
- `search` - Search by title or description
- `category_id` - Filter by category
- `level` - Filter by level (beginner, intermediate, advanced)
- `page` - Page number

### Get Course Details
**GET** `/courses/{id}`

### Get Enrolled Courses
**GET** `/enrollments` 🔒

### Enroll in Course
**POST** `/courses/{id}/enroll` 🔒

**Response (201):**
```json
{
  "success": true,
  "message": "Enrolled successfully",
  "data": {
    "id": 1,
    "course_id": 5,
    "enrollment_date": "2026-01-08",
    "status": "active",
    "course": {...}
  }
}
```

### Get Enrollment Details
**GET** `/enrollments/{id}` 🔒

---

## Wallet

### Get Balance
**GET** `/wallet/balance` 🔒

**Response (200):**
```json
{
  "success": true,
  "data": {
    "balance": 5000.00,
    "currency": "INR"
  }
}
```

### Get Transactions
**GET** `/wallet/transactions` 🔒

**Response (200):**
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "type": "credit",
        "amount": 1000.00,
        "description": "Wallet recharge via card",
        "balance_after": 5000.00,
        "created_at": "2026-01-08T10:30:00"
      }
    ]
  }
}
```

### Add Money
**POST** `/wallet/add-money` 🔒

**Request:**
```json
{
  "amount": 1000,
  "payment_method": "card"
}
```

### Request Withdrawal
**POST** `/wallet/withdraw` 🔒

**Request:**
```json
{
  "amount": 500,
  "bank_details": {
    "account_number": "1234567890",
    "ifsc_code": "ABCD0001234",
    "account_holder": "John Doe"
  }
}
```

---

## Error Responses

### Validation Error (422)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

### Authentication Error (401)
```json
{
  "message": "Unauthenticated."
}
```

### Not Found (404)
```json
{
  "message": "Resource not found."
}
```

### Server Error (500)
```json
{
  "success": false,
  "message": "An error occurred. Please try again."
}
```

---

## Response Format
All API responses follow this structure:

**Success Response:**
```json
{
  "success": true,
  "message": "Optional success message",
  "data": {...}
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Error description"
}
```

---

## Pagination
Paginated responses include:
- `current_page` - Current page number
- `data` - Array of items
- `first_page_url` - URL to first page
- `last_page_url` - URL to last page
- `next_page_url` - URL to next page
- `prev_page_url` - URL to previous page
- `per_page` - Items per page
- `total` - Total number of items

---

🔒 = Requires authentication
