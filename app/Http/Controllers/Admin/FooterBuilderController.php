<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FooterBuilderController extends Controller
{
    use InteractsWithModuleSettings;

    public function index()
    {
        $footerSettings = $this->getSettingArray('module_footer_settings', $this->defaultFooterSettings());

        return view('admin.footer_builder.index', [
            'menus' => $this->getSettingArray('module_menu_items', []),
            'pages' => $this->getSettingArray('module_custom_pages', []),
            'footer_settings' => array_merge($this->defaultFooterSettings(), $footerSettings),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand_name' => ['nullable', 'string', 'max:180'],
            'tagline' => ['nullable', 'string', 'max:400'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_email' => ['nullable', 'string', 'max:120'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'enabled_menu_ids' => ['nullable', 'array'],
            'enabled_menu_ids.*' => ['integer'],
            'enabled_page_ids' => ['nullable', 'array'],
            'enabled_page_ids.*' => ['integer'],
            'menu_section_title' => ['nullable', 'string', 'max:120'],
            'page_section_title' => ['nullable', 'string', 'max:120'],
            'blocks' => ['nullable', 'array', 'max:8'],
            'blocks.*.title' => ['nullable', 'string', 'max:120'],
            'blocks.*.content' => ['nullable', 'string'],
            'blocks.*.existing_image' => ['nullable', 'string', 'max:255'],
            'copyright' => ['nullable', 'string', 'max:255'],
            'logo_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'background_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'payment_methods_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'app_store_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'play_store_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'block_images' => ['nullable', 'array'],
            'block_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $current = array_merge($this->defaultFooterSettings(), $this->getSettingArray('module_footer_settings', []));
        $previousImagePaths = $this->extractImagePaths($current);

        $media = $current['media'] ?? [];
        $media['logo_image'] = $this->storeImage($request, 'logo_image', 'module-studio/footer', $media['logo_image'] ?? null);
        $media['background_image'] = $this->storeImage($request, 'background_image', 'module-studio/footer', $media['background_image'] ?? null);
        $media['payment_methods_image'] = $this->storeImage($request, 'payment_methods_image', 'module-studio/footer', $media['payment_methods_image'] ?? null);
        $media['app_store_image'] = $this->storeImage($request, 'app_store_image', 'module-studio/footer', $media['app_store_image'] ?? null);
        $media['play_store_image'] = $this->storeImage($request, 'play_store_image', 'module-studio/footer', $media['play_store_image'] ?? null);

        $blocksInput = collect($validated['blocks'] ?? [])->values();
        $blockImages = $request->file('block_images', []);
        $blocks = $blocksInput->map(function ($block, $index) use ($blockImages) {
            $title = trim((string) ($block['title'] ?? ''));
            $content = trim((string) ($block['content'] ?? ''));
            $existingImage = trim((string) ($block['existing_image'] ?? ''));

            if ($title === '' && $content === '' && empty($blockImages[$index])) {
                return null;
            }

            $imagePath = $existingImage !== '' ? $existingImage : null;
            if (!empty($blockImages[$index])) {
                if (!empty($imagePath) && Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $blockImages[$index]->store('module-studio/footer/blocks', 'public');
            }

            return [
                'title' => $title,
                'content' => $content,
                'image_path' => $imagePath,
            ];
        })->filter()->values()->all();

        $settings = [
            'brand_name' => $validated['brand_name'] ?? '',
            'tagline' => $validated['tagline'] ?? '',
            'contact_phone' => $validated['contact_phone'] ?? '',
            'contact_email' => $validated['contact_email'] ?? '',
            'contact_address' => $validated['contact_address'] ?? '',
            'enabled_menu_ids' => collect($validated['enabled_menu_ids'] ?? [])->map(fn ($id) => (int) $id)->values()->all(),
            'enabled_page_ids' => collect($validated['enabled_page_ids'] ?? [])->map(fn ($id) => (int) $id)->values()->all(),
            'menu_section_title' => $validated['menu_section_title'] ?? 'Quick Links',
            'page_section_title' => $validated['page_section_title'] ?? 'Pages',
            'blocks' => $blocks,
            'media' => $media,
            'copyright' => $validated['copyright'] ?? '',
        ];

        $currentImagePaths = $this->extractImagePaths($settings);
        $removedPaths = array_diff($previousImagePaths, $currentImagePaths);
        foreach ($removedPaths as $path) {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $this->putSettingArray('module_footer_settings', $settings, 'Footer builder');

        return redirect()->route('admin.footer_builder.index')->with('success', 'Footer settings saved successfully.');
    }

    private function defaultFooterSettings(): array
    {
        return [
            'brand_name' => 'Ready eCommerce',
            'tagline' => 'The ultimate all-in-one solution for your eCommerce business worldwide.',
            'contact_phone' => '',
            'contact_email' => '',
            'contact_address' => '',
            'enabled_menu_ids' => [],
            'enabled_page_ids' => [],
            'menu_section_title' => 'Quick Links',
            'page_section_title' => 'Pages',
            'blocks' => [
                [
                    'title' => 'About Our Store',
                    'content' => 'Add your business summary and value proposition here.',
                    'image_path' => null,
                ],
                [
                    'title' => 'Customer Support',
                    'content' => 'Mention support hours, response time, or hotline details.',
                    'image_path' => null,
                ],
            ],
            'media' => [
                'logo_image' => null,
                'background_image' => null,
                'payment_methods_image' => null,
                'app_store_image' => null,
                'play_store_image' => null,
            ],
            'copyright' => 'Copyright (c) Ready eCommerce. All rights reserved.',
        ];
    }

    private function storeImage(Request $request, string $field, string $directory, ?string $currentPath): ?string
    {
        if (!$request->hasFile($field)) {
            return $currentPath;
        }

        if (!empty($currentPath) && Storage::disk('public')->exists($currentPath)) {
            Storage::disk('public')->delete($currentPath);
        }

        return $request->file($field)->store($directory, 'public');
    }

    private function extractImagePaths(array $settings): array
    {
        $paths = [];
        $media = $settings['media'] ?? [];
        foreach (['logo_image', 'background_image', 'payment_methods_image', 'app_store_image', 'play_store_image'] as $key) {
            if (!empty($media[$key])) {
                $paths[] = (string) $media[$key];
            }
        }

        foreach (($settings['blocks'] ?? []) as $block) {
            if (!empty($block['image_path'])) {
                $paths[] = (string) $block['image_path'];
            }
        }

        return array_values(array_unique($paths));
    }
}

