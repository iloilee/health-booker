@extends('layouts.admin')
@section('title', 'Quản lý Liên hệ - HealthBooker')
@section('page-title', 'Quản lý Tin nhắn Liên hệ')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-850 p-4">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Tổng tin nhắn</p>
        <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ $totalContacts }}</p>
    </div>
    <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-850 p-4">
        <p class="text-xs font-medium text-amber-600 dark:text-amber-400">Chờ xử lý</p>
        <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ $pendingContacts }}</p>
    </div>
    <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-850 p-4">
        <p class="text-xs font-medium text-green-600 dark:text-green-400">Đã phản hồi</p>
        <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ $repliedContacts }}</p>
    </div>
    <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-850 p-4">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Đã đóng</p>
        <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ $closedContacts }}</p>
    </div>
</div>

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <form method="GET" action="{{ route('admin.manage-contacts') }}" class="flex flex-1 flex-wrap items-center gap-3">
        <div class="relative w-full sm:w-72">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                <span class="material-symbols-outlined text-lg">search</span>
            </span>
            <input
                name="search"
                value="{{ $search ?? '' }}"
                class="w-full rounded-lg border-slate-200 bg-white py-2 pl-10 pr-4 text-sm focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                placeholder="Tìm tên, email, nội dung..."
                type="text"
            />
        </div>
        <select
            name="status"
            onchange="this.form.submit()"
            class="rounded-lg border-slate-200 bg-white py-2 pl-3 pr-8 text-sm focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
        >
            <option value="all" {{ ($status ?? 'all') === 'all' ? 'selected' : '' }}>Tất cả trạng thái</option>
            <option value="pending" {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
            <option value="replied" {{ ($status ?? '') === 'replied' ? 'selected' : '' }}>Đã phản hồi</option>
            <option value="closed" {{ ($status ?? '') === 'closed' ? 'selected' : '' }}>Đã đóng</option>
        </select>
        <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-primary/90">
            Lọc
        </button>
        @if(!empty($search) || (!empty($status) && $status !== 'all'))
            <a href="{{ route('admin.manage-contacts') }}" class="text-sm font-medium text-primary hover:underline">Đặt lại</a>
        @endif
    </form>
</div>

<div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-850 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 dark:bg-slate-800/50 dark:text-slate-300">
                <tr>
                    <th class="px-4 py-3 font-medium">Người gửi</th>
                    <th class="px-4 py-3 font-medium">Nội dung</th>
                    <th class="px-4 py-3 font-medium">Ngày gửi</th>
                    <th class="px-4 py-3 font-medium">Trạng thái</th>
                    <th class="px-4 py-3 font-medium text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse($contacts as $contact)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                    <td class="px-4 py-3 align-top">
                        <p class="font-semibold text-slate-900 dark:text-white">{{ $contact->name }}</p>
                        <a href="mailto:{{ $contact->email }}" class="text-xs text-primary hover:underline">{{ $contact->email }}</a>
                    </td>
                    <td class="px-4 py-3 align-top max-w-md">
                        <p class="text-slate-700 dark:text-slate-300 line-clamp-2">{{ $contact->message }}</p>
                    </td>
                    <td class="px-4 py-3 align-top whitespace-nowrap text-slate-500 dark:text-slate-400">
                        {{ $contact->created_at?->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-4 py-3 align-top">
                        <select
                            onchange="updateContactStatus({{ $contact->id }}, this.value)"
                            aria-label="Trạng thái tin nhắn"
                            class="rounded-lg border-slate-200 bg-white py-1.5 px-2.5 text-xs font-medium dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                        >
                            <option value="pending" {{ $contact->status === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                            <option value="replied" {{ $contact->status === 'replied' ? 'selected' : '' }}>Đã phản hồi</option>
                            <option value="closed" {{ $contact->status === 'closed' ? 'selected' : '' }}>Đã đóng</option>
                        </select>
                    </td>
                    <td class="px-4 py-3 align-top text-right whitespace-nowrap">
                        <button
                            type="button"
                            onclick="viewContact({{ \Illuminate\Support\Js::from($contact->name) }}, {{ \Illuminate\Support\Js::from($contact->email) }}, {{ \Illuminate\Support\Js::from($contact->message) }}, {{ \Illuminate\Support\Js::from($contact->created_at?->format('d/m/Y H:i')) }})"
                            class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 hover:text-primary dark:hover:bg-slate-800"
                            title="Xem chi tiết"
                        >
                            <span class="material-symbols-outlined text-lg">visibility</span>
                        </button>
                        <button
                            type="button"
                            onclick="deleteContact({{ $contact->id }})"
                            class="rounded-lg p-1.5 text-slate-500 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/20"
                            title="Xóa"
                        >
                            <span class="material-symbols-outlined text-lg">delete</span>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">
                        Chưa có tin nhắn liên hệ nào.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($contacts->hasPages())
    <div class="border-t border-slate-200 dark:border-slate-800 px-4 py-3">
        {{ $contacts->links() }}
    </div>
    @endif
</div>

<div id="contactDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-lg rounded-xl bg-white dark:bg-slate-850 p-6 shadow-xl border border-slate-200 dark:border-slate-800">
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-3 mb-4">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Chi tiết tin nhắn liên hệ</h3>
            <button type="button" onclick="closeContactModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="space-y-3 text-sm">
            <p><span class="text-slate-500">Người gửi:</span> <strong id="detailName" class="text-slate-900 dark:text-white"></strong></p>
            <p><span class="text-slate-500">Email:</span> <a id="detailEmail" href="#" class="text-primary hover:underline"></a></p>
            <p><span class="text-slate-500">Thời gian:</span> <span id="detailTime" class="text-slate-700 dark:text-slate-300"></span></p>
            <div>
                <p class="text-slate-500 mb-1">Nội dung:</p>
                <div id="detailMessage" class="rounded-lg bg-slate-50 dark:bg-slate-800 p-3 text-slate-800 dark:text-slate-200 whitespace-pre-line"></div>
            </div>
        </div>
        <div class="mt-6 flex justify-end gap-3">
            <a id="detailReplyBtn" href="#" class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-primary/90">Phản hồi qua Email</a>
            <button type="button" onclick="closeContactModal()" class="rounded-lg border border-slate-200 dark:border-slate-700 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-300">Đóng</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function viewContact(name, email, message, time) {
    document.getElementById('detailName').textContent = name;
    const emailEl = document.getElementById('detailEmail');
    emailEl.textContent = email;
    emailEl.href = 'mailto:' + email;
    document.getElementById('detailTime').textContent = time || '';
    document.getElementById('detailMessage').textContent = message;
    document.getElementById('detailReplyBtn').href = 'mailto:' + email + '?subject=' + encodeURIComponent('Phản hồi từ HealthBooker');

    const modal = document.getElementById('contactDetailModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeContactModal() {
    const modal = document.getElementById('contactDetailModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function updateContactStatus(id, status) {
    fetch(`/manage-contacts/${id}/status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ status })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Không thể cập nhật trạng thái');
        }
    })
    .catch(() => alert('Có lỗi xảy ra khi cập nhật trạng thái'));
}

function deleteContact(id) {
    if (!confirm('Bạn có chắc chắn muốn xóa tin nhắn liên hệ này?')) return;
    fetch(`/manage-contacts/${id}`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Không thể xóa tin nhắn');
        }
    })
    .catch(() => alert('Có lỗi xảy ra khi xóa tin nhắn'));
}
</script>
@endpush
