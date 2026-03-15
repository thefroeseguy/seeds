<?php

namespace App\Http\Controllers;

use App\Models\PrayerRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PrayerRequestController extends Controller
{
    /**
     * Display the prayer request feed.
     */
    public function index()
    {
        $requests = PrayerRequest::with(['user', 'smallGroup'])
            ->visibleTo(auth()->user())
            ->latest()
            ->get();

        return Inertia::render('PrayerRequests/Index', [
            'prayerRequests' => $requests
        ]);
    }

    /**
     * Store a newly created prayer request.
     */
    public function store(Request $request)
    {
        $validated = $request->validated();

        PrayerRequest::create([
            'user_id' => auth()->id(),
            'small_group_id' => auth()->user()->small_group_id,
            'content' => $validated['content'],
            'visibility' => $validated['visibility'],
            'is_anonymous' => $validated['is_anonymous'] ?? false,
        ]);

        // 3. Send them back with a success message
        return redirect()->back()->with('success', 'Prayer request posted successfully.');
    }
}
