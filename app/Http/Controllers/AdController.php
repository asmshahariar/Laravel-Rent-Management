<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdController extends Controller
{
    public function trackView(Ad $ad)
    {
        if (Schema::hasColumn('ads', 'views')) {
            $ad->increment('views');
        } else {
            $ad->increment('view_count');
        }
        
        return response()->json(['success' => true]);
    }

    public function trackClick(Ad $ad)
    {
        if (Schema::hasColumn('ads', 'clicks')) {
            $ad->increment('clicks');
        } else {
            $ad->increment('click_count');
        }
        
        return response()->json(['success' => true]);
    }
}
