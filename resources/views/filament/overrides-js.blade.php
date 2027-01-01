<script>
(function(){
  const root = document.documentElement.style;
  // Primary color shades — main is #3E271A
  root.setProperty('--primary-50', '#fbf6f4');
  root.setProperty('--primary-100', '#f6ede9');
  root.setProperty('--primary-200', '#eddcd3');
  root.setProperty('--primary-300', '#dcc3b6');
  root.setProperty('--primary-400', '#b98a68');
  root.setProperty('--primary-500', '#3E271A');
  root.setProperty('--primary-600', '#3a2317');
  root.setProperty('--primary-700', '#321b12');
  root.setProperty('--primary-800', '#2a160e');
  root.setProperty('--primary-900', '#1f0f08');
  // livewire progress bar
  root.setProperty('--livewire-progress-bar-color', '#3E271A');
})();
</script>

@once
    @vite('resources/js/background-removal.js')
    <script src="{{ asset('js/year-dropdown.js') }}?v={{ filemtime(public_path('js/year-dropdown.js')) }}" defer></script>
    <script src="{{ asset('js/navbar-actions.js') }}?v={{ filemtime(public_path('js/navbar-actions.js')) }}" defer></script>
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""
        defer
    ></script>
    <script src="{{ asset('js/presensi-location-map.js') }}?v={{ filemtime(public_path('js/presensi-location-map.js')) }}" defer></script>
@endonce
