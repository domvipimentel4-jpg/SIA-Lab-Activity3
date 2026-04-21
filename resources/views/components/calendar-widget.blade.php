<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            {{ __('Upcoming Events') }}
        </h3>

        <!-- Calendar Header -->
        <div class="mb-6">
            <div class="grid grid-cols-7 gap-2 mb-4">
                <div class="text-center text-xs font-semibold text-gray-600">Mon</div>
                <div class="text-center text-xs font-semibold text-gray-600">Tue</div>
                <div class="text-center text-xs font-semibold text-gray-600">Wed</div>
                <div class="text-center text-xs font-semibold text-gray-600">Thu</div>
                <div class="text-center text-xs font-semibold text-gray-600">Fri</div>
                <div class="text-center text-xs font-semibold text-gray-600">Sat</div>
                <div class="text-center text-xs font-semibold text-gray-600">Sun</div>
            </div>

            <!-- Calendar Days -->
            <div class="grid grid-cols-7 gap-2">
                @php
                    $currentMonth = now()->month;
                    $currentYear = now()->year;
                    $firstDay = \Carbon\Carbon::createFromDate($currentYear, $currentMonth, 1);
                    $daysInMonth = $firstDay->daysInMonth;
                    $startingDayOfWeek = $firstDay->dayOfWeek; // 0 = Sunday, 1 = Monday, ... 6 = Saturday
                    
                    // Calculate empty cells before first day (Monday = 1, so we need 1 less for proper alignment)
                    $startingPosition = $startingDayOfWeek === 0 ? 6 : $startingDayOfWeek - 1;
                @endphp
                
                {{-- Empty cells for days before month starts --}}
                @for ($i = 0; $i < $startingPosition; $i++)
                    <div></div>
                @endfor
                
                {{-- Days of the month --}}
                @for ($day = 1; $day <= $daysInMonth; $day++)
                    <div class="text-center p-2 rounded-lg {{ $day == now()->day ? 'bg-blue-100 border border-blue-400' : 'bg-gray-50 hover:bg-gray-100' }} cursor-pointer transition">
                        <span class="text-sm font-medium text-gray-700">{{ $day }}</span>
                    </div>
                @endfor
            </div>
        </div>

        <!-- Upcoming Events List -->
        <div class="pt-4 border-t border-gray-200">
            <p class="text-sm font-semibold text-gray-900 mb-3">Events:</p>
            
            <div class="space-y-3">
                <div class="flex items-start gap-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <div class="w-2 h-2 mt-1.5 bg-red-500 rounded-full flex-shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900">Project Deadline</p>
                        <p class="text-xs text-gray-600">March 10, 2026</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                    <div class="w-2 h-2 mt-1.5 bg-green-500 rounded-full flex-shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900">Team Meeting</p>
                        <p class="text-xs text-gray-600">March 12, 2026</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="w-2 h-2 mt-1.5 bg-yellow-500 rounded-full flex-shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900">Review Session</p>
                        <p class="text-xs text-gray-600">March 15, 2026</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
