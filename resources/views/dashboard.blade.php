<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('GearLend — Pro Equipment Rentals') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Notifications --}}
            @if(session('success'))
                <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 font-medium shadow-sm flex items-center space-x-2">
                    <span>✅</span>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if($errors->has('booking'))
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 font-medium shadow-sm flex items-center space-x-2">
                    <span>⚠️</span>
                    <div>{{ $errors->first('booking') }}</div>
                </div>
            @endif

            {{-- Equipment Grid --}}
            <div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Available Equipment</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($items as $item)
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col justify-between">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-3">
                                    <span class="text-xs font-semibold uppercase px-2.5 py-1 rounded-md bg-gray-100 text-gray-600">
                                        {{ $item->category ?? 'Gear' }}
                                    </span>
                                    <div class="text-right">
                                        <span class="text-xl font-black text-indigo-600">${{ number_format($item->price_per_day ?? 25, 0) }}</span>
                                        <span class="text-xs text-gray-500">/ day</span>
                                    </div>
                                </div>
                                
                                <h4 class="font-bold text-lg text-gray-900 mb-2">{{ $item->name }}</h4>
                                <p class="text-gray-600 text-sm leading-relaxed mb-4">{{ $item->description }}</p>
                            </div>

                            {{-- Form with Live Alpine.js Price Calculator --}}
                            <div x-data="{ 
                                price: {{ $item->price_per_day ?? 25 }}, 
                                start: '', 
                                end: '',
                                get total() {
                                    if (!this.start || !this.end) return 0;
                                    let d1 = new Date(this.start);
                                    let d2 = new Date(this.end);
                                    let diff = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
                                    return diff > 0 ? diff * this.price : 0;
                                }
                            }" class="bg-gray-50 p-6 border-t border-gray-100">
                                
                                <form action="{{ route('bookings.store') }}" method="POST" class="space-y-3">
                                    @csrf
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-500 mb-1">Start Date</label>
                                            <input type="date" name="start_date" x-model="start" required min="{{ date('Y-m-d') }}" class="w-full text-xs rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-500 mb-1">End Date</label>
                                            <input type="date" name="end_date" x-model="end" required min="{{ date('Y-m-d') }}" class="w-full text-xs rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                        </div>
                                    </div>

                                    {{-- Live Calculated Price Display --}}
                                    <template x-if="total > 0">
                                        <div class="text-xs font-bold text-indigo-700 bg-indigo-100 p-2 rounded-lg text-center">
                                            Estimated Total: $<span x-text="total.toFixed(2)"></span>
                                        </div>
                                    </template>

                                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm hover:shadow">
                                        Réserver
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- My Active Reservations Table --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">My Active Reservations</h3>

                @if(isset($myBookings) && $myBookings->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500 border-b">
                                <tr>
                                    <th class="py-3 px-4">Item</th>
                                    <th class="py-3 px-4">Start Date</th>
                                    <th class="py-3 px-4">End Date</th>
                                    <th class="py-3 px-4">Total Cost</th>
                                    <th class="py-3 px-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($myBookings as $booking)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3.5 px-4 font-bold text-gray-900">{{ $booking->item->name }}</td>
                                        <td class="py-3.5 px-4">{{ $booking->start_date }}</td>
                                        <td class="py-3.5 px-4">{{ $booking->end_date }}</td>
                                        <td class="py-3.5 px-4 font-bold text-indigo-600">${{ number_format($booking->total_price, 2) }}</td>
                                        <td class="py-3.5 px-4">
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                Confirmed
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-6 text-gray-500 text-sm">
                        No active reservations yet. Select start and end dates above to reserve!
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>