<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $category = $request->get('category');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        
        $query = ContactMessage::query();
        
        // Search functionality
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($status) {
            $query->where('status', $status);
        }
        
        // Filter by category
        if ($category) {
            $query->where('category', $category);
        }
        
        // Filter by date range
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        
        $messages = $query->latest()->paginate(15);
        
        // Get summary statistics
        $totalMessages = ContactMessage::count();
        $unreadCount = ContactMessage::where('status', 'new')->count();
        $repliedCount = ContactMessage::where('status', 'replied')->count();
        $todayCount = ContactMessage::whereDate('created_at', today())->count();
        
        return view('admin.contact-messages.index', compact(
            'messages', 'totalMessages', 'unreadCount', 'repliedCount', 'todayCount'
        ));
    }
    
    public function show(ContactMessage $contactMessage)
    {
        // Mark as read when viewed
        if ($contactMessage->status === 'new') {
            $contactMessage->markAsRead();
        }
        
        \App\Services\ActivityLogService::contactRead($contactMessage);

        // Use 'message' instead of 'contactMessage' to match the view
        $message = $contactMessage;
        
        return view('admin.contact-messages.show', compact('message'));
    }
    
    public function markAsRead(ContactMessage $contactMessage)
    {
        $contactMessage->markAsRead();
        
        \App\Services\ActivityLogService::contactRead($contactMessage);

        return redirect()->back()->with('success', 'Message marked as read.');
    }
    
    public function markAsReplied(Request $request, ContactMessage $contactMessage)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:1000'
        ]);
        
        $contactMessage->update([
            'admin_notes' => $request->admin_notes,
        ]);
        
        $contactMessage->markAsReplied();
        
        \App\Services\ActivityLogService::contactReplied($contactMessage);

        return redirect()->back()->with('success', 'Message marked as replied.');
    }
    
    public function destroy(ContactMessage $contactMessage)
    {
        \App\Services\ActivityLogService::contactDeleted($contactMessage);

        $contactMessage->delete();
        
        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Contact message deleted successfully.']);
        }
        
        return redirect()->route('admin.contact-messages.index')
                        ->with('success', 'Contact message deleted successfully.');
    }
    
    public function reply(Request $request, ContactMessage $contactMessage)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'send_copy' => 'nullable|boolean'
        ]);
        
        // Mark message as replied
        $contactMessage->markAsReplied();
        
        \App\Services\ActivityLogService::contactReplied($contactMessage);

        // Here you would typically send the email
        // For now, just simulate the reply
        
        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Reply sent successfully.']);
        }
        
        return redirect()->back()->with('success', 'Reply sent successfully.');
    }
    
    public function markAsReadAjax(ContactMessage $contactMessage)
    {
        $contactMessage->markAsRead();
        
        return response()->json(['success' => true, 'message' => 'Message marked as read.']);
    }
    
    public function bulkAction(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:contact_messages,id',
            'action' => 'required|in:mark_read,mark_replied,delete'
        ]);
        
        $messages = ContactMessage::whereIn('id', $request->ids);
        
        switch ($request->action) {
            case 'mark_read':
                $messages->update(['status' => 'read', 'read_at' => now()]);
                $message = 'Messages marked as read.';
                break;
                
            case 'mark_replied':
                $messages->update(['status' => 'replied', 'replied_at' => now()]);
                $message = 'Messages marked as replied.';
                break;
                
            case 'delete':
                $messages->delete();
                $message = 'Messages deleted successfully.';
                break;
        }
        
        return response()->json(['success' => true, 'message' => $message]);
    }
}
