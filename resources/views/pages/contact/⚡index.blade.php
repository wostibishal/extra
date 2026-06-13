<?php

use App\Mail\Program;
use App\Models\Cms;
use App\Models\coaching_programs;
use App\Models\common_question;
use App\Models\registrations;
use App\Models\special;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\Attributes\Validate;

new class extends Component
{
    public $lat = 27.671620711420136;
    public $lng = 85.34144456450271;
    public $cmsSections;
    public $questions;
    #[Validate('required')]
    public $fullName;
    #[Validate('required|email')]
    public $emailAddress;
    #[Validate('required')]
    public $phone;
    #[Validate('required')]
    public $message;
    public $coaching_program_id;
    public $specials_id;
    public $game;
    public $specials;

    public function mount($id = null)
    {
        $this->cmsSections = Cms::all()->keyBy('type');
        $this->questions = common_question::limit(3)->latest()->get();
        $this->game = coaching_programs::all();
        $this->specials = special::where('is_completed', false)->get();
        if ($id) {
            $this->coaching_program_id = $id;
        }
    }

    public function reloadData()
    {
        $this->cmsSections = Cms::all()->keyBy('type');
        $this->questions = common_question::limit(3)->latest()->get();
        $this->game = coaching_programs::all();
        $this->specials = special::where('is_completed', false)->get();
    }

    public function save()
    {
        $this->validate();
        try {
            registrations::create([
                'full_name' => $this->fullName,
                'email' => $this->emailAddress,
                'phone' => $this->phone,
                'coaching_program_id' => $this->coaching_program_id,
                'message' => $this->message,
            ]);
            Mail::to('kumarbipin38@gmail.com')
                ->send(
                    new Program(
                        $this->fullName,
                        $this->message,
                        $this->emailAddress,
                        $this->phone,
                        $this->coaching_program_id
                    )
                );
            session()->flash('message', ' registration successfully.');
        } catch (\Throwable $th) {
            dd($th);
        }
        $this->reset([
            'fullName',
            'emailAddress',
            'phone',
            'message',
            'coaching_program_id',
        ]);
        $this->reloadData();
    }
};
?>

