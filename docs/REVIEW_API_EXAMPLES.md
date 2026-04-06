# Review API Examples

## Endpoint

- Method: `POST`
- URL: `/api/v1/reviews`
- Auth: required via the existing `auth:api` middleware

Base local URL:

```text
http://127.0.0.1:8000/api/v1/reviews
```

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
  "message": "Validation failed.",
  "errors": {
    "comment": [
      "The comment field is required."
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
