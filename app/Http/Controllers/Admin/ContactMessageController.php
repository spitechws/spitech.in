<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        $this->middleware('permission:view-contact-messages')->only(['index', 'show']);
        $this->middleware('permission:manage-contact-messages')->only(['destroy', 'markAsRead']);
    }
    
    /**
     * Display all contact messages
     */
    public function index(Request $request)
    {
        $query = ContactMessage::query();
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'unread') {
                $query->where('is_read', false);
            } elseif ($request->status === 'read') {
                $query->where('is_read', true);
            }
        }
        
        $messages = $query->latest()->paginate(20)->withQueryString();
        
        return view('admin.contact-messages.index', compact('messages'));
    }
    
    /**
     * Display a single message
     */
    public function show(ContactMessage $message)
    {
        // Mark as read
        $message->update(['is_read' => true]);
        
        return view('admin.contact-messages.show', compact('message'));
    }
    
    /**
     * Delete a message
     */
    public function destroy(ContactMessage $message)
    {
        try {
            $message->delete();
            
            return redirect()->route('admin.contact-messages.index')
                ->with('success', 'Message deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.contact-messages.index')
                ->with('error', 'Failed to delete message. Please try again.');
        }
    }
    
    /**
     * Mark message as read
     */
    public function markAsRead(ContactMessage $message)
    {
        $message->update(['is_read' => true]);
        
        return back()->with('success', 'Message marked as read.');
    }
}
