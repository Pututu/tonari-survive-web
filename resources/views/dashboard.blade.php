<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tonari Survive Dashboard') }}
        </h2>
    </x-slot>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('status.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <label class="block font-bold mb-2">Condition:</label>
                    <div class="flex space-x-4 mb-4">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="radio" name="type" value="safe" class="form-radio text-green-500" checked>
                            <span class="text-green-600 font-bold">🟢 I am Safe</span>
                        </label>
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="radio" name="type" value="help" class="form-radio text-red-500">
                            <span class="text-red-600 font-bold">🔴 Need Help</span>
                        </label>
                    </div>

                    <label for="body" class="block font-bold mb-2">Status:</label>
                    <textarea 
                        name="body" 
                        class="w-full border-gray-300 rounded-md shadow-sm" 
                        rows="3"
                        placeholder="Is everyone safe?"
                        required></textarea>
                    
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">
                    
                    <div class="mt-4">
                        <button type="submit" id="submitBtn" disabled 
                            style="background-color: gray; color: white; padding: 10px 20px; border-radius: 5px; cursor: not-allowed;">
                            📍 Locating GPS...
                        </button>
                    </div>
                    
                    <div class="mt-4">
                        <label class="block font-bold mb-2">Evidence Photo:</label>
                        <input type="file" name="image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 mb-4"/>
                    </div>
                </form>

                <hr class="my-6">

                <h3 class="font-bold text-lg mb-4">Survivor Map</h3>

                <div class="flex space-x-2 mb-4 overflow-x-auto pb-2">
                    <a href="{{ route('dashboard') }}" 
                       class="px-4 py-2 rounded-full text-sm font-bold border whitespace-nowrap
                       {{ !request('filter') ? 'bg-gray-800 text-white' : 'bg-white text-gray-800' }}">
                       🌍 Show All
                    </a>

                    <a href="{{ route('dashboard', ['filter' => 'safe']) }}" 
                       class="px-4 py-2 rounded-full text-sm font-bold border border-green-500 whitespace-nowrap
                       {{ request('filter') == 'safe' ? 'bg-gray-800 text-white' : 'bg-white text-gray-800' }}">
                       🟢 Safe Only
                    </a>

                    <a href="{{ route('dashboard', ['filter' => 'help']) }}" 
                       class="px-4 py-2 rounded-full text-sm font-bold border border-red-500 whitespace-nowrap
                       {{ request('filter') == 'help' ? 'bg-gray-800 text-white' : 'bg-white text-gray-800' }}">
                       🔴 Help Only
                    </a>

                    <a href="{{ route('dashboard', ['filter' => 'mine']) }}" 
                       class="px-4 py-2 rounded-full text-sm font-bold border border-blue-500 whitespace-nowrap
                       {{ request('filter') == 'mine' ? 'bg-gray-800 text-white' : 'bg-white text-gray-800' }}">
                       👤 My Posts
                    </a>
                </div>
                <div id="map" style="height: 400px; width: 100%; border-radius: 10px; margin-bottom: 20px;"></div>

                <h3 class="font-bold text-lg mb-4">Recent Updates</h3>
                <div class="bg-gray-50 rounded-lg divide-y">
                    @foreach ($statuses as $status)
                        <div class="p-4">
                            <div class="flex justify-between items-center">
                                <div>
                                    <span class="font-bold text-gray-800">{{ $status->user->name }}</span>
                                    <span class="ml-2 text-sm">
                                        @if($status->type == 'safe')
                                            <span class="text-green-600 font-bold">🟢 Safe</span>
                                        @else
                                            <span class="text-red-600 font-bold">🔴 Need Help</span>
                                        @endif
                                    </span>
                                </div>
                                <small class="text-gray-500">{{ $status->created_at->diffForHumans() }}</small>

                                @if(auth()->id() === $status->user_id)
                                    <form action="{{ route('status.destroy', $status->id) }}" method="POST" class="inline ml-4" onsubmit="return confirm('Are you sure you want to delete this?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-bold">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                            
                            <p class="mt-2 text-gray-700">{{ $status->body }}</p>

                            @if($status->image)
                                <div class="mt-3">
                                    <img src="{{ asset('storage/' . $status->image) }}" class="rounded-lg shadow-md" style="max-height: 200px;">
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>

    <script>
        // --- A. GPS LOCATOR SCRIPT ---
        console.log("Requesting Geolocation...");
        
        // Browser က GPS ကို Support လုပ်မလုပ် စစ်မယ်
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    console.log("Location Found:", position.coords.latitude, position.coords.longitude);
                    
                    // Hidden Input တွေထဲကို Lat/Long ထည့်မယ်
                    document.getElementById('latitude').value = position.coords.latitude;
                    document.getElementById('longitude').value = position.coords.longitude;
                    
                    // Button ကို ပြန်ဖွင့်ပေးမယ်
                    var btn = document.getElementById('submitBtn');
                    if(btn) {
                        btn.disabled = false;
                        btn.innerHTML = "Post Status";
                        btn.style.backgroundColor = "black";
                        btn.style.cursor = "pointer";
                    }
                },
                function(error) {
                    console.error("GPS Error:", error.message);
                    var btn = document.getElementById('submitBtn');
                    if(btn) {
                        btn.innerHTML = "⚠️ GPS Error: " + error.message;
                        btn.style.backgroundColor = "red";
                    }
                }
            );
        } else {
            alert("Geolocation is not supported by this browser.");
        }

        // --- B. MAP SCRIPT ---
        var map = L.map('map').setView([34.7024, 135.4959], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        var greenIcon = new L.Icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
        });

        var redIcon = new L.Icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
        });

        // Loop Through Statuses (Safe JSON Encoding)
        var statuses = @json($statuses); // PHP Array ကို JS Array အဖြစ် ပြောင်းခြင်း

        statuses.forEach(function(status) {
            if(status.latitude && status.longitude) {
                var markerColor = status.type === 'safe' ? greenIcon : redIcon;
                
                // Popup Content တည်ဆောက်ခြင်း
                var popupContent = `<b>${status.user.name}</b><br>${status.body}`;
                
                if(status.image) {
                    popupContent += `<br><img src="/storage/${status.image}" style="width:100%; max-width:200px; margin-top:10px; border-radius:5px;">`;
                }

                L.marker([status.latitude, status.longitude], {icon: markerColor})
                 .addTo(map)
                 .bindPopup(popupContent);
            }
        });
    </script>
</x-app-layout>