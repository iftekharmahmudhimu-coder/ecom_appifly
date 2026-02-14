@if ($errors->any())
    <x-admin-alert type="error" title="Validation Error" dismissible="true">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-admin-alert>
@endif

@if (session('success'))
    <x-admin-alert type="success" title="Success" dismissible="true">
        {{ session('success') }}
    </x-admin-alert>
@endif

@if (session('error'))
    <x-admin-alert type="error" title="Error" dismissible="true">
        {{ session('error') }}
    </x-admin-alert>
@endif

@if (session('warning'))
    <x-admin-alert type="warning" title="Warning" dismissible="true">
        {{ session('warning') }}
    </x-admin-alert>
@endif

@if (session('info'))
    <x-admin-alert type="info" title="Info" dismissible="true">
        {{ session('info') }}
    </x-admin-alert>
@endif
