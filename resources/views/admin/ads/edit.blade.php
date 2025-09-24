<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Ad') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.ads.update', $ad) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Title -->
                            <div class="md:col-span-2">
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                                <input type="text" name="title" id="title" value="{{ old('title', $ad->title) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                @error('title')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                <textarea name="description" id="description" rows="3" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $ad->description) }}</textarea>
                                @error('description')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Image -->
                            <div>
                                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Image</label>
                                <input type="file" name="image" id="image" accept="image/*" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('image')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                                
                                @if($ad->image)
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-600 mb-2">Current Image:</p>
                                        <img src="{{ Storage::url($ad->image) }}" alt="{{ $ad->title }}" class="w-32 h-20 object-cover rounded">
                                    </div>
                                @endif
                            </div>

                            <!-- Link -->
                            <div>
                                <label for="link" class="block text-sm font-medium text-gray-700 mb-2">Link URL</label>
                                <input type="url" name="link" id="link" value="{{ old('link', $ad->link) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('link')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Button Text -->
                            <div>
                                <label for="button_text" class="block text-sm font-medium text-gray-700 mb-2">Button Text</label>
                                <input type="text" name="button_text" id="button_text" value="{{ old('button_text', $ad->button_text) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                @error('button_text')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Placement -->
                            <div>
                                <label for="placement" class="block text-sm font-medium text-gray-700 mb-2">Placement</label>
                                <select name="placement" id="placement" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                    <option value="header" {{ old('placement', $ad->placement) == 'header' ? 'selected' : '' }}>Header</option>
                                    <option value="sidebar" {{ old('placement', $ad->placement) == 'sidebar' ? 'selected' : '' }}>Sidebar</option>
                                    <option value="footer" {{ old('placement', $ad->placement) == 'footer' ? 'selected' : '' }}>Footer</option>
                                    <option value="in-content" {{ old('placement', $ad->placement) == 'in-content' ? 'selected' : '' }}>In-Content</option>
                                </select>
                                @error('placement')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select name="status" id="status" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                    <option value="active" {{ old('status', $ad->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="pending" {{ old('status', $ad->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="inactive" {{ old('status', $ad->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Cost Per Click -->
                            <div>
                                <label for="cost_per_click" class="block text-sm font-medium text-gray-700 mb-2">Cost Per Click</label>
                                <input type="number" name="cost_per_click" id="cost_per_click" step="0.01" min="0" 
                                       value="{{ old('cost_per_click', $ad->cost_per_click) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('cost_per_click')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Cost Per View -->
                            <div>
                                <label for="cost_per_view" class="block text-sm font-medium text-gray-700 mb-2">Cost Per View</label>
                                <input type="number" name="cost_per_view" id="cost_per_view" step="0.01" min="0" 
                                       value="{{ old('cost_per_view', $ad->cost_per_view) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('cost_per_view')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Start Date -->
                            <div>
                                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                                <input type="date" name="start_date" id="start_date" 
                                       value="{{ old('start_date', $ad->start_date ? $ad->start_date->format('Y-m-d') : '') }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('start_date')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- End Date -->
                            <div>
                                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                                <input type="date" name="end_date" id="end_date" 
                                       value="{{ old('end_date', $ad->end_date ? $ad->end_date->format('Y-m-d') : '') }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('end_date')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Advertiser Name -->
                            <div>
                                <label for="advertiser_name" class="block text-sm font-medium text-gray-700 mb-2">Advertiser Name</label>
                                <input type="text" name="advertiser_name" id="advertiser_name" 
                                       value="{{ old('advertiser_name', $ad->advertiser_name) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('advertiser_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Advertiser Email -->
                            <div>
                                <label for="advertiser_email" class="block text-sm font-medium text-gray-700 mb-2">Advertiser Email</label>
                                <input type="email" name="advertiser_email" id="advertiser_email" 
                                       value="{{ old('advertiser_email', $ad->advertiser_email) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('advertiser_email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Advertiser Phone -->
                            <div>
                                <label for="advertiser_phone" class="block text-sm font-medium text-gray-700 mb-2">Advertiser Phone</label>
                                <input type="text" name="advertiser_phone" id="advertiser_phone" 
                                       value="{{ old('advertiser_phone', $ad->advertiser_phone) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('advertiser_phone')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex justify-end space-x-4 mt-6">
                            <a href="{{ route('admin.ads.index') }}" 
                               class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition-colors duration-200">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors duration-200">
                                Update Ad
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

