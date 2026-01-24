<x-admin 
    :title="$title ?? 'CMS Settings'"
    :breadcrumb="$breadcrumb ?? [['title' => 'Settings'], ['title' => 'CMS Settings']]"
>
    <div class="row">
        <div class="col-12">
            <h1 class="h3 mb-4">CMS Settings</h1>
        </div>
    </div>

    <div class="row">
        @foreach($settings as $group => $group_settings)
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ ucfirst($group) }}</h5>
                        <p class="card-text text-muted small">{{ count($group_settings) }} settings</p>
                        <a href="{{ route('admin.cms_settings.edit', $group) }}" class="btn btn-primary btn-sm w-100">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-admin>

