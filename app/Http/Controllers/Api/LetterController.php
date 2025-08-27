<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Letter;
use App\Models\UserProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class LetterController extends Controller
{
    /**
     * Display a listing of letters.
     */
    public function index(Request $request)
    {
        try {
            $query = Letter::query();

            // Filter by type (vowel/consonant)
            if ($request->has('type')) {
                $query->byType($request->type);
            }

            // Filter by active status
            if ($request->has('active')) {
                $query->where('is_active', $request->boolean('active'));
            }

            // Search functionality
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('letter', 'like', "%{$search}%")
                      ->orWhere('phonetic', 'like', "%{$search}%");
                });
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'order_index');
            $sortOrder = $request->get('sort_order', 'asc');

            if ($sortBy === 'order_index') {
                $letters = $query->ordered()->get();
            } else {
                $letters = $query->orderBy($sortBy, $sortOrder)->get();
            }

            // Add completion rates if requested
            if ($request->boolean('include_stats')) {
                $letters->each(function ($letter) {
                    $letter->completion_rate = $letter->completion_rate;
                });
            }

            return response()->json([
                'success' => true,
                'data' => $letters,
                'meta' => [
                    'total_letters' => Letter::count(),
                    'active_letters' => Letter::active()->count(),
                    'vowels_count' => Letter::byType('vowel')->count(),
                    'consonants_count' => Letter::byType('consonant')->count(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch letters',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created letter.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'letter' => 'required|string|size:1|unique:letters',
            'phonetic' => 'required|string|max:50',
            'type' => 'required|in:vowel,consonant',
            'examples' => 'nullable|array',
            'activities' => 'nullable|array',
            'description' => 'nullable|string',
            'order_index' => 'nullable|integer|min:0',
            'audio_file' => 'nullable|file|mimes:mp3,wav,ogg|max:5120',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $letterData = $request->except(['audio_file', 'image_file']);
            $letterData['letter'] = strtoupper($request->letter);
            $letterData['is_active'] = true;

            // Handle audio upload
            if ($request->hasFile('audio_file')) {
                $audioPath = $request->file('audio_file')->store('letters/audio', 'public');
                $letterData['audio_url'] = $audioPath;
            }

            // Handle image upload
            if ($request->hasFile('image_file')) {
                $imagePath = $request->file('image_file')->store('letters/images', 'public');
                $letterData['image_url'] = $imagePath;
            }

            // Set order index if not provided
            if (!isset($letterData['order_index'])) {
                $letterData['order_index'] = Letter::max('order_index') + 1;
            }

            $letter = Letter::create($letterData);

            return response()->json([
                'success' => true,
                'message' => 'Letter created successfully',
                'data' => $letter
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create letter',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified letter.
     */
    public function show($id)
    {
        try {
            $letter = Letter::with('letterActivities')->findOrFail($id);

            // Add completion rate
            $letter->completion_rate = $letter->completion_rate;

            // Get user progress for this letter (if authenticated)
            if (auth()->check()) {
                $userProgress = UserProgress::where('user_id', auth()->id())
                    ->where('content_type', 'letter')
                    ->where('content_id', $letter->id)
                    ->first();

                $letter->user_progress = $userProgress;
            }

            return response()->json([
                'success' => true,
                'data' => $letter
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Letter not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified letter.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'letter' => 'sometimes|required|string|size:1|unique:letters,letter,' . $id,
            'phonetic' => 'sometimes|required|string|max:50',
            'type' => 'sometimes|required|in:vowel,consonant',
            'examples' => 'nullable|array',
            'activities' => 'nullable|array',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
            'order_index' => 'nullable|integer|min:0',
            'audio_file' => 'nullable|file|mimes:mp3,wav,ogg|max:5120',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $letter = Letter::findOrFail($id);

            $letterData = $request->except(['audio_file', 'image_file']);

            if (isset($letterData['letter'])) {
                $letterData['letter'] = strtoupper($letterData['letter']);
            }

            // Handle audio upload
            if ($request->hasFile('audio_file')) {
                // Delete old audio if exists
                if ($letter->audio_url) {
                    Storage::disk('public')->delete($letter->audio_url);
                }
                $audioPath = $request->file('audio_file')->store('letters/audio', 'public');
                $letterData['audio_url'] = $audioPath;
            }

            // Handle image upload
            if ($request->hasFile('image_file')) {
                // Delete old image if exists
                if ($letter->image_url) {
                    Storage::disk('public')->delete($letter->image_url);
                }
                $imagePath = $request->file('image_file')->store('letters/images', 'public');
                $letterData['image_url'] = $imagePath;
            }

            $letter->update($letterData);

            return response()->json([
                'success' => true,
                'message' => 'Letter updated successfully',
                'data' => $letter
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update letter',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified letter.
     */
    public function destroy($id)
    {
        try {
            $letter = Letter::findOrFail($id);

            // Delete associated files
            if ($letter->audio_url) {
                Storage::disk('public')->delete($letter->audio_url);
            }
            if ($letter->image_url) {
                Storage::disk('public')->delete($letter->image_url);
            }

            $letter->delete();

            return response()->json([
                'success' => true,
                'message' => 'Letter deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete letter',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle letter status (active/inactive).
     */
    public function toggleStatus($id)
    {
        try {
            $letter = Letter::findOrFail($id);

            $letter->update(['is_active' => !$letter->is_active]);

            return response()->json([
                'success' => true,
                'message' => 'Letter status updated successfully',
                'data' => $letter
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update letter status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get letters statistics.
     */
    public function statistics()
    {
        try {
            $stats = [
                'total_letters' => Letter::count(),
                'active_letters' => Letter::active()->count(),
                'vowels_count' => Letter::byType('vowel')->count(),
                'consonants_count' => Letter::byType('consonant')->count(),
                'with_audio' => Letter::whereNotNull('audio_url')->count(),
                'with_images' => Letter::whereNotNull('image_url')->count(),
                'completion_rates' => Letter::all()->map(function ($letter) {
                    return [
                        'letter' => $letter->letter,
                        'completion_rate' => $letter->completion_rate
                    ];
                }),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk update letter order.
     */
    public function updateOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'letters' => 'required|array',
            'letters.*.id' => 'required|exists:letters,id',
            'letters.*.order_index' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            foreach ($request->letters as $letterData) {
                Letter::where('id', $letterData['id'])
                    ->update(['order_index' => $letterData['order_index']]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Letter order updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update letter order',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
