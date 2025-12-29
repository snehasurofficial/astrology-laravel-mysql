# LMS Setup (Local dev checklist)

## Required env keys
- RAZORPAY_KEY, RAZORPAY_SECRET
- VIMEO_CLIENT_ID, VIMEO_CLIENT_SECRET, VIMEO_ACCESS_TOKEN, VIMEO_UPLOAD_TOKEN

## Packages to install
- composer require livewire/livewire
- composer require spatie/laravel-permission
- composer require razorpay/razorpay
- composer require vimeo/vimeo

## Vimeo notes
- Set `VIMEO_CLIENT_ID`, `VIMEO_CLIENT_SECRET`, and `VIMEO_ACCESS_TOKEN` in `.env`.
- The `VimeoService` uses the official SDK to upload and fetch videos. The provided `VimeoUploader` Livewire component demonstrates server-side uploads via Livewire.
- For production consider using signed uploads or direct-to-Vimeo resumable uploads from the client.

## Cover images
- Courses support a `cover_path` column stored on the `public` disk. To enable:
  - Run `php artisan migrate` (migration added `add_cover_to_courses_table`).
  - Run `php artisan storage:link` to make uploaded covers available.
- Instructors can select a cover image on the course edit page; it's uploaded via Livewire and stored in `storage/app/public/covers`.

## Lesson reordering
- Drag lessons in the Curriculum tab to reorder them. The front-end uses SortableJS and posts the new order to `POST /instructor/courses/{course}/lessons/reorder` (route name: `instructor.courses.lessons.reorder`).
- The reorder endpoint validates the array of lesson ids and updates the `position` column accordingly.

## Publish & Preview
- The Edit course page includes a Publish confirmation modal and a Preview modal for quick verification before publishing.
- composer require barryvdh/laravel-dompdf (optional for certificates)

## First steps
1. Copy `.env.example` to `.env` and set keys.
2. php artisan migrate
3. Create a user and assign `instructor` role (via seed or Tinker).
4. Start dev server: php artisan serve

## Notes
- Vimeo uploading: For production use the Vimeo upload/resumable API or the official SDK.
- Razorpay: Ensure webhook endpoint is configured and verify signatures.

## Roles & seeders
- Install Spatie Permission: `composer require spatie/laravel-permission`
- Publish and migrate:
  - `php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"`
  - `php artisan migrate`
- Run role seeders:
  - `php artisan db:seed --class=RoleSeeder`
  - `php artisan db:seed --class=RoleAssignmentSeeder`

This will create `Super Admin`, `Admin`, `Instructor`, and `Student` roles and example users for local development.

## Livewire route example
Instructor area routes were added to `routes/web.php`:

- `/instructor/courses` — courses list (requires `Instructor` role)
- `/instructor/courses/create` — create course
- `/instructor/courses/{course}/edit` — edit course and manage lessons

Additionally, a public listing and course page are available at `/courses` and `/courses/{course}`.

Use `php artisan route:list` to review the new routes.
