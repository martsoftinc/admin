<?php
// app/Http/Controllers/Admin/CampaignController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    /**
     * Display a listing of the campaigns.
     */
    public function index(Request $request)
    {
        // Get filter parameters
        $status = $request->get('status');
        $search = $request->get('search');
        
        // Start query
        $query = Campaign::with('user'); // Eager load user relationship if needed
        
        // Apply status filter
        if ($status && in_array($status, ['active', 'paused', 'rejected', 'under_review'])) {
            $query->where('status', $status);
        }
        
        // Apply search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('campaign_name', 'like', '%' . $search . '%')
                  ->orWhere('campaign_id', 'like', '%' . $search . '%');
            });
        }
        
        // Paginate results
        $campaigns = $query->latest()->paginate(15);
        
        // Get counts for dashboard
        $activeCount = Campaign::active()->count();
        $pausedCount = Campaign::paused()->count();
        $rejectedCount = Campaign::rejected()->count();
        $underReviewCount = Campaign::underReview()->count();
        
        return view('campaigns', compact(
            'campaigns', 
            'activeCount',
            'pausedCount', 
            'rejectedCount',
            'underReviewCount',
            'status',
            'search'
        ));
    }

    /**
     * Show the form for editing the specified campaign.
     */
    public function edit(Campaign $campaign)
    {
        $statusOptions = [
            'active' => 'Active',
            'paused' => 'Paused',
            'rejected' => 'Rejected',
            'under_review' => 'Under Review'
        ];
        
        return view('admin.campaigns.edit', compact('campaign', 'statusOptions'));
    }

    /**
     * Update the specified campaign in storage.
     */
    public function update(Request $request, Campaign $campaign)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,paused,rejected,under_review',
            'campaign_name' => 'sometimes|string|max:255',
            'daily_budget' => 'sometimes|numeric|min:0',
            'cpc' => 'sometimes|numeric|min:0',
        ]);
        
        $campaign->update($validated);
        
        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Campaign updated successfully!');
    }

    /**
     * Remove the specified campaign from storage.
     */
    public function destroy(Campaign $campaign)
    {
        $campaign->delete();
        
        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Campaign deleted successfully!');
    }

    /**
     * Update campaign status via AJAX
     */
    public function updateStatus(Request $request, Campaign $campaign)
    {
        // Validate the request
        $validated = $request->validate([
            'status' => 'required|in:active,paused,rejected,under_review'
        ]);
        
        // Update the campaign status
        $campaign->update(['status' => $validated['status']]);
        
        // Check if it's an AJAX request
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully!',
                'status' => $campaign->status,
                'status_text' => ucfirst(str_replace('_', ' ', $campaign->status))
            ]);
        }
        
        // For non-AJAX requests, redirect back
        return redirect()->back()->with('success', 'Status updated successfully!');
    }
}