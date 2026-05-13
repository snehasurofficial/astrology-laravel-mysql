# Live Class API Examples

## POST /api/v1/live-classes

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

## GET /api/v1/my-live-classes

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

## GET /api/v1/live-classes/12/join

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

## GET /api/v1/live-classes/12/participants/join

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

## GET /api/v1/live-classes/19/recording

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
