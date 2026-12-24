@extends('admin.layouts.app')
@section('page_title', 'Dashboard')

@section('content')
{{-- Stats Grid --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-gray-50 text-blue-500 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 19h4a2 2 0 0 0-2-2h-1m-3 2H4a2 2 0 0 1 2-2h7m3-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm4 3a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM7 10a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z"/></svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-dark-900">{{ $stats['total_users'] }}</p>
                <p class="text-dark-400 text-xs">Total User</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-gray-50 text-emerald-500 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m9 20 9-9-4-4-9 9-1 5 5-1Zm5-13 2-2 4 4-2 2M5 4h5M5 8h3M5 12h2"/></svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-dark-900">{{ $stats['total_destinations'] }}</p>
                <p class="text-dark-400 text-xs">Destinasi</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-gray-50 text-amber-500 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5m8 2V5M4 9h16M6 3h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm4 5h.01M14 8h.01M8 12h.01M12 12h.01M16 12h.01M8 16h.01M12 16h.01"/></svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-dark-900">{{ $stats['total_bookings'] }}</p>
                <p class="text-dark-400 text-xs">Total Booking</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-gray-50 text-primary-500 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m3-9.5c0-1.1-1.34-2-3-2s-3 .9-3 2 1.34 2 3 2 3 .9 3 2-1.34 2-3 2-3-.9-3-2M5 21h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/></svg>
            </div>
            <div class="min-w-0">
                <p class="{{ strlen((string) ((int) $stats['total_revenue'])) > 7 ? 'text-lg sm:text-xl' : 'text-2xl' }} font-bold leading-tight tracking-tight text-dark-900 whitespace-nowrap">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                <p class="text-dark-400 text-xs">Revenue</p>
            </div>
        </div>
    </div>
</div>

{{-- Analytics --}}
<div class="grid grid-cols-1 xl:grid-cols-[1.4fr_1fr] gap-6 mb-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between mb-5">
            <div><h2 class="font-bold text-dark-900">Tren Booking</h2><p class="text-xs text-dark-400 mt-1">Performa booking selama 6 bulan terakhir</p></div>
            <span class="rounded-full bg-primary-50 px-3 py-1 text-[11px] font-semibold text-primary-500">6 bulan</span>
        </div>
        <div class="h-48">
            <svg viewBox="0 0 290 170" class="h-full w-full" role="img" aria-label="Diagram tren booking">
                <path d="M30 30H282M30 86H282M30 142H282" stroke="#f1f1f5" stroke-width="1"/>
                <path d="M30 142 L{{ str_replace(' ', ' L', $bookingPoints) }} L282 142 Z" fill="url(#bookingFill)" opacity=".18"/>
                <polyline points="{{ $bookingPoints }}" fill="none" stroke="#fd3c62" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                @foreach($bookingTrend as $index => $item)
                    @php $point = explode(',', explode(' ', $bookingPoints)[$index]); @endphp
                    <circle cx="{{ $point[0] }}" cy="{{ $point[1] }}" r="4" fill="white" stroke="#fd3c62" stroke-width="2"/>
                    <text x="{{ $point[0] }}" y="163" text-anchor="middle" font-size="10" fill="#9f9fb3">{{ $item['label'] }}</text>
                @endforeach
                <defs><linearGradient id="bookingFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#fd3c62"/><stop offset="1" stop-color="#fd3c62" stop-opacity="0"/></linearGradient></defs>
            </svg>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="mb-5"><h2 class="font-bold text-dark-900">Status Booking</h2><p class="text-xs text-dark-400 mt-1">Ringkasan status seluruh booking</p></div>
        <div class="space-y-5">
            @foreach($bookingStatuses as $status)
                @php $percentage = $stats['total_bookings'] > 0 ? round(($status['count'] / $stats['total_bookings']) * 100) : 0; @endphp
                <div>
                    <div class="flex items-center justify-between text-xs mb-2"><span class="font-medium text-dark-600">{{ $status['label'] }}</span><span class="font-bold text-dark-900">{{ $status['count'] }} <span class="font-normal text-dark-400">({{ $percentage }}%)</span></span></div>
                    <div class="h-2 rounded-full bg-gray-100 overflow-hidden"><div class="h-full rounded-full" style="width: {{ $percentage }}%; background-color: {{ $status['color'] }}"></div></div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Recent Bookings --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-gray-100">
            <h2 class="font-bold text-dark-900">Booking Terbaru</h2>
            <a href="{{ route('admin.bookings.index') }}" class="text-primary-500 text-sm font-semibold">Semua →</a>
        </div>
        @foreach($recentBookings as $booking)
        <div class="flex items-center gap-3 p-4 border-b border-gray-50 last:border-0">
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-dark-900 text-sm truncate">{{ $booking->schedule->destination->name ?? '-' }}</p>
                <p class="text-dark-400 text-xs">{{ $booking->booking_code }} · {{ $booking->user->name ?? '-' }}</p>
            </div>
            @php
                $colors = ['pending'=>'bg-yellow-100 text-yellow-700','paid'=>'bg-emerald-100 text-emerald-700','confirmed'=>'bg-blue-100 text-blue-700','ongoing'=>'bg-indigo-100 text-indigo-700','completed'=>'bg-emerald-100 text-emerald-700','cancelled'=>'bg-red-100 text-red-700','refunded'=>'bg-gray-100 text-gray-700'];
            @endphp
            <span class="px-2 py-1 rounded-full text-[10px] font-semibold {{ $colors[$booking->status] ?? 'bg-gray-100' }}">{{ $booking->status_label }}</span>
        </div>
        @endforeach
        @if($recentBookings->isEmpty())
        <p class="p-6 text-center text-dark-400 text-sm">Belum ada booking</p>
        @endif
    </div>

    {{-- Recent Contacts --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-gray-100">
            <h2 class="font-bold text-dark-900">Pesan Masuk</h2>
        </div>
        @foreach($recentContacts as $contact)
        <div class="flex items-center gap-3 p-4 border-b border-gray-50 last:border-0">
            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-sm font-bold text-dark-400">
                {{ strtoupper(substr($contact->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-dark-900 text-sm truncate">{{ $contact->subject }}</p>
                <p class="text-dark-400 text-xs">{{ $contact->name }} · {{ $contact->created_at->diffForHumans() }}</p>
            </div>
            @if(!$contact->is_read)
            <span class="w-2 h-2 rounded-full bg-primary-500"></span>
            @endif
        </div>
        @endforeach
        @if($recentContacts->isEmpty())
        <p class="p-6 text-center text-dark-400 text-sm">Belum ada pesan</p>
        @endif
    </div>
</div>
@endsection
