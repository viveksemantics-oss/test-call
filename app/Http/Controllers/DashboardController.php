<?php

namespace App\Http\Controllers;

use App\Models\CallRecord;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        // Today's stats
        $todayCalls = CallRecord::where('user_id', $user->id)
                               ->whereDate('created_at', today())
                               ->count();
        
        $pendingCalls = CallRecord::where('user_id', $user->id)
                                 ->whereDate('created_at', today())
                                 ->whereIn('status', ['pending', 'callback_later'])
                                 ->count();
        
        $completedCalls = CallRecord::where('user_id', $user->id)
                                   ->whereDate('created_at', today())
                                   ->where('status', 'completed')
                                   ->count();
        
        $totalContacts = Contact::where('user_id', $user->id)->count();
        
        // Recent calls
        $recentCalls = CallRecord::with('contact')
                                ->where('user_id', $user->id)
                                ->latest()
                                ->limit(10)
                                ->get();
        
        return view('dashboard', compact(
            'todayCalls', 'pendingCalls', 'completedCalls', 
            'totalContacts', 'recentCalls'
        ));
    }
}