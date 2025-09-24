<x-app-layout>
    <x-slot name="title">Edit Property</x-slot>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Edit Property</h1>
                    <p class="text-gray-600 mt-2">Update your property listing</p>
                </div>
                <a href="{{ route('dashboard.properties') }}" class="bg-gray-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-md hover:bg-gray-700 transition duration-200 text-center">
                    Back to Properties
                </a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <form action="{{ route('properties.update', $property) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Basic Information -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h3>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Property Title *</label>
                        <input type="text" name="title" value="{{ old('title', $property->title) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                        <textarea name="description" rows="4" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $property->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rent Amount (৳) *</label>
                        <input type="number" name="rent_amount" value="{{ old('rent_amount', $property->rent_amount) }}" required min="0" step="0.01"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('rent_amount')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Property Type *</label>
                        <select name="property_type" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Type</option>
                            <option value="apartment" {{ old('property_type', $property->property_type) == 'apartment' ? 'selected' : '' }}>Apartment</option>
                            <option value="house" {{ old('property_type', $property->property_type) == 'house' ? 'selected' : '' }}>House</option>
                            <option value="flat" {{ old('property_type', $property->property_type) == 'flat' ? 'selected' : '' }}>Flat</option>
                            <option value="duplex" {{ old('property_type', $property->property_type) == 'duplex' ? 'selected' : '' }}>Duplex</option>
                            <option value="villa" {{ old('property_type', $property->property_type) == 'villa' ? 'selected' : '' }}>Villa</option>
                        </select>
                        @error('property_type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Location Information -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 mt-6">Location Information</h3>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
                        <input type="text" name="location" value="{{ old('location', $property->location) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('location')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">City *</label>
                        <select name="city" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white">
                            <option value="">Select City</option>
                            
                            <!-- Dhaka Division -->
                            <optgroup label="Dhaka Division">
                                <option value="Dhaka" {{ old('city', $property->city) == 'Dhaka' ? 'selected' : '' }}>Dhaka</option>
                                <option value="Gazipur" {{ old('city', $property->city) == 'Gazipur' ? 'selected' : '' }}>Gazipur</option>
                                <option value="Narayanganj" {{ old('city', $property->city) == 'Narayanganj' ? 'selected' : '' }}>Narayanganj</option>
                                <option value="Tangail" {{ old('city', $property->city) == 'Tangail' ? 'selected' : '' }}>Tangail</option>
                                <option value="Kishoreganj" {{ old('city', $property->city) == 'Kishoreganj' ? 'selected' : '' }}>Kishoreganj</option>
                                <option value="Manikganj" {{ old('city', $property->city) == 'Manikganj' ? 'selected' : '' }}>Manikganj</option>
                                <option value="Munshiganj" {{ old('city', $property->city) == 'Munshiganj' ? 'selected' : '' }}>Munshiganj</option>
                                <option value="Narsingdi" {{ old('city', $property->city) == 'Narsingdi' ? 'selected' : '' }}>Narsingdi</option>
                                <option value="Rajbari" {{ old('city', $property->city) == 'Rajbari' ? 'selected' : '' }}>Rajbari</option>
                                <option value="Shariatpur" {{ old('city', $property->city) == 'Shariatpur' ? 'selected' : '' }}>Shariatpur</option>
                                <option value="Faridpur" {{ old('city', $property->city) == 'Faridpur' ? 'selected' : '' }}>Faridpur</option>
                                <option value="Gopalganj" {{ old('city', $property->city) == 'Gopalganj' ? 'selected' : '' }}>Gopalganj</option>
                                <option value="Madaripur" {{ old('city', $property->city) == 'Madaripur' ? 'selected' : '' }}>Madaripur</option>
                            </optgroup>
                            
                            <!-- Chittagong Division -->
                            <optgroup label="Chittagong Division">
                                <option value="Chittagong" {{ old('city', $property->city) == 'Chittagong' ? 'selected' : '' }}>Chittagong</option>
                                <option value="Cox's Bazar" {{ old('city', $property->city) == "Cox's Bazar" ? 'selected' : '' }}>Cox's Bazar</option>
                                <option value="Bandarban" {{ old('city', $property->city) == 'Bandarban' ? 'selected' : '' }}>Bandarban</option>
                                <option value="Rangamati" {{ old('city', $property->city) == 'Rangamati' ? 'selected' : '' }}>Rangamati</option>
                                <option value="Khagrachhari" {{ old('city', $property->city) == 'Khagrachhari' ? 'selected' : '' }}>Khagrachhari</option>
                                <option value="Feni" {{ old('city', $property->city) == 'Feni' ? 'selected' : '' }}>Feni</option>
                                <option value="Lakshmipur" {{ old('city', $property->city) == 'Lakshmipur' ? 'selected' : '' }}>Lakshmipur</option>
                                <option value="Noakhali" {{ old('city', $property->city) == 'Noakhali' ? 'selected' : '' }}>Noakhali</option>
                                <option value="Chandpur" {{ old('city', $property->city) == 'Chandpur' ? 'selected' : '' }}>Chandpur</option>
                                <option value="Comilla" {{ old('city', $property->city) == 'Comilla' ? 'selected' : '' }}>Comilla</option>
                                <option value="Brahmanbaria" {{ old('city', $property->city) == 'Brahmanbaria' ? 'selected' : '' }}>Brahmanbaria</option>
                            </optgroup>
                            
                            <!-- Sylhet Division -->
                            <optgroup label="Sylhet Division">
                                <option value="Sylhet" {{ old('city', $property->city) == 'Sylhet' ? 'selected' : '' }}>Sylhet</option>
                                <option value="Moulvibazar" {{ old('city', $property->city) == 'Moulvibazar' ? 'selected' : '' }}>Moulvibazar</option>
                                <option value="Habiganj" {{ old('city', $property->city) == 'Habiganj' ? 'selected' : '' }}>Habiganj</option>
                                <option value="Sunamganj" {{ old('city', $property->city) == 'Sunamganj' ? 'selected' : '' }}>Sunamganj</option>
                            </optgroup>
                            
                            <!-- Rajshahi Division -->
                            <optgroup label="Rajshahi Division">
                                <option value="Rajshahi" {{ old('city', $property->city) == 'Rajshahi' ? 'selected' : '' }}>Rajshahi</option>
                                <option value="Bogra" {{ old('city', $property->city) == 'Bogra' ? 'selected' : '' }}>Bogra</option>
                                <option value="Pabna" {{ old('city', $property->city) == 'Pabna' ? 'selected' : '' }}>Pabna</option>
                                <option value="Sirajganj" {{ old('city', $property->city) == 'Sirajganj' ? 'selected' : '' }}>Sirajganj</option>
                                <option value="Natore" {{ old('city', $property->city) == 'Natore' ? 'selected' : '' }}>Natore</option>
                                <option value="Naogaon" {{ old('city', $property->city) == 'Naogaon' ? 'selected' : '' }}>Naogaon</option>
                                <option value="Chapai Nawabganj" {{ old('city', $property->city) == 'Chapai Nawabganj' ? 'selected' : '' }}>Chapai Nawabganj</option>
                                <option value="Joypurhat" {{ old('city', $property->city) == 'Joypurhat' ? 'selected' : '' }}>Joypurhat</option>
                            </optgroup>
                            
                            <!-- Khulna Division -->
                            <optgroup label="Khulna Division">
                                <option value="Khulna" {{ old('city', $property->city) == 'Khulna' ? 'selected' : '' }}>Khulna</option>
                                <option value="Jessore" {{ old('city', $property->city) == 'Jessore' ? 'selected' : '' }}>Jessore</option>
                                <option value="Jhenaidah" {{ old('city', $property->city) == 'Jhenaidah' ? 'selected' : '' }}>Jhenaidah</option>
                                <option value="Magura" {{ old('city', $property->city) == 'Magura' ? 'selected' : '' }}>Magura</option>
                                <option value="Narail" {{ old('city', $property->city) == 'Narail' ? 'selected' : '' }}>Narail</option>
                                <option value="Bagerhat" {{ old('city', $property->city) == 'Bagerhat' ? 'selected' : '' }}>Bagerhat</option>
                                <option value="Satkhira" {{ old('city', $property->city) == 'Satkhira' ? 'selected' : '' }}>Satkhira</option>
                                <option value="Chuadanga" {{ old('city', $property->city) == 'Chuadanga' ? 'selected' : '' }}>Chuadanga</option>
                                <option value="Meherpur" {{ old('city', $property->city) == 'Meherpur' ? 'selected' : '' }}>Meherpur</option>
                                <option value="Kushtia" {{ old('city', $property->city) == 'Kushtia' ? 'selected' : '' }}>Kushtia</option>
                            </optgroup>
                            
                            <!-- Barisal Division -->
                            <optgroup label="Barisal Division">
                                <option value="Barisal" {{ old('city', $property->city) == 'Barisal' ? 'selected' : '' }}>Barisal</option>
                                <option value="Bhola" {{ old('city', $property->city) == 'Bhola' ? 'selected' : '' }}>Bhola</option>
                                <option value="Patuakhali" {{ old('city', $property->city) == 'Patuakhali' ? 'selected' : '' }}>Patuakhali</option>
                                <option value="Pirojpur" {{ old('city', $property->city) == 'Pirojpur' ? 'selected' : '' }}>Pirojpur</option>
                                <option value="Barguna" {{ old('city', $property->city) == 'Barguna' ? 'selected' : '' }}>Barguna</option>
                                <option value="Jhalokati" {{ old('city', $property->city) == 'Jhalokati' ? 'selected' : '' }}>Jhalokati</option>
                            </optgroup>
                            
                            <!-- Rangpur Division -->
                            <optgroup label="Rangpur Division">
                                <option value="Rangpur" {{ old('city', $property->city) == 'Rangpur' ? 'selected' : '' }}>Rangpur</option>
                                <option value="Dinajpur" {{ old('city', $property->city) == 'Dinajpur' ? 'selected' : '' }}>Dinajpur</option>
                                <option value="Gaibandha" {{ old('city', $property->city) == 'Gaibandha' ? 'selected' : '' }}>Gaibandha</option>
                                <option value="Kurigram" {{ old('city', $property->city) == 'Kurigram' ? 'selected' : '' }}>Kurigram</option>
                                <option value="Lalmonirhat" {{ old('city', $property->city) == 'Lalmonirhat' ? 'selected' : '' }}>Lalmonirhat</option>
                                <option value="Nilphamari" {{ old('city', $property->city) == 'Nilphamari' ? 'selected' : '' }}>Nilphamari</option>
                                <option value="Panchagarh" {{ old('city', $property->city) == 'Panchagarh' ? 'selected' : '' }}>Panchagarh</option>
                                <option value="Thakurgaon" {{ old('city', $property->city) == 'Thakurgaon' ? 'selected' : '' }}>Thakurgaon</option>
                            </optgroup>
                            
                            <!-- Mymensingh Division -->
                            <optgroup label="Mymensingh Division">
                                <option value="Mymensingh" {{ old('city', $property->city) == 'Mymensingh' ? 'selected' : '' }}>Mymensingh</option>
                                <option value="Jamalpur" {{ old('city', $property->city) == 'Jamalpur' ? 'selected' : '' }}>Jamalpur</option>
                                <option value="Netrokona" {{ old('city', $property->city) == 'Netrokona' ? 'selected' : '' }}>Netrokona</option>
                                <option value="Sherpur" {{ old('city', $property->city) == 'Sherpur' ? 'selected' : '' }}>Sherpur</option>
                            </optgroup>
                        </select>
                        @error('city')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Area *</label>
                        <input type="text" name="area" value="{{ old('area', $property->area) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('area')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Address *</label>
                        <input type="text" name="address" value="{{ old('address', $property->address) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Property Details -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 mt-6">Property Details</h3>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bedrooms *</label>
                        <input type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" required min="1"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('bedrooms')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bathrooms *</label>
                        <input type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" required min="1"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('bathrooms')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Balconies</label>
                        <input type="number" name="balconies" value="{{ old('balconies', $property->balconies) }}" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('balconies')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Size (sq ft)</label>
                        <input type="number" name="size_sqft" value="{{ old('size_sqft', $property->size_sqft) }}" min="0" step="0.01"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('size_sqft')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Floor Number</label>
                        <input type="text" name="floor_number" value="{{ old('floor_number', $property->floor_number) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('floor_number')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Total Floors</label>
                        <input type="text" name="total_floors" value="{{ old('total_floors', $property->total_floors) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('total_floors')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Features -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 mt-6">Features</h3>
                    </div>
                    
                    <div class="md:col-span-2">
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_furnished" value="1" {{ old('is_furnished', $property->is_furnished) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Furnished</span>
                            </label>
                            
                            <label class="flex items-center">
                                <input type="checkbox" name="has_parking" value="1" {{ old('has_parking', $property->has_parking) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Parking</span>
                            </label>
                            
                            <label class="flex items-center">
                                <input type="checkbox" name="has_elevator" value="1" {{ old('has_elevator', $property->has_elevator) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Elevator</span>
                            </label>
                            
                            <label class="flex items-center">
                                <input type="checkbox" name="has_generator" value="1" {{ old('has_generator', $property->has_generator) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Generator</span>
                            </label>
                            
                            <label class="flex items-center">
                                <input type="checkbox" name="has_security" value="1" {{ old('has_security', $property->has_security) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Security</span>
                            </label>
                            
                            <label class="flex items-center">
                                <input type="checkbox" name="has_swimming_pool" value="1" {{ old('has_swimming_pool', $property->has_swimming_pool) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Swimming Pool</span>
                            </label>
                            
                            <label class="flex items-center">
                                <input type="checkbox" name="has_gym" value="1" {{ old('has_gym', $property->has_gym) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Gym</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Amenities -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Amenities (one per line)</label>
                        <textarea name="amenities" rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Air Conditioning&#10;WiFi&#10;Balcony&#10;Garden">{{ old('amenities', is_array($property->amenities) ? implode("\n", $property->amenities) : $property->amenities) }}</textarea>
                        @error('amenities')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Images -->
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 mt-6">Images</h3>
                        
                        <!-- Current Images -->
                        @if($property->images && count($property->images) > 0)
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Current Images</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                    @foreach($property->images as $index => $image)
                                        <div class="relative group">
                                            <img src="{{ Storage::url($image) }}" alt="Property Image" class="w-full h-32 object-cover rounded-lg">
                                            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity duration-200 rounded-lg flex items-center justify-center">
                                                <button type="button" onclick="removeImage({{ $index }})" class="bg-red-600 text-white px-3 py-1 rounded-md text-sm hover:bg-red-700 transition-colors">
                                                    Remove
                                                </button>
                                            </div>
                                            <input type="hidden" name="existing_images[]" value="{{ $image }}" id="existing_image_{{ $index }}">
                                        </div>
                                    @endforeach
                                </div>
                                <p class="text-sm text-gray-500 mt-2">Hover over images to remove them</p>
                            </div>
                        @endif
                        
                        <label class="block text-sm font-medium text-gray-700 mb-2">Add New Images</label>
                        <input type="file" name="images[]" multiple accept="image/*"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-sm text-gray-500 mt-1">You can select multiple images. Max size: 2MB per image.</p>
                        @error('images.*')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4 mt-8">
                    <a href="{{ route('dashboard.properties') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400 transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                        Update Property
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function removeImage(index) {
            if (confirm('Are you sure you want to remove this image?')) {
                const imageContainer = document.querySelector(`input[name="existing_images[]"][id="existing_image_${index}"]`).parentElement;
                imageContainer.remove();
            }
        }
    </script>
</x-app-layout>
