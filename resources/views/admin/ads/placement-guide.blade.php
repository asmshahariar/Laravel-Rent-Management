<x-app-layout>
    <x-slot name="title">Ad Placement Guide</x-slot>
    
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-6">Ad Placement Guide</h1>
                
                <div class="space-y-8">
                    <!-- Header Placement -->
                    <div class="border-l-4 border-blue-500 pl-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">Header Placement</h2>
                        <p class="text-gray-600 mb-4">Ads placed in the header position will appear at the top of the website, below the main navigation.</p>
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <p class="text-sm text-gray-700"><strong>Where it appears:</strong> Below the navigation bar on all pages</p>
                            <p class="text-sm text-gray-700"><strong>Best for:</strong> Brand awareness, main promotions</p>
                            <p class="text-sm text-gray-700"><strong>Size:</strong> Full width, medium height</p>
                        </div>
                    </div>
                    
                    <!-- Sidebar Placement -->
                    <div class="border-l-4 border-green-500 pl-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">Sidebar Placement</h2>
                        <p class="text-gray-600 mb-4">Ads placed in the sidebar position will appear in the right sidebar of the home page and property pages.</p>
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <p class="text-sm text-gray-700"><strong>Where it appears:</strong> Right sidebar on home page and property pages</p>
                            <p class="text-sm text-gray-700"><strong>Best for:</strong> Related services, property management tools</p>
                            <p class="text-sm text-gray-700"><strong>Size:</strong> Narrow width, flexible height</p>
                        </div>
                    </div>
                    
                    <!-- Footer Placement -->
                    <div class="border-l-4 border-purple-500 pl-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">Footer Placement</h2>
                        <p class="text-gray-600 mb-4">Ads placed in the footer position will appear at the bottom of every page.</p>
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <p class="text-sm text-gray-700"><strong>Where it appears:</strong> Bottom of all pages</p>
                            <p class="text-sm text-gray-700"><strong>Best for:</strong> Contact information, company details</p>
                            <p class="text-sm text-gray-700"><strong>Size:</strong> Full width, small height</p>
                        </div>
                    </div>
                    
                    <!-- In-Content Placement -->
                    <div class="border-l-4 border-orange-500 pl-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">In-Content Placement</h2>
                        <p class="text-gray-600 mb-4">Ads placed in the in-content position will appear within the main content area of pages.</p>
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <p class="text-sm text-gray-700"><strong>Where it appears:</strong> Within main content on home page, property pages, and other content pages</p>
                            <p class="text-sm text-gray-700"><strong>Best for:</strong> Related services, property recommendations</p>
                            <p class="text-sm text-gray-700"><strong>Size:</strong> Full width, medium height</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8 p-6 bg-blue-50 rounded-lg">
                    <h3 class="text-lg font-semibold text-blue-900 mb-3">How to Create Ads</h3>
                    <ol class="list-decimal list-inside space-y-2 text-blue-800">
                        <li>Go to the Ad Management page</li>
                        <li>Click "Add New Ad"</li>
                        <li>Fill in the ad details (title, description, image, link)</li>
                        <li>Select the placement where you want the ad to appear</li>
                        <li>Set the status to "Active"</li>
                        <li>Save the ad</li>
                    </ol>
                </div>
                
                <div class="mt-6 flex justify-end">
                    <a href="{{ route('admin.ads.index') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m0 0V1a1 1 0 011-1h2a1 1 0 011 1v18a1 1 0 01-1 1H4a1 1 0 01-1-1V1a1 1 0 011-1h2a1 1 0 011 1v3m0 0h8m-8 0v16a1 1 0 001 1h6a1 1 0 001-1V4H7z"></path>
                        </svg>
                        Manage Ads
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
