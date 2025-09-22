<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdController extends Controller
{
    public function index()
    {
        $ads = Ad::latest()->paginate(10);
        $stats = [
            'active' => Ad::active()->count(),
            'pending' => Ad::pending()->count(),
            'total_views' => Ad::sum('views') + Ad::sum('view_count'),
            'total_revenue' => Ad::sum('cost_per_click') + Ad::sum('cost_per_view'),
        ];
        
        return view('admin.ads.index', compact('ads', 'stats'));
    }

    public function create()
    {
        return view('admin.ads.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link' => 'nullable|url',
            'button_text' => 'required|string|max:50',
            'placement' => 'required|in:header,sidebar,footer,in-content',
            'status' => 'required|in:active,pending,inactive',
            'cost_per_click' => 'nullable|numeric|min:0',
            'cost_per_view' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'advertiser_name' => 'nullable|string|max:255',
            'advertiser_email' => 'nullable|email|max:255',
            'advertiser_phone' => 'nullable|string|max:20',
        ]);

            $data = $request->all();

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('ads', 'public');
            }

            // Map new fields to old fields for backward compatibility
            if (isset($data['description']) && !isset($data['content'])) {
                $data['content'] = $data['description'];
            }
            if (isset($data['link']) && !isset($data['link_url'])) {
                $data['link_url'] = $data['link'];
            }
            if (isset($data['image']) && !isset($data['image_url'])) {
                $data['image_url'] = $data['image'];
            }
            if (isset($data['views']) && !isset($data['view_count'])) {
                $data['view_count'] = $data['views'];
            }
            if (isset($data['clicks']) && !isset($data['click_count'])) {
                $data['click_count'] = $data['clicks'];
            }
            if (isset($data['status']) && !isset($data['is_active'])) {
                $data['is_active'] = $data['status'] === 'active';
            }

            Ad::create($data);

        return redirect()->route('admin.ads.index')->with('success', 'Ad created successfully!');
    }

    public function show(Ad $ad)
    {
        return view('admin.ads.show', compact('ad'));
    }

    public function edit(Ad $ad)
    {
        return view('admin.ads.edit', compact('ad'));
    }

    public function update(Request $request, Ad $ad)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link' => 'nullable|url',
            'button_text' => 'required|string|max:50',
            'placement' => 'required|in:header,sidebar,footer,in-content',
            'status' => 'required|in:active,pending,inactive',
            'cost_per_click' => 'nullable|numeric|min:0',
            'cost_per_view' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'advertiser_name' => 'nullable|string|max:255',
            'advertiser_email' => 'nullable|email|max:255',
            'advertiser_phone' => 'nullable|string|max:20',
        ]);

            $data = $request->all();

            if ($request->hasFile('image')) {
                // Delete old image
                if ($ad->image) {
                    Storage::disk('public')->delete($ad->image);
                }
                $data['image'] = $request->file('image')->store('ads', 'public');
            }

            // Map new fields to old fields for backward compatibility
            if (isset($data['description']) && !isset($data['content'])) {
                $data['content'] = $data['description'];
            }
            if (isset($data['link']) && !isset($data['link_url'])) {
                $data['link_url'] = $data['link'];
            }
            if (isset($data['image']) && !isset($data['image_url'])) {
                $data['image_url'] = $data['image'];
            }
            if (isset($data['views']) && !isset($data['view_count'])) {
                $data['view_count'] = $data['views'];
            }
            if (isset($data['clicks']) && !isset($data['click_count'])) {
                $data['click_count'] = $data['clicks'];
            }
            if (isset($data['status']) && !isset($data['is_active'])) {
                $data['is_active'] = $data['status'] === 'active';
            }

            $ad->update($data);

        return redirect()->route('admin.ads.index')->with('success', 'Ad updated successfully!');
    }

    public function destroy(Ad $ad)
    {
        // Delete image if exists
        if ($ad->image) {
            Storage::disk('public')->delete($ad->image);
        }

        $ad->delete();

        return redirect()->route('admin.ads.index')->with('success', 'Ad deleted successfully!');
    }

    public function updateStatus(Request $request, Ad $ad)
    {
        $request->validate([
            'status' => 'required|in:active,pending,inactive'
        ]);

        $ad->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Ad status updated successfully!');
    }
}