<div class="flex flex-col pt-18">
    @if(session()->has('message'))
    <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 border border-green-300 rounded-lg">
        {{ session('message') }}
    </div>
    @endif
    <div class="md:p-20 p-4 bg-[#233144]">
        <h1 class="text-6xl text-center text-[#FFDCC5]">{{$cmsSections['contact_banner']->title ?? ''}}</h1>
        <p class="text-2xl text-center text-[#D5E3FC]">{{$cmsSections['contact_banner']->description ?? ''}}</p>
    </div>

    <div class="flex flex-col md:flex-row gap-4  md:p-25">
        <div class="flex flex-col p-10 gap-3">
            <h1 class="text-[#233144] text-4xl">{{$cmsSections['get_in_touch']->title ?? ''}}</h1>
            <p class="text-2xl">{{$cmsSections['get_in_touch']->description ?? ''}}</p>
            <div class="flex flex-row p-4 gap-4 bg-[#EFF4FF] rounded-2xl border border-[#8973641A]">
                <img src="{{asset('storage/'.($cmsSections['visit_us']->image->image ?? ''))}}" alt="" class="size-10 bg-amber-600 rounded-xl p-2">
                <div>
                    <h3>{{$cmsSections['visit_us']->title ?? ''}}</h3>
                    <p>{{$cmsSections['visit_us']->description ?? ''}}</p>
                </div>
            </div>
            <div class="flex flex-row p-4 gap-4 bg-[#EFF4FF] rounded-2xl border border-[#8973641A]">
                <img src="{{asset('storage/'.($cmsSections['call_us']->image->image ?? ''))}}" alt="" class="size-10 bg-amber-600 rounded-xl p-2">
                <div>
                    <h3>{{$cmsSections['call_us']->title ?? ''}}</h3>
                    <p>{{$cmsSections['call_us']->description ?? ''}}</p>
                </div>
            </div>
            <div class="text-2xl">
                <h1>{{$cmsSections['follow_us']->description ?? ''}}</h1>
                <div class="flex flex-row gap-2">
                    @forelse($cmsSections['follow_us']->images ?? [] as $img)
                    <img src="{{asset('storage/'.$img->image)}}" alt="" class="size-15 border rounded-full bg-[#233144] p-3">
                    @empty
                    <p>no icon</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="bg-accent-foreground rounded-xl border border-[#e3e4eaf4] p-10" id="join-now">
            <form wire:submit="save" class="space-y-5">
                <div class=" flex flex-col md:flex-row gap-5">
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Full Name</label>
                        <input type="text" wire:model="fullName" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('fullName')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                        <input type="text" wire:model="emailAddress" placeholder="jon@mail.com" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('emailAddress')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="flex-row gap-5">
                    <div class="w-full md:w-50">
                        <label class="block mb-1 text-sm font-medium text-gray-700">phone</label>
                        <input wire:model="phone" rows="4" placeholder="+977" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        @error('phone')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                    </div>
                    <div class="pt-6">
                        <select
                            wire:model="coaching_program_id"
                            class="w-50 h-10 rounded-xl border border-gray-300 px-2 py-2
                    focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Select Program --</option>
                            @foreach($specials as $special)
                            <option value="{{ $special->id }}">
                                {{ $special->title }}
                            </option>
                            @endforeach

                            @foreach($game as $program)
                            <option value="{{ $program->id }}">
                                {{ $program->title }}
                            </option>
                            @endforeach
                        </select>

                        @error('coaching_program_id')
                        <span class="text-red-500 text-sm">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Your Message</label>
                    <textarea
                        wire:model="message"
                        rows="5"
                        placeholder="Write program details..."
                        class="w-full rounded-2xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500"></textarea>
                    @error('message')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="w-full bg-[#233144] hover:bg-blue-700 text-white py-2.5 rounded-lg font-medium transition">Send Massage</button>
            </form>
        </div>

    </div>

    <div>
        <div class=" p-4 md:p-12">
            <div wire:ignore id="map" class="h-100 w-full rounded-2xl "></div>

            @push('scripts')
            <!-- Inline Bootstrap Loader for Google Maps -->
            <script>
                (g => {
                    var h, a, k, p = "The Google Maps JavaScript API",
                        c = "google",
                        l = "importLibrary",
                        q = "__ib__",
                        m = document,
                        b = window;
                    b = b[c] || (b[c] = {});
                    var d = b.maps || (b.maps = {}),
                        r = new Set,
                        e = new URLSearchParams,
                        u = () => h || (h = new Promise(async (f, n) => {
                            await (a = m.createElement("script"));
                            e.set("libraries", [...r] + "");
                            for (k in g) e.set(k.replace(/[A-Z]/g, t => "_" + t.toLowerCase()), g[k]);
                            e.set("callback", c + ".maps." + q);
                            a.src = `https://maps.${c}apis.com/maps/api/js?` + e;
                            d[q] = f;
                            a.onerror = () => h = n(Error(p + " could not load."));
                            a.nonce = m.querySelector("script[nonce]")?.nonce || "";
                            m.head.append(a)
                        }));
                    d[l] ? console.warn(p + " only loads once. Ignoring:", g) : d[l] = (f, ...n) => r.add(f) && u().then(() => d[l](f, ...n))
                })({
                    key: "{{ env('GOOGLE_MAPS_API_KEY') }}",
                    v: "beta"
                });
            </script>

            <script>
                let map;
                let userMarker;

                async function initMap() {

                    const mapElement = document.getElementById("map");

                    if (!mapElement) return;

                    const {
                        Map
                    } = await google.maps.importLibrary("maps");

                    const location = {
                        lat: @js($lat),
                        lng: @js($lng)
                    };

                    map = new Map(mapElement, {
                        zoom: 12,
                        center: location,
                        mapId: "DEMO_MAP_ID",
                    });

                    // Main marker
                    new google.maps.Marker({
                        map,
                        position: location,
                        title: "Office Location"
                    });

                    // User current location
                    if (navigator.geolocation) {

                        navigator.geolocation.getCurrentPosition(
                            (position) => {

                                const userLocation = {
                                    lat: position.coords.latitude,
                                    lng: position.coords.longitude
                                };

                                // User marker
                                userMarker = new google.maps.Marker({
                                    map,
                                    position: userLocation,
                                    title: "Your Location",
                                    icon: {
                                        path: google.maps.SymbolPath.CIRCLE,
                                        scale: 10,
                                        fillColor: "#4285F4",
                                        fillOpacity: 1,
                                        strokeColor: "#ffffff",
                                        strokeWeight: 2,
                                    }
                                });

                                // Optional: auto fit both markers
                                const bounds = new google.maps.LatLngBounds();

                                bounds.extend(location);
                                bounds.extend(userLocation);

                                map.fitBounds(bounds);
                            },

                            (error) => {
                                console.log("Geolocation error:", error);
                            }
                        );
                    }
                }

                // Initial load
                document.addEventListener('DOMContentLoaded', () => {
                    initMap();
                });

                // Livewire navigate
                document.addEventListener('livewire:navigated', () => {

                    setTimeout(() => {
                        initMap();
                    }, 100);

                });
            </script>
            @endpush
        </div>
    </div>

    <div id="f-a-q" class="flex flex-col gap-8 justify-center items-center md:p-20">
        <div class="flex flex-col gap-4">
            <h1 class="text-6xl text-[#233144] font-bold">{{$cmsSections['common_question']->title ?? ''}}</h1>
            <p class="text-2xl text-[#233144]">{{$cmsSections['common_question']->description ?? ''}}</p>
        </div>

        <div class="flex flex-col gap-4 ">
            @forelse($questions as $que)
            <div class="flex flex-col gap-4 bg-[#FFFFFF] p-6 rounded-xl border border-[#8973641A]">
                <h1>{{$que->question ?? ''}}</h1>
                <p>{{$que->ans ?? ''}}</p>
            </div>
            @empty
            <p>No common question yet</p>
            @endforelse
        </div>
    </div>
</div>