# Review API Examples

## List Reviews Endpoint

- Method: `GET`
- URL: `/api/v1/reviews`
- Auth: not required

Base local URL:

```text
http://127.0.0.1:8000/api/v1/reviews
```

## List Reviews Query Parameters

- `reviewable_type` - Required. `product`, `course`, or `astrologer`
- `reviewable_id` - Required. Target item ID
- `sort_by` - Optional. `recent`, `helpful`, `rating_high`, `rating_low`
- `rating` - Optional. Exact rating from `1` to `5`
- `verified_only` - Optional. `true` or `false`
- `per_page` - Optional. Between `1` and `50`

## List Reviews cURL Examples

### Product Reviews

```bash
curl --request GET "http://127.0.0.1:8000/api/v1/reviews?reviewable_type=product&reviewable_id=12" \
  --header "Accept: application/json"
```

### Course Reviews Sorted By Highest Rating

```bash
curl --request GET "http://127.0.0.1:8000/api/v1/reviews?reviewable_type=course&reviewable_id=5&sort_by=rating_high" \
  --header "Accept: application/json"
```

### Verified Astrologer Reviews Only

```bash
curl --request GET "http://127.0.0.1:8000/api/v1/reviews?reviewable_type=astrologer&reviewable_id=9&verified_only=1&per_page=20" \
  --header "Accept: application/json"
```

## List Reviews Success Response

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
    "sort_by": "recent",
    "rating": null,
    "verified_only": false
  }
}
```

## Submit Review Endpoint

- Method: `POST`
- URL: `/api/v1/reviews`
- Auth: required via the existing `auth:api` middleware

## Headers

```text
Accept: application/json
Content-Type: application/json
Authorization: Bearer YOUR_TOKEN_HERE
```

## Supported `reviewable_type`

- `product`
- `course`
- `astrologer`

## Postman Body Examples

### Product Review

```json
{
  "reviewable_type": "product",
  "reviewable_id": 12,
  "rating": 5,
  "title": "Excellent product",
  "comment": "Very good experience with the product quality, packaging, and delivery time."
}
```

### Course Review

```json
{
  "reviewable_type": "course",
  "reviewable_id": 5,
  "rating": 4,
  "title": "Useful course",
  "comment": "The lessons were clear and practical, and the course structure was easy to follow."
}
```

### Astrologer Review

```json
{
  "reviewable_type": "astrologer",
  "reviewable_id": 9,
  "rating": 5,
  "title": "Helpful consultation",
  "comment": "The session was clear, professional, and very helpful for understanding my situation."
}
```

## cURL Examples

### Product

```bash
curl --request POST "http://127.0.0.1:8000/api/v1/reviews" \
  --header "Accept: application/json" \
  --header "Content-Type: application/json" \
  --header "Authorization: Bearer YOUR_TOKEN_HERE" \
  --data "{\"reviewable_type\":\"product\",\"reviewable_id\":12,\"rating\":5,\"title\":\"Excellent product\",\"comment\":\"Very good experience with the product quality, packaging, and delivery time.\"}"
```

### Course

```bash
curl --request POST "http://127.0.0.1:8000/api/v1/reviews" \
  --header "Accept: application/json" \
  --header "Content-Type: application/json" \
  --header "Authorization: Bearer YOUR_TOKEN_HERE" \
  --data "{\"reviewable_type\":\"course\",\"reviewable_id\":5,\"rating\":4,\"title\":\"Useful course\",\"comment\":\"The lessons were clear and practical, and the course structure was easy to follow.\"}"
```

### Astrologer

```bash
curl --request POST "http://127.0.0.1:8000/api/v1/reviews" \
  --header "Accept: application/json" \
  --header "Content-Type: application/json" \
  --header "Authorization: Bearer YOUR_TOKEN_HERE" \
  --data "{\"reviewable_type\":\"astrologer\",\"reviewable_id\":9,\"rating\":5,\"title\":\"Helpful consultation\",\"comment\":\"The session was clear, professional, and very helpful for understanding my situation.\"}"
```

## Expected Success Response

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

## Common Error Responses

### Validation Error

```json
{
  "status": false,
  "message": "The comment must be at least 20 characters.",
  "errors": {
    "comment": [
      "The comment must be at least 20 characters."
    ]
  }
}
```

### Already Reviewed

```json
{
  "status": false,
  "message": "You have already reviewed this item.",
  "reason": "already_reviewed"
}
```

### Not Eligible To Review

```json
{
  "status": false,
  "message": "You need to purchase, book, or enroll before reviewing this item.",
  "reason": "no_purchase"
}
```
