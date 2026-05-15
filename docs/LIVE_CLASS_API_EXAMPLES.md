# Live Class API Examples

## Overview

All live class API routes use the `/api/v1` prefix. Protected endpoints require `auth:sanctum` and the appropriate role.

- Instructor/admin endpoints: `Instructor|instructor|Admin|admin|Super Admin`
- Student endpoints: `Student|student|Admin|admin|Super Admin|Instructor|instructor`

## 1. Create live class

- URL: `POST /api/v1/live-classes`
- Auth: `Bearer <token>` with role `Instructor|instructor|Admin|admin|Super Admin`
- Validation: `App\Http\Requests\StoreLiveClassRequest`

Request payload example:

```json
{
  "title": "Week 3 Live Revision",
  "description": "Q&A and assignment review.",
  "course_id": 5,
  "start_time": "2026-05-05T13:00:00",
  "end_time": "2026-05-05T14:00:00",
  "is_recorded": true,
  "recording_url": "https://videos.example.com/replays/week-3"
}
```

Response example:

```json
{
  "success": true,
  "message": "Live class created successfully.",
  "data": {
    "id": 12,
    "title": "Week 3 Live Revision",
    "description": "Q&A and assignment review.",
    "course_id": 5,
    "instructor_id": 9,
    "meeting_id": "abc-def-123",
    "start_time": "2026-05-05T13:00:00.000000Z",
    "end_time": "2026-05-05T14:00:00.000000Z",
    "status": "scheduled",
    "is_recorded": true,
    "created_at": "2026-05-03T17:00:00.000000Z"
  }
}
```

## 2. List instructor live classes

- URL: `GET /api/v1/live-classes`
- Auth: `Bearer <token>` with role `Instructor|instructor|Admin|admin|Super Admin`

Response example:

```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 12,
        "title": "Week 3 Live Revision",
        "course_id": 5,
        "meeting_id": "abc-def-123",
        "status": "scheduled",
        "start_time": "2026-05-05T13:00:00.000000Z",
        "end_time": "2026-05-05T14:00:00.000000Z"
      }
    ],
    "last_page": 1,
    "per_page": 15,
    "total": 1
  }
}
```

## 3. Get live class details

- URL: `GET /api/v1/live-classes/{id}`
- Auth: `Bearer <token>` with role `Instructor|instructor|Admin|admin|Super Admin`

Response example:

```json
{
  "success": true,
  "data": {
    "id": 12,
    "title": "Week 3 Live Revision",
    "description": "Q&A and assignment review.",
    "course_id": 5,
    "instructor_id": 9,
    "meeting_id": "abc-def-123",
    "start_time": "2026-05-05T13:00:00.000000Z",
    "end_time": "2026-05-05T14:00:00.000000Z",
    "status": "scheduled",
    "is_recorded": true,
    "recording_url": null,
    "created_at": "2026-05-03T17:00:00.000000Z",
    "course": {
      "id": 5,
      "title": "Physics 101"
    },
    "instructor": {
      "id": 9,
      "full_name": "John Instructor"
    }
  }
}
```

## 4. Update live class

- URL: `PUT /api/v1/live-classes/{id}`
- Auth: `Bearer <token>` with role `Instructor|instructor|Admin|admin|Super Admin`
- Validation: `App\Http\Requests\UpdateLiveClassRequest`

Request payload example:

```json
{
  "title": "Week 3 Live Revision - Updated",
  "end_time": "2026-05-05T15:00:00",
  "is_recorded": false
}
```

Response example:

```json
{
  "success": true,
  "message": "Live class updated successfully.",
  "data": {
    "id": 12,
    "title": "Week 3 Live Revision - Updated",
    "description": "Q&A and assignment review.",
    "course_id": 5,
    "instructor_id": 9,
    "meeting_id": "abc-def-123",
    "start_time": "2026-05-05T13:00:00.000000Z",
    "end_time": "2026-05-05T15:00:00.000000Z",
    "status": "scheduled",
    "is_recorded": false,
    "recording_url": null,
    "created_at": "2026-05-03T17:00:00.000000Z"
  }
}
```

## 5. Delete live class

