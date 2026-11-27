<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminReviewController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        $reviews = Review::with('car')
            ->when($status === 'pending', fn ($q) => $q->where('approved', false))
            ->when($status === 'approved', fn ($q) => $q->where('approved', true))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $pendingCount = Review::where('approved', false)->count();

        return view('admin.reviews.index', compact('reviews', 'status', 'pendingCount'));
    }

    public function approve(Review $review): RedirectResponse
    {
        $review->update(['approved' => true]);

        return back()->with('success', "Ulasan dari {$review->name} disetujui dan sekarang tampil di website.");
    }

    public function unapprove(Review $review): RedirectResponse
    {
        $review->update(['approved' => false]);

        return back()->with('success', "Ulasan dari {$review->name} disembunyikan dari website.");
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', "Ulasan dari {$review->name} dihapus.");
    }
}
