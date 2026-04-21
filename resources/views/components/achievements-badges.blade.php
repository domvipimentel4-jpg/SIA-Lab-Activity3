<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-6">
            {{ __('Your Achievements & Badges') }}
        </h3>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <!-- Badge 1: Early Bird -->
            <div class="flex flex-col items-center p-4 bg-yellow-50 border border-yellow-200 rounded-lg hover:shadow-md transition">
                <div class="w-16 h-16 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-full flex items-center justify-center mb-2">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-900 text-center">Early Bird</p>
                <p class="text-xs text-gray-600 text-center">First login of the day</p>
            </div>

            <!-- Badge 2: Dedicated -->
            <div class="flex flex-col items-center p-4 bg-blue-50 border border-blue-200 rounded-lg hover:shadow-md transition">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mb-2">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-2.723 3.066 3.066 0 00-3.58 3.58 3.066 3.066 0 002.835-.857zm6 0a3.066 3.066 0 001.745-2.723 3.066 3.066 0 00-3.58 3.58 3.066 3.066 0 002.835-.857zm4.514 7.472a3.066 3.066 0 001.745-2.723 3.066 3.066 0 00-3.58 3.58 3.066 3.066 0 002.835-.857zm-4.514 7.472a3.066 3.066 0 001.745-2.723 3.066 3.066 0 00-3.58 3.58 3.066 3.066 0 002.835-.857zm-9.03-7.472a3.066 3.066 0 001.745-2.723 3.066 3.066 0 00-3.58 3.58 3.066 3.066 0 002.835-.857z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-900 text-center">Dedicated</p>
                <p class="text-xs text-gray-600 text-center">7-day streak</p>
            </div>

            <!-- Badge 3: Profile Master -->
            <div class="flex flex-col items-center p-4 bg-green-50 border border-green-200 rounded-lg hover:shadow-md transition">
                <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mb-2">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-900 text-center">Profile Master</p>
                <p class="text-xs text-gray-600 text-center">Profile 100% complete</p>
            </div>

            <!-- Badge 4: Superuser -->
            <div class="flex flex-col items-center p-4 bg-purple-50 border border-purple-200 rounded-lg hover:shadow-md transition opacity-50">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-purple-600 rounded-full flex items-center justify-center mb-2">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-900 text-center">Superuser</p>
                <p class="text-xs text-gray-600 text-center">Locked</p>
            </div>
        </div>

        <!-- Achievement Stats -->
        <div class="mt-6 pt-6 border-t border-gray-200">
            <div class="grid grid-cols-3 gap-4 text-center">
                <div>
                    <p class="text-2xl font-bold text-blue-600">3</p>
                    <p class="text-xs text-gray-600">Badges Earned</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-green-600">7</p>
                    <p class="text-xs text-gray-600">Current Streak</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-purple-600">75%</p>
                    <p class="text-xs text-gray-600">Progress</p>
                </div>
            </div>
        </div>
    </div>
</div>
