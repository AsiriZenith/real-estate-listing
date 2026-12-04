@if (session('success'))
    <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-800 rounded-md">
        {{ session('success') }}
    </div>
@endif
