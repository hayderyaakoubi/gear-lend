
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('My Reservation History') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                
                <h3 class="text-xl font-bold text-gray-900 mb-6">All Bookings</h3>

                @if($bookings->isEmpty())
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-base mb-4">You have not made any reservations yet.</p>
                        <a href="{{ route('dashboard') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-xl text-xs transition">
                            Browse Available hotels
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500 border-b">
                                <tr>
                                    <th class="py-3 px-4">Gear Item</th>
                                    <th class="py-3 px-4">Start Date</th>
                                    <th class="py-3 px-4">End Date</th>
                                    <th class="py-3 px-4">Total Cost</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Booked On</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($bookings as $booking)
                                    @php
                                        $isPast = \Carbon\Carbon::parse($booking->end_date)->isPast();
                                        $isActive = \Carbon\Carbon::today()->between($booking->start_date, $booking->end_date);
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-4 px-4 font-bold text-gray-900">
                                            {{ $booking->item->name }}
                                        </td>
                                        <td class="py-4 px-4">{{ $booking->start_date }}</td>
                                        <td class="py-4 px-4">{{ $booking->end_date }}</td>
                                        <td class="py-4 px-4 font-bold text-indigo-600">
                                            ${{ number_format($booking->total_price, 2) }}
                                        </td>
                                        <td class="py-4 px-4">
                                            @if($isActive)
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    Active Now
                                                </span>
                                            @elseif($isPast)
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">
                                                    Completed
                                                </span>
                                            @else
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    Upcoming
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4 text-xs text-gray-400">
                                            {{ $booking->created_at->format('M d, Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>