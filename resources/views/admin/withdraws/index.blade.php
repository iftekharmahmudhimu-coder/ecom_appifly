<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Withdraws'],
    ]" />

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $page_title ?? 'Withdraws' }}</h1>
            <p class="mt-2 text-gray-600">
                {{ $canApprove ? 'Review and approve supplier withdraw requests.' : 'Create and track your withdraw requests.' }}
            </p>
        </div>
        @if($canCreate)
            <button type="button" data-modal-trigger="withdraw-create-modal" @click="$dispatch('open-modal', 'withdraw-create-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'withdraw-create-modal'}))" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 font-medium text-white hover:bg-indigo-700">
                <i class="fas fa-plus-circle"></i><span>Add Withdraw</span>
            </button>
        @endif
    </div>

    <x-datatable title="{{ $title ?? 'List' }}" :id="$table_id" data-url="{{ $url }}" :data-columns="json_encode($columns)" data-server-side="true" :data-order="json_encode($order ?? [[0, 'desc']])">
        <thead class="bg-gray-50">
            <tr>
                @foreach($columns as $column)
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">{{ $column['th'] ?? ucfirst($column['data'] ?? '') }}</th>
                @endforeach
            </tr>
        </thead>
    </x-datatable>

    @if(!$canCreate && !$canApprove)
        <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-800">
            You need a supplier profile to create withdraw requests.
        </div>
    @endif

    <div class="grid gap-4 md:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">Owner Info</h3>
            <p class="mt-3 text-sm text-slate-700">Name: {{ $shopInfo['owner_name'] ?? '-' }}</p>
            <p class="text-sm text-slate-700">Email: {{ $shopInfo['email'] ?? '-' }}</p>
            <p class="text-sm text-slate-700">Phone: {{ $shopInfo['phone'] ?? '-' }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900">Shop Info</h3>
            <p class="mt-3 text-sm text-slate-700">Name: {{ $shopInfo['shop_name'] ?? '-' }}</p>
        </div>
    </div>

    <x-dynamic-modal name="withdraw-create-modal" title="Withdraw Request" :action="route('admin.withdraws.store')" method="POST" submitText="Submit" submitColor="primary" :storeRoute="route('admin.withdraws.store')" :updateRouteBase="route('admin.withdraws.index')" maxWidth="xl">
        @csrf
        <x-form-input label="Withdraw Amount" name="amount" type="number" min="1" placeholder="Enter amount" required />
        <x-form-input label="Name" name="name" placeholder="Name" required />
        <x-form-input label="Contact Number" name="contact" placeholder="Enter contact number" required />
        <x-form-input label="Any message" name="message" type="textarea" placeholder="Any message" />
    </x-dynamic-modal>

    @if($canApprove)
        <x-dynamic-modal name="withdraw-status-modal" title="Withdraw Update" :action="route('admin.withdraws.status')" method="POST" submitText="Update" submitColor="primary" :storeRoute="route('admin.withdraws.status')" :updateRouteBase="route('admin.withdraws.index')" maxWidth="xl">
            @csrf
            <input type="hidden" name="id" id="withdraw_request_id" value="">
            <x-form-input label="Withdraw Status" name="status" id="withdraw_status" type="select" required>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
            </x-form-input>
            <x-form-input label="Any Reason" name="reason" id="withdraw_reason" type="textarea" placeholder="Enter Any Reason" />
        </x-dynamic-modal>
    @endif
</x-admin-layout>

<script>
window.openWithdrawStatusModal = function (id) {
    document.getElementById('withdraw_request_id').value = id;
    const status = document.getElementById('withdraw_status');
    if (status) status.value = 'approved';
    const reason = document.getElementById('withdraw_reason');
    if (reason) reason.value = '';
    window.dispatchEvent(new CustomEvent('open-modal', { detail: 'withdraw-status-modal' }));
};
</script>