- URL: `DELETE /api/v1/live-classes/{id}`
- Auth: `Bearer <token>` with role `Instructor|instructor|Admin|admin|Super Admin`

Response example:

```json
{
  "success": true,
  "message": "Live class deleted successfully."
}
```

## 6. Start live class

- URL: `POST /api/v1/live-classes/{id}/start`
- Auth: `Bearer <token>` with role `Instructor|instructor|Admin|admin|Super Admin`

Response example:

```json
{
  "success": true,
  "message": "Live class started successfully.",
  "data": {
    "id": 12,
    "status": "live",
    "meeting_id": "abc-def-123",
    "start_time": "2026-05-05T13:00:00.000000Z"
  }
}
```

## 7. Sync recording URL

- URL: `POST /api/v1/live-classes/{id}/sync-recording`
- Auth: `Bearer <token>` with role `Instructor|instructor|Admin|admin|Super Admin`

Response example:

```json
{
  "success": true,
  "message": "Recording URL synced successfully.",
  "data": {
    "id": 12,
    "title": "Week 3 Live Revision",
    "course_id": 5,
    "instructor_id": 9,
    "meeting_id": "abc-def-123",
    "start_time": "2026-05-05T13:00:00.000000Z",
    "end_time": "2026-05-05T14:00:00.000000Z",
    "status": "completed",
    "is_recorded": true,
    "recording_url": "https://videos.example.com/replays/week-3",
    "created_at": "2026-05-03T17:00:00.000000Z",
    "course": {
      "id": 5,
      "title": "Physics 101"
    },
    "instructor": {
      "id": 9,
      "full_name": "John Instructor"
    }
  }
}
```

## 8. My live classes (student/instructor)

- URL: `GET /api/v1/my-live-classes`
- Auth: `Bearer <token>` with role `Student|student|Admin|admin|Super Admin|Instructor|instructor`

Response example:

```json
{
  "success": true,
  "data": [
    {
      "id": 12,
      "title": "Week 3 Live Revision",
      "course_id": 5,
      "meeting_id": "abc-def-123",
      "status": "scheduled"
    }
  ],
  "recorded": [
    {
      "id": 19,
      "title": "Week 2 Replay",
      "course_id": 5,
      "meeting_id": "replay-456",
      "status": "completed",
      "is_recorded": true,
      "recording_url": "https://videos.example.com/replays/week-2"
    }
  ]
}
```

## 9. Enroll in a standalone live class

- URL: `POST /api/v1/live-classes/{id}/enroll`
- Auth: `Bearer <token>` with role `Student|student|Admin|admin|Super Admin|Instructor|instructor`

Response example:

```json
{
  "success": true,
  "message": "Enrolled in standalone live class successfully."
}
```

## 10. Join live class

- URL: `GET /api/v1/live-classes/{id}/join`
- URL: `GET /api/v1/live-classes/{id}/participants/join`
- Auth: `Bearer <token>` with role `Student|student|Admin|admin|Super Admin|Instructor|instructor`
- Middleware: `check.enrollment:liveClass`

Response example:

```json
{
  "success": true,
  "message": "Join credentials generated successfully.",
  "data": {
    "meeting_id": "abc-def-123",
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "user_name": "Jane Student",
    "role": "participant"
  }
}
```

## 11. Get recording access

- URL: `GET /api/v1/live-classes/{id}/recording`
- Auth: `Bearer <token>` with role `Student|student|Admin|admin|Super Admin|Instructor|instructor`
- Middleware: `check.enrollment:liveClass`

Response example:

```json
{
  "success": true,
  "message": "Recording access granted.",
  "data": {
    "recording_url": "https://videos.example.com/replays/week-2",
    "live_class": {
      "id": 19,
      "title": "Week 2 Replay",
      "status": "completed",
      "is_recorded": true
    }
  }
}
```

## Notes

- `start_time` must be a valid date/time and `end_time` must be after `start_time`.
- `course_id` is optional but must refer to an existing course when provided.
- `is_recorded` is a boolean; `recording_url` is optional and must be a valid URL if present.
- Instructor endpoints are protected by role middleware and require a valid Sanctum token.
