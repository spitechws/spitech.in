<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use App\Models\Faq;
use App\Models\Partner;
use App\Models\Slider;
use App\Models\ContactMessage;
use App\Models\User;
use App\Models\AdminLoginLog;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        $this->middleware('permission:view-dashboard')->only(['index']);
    }

    /**
     * Show the admin dashboard.
     */
    public function index()
    {
        $stats = [
            'categories' => Category::count(),
            'categories_active' => Category::where('status', 'active')->count(),
            'products' => Product::count(),
            'products_active' => Product::where('status', 'active')->count(),
            'services' => Service::count(),
            'services_active' => Service::where('status', 'active')->count(),
            'faqs' => Faq::count(),
            'faqs_active' => Faq::where('status', 'active')->count(),
            'partners' => Partner::count(),
            'partners_active' => Partner::where('status', 'active')->count(),
            'sliders' => Slider::count(),
            'sliders_active' => Slider::where('status', 'active')->count(),
            'contact_messages' => ContactMessage::count(),
            'contact_messages_new' => ContactMessage::where('is_read', false)->count(),
            'users' => User::count(),
            'admin_users' => User::where('role', 'admin')->count(),
        ];

        // Recent contact messages
        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard.index', compact('stats', 'recentMessages'));
    }
}
