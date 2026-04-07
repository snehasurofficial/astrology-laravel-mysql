<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Astrologer;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupportTicketController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated',
            ], 403);
        }

        $perPage = max(1, min((int) $request->integer('per_page', 15), 100));

        $tickets = SupportTicket::query()
            ->where('user_id', $user->id)
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status')->toString());
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->string('category')->toString());
            })
            ->when($request->filled('context'), function ($query) use ($request) {
                $query->where('custom_properties->context', $request->string('context')->toString());
            })
            ->orderByDesc('created_at')
            ->paginate($perPage);

        return response()->json([
            'status' => true,
            'message' => 'Support tickets fetched successfully.',
            'data' => collect($tickets->items())->map(fn (SupportTicket $ticket) => $this->serializeTicket($ticket))->all(),
            'meta' => [
                'current_page' => $tickets->currentPage(),
                'last_page' => $tickets->lastPage(),
                'per_page' => $tickets->perPage(),
                'total' => $tickets->total(),
            ],
            'filters' => [
                'status' => $request->input('status'),
                'category' => $request->input('category'),
                'context' => $request->input('context'),
            ],
        ]);
    }

    public function show(Request $request, SupportTicket $supportTicket): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated',
            ], 403);
        }

        if ((int) $supportTicket->user_id !== (int) $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to view this support ticket.',
            ], 403);
        }

        return response()->json([
            'status' => true,
            'message' => 'Support ticket fetched successfully.',
            'data' => $this->serializeTicket($supportTicket),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated',
            ], 403);
        }

        $validated = $request->validate([
            'context' => 'required|in:user,student,astrologer',
            'category' => ['required', Rule::in(SupportTicket::categoryOptions())],
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'reason' => 'nullable|string|max:255',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|max:5120',
        ]);

        [$modelType, $modelId, $contextMeta] = $this->resolveContextModel($user, $validated['context']);

        if (! $modelType || ! $modelId) {
            return response()->json([
                'status' => false,
                'message' => $contextMeta['message'] ?? 'The selected support context is not available for this account.',
            ], 422);
        }

        $ticket = SupportTicket::create([
            'user_id' => $user->id,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'category' => $validated['category'],
            'subject' => $validated['subject'],
            'description' => $validated['description'] ?? null,
            'reason' => $validated['reason'] ?? null,
            'status' => 'open',
            'custom_properties' => [
                'context' => $validated['context'],
                'requester' => [
                    'user_id' => $user->id,
                    'roles' => method_exists($user, 'getRoleNames') ? $user->getRoleNames()->values()->all() : [],
                ],
            ],
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $attachment) {
                $ticket->addMedia($attachment)
                    ->usingFileName(time().'_'.$attachment->getClientOriginalName())
                    ->toMediaCollection('support_ticket_image');
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Support ticket submitted successfully.',
            'data' => $this->serializeTicket($ticket->fresh()),
        ], 201);
    }

    private function resolveContextModel(User $user, string $context): array
    {
        if ($context === 'astrologer') {
            $astrologer = Astrologer::where('user_id', $user->id)->first();

            if (! $astrologer) {
                return [null, null, ['message' => 'No astrologer profile was found for this account.']];
            }

            return [Astrologer::class, $astrologer->id, ['context' => 'astrologer']];
        }

        if ($context === 'student' && ! $user->hasAnyRole(['Student', 'student'])) {
            return [null, null, ['message' => 'This account is not registered as a student.']];
        }

        return [User::class, $user->id, ['context' => $context]];
    }

    private function serializeTicket(SupportTicket $ticket): array
    {
        $customProperties = $ticket->custom_properties ?? [];

        return [
            'id' => $ticket->id,
            'category' => $ticket->category,
            'subject' => $ticket->subject,
            'description' => $ticket->description,
            'reason' => $ticket->reason,
            'status' => $ticket->status,
            'context' => $customProperties['context'] ?? $this->inferContextFromModel($ticket),
            'model_type' => $ticket->model_type,
            'model_id' => $ticket->model_id,
            'assigned_to' => $ticket->assigned_to,
            'approved_at' => $ticket->approved_at,
            'closed_at' => $ticket->closed_at,
            'created_at' => $ticket->created_at,
            'updated_at' => $ticket->updated_at,
            'attachments' => $ticket->getMedia('support_ticket_image')->map(function ($media) {
                return [
                    'id' => $media->id,
                    'name' => $media->file_name,
                    'url' => $media->getUrl(),
                ];
            })->values()->all(),
        ];
    }

    private function inferContextFromModel(SupportTicket $ticket): string
    {
        if ($ticket->model_type === Astrologer::class) {
            return 'astrologer';
        }

        return 'user';
    }
}
