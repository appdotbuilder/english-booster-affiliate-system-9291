<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Affiliate;
use App\Models\AffiliateProgram;
use App\Models\AffiliateConversion;
use App\Models\AffiliateClick;
use App\Models\MarketingMaterial;
use Inertia\Inertia;
use Illuminate\Http\Request;

class AffiliateController extends Controller
{
    /**
     * Display the main affiliate dashboard.
     */
    public function index()
    {
        // Get overview statistics
        $totalAffiliates = Affiliate::count();
        $approvedAffiliates = Affiliate::where('status', 'approved')->count();
        $pendingAffiliates = Affiliate::where('status', 'pending')->count();
        $totalPrograms = AffiliateProgram::where('is_active', true)->count();
        
        // Get recent conversions
        $recentConversions = AffiliateConversion::with(['affiliate', 'program'])
            ->latest('converted_at')
            ->take(5)
            ->get();
        
        // Get top affiliates by earnings
        $topAffiliates = Affiliate::where('status', 'approved')
            ->orderBy('total_earnings', 'desc')
            ->take(5)
            ->get();
        
        // Get click statistics for the last 30 days
        $clickStats = AffiliateClick::where('clicked_at', '>=', now()->subDays(30))
            ->count();
        
        // Get conversion statistics
        $conversionStats = AffiliateConversion::where('converted_at', '>=', now()->subDays(30))
            ->count();
        
        // Calculate total commission earned
        $totalCommissions = AffiliateConversion::where('status', 'approved')
            ->sum('commission_amount');
        
        // Get featured marketing materials
        $featuredMaterials = MarketingMaterial::where('is_featured', true)
            ->where('is_active', true)
            ->take(6)
            ->get();

        return Inertia::render('affiliate-dashboard', [
            'stats' => [
                'totalAffiliates' => $totalAffiliates,
                'approvedAffiliates' => $approvedAffiliates,
                'pendingAffiliates' => $pendingAffiliates,
                'totalPrograms' => $totalPrograms,
                'clickStats' => $clickStats,
                'conversionStats' => $conversionStats,
                'totalCommissions' => $totalCommissions,
            ],
            'recentConversions' => $recentConversions,
            'topAffiliates' => $topAffiliates,
            'featuredMaterials' => $featuredMaterials,
        ]);
    }

    /**
     * Show the affiliate registration form.
     */
    public function create()
    {
        $programs = AffiliateProgram::where('is_active', true)
            ->select('id', 'name', 'type', 'category', 'branch', 'commission_rate')
            ->get();

        return Inertia::render('affiliate-registration', [
            'programs' => $programs,
        ]);
    }

    /**
     * Store a new affiliate registration.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:affiliates,email',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'instagram' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'bank_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_account_name' => 'nullable|string|max:255',
            'ewallet_type' => 'nullable|string|max:50',
            'ewallet_number' => 'nullable|string|max:20',
        ]);

        // Generate unique affiliate code
        $affiliateCode = 'AFF' . strtoupper(substr(hash('sha256', $validated['email'] . time()), 0, 8));

        $affiliate = Affiliate::create([
            'affiliate_code' => $affiliateCode,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'whatsapp' => $validated['whatsapp'],
            'instagram' => $validated['instagram'],
            'city' => $validated['city'],
            'address' => $validated['address'],
            'status' => 'pending', // Will be approved manually or automatically
            'bank_name' => $validated['bank_name'],
            'bank_account_number' => $validated['bank_account_number'],
            'bank_account_name' => $validated['bank_account_name'],
            'ewallet_type' => $validated['ewallet_type'],
            'ewallet_number' => $validated['ewallet_number'],
        ]);

        return Inertia::render('affiliate-dashboard', [
            'success' => 'Your affiliate registration has been submitted successfully! We will review your application and notify you via email.',
            'affiliateCode' => $affiliateCode,
        ]);
    }

    /**
     * Display the affiliate partner portal.
     */
    public function show(Affiliate $affiliate)
    {
        // Load affiliate with related data
        $affiliate->load(['links', 'conversions.program', 'coupons', 'payouts']);
        
        // Get recent statistics
        $recentClicks = $affiliate->clicks()
            ->where('clicked_at', '>=', now()->subDays(30))
            ->count();
        
        $recentConversions = $affiliate->conversions()
            ->where('converted_at', '>=', now()->subDays(30))
            ->count();
        
        $pendingEarnings = $affiliate->conversions()
            ->where('status', 'approved')
            ->where('converted_at', '>=', now()->subDays(30))
            ->sum('commission_amount');
        
        // Get available programs
        $programs = AffiliateProgram::where('is_active', true)->get();
        
        // Get marketing materials
        $marketingMaterials = MarketingMaterial::where('is_active', true)
            ->orderBy('is_featured', 'desc')
            ->get();

        return Inertia::render('affiliate-portal', [
            'affiliate' => $affiliate,
            'stats' => [
                'recentClicks' => $recentClicks,
                'recentConversions' => $recentConversions,
                'pendingEarnings' => $pendingEarnings,
                'conversionRate' => $recentClicks > 0 ? round(($recentConversions / $recentClicks) * 100, 2) : 0,
            ],
            'programs' => $programs,
            'marketingMaterials' => $marketingMaterials,
        ]);
    }
}