<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Http\Requests\ContactRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index()
    {
        return view('products.contact');
    }

    public function store(ContactRequest $request)
    {
        try {
            // Lưu vào database
            $contact = Contact::create([
                'name' => $request->name,
                'email' => $request->email,
                'message' => $request->message,
            ]);

            // Gửi email thông báo khi SMTP đã được cấu hình
            if (config('mail.default') === 'smtp' && config('mail.mailers.smtp.username')) {
                $this->sendEmail($contact);
            }

            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm nhất có thể.'
            ]);

        } catch (\Exception $e) {
            Log::error('Contact form error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra. Vui lòng thử lại sau.'
            ], 500);
        }
    }

    public function adminIndex(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status', 'all');

        $query = Contact::query()->orderByDesc('created_at');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($status && $status !== 'all' && in_array($status, ['pending', 'replied', 'closed'], true)) {
            $query->where('status', $status);
        }

        $contacts = $query->paginate(10)->withQueryString();
        $totalContacts = Contact::count();
        $pendingContacts = Contact::where('status', 'pending')->count();
        $repliedContacts = Contact::where('status', 'replied')->count();
        $closedContacts = Contact::where('status', 'closed')->count();

        return view('admin.manage-contacts', compact(
            'contacts',
            'totalContacts',
            'pendingContacts',
            'repliedContacts',
            'closedContacts',
            'search',
            'status'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,replied,closed',
        ]);

        $contact = Contact::findOrFail($id);
        $contact->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Đã cập nhật trạng thái tin nhắn'
        ]);
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa tin nhắn liên hệ'
        ]);
    }

    private function sendEmail($contact)
    {
        try {
            $toAddress = config('mail.mailers.smtp.username') ?: config('mail.from.address');
            if (!$toAddress) {
                return;
            }
            Mail::send('emails.contact', ['contact' => $contact], function ($message) use ($contact, $toAddress) {
                $message->to($toAddress)
                    ->replyTo($contact->email, $contact->name)
                    ->subject('Liên hệ mới từ ' . $contact->name);
            });
        } catch (\Throwable $e) {
            Log::warning('Contact email sending skipped/failed: ' . $e->getMessage());
        }
    }
}