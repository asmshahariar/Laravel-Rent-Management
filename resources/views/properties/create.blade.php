<x-app-layout>
    <x-slot name="title">Add New Property</x-slot>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Add New Property</h1>
                    <p class="text-gray-600 mt-2">List your property for rent</p>
                </div>
                <a href="{{ route('dashboard.properties') }}" class="bg-gray-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-md hover:bg-gray-700 transition duration-200 text-center">
                    Back to Properties
                </a>
            </div>
        </div>

        <!-- Property Limit Warning for Free Users -->
        @if(Auth::user()->isFree() && Auth::user()->isOwner())
            <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <div class="flex-1">
                        <h4 class="text-sm font-medium text-yellow-800">Free Plan Limit</h4>
                        <p class="text-sm text-yellow-700">
                            You can list up to 2 active properties on the free plan. 
                            You currently have {{ Auth::user()->properties()->where('status', 'approved')->where('is_available', true)->count() }} active properties.
                            @if(Auth::user()->remaining_property_slots > 0)
                                {{ Auth::user()->remaining_property_slots }} slots remaining.
                            @else
                                <strong>You've reached your limit!</strong>
                            @endif
                        </p>
                    </div>
                    <div class="ml-4">
                        <a href="{{ route('subscriptions.index') }}" class="text-sm bg-yellow-600 text-white px-3 py-1 rounded-md hover:bg-yellow-700 transition duration-200">
                            Upgrade to Pro
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <!-- Basic Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Basic Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Property Title *</label>
                        <input type="text" id="title" name="title" required value="{{ old('title') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                        <textarea id="description" name="description" rows="4" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="rent_amount" class="block text-sm font-medium text-gray-700 mb-2">Monthly Rent (৳) *</label>
                        <input type="number" id="rent_amount" name="rent_amount" required value="{{ old('rent_amount') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('rent_amount')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="property_type" class="block text-sm font-medium text-gray-700 mb-2">Property Type *</label>
                        <select id="property_type" name="property_type" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                            <option value="">Select Type</option>
                            <option value="apartment" {{ old('property_type') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                            <option value="house" {{ old('property_type') == 'house' ? 'selected' : '' }}>House</option>
                            <option value="flat" {{ old('property_type') == 'flat' ? 'selected' : '' }}>Flat</option>
                            <option value="duplex" {{ old('property_type') == 'duplex' ? 'selected' : '' }}>Duplex</option>
                            <option value="villa" {{ old('property_type') == 'villa' ? 'selected' : '' }}>Villa</option>
                        </select>
                        @error('property_type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Location Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Location Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
                        <input type="text" id="location" name="location" required value="{{ old('location') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('location')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-700 mb-2">City *</label>
                        <select id="city" name="city" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                            <option value="">Select City</option>
                            
                            <!-- Dhaka Division -->
                            <optgroup label="Dhaka Division">
                                <option value="Dhaka" {{ old('city') == 'Dhaka' ? 'selected' : '' }}>Dhaka</option>
                                <option value="Gazipur" {{ old('city') == 'Gazipur' ? 'selected' : '' }}>Gazipur</option>
                                <option value="Narayanganj" {{ old('city') == 'Narayanganj' ? 'selected' : '' }}>Narayanganj</option>
                                <option value="Tangail" {{ old('city') == 'Tangail' ? 'selected' : '' }}>Tangail</option>
                                <option value="Kishoreganj" {{ old('city') == 'Kishoreganj' ? 'selected' : '' }}>Kishoreganj</option>
                                <option value="Manikganj" {{ old('city') == 'Manikganj' ? 'selected' : '' }}>Manikganj</option>
                                <option value="Munshiganj" {{ old('city') == 'Munshiganj' ? 'selected' : '' }}>Munshiganj</option>
                                <option value="Narsingdi" {{ old('city') == 'Narsingdi' ? 'selected' : '' }}>Narsingdi</option>
                                <option value="Rajbari" {{ old('city') == 'Rajbari' ? 'selected' : '' }}>Rajbari</option>
                                <option value="Shariatpur" {{ old('city') == 'Shariatpur' ? 'selected' : '' }}>Shariatpur</option>
                                <option value="Faridpur" {{ old('city') == 'Faridpur' ? 'selected' : '' }}>Faridpur</option>
                                <option value="Gopalganj" {{ old('city') == 'Gopalganj' ? 'selected' : '' }}>Gopalganj</option>
                                <option value="Madaripur" {{ old('city') == 'Madaripur' ? 'selected' : '' }}>Madaripur</option>
                            </optgroup>
                            
                            <!-- Chittagong Division -->
                            <optgroup label="Chittagong Division">
                                <option value="Chittagong" {{ old('city') == 'Chittagong' ? 'selected' : '' }}>Chittagong</option>
                                <option value="Cox's Bazar" {{ old('city') == "Cox's Bazar" ? 'selected' : '' }}>Cox's Bazar</option>
                                <option value="Bandarban" {{ old('city') == 'Bandarban' ? 'selected' : '' }}>Bandarban</option>
                                <option value="Rangamati" {{ old('city') == 'Rangamati' ? 'selected' : '' }}>Rangamati</option>
                                <option value="Khagrachhari" {{ old('city') == 'Khagrachhari' ? 'selected' : '' }}>Khagrachhari</option>
                                <option value="Feni" {{ old('city') == 'Feni' ? 'selected' : '' }}>Feni</option>
                                <option value="Lakshmipur" {{ old('city') == 'Lakshmipur' ? 'selected' : '' }}>Lakshmipur</option>
                                <option value="Noakhali" {{ old('city') == 'Noakhali' ? 'selected' : '' }}>Noakhali</option>
                                <option value="Chandpur" {{ old('city') == 'Chandpur' ? 'selected' : '' }}>Chandpur</option>
                                <option value="Comilla" {{ old('city') == 'Comilla' ? 'selected' : '' }}>Comilla</option>
                                <option value="Brahmanbaria" {{ old('city') == 'Brahmanbaria' ? 'selected' : '' }}>Brahmanbaria</option>
                            </optgroup>
                            
                            <!-- Sylhet Division -->
                            <optgroup label="Sylhet Division">
                                <option value="Sylhet" {{ old('city', 'Sylhet') == 'Sylhet' ? 'selected' : '' }}>Sylhet</option>
                                <option value="Moulvibazar" {{ old('city') == 'Moulvibazar' ? 'selected' : '' }}>Moulvibazar</option>
                                <option value="Habiganj" {{ old('city') == 'Habiganj' ? 'selected' : '' }}>Habiganj</option>
                                <option value="Sunamganj" {{ old('city') == 'Sunamganj' ? 'selected' : '' }}>Sunamganj</option>
                            </optgroup>
                            
                            <!-- Rajshahi Division -->
                            <optgroup label="Rajshahi Division">
                                <option value="Rajshahi" {{ old('city') == 'Rajshahi' ? 'selected' : '' }}>Rajshahi</option>
                                <option value="Bogra" {{ old('city') == 'Bogra' ? 'selected' : '' }}>Bogra</option>
                                <option value="Pabna" {{ old('city') == 'Pabna' ? 'selected' : '' }}>Pabna</option>
                                <option value="Sirajganj" {{ old('city') == 'Sirajganj' ? 'selected' : '' }}>Sirajganj</option>
                                <option value="Natore" {{ old('city') == 'Natore' ? 'selected' : '' }}>Natore</option>
                                <option value="Naogaon" {{ old('city') == 'Naogaon' ? 'selected' : '' }}>Naogaon</option>
                                <option value="Chapai Nawabganj" {{ old('city') == 'Chapai Nawabganj' ? 'selected' : '' }}>Chapai Nawabganj</option>
                                <option value="Joypurhat" {{ old('city') == 'Joypurhat' ? 'selected' : '' }}>Joypurhat</option>
                            </optgroup>
                            
                            <!-- Khulna Division -->
                            <optgroup label="Khulna Division">
                                <option value="Khulna" {{ old('city') == 'Khulna' ? 'selected' : '' }}>Khulna</option>
                                <option value="Jessore" {{ old('city') == 'Jessore' ? 'selected' : '' }}>Jessore</option>
                                <option value="Jhenaidah" {{ old('city') == 'Jhenaidah' ? 'selected' : '' }}>Jhenaidah</option>
                                <option value="Magura" {{ old('city') == 'Magura' ? 'selected' : '' }}>Magura</option>
                                <option value="Narail" {{ old('city') == 'Narail' ? 'selected' : '' }}>Narail</option>
                                <option value="Bagerhat" {{ old('city') == 'Bagerhat' ? 'selected' : '' }}>Bagerhat</option>
                                <option value="Satkhira" {{ old('city') == 'Satkhira' ? 'selected' : '' }}>Satkhira</option>
                                <option value="Chuadanga" {{ old('city') == 'Chuadanga' ? 'selected' : '' }}>Chuadanga</option>
                                <option value="Meherpur" {{ old('city') == 'Meherpur' ? 'selected' : '' }}>Meherpur</option>
                                <option value="Kushtia" {{ old('city') == 'Kushtia' ? 'selected' : '' }}>Kushtia</option>
                            </optgroup>
                            
                            <!-- Barisal Division -->
                            <optgroup label="Barisal Division">
                                <option value="Barisal" {{ old('city') == 'Barisal' ? 'selected' : '' }}>Barisal</option>
                                <option value="Bhola" {{ old('city') == 'Bhola' ? 'selected' : '' }}>Bhola</option>
                                <option value="Patuakhali" {{ old('city') == 'Patuakhali' ? 'selected' : '' }}>Patuakhali</option>
                                <option value="Pirojpur" {{ old('city') == 'Pirojpur' ? 'selected' : '' }}>Pirojpur</option>
                                <option value="Barguna" {{ old('city') == 'Barguna' ? 'selected' : '' }}>Barguna</option>
                                <option value="Jhalokati" {{ old('city') == 'Jhalokati' ? 'selected' : '' }}>Jhalokati</option>
                            </optgroup>
                            
                            <!-- Rangpur Division -->
                            <optgroup label="Rangpur Division">
                                <option value="Rangpur" {{ old('city') == 'Rangpur' ? 'selected' : '' }}>Rangpur</option>
                                <option value="Dinajpur" {{ old('city') == 'Dinajpur' ? 'selected' : '' }}>Dinajpur</option>
                                <option value="Gaibandha" {{ old('city') == 'Gaibandha' ? 'selected' : '' }}>Gaibandha</option>
                                <option value="Kurigram" {{ old('city') == 'Kurigram' ? 'selected' : '' }}>Kurigram</option>
                                <option value="Lalmonirhat" {{ old('city') == 'Lalmonirhat' ? 'selected' : '' }}>Lalmonirhat</option>
                                <option value="Nilphamari" {{ old('city') == 'Nilphamari' ? 'selected' : '' }}>Nilphamari</option>
                                <option value="Panchagarh" {{ old('city') == 'Panchagarh' ? 'selected' : '' }}>Panchagarh</option>
                                <option value="Thakurgaon" {{ old('city') == 'Thakurgaon' ? 'selected' : '' }}>Thakurgaon</option>
                            </optgroup>
                            
                            <!-- Mymensingh Division -->
                            <optgroup label="Mymensingh Division">
                                <option value="Mymensingh" {{ old('city') == 'Mymensingh' ? 'selected' : '' }}>Mymensingh</option>
                                <option value="Jamalpur" {{ old('city') == 'Jamalpur' ? 'selected' : '' }}>Jamalpur</option>
                                <option value="Netrokona" {{ old('city') == 'Netrokona' ? 'selected' : '' }}>Netrokona</option>
                                <option value="Sherpur" {{ old('city') == 'Sherpur' ? 'selected' : '' }}>Sherpur</option>
                            </optgroup>
                        </select>
                        @error('city')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="area" class="block text-sm font-medium text-gray-700 mb-2">Area *</label>
                        <input type="text" id="area" name="area" required value="{{ old('area') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('area')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Full Address *</label>
                        <textarea id="address" name="address" rows="2" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Property Details -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Property Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="bedrooms" class="block text-sm font-medium text-gray-700 mb-2">Bedrooms *</label>
                        <input type="number" id="bedrooms" name="bedrooms" required min="1" value="{{ old('bedrooms') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('bedrooms')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="bathrooms" class="block text-sm font-medium text-gray-700 mb-2">Bathrooms *</label>
                        <input type="number" id="bathrooms" name="bathrooms" required min="1" value="{{ old('bathrooms') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('bathrooms')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="balconies" class="block text-sm font-medium text-gray-700 mb-2">Balconies</label>
                        <input type="number" id="balconies" name="balconies" min="0" value="{{ old('balconies', 0) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('balconies')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="size_sqft" class="block text-sm font-medium text-gray-700 mb-2">Size (sq ft)</label>
                        <input type="number" id="size_sqft" name="size_sqft" min="0" value="{{ old('size_sqft') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('size_sqft')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="floor_number" class="block text-sm font-medium text-gray-700 mb-2">Floor Number</label>
                        <input type="text" id="floor_number" name="floor_number" value="{{ old('floor_number') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('floor_number')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="total_floors" class="block text-sm font-medium text-gray-700 mb-2">Total Floors</label>
                        <input type="text" id="total_floors" name="total_floors" value="{{ old('total_floors') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('total_floors')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Features -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Features</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_furnished" value="1" {{ old('is_furnished') ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Furnished</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="has_parking" value="1" {{ old('has_parking') ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Parking Available</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="has_elevator" value="1" {{ old('has_elevator') ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Elevator</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="has_generator" value="1" {{ old('has_generator') ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Generator</span>
                        </label>
                    </div>
                    <div class="space-y-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="has_security" value="1" {{ old('has_security') ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Security</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="has_swimming_pool" value="1" {{ old('has_swimming_pool') ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Swimming Pool</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="has_gym" value="1" {{ old('has_gym') ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Gym</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Images -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Property Images</h2>
                <div>
                    <label for="images" class="block text-sm font-medium text-gray-700 mb-2">Upload Images</label>
                    <input type="file" id="images" name="images[]" multiple accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-sm text-gray-500 mt-1">You can upload multiple images. Maximum 5MB per image.</p>
                    @error('images.*')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Amenities -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Amenities</h2>
                <div>
                    <label for="amenities" class="block text-sm font-medium text-gray-700 mb-2">Add Amenities (one per line)</label>
                    <textarea id="amenities" name="amenities" rows="4"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="e.g., Air Conditioning, WiFi, Cable TV, etc.">{{ old('amenities') }}</textarea>
                    <p class="text-sm text-gray-500 mt-1">Enter each amenity on a new line.</p>
                    @error('amenities')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('dashboard.properties') }}" class="bg-gray-600 text-white px-6 py-3 rounded-md hover:bg-gray-700 transition duration-200">
                    Cancel
                </a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition duration-200">
                    Add Property
                </button>
            </div>
        </form>
    </div>
</x-app-layout>