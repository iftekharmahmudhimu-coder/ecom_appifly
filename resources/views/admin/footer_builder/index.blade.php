<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'CMS'],
        ['label' => 'Footer'],
    ]" />

    @php
        $media = $footer_settings['media'] ?? [];
        $blocks = collect($footer_settings['blocks'] ?? [])->values();
    @endphp

    <div class="mb-2"><h1 class="text-4xl font-semibold">Premium Footer Settings</h1></div>

    <form method="POST" action="{{ route('admin.footer_builder.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="grid gap-4 lg:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-4 lg:col-span-2">
                <h3 class="text-2xl font-semibold">Brand and Contact</h3>
                <p class="text-sm text-slate-500">Control the primary footer identity and contact information.</p>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <x-form-input label="Brand Name" name="brand_name" :value="$footer_settings['brand_name'] ?? ''" placeholder="Your store name" />
                    <x-form-input label="Contact Phone" name="contact_phone" :value="$footer_settings['contact_phone'] ?? ''" placeholder="+1 ..." />
                    <x-form-input label="Contact Email" name="contact_email" type="email" :value="$footer_settings['contact_email'] ?? ''" placeholder="support@example.com" />
                    <x-form-input label="Contact Address" name="contact_address" :value="$footer_settings['contact_address'] ?? ''" placeholder="Business address" />
                </div>

                <div class="mt-4">
                    <x-form-input label="Tagline" name="tagline" type="textarea" rows="3" :value="$footer_settings['tagline'] ?? ''" placeholder="Short footer tagline" />
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <h3 class="text-2xl font-semibold">Footer Media</h3>
                <p class="text-sm text-slate-500">Upload images you want to display in the footer.</p>

                <div class="mt-4 space-y-4">
                    <div>
                        <div class="mb-2 h-20 w-full overflow-hidden rounded border border-slate-300 bg-slate-100">
                            <img id="logo_image_preview" src="{{ \App\Services\FileUploadService::getFileUrl($media['logo_image'] ?? null) }}" alt="Logo preview" class="h-full w-full object-contain">
                        </div>
                        <x-form-input id="logo_image" label="Logo Image" name="logo_image" type="file" accept=".jpg,.jpeg,.png,.webp,.svg" />
                    </div>

                    <div>
                        <div class="mb-2 h-20 w-full overflow-hidden rounded border border-slate-300 bg-slate-100">
                            <img id="background_image_preview" src="{{ \App\Services\FileUploadService::getFileUrl($media['background_image'] ?? null) }}" alt="Background preview" class="h-full w-full object-cover">
                        </div>
                        <x-form-input id="background_image" label="Background Image" name="background_image" type="file" accept=".jpg,.jpeg,.png,.webp" />
                    </div>

                    <div>
                        <div class="mb-2 h-20 w-full overflow-hidden rounded border border-slate-300 bg-slate-100">
                            <img id="payment_methods_image_preview" src="{{ \App\Services\FileUploadService::getFileUrl($media['payment_methods_image'] ?? null) }}" alt="Payment preview" class="h-full w-full object-contain">
                        </div>
                        <x-form-input id="payment_methods_image" label="Payment Methods Image" name="payment_methods_image" type="file" accept=".jpg,.jpeg,.png,.webp" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <div class="mb-2 h-16 w-full overflow-hidden rounded border border-slate-300 bg-slate-100">
                                <img id="app_store_image_preview" src="{{ \App\Services\FileUploadService::getFileUrl($media['app_store_image'] ?? null) }}" alt="App Store preview" class="h-full w-full object-contain">
                            </div>
                            <x-form-input id="app_store_image" label="App Store Badge" name="app_store_image" type="file" accept=".jpg,.jpeg,.png,.webp" />
                        </div>
                        <div>
                            <div class="mb-2 h-16 w-full overflow-hidden rounded border border-slate-300 bg-slate-100">
                                <img id="play_store_image_preview" src="{{ \App\Services\FileUploadService::getFileUrl($media['play_store_image'] ?? null) }}" alt="Play Store preview" class="h-full w-full object-contain">
                            </div>
                            <x-form-input id="play_store_image" label="Play Store Badge" name="play_store_image" type="file" accept=".jpg,.jpeg,.png,.webp" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <h3 class="text-2xl font-semibold">Enable Menus</h3>
                <p class="text-sm text-slate-500">Enable or disable menu items for footer visibility.</p>
                <x-form-input label="Menu Section Title" name="menu_section_title" :value="$footer_settings['menu_section_title'] ?? 'Quick Links'" placeholder="Quick Links" />
                <div class="mt-4 max-h-64 space-y-2 overflow-y-auto pr-2">
                    @forelse ($menus as $item)
                        <label class="flex items-center gap-3 rounded border border-slate-200 p-2">
                            <input type="checkbox" name="enabled_menu_ids[]" value="{{ $item['id'] }}" @checked(in_array((int) $item['id'], $footer_settings['enabled_menu_ids'] ?? [], true))>
                            <span>{{ $item['label'] ?? 'Untitled Menu' }}</span>
                        </label>
                    @empty
                        <p class="text-sm italic text-slate-500">No menu items found.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <h3 class="text-2xl font-semibold">Enable Pages</h3>
                <p class="text-sm text-slate-500">Enable or disable pages for footer visibility.</p>
                <x-form-input label="Page Section Title" name="page_section_title" :value="$footer_settings['page_section_title'] ?? 'Pages'" placeholder="Pages" />
                <div class="mt-4 max-h-64 space-y-2 overflow-y-auto pr-2">
                    @forelse ($pages as $item)
                        <label class="flex items-center gap-3 rounded border border-slate-200 p-2">
                            <input type="checkbox" name="enabled_page_ids[]" value="{{ $item['id'] }}" @checked(in_array((int) $item['id'], $footer_settings['enabled_page_ids'] ?? [], true))>
                            <span>{{ $item['name'] ?? 'Untitled Page' }}</span>
                        </label>
                    @empty
                        <p class="text-sm italic text-slate-500">No pages found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-semibold">Footer Data Blocks</h3>
                    <p class="text-sm text-slate-500">Add custom blocks with content and optional image.</p>
                </div>
                <button type="button" id="add-footer-block" class="inline-flex items-center rounded-lg bg-slate-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                    <i class="fas fa-plus mr-2"></i>Add Block
                </button>
            </div>

            <div id="footer-blocks" class="space-y-4">
                @foreach ($blocks as $index => $block)
                    <div class="footer-block rounded-xl border border-slate-200 p-4" data-index="{{ $index }}">
                        <div class="mb-2 flex items-center justify-between">
                            <h4 class="text-lg font-semibold text-slate-800">Block <span class="block-number">{{ $index + 1 }}</span></h4>
                            <button type="button" class="remove-block rounded bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-100">Remove</button>
                        </div>
                        <input type="hidden" name="blocks[{{ $index }}][existing_image]" value="{{ $block['image_path'] ?? '' }}" class="existing-image-input">
                        <div class="grid gap-4 md:grid-cols-2">
                            <x-form-input label="Block Title" name="blocks[{{ $index }}][title]" :value="$block['title'] ?? ''" placeholder="Block title" />
                            <div>
                                <div class="mb-2 h-20 w-full overflow-hidden rounded border border-slate-300 bg-slate-100">
                                    <img src="{{ \App\Services\FileUploadService::getFileUrl($block['image_path'] ?? null) }}" alt="Block image" class="h-full w-full object-cover block-image-preview">
                                </div>
                                <x-form-input label="Block Image (Optional)" name="block_images[{{ $index }}]" type="file" accept=".jpg,.jpeg,.png,.webp" class="block-image-input" />
                            </div>
                        </div>
                        <div class="mt-3">
                            <x-form-input label="Block Content" name="blocks[{{ $index }}][content]" type="textarea" rows="3" :value="$block['content'] ?? ''" placeholder="Block details" />
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                <x-form-input label="Footer Copyright" name="copyright" :value="$footer_settings['copyright'] ?? ''" placeholder="Copyright text" />
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                Update Footer Settings
            </button>
        </div>
    </form>

    <template id="footer-block-template">
        <div class="footer-block rounded-xl border border-slate-200 p-4" data-index="__INDEX__">
            <div class="mb-2 flex items-center justify-between">
                <h4 class="text-lg font-semibold text-slate-800">Block <span class="block-number">__NUMBER__</span></h4>
                <button type="button" class="remove-block rounded bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-100">Remove</button>
            </div>
            <input type="hidden" name="blocks[__INDEX__][existing_image]" value="" class="existing-image-input">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-slate-700">Block Title</label>
                    <input type="text" name="blocks[__INDEX__][title]" placeholder="Block title" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <div class="mb-2 h-20 w-full overflow-hidden rounded border border-slate-300 bg-slate-100">
                        <img src="{{ \App\Services\FileUploadService::getFileUrl() }}" alt="Block image" class="h-full w-full object-cover block-image-preview">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700">Block Image (Optional)</label>
                        <input type="file" name="block_images[__INDEX__]" accept=".jpg,.jpeg,.png,.webp" class="block-image-input w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    </div>
                </div>
            </div>
            <div class="mt-3 space-y-2">
                <label class="text-sm font-medium text-slate-700">Block Content</label>
                <textarea name="blocks[__INDEX__][content]" rows="3" placeholder="Block details" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100"></textarea>
            </div>
        </div>
    </template>

    <script>
        const DEFAULT_BLOCK_IMAGE = @json(\App\Services\FileUploadService::getFileUrl());

        const bindImagePreview = (inputId, previewId) => {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            if (!input || !preview) return;

            input.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = (e) => {
                    preview.src = e.target?.result;
                };
                reader.readAsDataURL(file);
            });
        };

        bindImagePreview('logo_image', 'logo_image_preview');
        bindImagePreview('background_image', 'background_image_preview');
        bindImagePreview('payment_methods_image', 'payment_methods_image_preview');
        bindImagePreview('app_store_image', 'app_store_image_preview');
        bindImagePreview('play_store_image', 'play_store_image_preview');

        const blocksContainer = document.getElementById('footer-blocks');
        const blockTemplate = document.getElementById('footer-block-template');
        const addBlockButton = document.getElementById('add-footer-block');

        if (!blocksContainer || !blockTemplate || !addBlockButton) {
            console.warn('Footer block UI is not available in DOM.');
        }

        const bindBlockImagePreview = (block) => {
            if (!block) return;
            const fileInput = block.querySelector('.block-image-input');
            const preview = block.querySelector('.block-image-preview');
            if (!fileInput || !preview) return;

            fileInput.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = (e) => {
                    preview.src = e.target?.result;
                };
                reader.readAsDataURL(file);
            });
        };

        const reindexBlocks = () => {
            blocksContainer.querySelectorAll('.footer-block').forEach((block, index) => {
                block.dataset.index = index;
                const numberLabel = block.querySelector('.block-number');
                if (numberLabel) {
                    numberLabel.textContent = String(index + 1);
                }

                block.querySelectorAll('[name]').forEach((field) => {
                    field.name = field.name.replace(/\[\d+\]/g, '[' + index + ']');
                });
            });
        };

        const createBlock = (index) => {
            let html = blockTemplate.innerHTML;
            html = html.replace(/__INDEX__/g, String(index)).replace(/__NUMBER__/g, String(index + 1));
            const wrapper = document.createElement('div');
            wrapper.innerHTML = html.trim();
            const block = wrapper.firstElementChild;
            const preview = block?.querySelector('.block-image-preview');
            if (preview) {
                preview.src = DEFAULT_BLOCK_IMAGE;
            }
            return block;
        };

        if (blocksContainer && addBlockButton) {
            addBlockButton.addEventListener('click', () => {
                const index = blocksContainer.querySelectorAll('.footer-block').length;
                const block = createBlock(index);
                if (!block) return;

                blocksContainer.appendChild(block);
                bindBlockImagePreview(block);
                reindexBlocks();
            });

            blocksContainer.addEventListener('click', (event) => {
                const removeButton = event.target.closest('.remove-block');
                if (!removeButton) return;

                removeButton.closest('.footer-block')?.remove();
                reindexBlocks();
            });

            blocksContainer.querySelectorAll('.footer-block').forEach((block) => bindBlockImagePreview(block));
            reindexBlocks();
        }
    </script>
</x-admin-layout>


