<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Ad') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <form action="{{ route('dashboard.ads.update', $ad) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Ad Information -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Ad Information</h3>
                            
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label for="title" class="block text-sm font-medium text-gray-700">Title *</label>
                                    <input type="text" name="title" id="title" required
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                           value="{{ old('title', $ad->title) }}">
                                    @error('title')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="content" class="block text-sm font-medium text-gray-700">Content</label>
                                    <textarea name="content" id="content" rows="3"
                                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                              placeholder="Ad description or content...">{{ old('content', $ad->content) }}</textarea>
                                    @error('content')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="image_url" class="block text-sm font-medium text-gray-700">Image URL</label>
                                    <input type="url" name="image_url" id="image_url"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                           placeholder="https://example.com/image.jpg"
                                           value="{{ old('image_url', $ad->image_url) }}">
                                    @error('image_url')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="link_url" class="block text-sm font-medium text-gray-700">Link URL</label>
                                    <input type="url" name="link_url" id="link_url"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                           placeholder="https://example.com"
                                           value="{{ old('link_url', $ad->link_url) }}">
                                    @error('link_url')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Display Settings -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Display Settings</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="placement" class="block text-sm font-medium text-gray-700">Placement *</label>
                                    <select name="placement" id="placement" required
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                        <option value="">Select placement</option>
                                        <option value="banner" {{ old('placement', $ad->placement) === 'banner' ? 'selected' : '' }}>Banner (Top of page)</option>
                                        <option value="sidebar" {{ old('placement', $ad->placement) === 'sidebar' ? 'selected' : '' }}>Sidebar</option>
                                        <option value="in-content" {{ old('placement', $ad->placement) === 'in-content' ? 'selected' : '' }}>In Content</option>
                                        <option value="footer" {{ old('placement', $ad->placement) === 'footer' ? 'selected' : '' }}>Footer</option>
                                    </select>
                                    @error('placement')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="size" class="block text-sm font-medium text-gray-700">Size *</label>
                                    <select name="size" id="size" required
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                        <option value="">Select size</option>
                                        <option value="small" {{ old('size', $ad->size) === 'small' ? 'selected' : '' }}>Small</option>
                                        <option value="medium" {{ old('size', $ad->size) === 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="large" {{ old('size', $ad->size) === 'large' ? 'selected' : '' }}>Large</option>
                                    </select>
                                    @error('size')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="display_order" class="block text-sm font-medium text-gray-700">Display Order</label>
                                    <input type="number" name="display_order" id="display_order" min="0"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                           value="{{ old('display_order', $ad->display_order) }}">
                                    <p class="mt-1 text-sm text-gray-500">Lower numbers appear first</p>
                                    @error('display_order')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="is_active" id="is_active" value="1"
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                           {{ old('is_active', $ad->is_active) ? 'checked' : '' }}>
                                    <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                        Active (display this ad)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule -->
                        <div class="pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Schedule (Optional)</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="starts_at" class="block text-sm font-medium text-gray-700">Start Date & Time</label>
                                    <input type="datetime-local" name="starts_at" id="starts_at"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                           value="{{ old('starts_at', $ad->starts_at ? $ad->starts_at->format('Y-m-d\TH:i') : '') }}">
                                    <p class="mt-1 text-sm text-gray-500">Leave empty to start immediately</p>
                                    @error('starts_at')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="ends_at" class="block text-sm font-medium text-gray-700">End Date & Time</label>
                                    <input type="datetime-local" name="ends_at" id="ends_at"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                           value="{{ old('ends_at', $ad->ends_at ? $ad->ends_at->format('Y-m-d\TH:i') : '') }}">
                                    <p class="mt-1 text-sm text-gray-500">Leave empty for no end date</p>
                                    @error('ends_at')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Statistics -->
                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Statistics</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="text-sm font-medium text-gray-500">Total Views</div>
                                    <div class="text-2xl font-bold text-gray-900">{{ number_format($ad->view_count) }}</div>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="text-sm font-medium text-gray-500">Total Clicks</div>
                                    <div class="text-2xl font-bold text-gray-900">{{ number_format($ad->click_count) }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('dashboard.ads') }}" 
                               class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Cancel
                            </a>
                            <button type="submit"
                                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Update Ad
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
