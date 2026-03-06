<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'Ai Prompt'],
    ]" />

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">AI Prompt Settings</h1>
    </div>

    <form method="POST" action="{{ route('admin.business_settings.ai_prompt.update') }}" class="rounded-xl border border-slate-200 bg-white p-6">
        @csrf
        <div class="space-y-5">
            <input type="hidden" name="enabled" value="0">
            <x-checkbox name="enabled" label="Enable AI Prompt Features" :checked="(bool) ($settings['enabled'] ?? false)" value="1" />

            <div class="grid gap-4 md:grid-cols-2">
                <x-form-input label="Provider" name="provider" :value="$settings['provider'] ?? 'openai'" required />
                <x-form-input label="Model" name="model" :value="$settings['model'] ?? 'gpt-4o-mini'" required />
                <x-form-input label="Temperature" name="temperature" type="number" min="0" max="2" step="0.1" :value="$settings['temperature'] ?? 0.7" required />
                <x-form-input label="Max Tokens" name="max_tokens" type="number" min="1" step="1" :value="$settings['max_tokens'] ?? 1200" required />
            </div>

            <x-form-input label="System Prompt" name="system_prompt" type="textarea" rows="5" :value="$settings['system_prompt'] ?? ''" />
            <x-form-input label="Product Prompt Template" name="product_prompt" type="textarea" rows="5" :value="$settings['product_prompt'] ?? ''" />

            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center rounded-lg bg-indigo-600 px-6 py-2 font-medium text-white hover:bg-indigo-700">
                    <i data-lucide="save" class="mr-2 h-4 w-4"></i>Save and Update
                </button>
            </div>
        </div>
    </form>
</x-admin-layout>
