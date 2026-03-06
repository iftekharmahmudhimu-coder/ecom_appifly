<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BusinessSettingsController extends Controller
{
    use InteractsWithModuleSettings;

    public function __construct(private readonly FileUploadService $fileUploadService) {}

    public function general()
    {
        return view('admin.business_settings.general', [
            'settings' => $this->getSettingArray('module_business_general_settings', $this->defaultGeneralSettings()),
        ]);
    }

    public function updateGeneral(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['nullable', 'string', 'max:180'],
            'company_email' => ['nullable', 'email', 'max:120'],
            'company_phone' => ['nullable', 'string', 'max:50'],
            'business_model' => ['required', 'in:single_shop,multi_shop'],
            'currency_position' => ['required', 'in:left,right'],
            'time_zone' => ['required', 'string', 'max:120'],
            'return_order_days' => ['required', 'integer', 'min:0'],

            'cash_on_delivery' => ['nullable', 'boolean'],
            'online_payment' => ['nullable', 'boolean'],

            'commission_enabled' => ['nullable', 'boolean'],
            'subscription_enabled' => ['nullable', 'boolean'],
            'commission_value' => ['nullable', 'numeric', 'min:0'],
            'commission_type' => ['required', 'in:fixed,percent'],
            'commission_charge' => ['required', 'in:per_order,per_product'],
            'pos_enabled' => ['nullable', 'boolean'],
            'shop_registration' => ['nullable', 'boolean'],
            'need_product_approval' => ['nullable', 'boolean'],
            'update_product_approval' => ['nullable', 'boolean'],

            'min_withdraw_amount' => ['nullable', 'numeric', 'min:0'],
            'max_withdraw_amount' => ['nullable', 'numeric', 'min:0'],
            'min_withdraw_days' => ['nullable', 'integer', 'min:0'],
        ]);

        $settings = [
            'basic_info' => [
                'company_name' => $validated['company_name'] ?? '',
                'company_email' => $validated['company_email'] ?? '',
                'company_phone' => $validated['company_phone'] ?? '',
                'business_model' => $validated['business_model'],
                'currency_position' => $validated['currency_position'],
                'time_zone' => $validated['time_zone'],
                'return_order_days' => (int) $validated['return_order_days'],
                'cash_on_delivery' => $request->boolean('cash_on_delivery'),
                'online_payment' => $request->boolean('online_payment'),
            ],
            'shops' => [
                'commission_enabled' => $request->boolean('commission_enabled'),
                'subscription_enabled' => $request->boolean('subscription_enabled'),
                'commission_value' => (float) ($validated['commission_value'] ?? 0),
                'commission_type' => $validated['commission_type'],
                'commission_charge' => $validated['commission_charge'],
                'pos_enabled' => $request->boolean('pos_enabled'),
                'shop_registration' => $request->boolean('shop_registration'),
                'need_product_approval' => $request->boolean('need_product_approval'),
                'update_product_approval' => $request->boolean('update_product_approval'),
            ],
            'withdraw' => [
                'min_withdraw_amount' => (float) ($validated['min_withdraw_amount'] ?? 0),
                'max_withdraw_amount' => (float) ($validated['max_withdraw_amount'] ?? 0),
                'min_withdraw_days' => (int) ($validated['min_withdraw_days'] ?? 0),
            ],
        ];

        $this->putSettingArray('module_business_general_settings', $settings, 'Business general settings');

        return back()->with('success', 'General settings updated successfully.');
    }

    public function setup()
    {
        $currencies = collect($this->getSettingArray('module_business_currencies', $this->defaultCurrencies()))
            ->map(function ($currency) {
                $name = strtoupper((string) ($currency['name'] ?? ''));
                $symbol = (string) ($currency['symbol'] ?? '');

                return [
                    'name' => $name,
                    'symbol' => $symbol,
                    'value' => trim($name.' ('.$symbol.')'),
                ];
            })
            ->values();

        return view('admin.business_settings.setup', [
            'settings' => $this->getSettingArray('module_business_setup_settings', $this->defaultBusinessSetupSettings()),
            'currencies' => $currencies,
        ]);
    }

    public function updateSetup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'website_name' => ['nullable', 'string', 'max:180'],
            'website_title' => ['nullable', 'string', 'max:180'],
            'default_currency' => ['nullable', 'string', 'max:20'],
            'currency_position' => ['required', 'in:prefix,suffix'],
            'mobile_number' => ['nullable', 'string', 'max:50'],
            'email_address' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'show_download_app' => ['nullable', 'boolean'],
            'playstore_link' => ['nullable', 'url', 'max:255'],
            'apple_store_link' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'favicon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg,ico', 'max:2048'],
            'app_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
        ]);

        $current = array_merge($this->defaultBusinessSetupSettings(), $this->getSettingArray('module_business_setup_settings', []));
        $media = $current['media'] ?? [];
        $media['logo'] = $this->storeImage($request, 'logo', 'module-studio/business', $media['logo'] ?? null);
        $media['favicon'] = $this->storeImage($request, 'favicon', 'module-studio/business', $media['favicon'] ?? null);
        $media['app_logo'] = $this->storeImage($request, 'app_logo', 'module-studio/business', $media['app_logo'] ?? null);

        $settings = [
            'website_name' => $validated['website_name'] ?? '',
            'website_title' => $validated['website_title'] ?? '',
            'default_currency' => $validated['default_currency'] ?? 'USD ($)',
            'currency_position' => $validated['currency_position'],
            'mobile_number' => $validated['mobile_number'] ?? '',
            'email_address' => $validated['email_address'] ?? '',
            'address' => $validated['address'] ?? '',
            'show_download_app' => $request->boolean('show_download_app'),
            'playstore_link' => $validated['playstore_link'] ?? '',
            'apple_store_link' => $validated['apple_store_link'] ?? '',
            'media' => $media,
        ];

        $this->putSettingArray('module_business_setup_settings', $settings, 'Business setup');

        return back()->with('success', 'Business setup updated successfully.');
    }

    public function verification()
    {
        return view('admin.business_settings.verification', [
            'settings' => $this->getSettingArray('module_business_verification_settings', $this->defaultVerificationSettings()),
        ]);
    }

    public function updateVerification(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_registration_otp' => ['nullable', 'boolean'],
            'verify_on_order' => ['nullable', 'boolean'],
            'register_otp_method' => ['required', 'in:phone,email'],
            'forgot_otp_method' => ['required', 'in:phone,email'],
            'registration_phone_required' => ['nullable', 'boolean'],
            'phone_min_length' => ['required', 'integer', 'min:1'],
            'phone_max_length' => ['required', 'integer', 'min:1'],
        ]);

        $settings = [
            'customer_registration_otp' => $request->boolean('customer_registration_otp'),
            'verify_on_order' => $request->boolean('verify_on_order'),
            'register_otp_method' => $validated['register_otp_method'],
            'forgot_otp_method' => $validated['forgot_otp_method'],
            'registration_phone_required' => $request->boolean('registration_phone_required'),
            'phone_min_length' => (int) $validated['phone_min_length'],
            'phone_max_length' => (int) $validated['phone_max_length'],
        ];

        $this->putSettingArray('module_business_verification_settings', $settings, 'Business verification settings');

        return back()->with('success', 'Verification settings updated successfully.');
    }

    public function aiPrompt()
    {
        return view('admin.business_settings.ai_prompt', [
            'settings' => $this->getSettingArray('module_business_ai_prompt_settings', $this->defaultAiPromptSettings()),
        ]);
    }

    public function updateAiPrompt(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'enabled' => ['nullable', 'boolean'],
            'provider' => ['required', 'string', 'max:40'],
            'model' => ['required', 'string', 'max:120'],
            'temperature' => ['required', 'numeric', 'min:0', 'max:2'],
            'max_tokens' => ['required', 'integer', 'min:1', 'max:8192'],
            'system_prompt' => ['nullable', 'string'],
            'product_prompt' => ['nullable', 'string'],
        ]);

        $settings = [
            'enabled' => $request->boolean('enabled'),
            'provider' => $validated['provider'],
            'model' => $validated['model'],
            'temperature' => (float) $validated['temperature'],
            'max_tokens' => (int) $validated['max_tokens'],
            'system_prompt' => $validated['system_prompt'] ?? '',
            'product_prompt' => $validated['product_prompt'] ?? '',
        ];

        $this->putSettingArray('module_business_ai_prompt_settings', $settings, 'Business AI prompt settings');

        return back()->with('success', 'AI prompt settings updated successfully.');
    }

    public function currencyIndex()
    {
        return view('admin.business_settings.currency.index', [
            'currencies' => collect($this->getSettingArray('module_business_currencies', $this->defaultCurrencies()))->values(),
        ]);
    }

    public function currencyCreate()
    {
        return view('admin.business_settings.currency.create');
    }

    public function currencyStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'symbol' => ['required', 'string', 'max:20'],
            'rate' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $currencies = collect($this->getSettingArray('module_business_currencies', $this->defaultCurrencies()))->values();
        $currencies->push([
            'id' => ((int) $currencies->max('id')) + 1,
            'name' => strtoupper(trim($validated['name'])),
            'symbol' => $validated['symbol'],
            'rate' => (float) $validated['rate'],
            'is_default' => false,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->putSettingArray('module_business_currencies', $currencies->all(), 'Business currencies');

        return redirect()->route('admin.business_settings.currency.index')->with('success', 'Currency added successfully.');
    }

    public function currencyEdit(int $id)
    {
        $currency = collect($this->getSettingArray('module_business_currencies', $this->defaultCurrencies()))
            ->first(fn ($item) => (int) ($item['id'] ?? 0) === $id);
        abort_if(!$currency, 404);

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json($currency);
        }

        return view('admin.business_settings.currency.edit', compact('currency'));
    }

    public function currencyUpdate(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'symbol' => ['required', 'string', 'max:20'],
            'rate' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $currencies = collect($this->getSettingArray('module_business_currencies', $this->defaultCurrencies()))
            ->map(function ($item) use ($id, $validated) {
                if ((int) ($item['id'] ?? 0) === $id) {
                    $item['name'] = strtoupper(trim($validated['name']));
                    $item['symbol'] = $validated['symbol'];
                    $item['rate'] = (float) $validated['rate'];
                    $item['is_active'] = $request->boolean('is_active');
                }
                return $item;
            })->values();

        $this->putSettingArray('module_business_currencies', $currencies->all(), 'Business currencies');

        return redirect()->route('admin.business_settings.currency.index')->with('success', 'Currency updated successfully.');
    }

    public function currencyDelete(int $id)
    {
        $currencies = collect($this->getSettingArray('module_business_currencies', $this->defaultCurrencies()))
            ->reject(fn ($item) => (int) ($item['id'] ?? 0) === $id)
            ->values()
            ->all();

        $this->putSettingArray('module_business_currencies', $currencies, 'Business currencies');

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Currency deleted successfully.']);
        }

        return back()->with('success', 'Currency deleted successfully.');
    }

    public function vatTax()
    {
        return view('admin.business_settings.vat_tax.index', [
            'taxes' => collect($this->getSettingArray('module_business_vat_taxes', $this->defaultVatTaxes()))->values(),
        ]);
    }

    public function vatTaxStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'percentage' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $taxes = collect($this->getSettingArray('module_business_vat_taxes', $this->defaultVatTaxes()))->values();
        $taxes->push([
            'id' => ((int) $taxes->max('id')) + 1,
            'name' => $validated['name'],
            'percentage' => (float) $validated['percentage'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->putSettingArray('module_business_vat_taxes', $taxes->all(), 'Business VAT and Tax settings');

        return back()->with('success', 'Tax added successfully.');
    }

    public function vatTaxEdit(int $id)
    {
        $tax = collect($this->getSettingArray('module_business_vat_taxes', $this->defaultVatTaxes()))
            ->first(fn ($item) => (int) ($item['id'] ?? 0) === $id);
        abort_if(!$tax, 404);

        return response()->json($tax);
    }

    public function vatTaxUpdate(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'percentage' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $taxes = collect($this->getSettingArray('module_business_vat_taxes', $this->defaultVatTaxes()))
            ->map(function ($item) use ($id, $validated, $request) {
                if ((int) ($item['id'] ?? 0) === $id) {
                    $item['name'] = $validated['name'];
                    $item['percentage'] = (float) $validated['percentage'];
                    $item['is_active'] = $request->boolean('is_active');
                }
                return $item;
            })->values()->all();

        $this->putSettingArray('module_business_vat_taxes', $taxes, 'Business VAT and Tax settings');

        return back()->with('success', 'Tax updated successfully.');
    }

    public function vatTaxDelete(int $id)
    {
        $taxes = collect($this->getSettingArray('module_business_vat_taxes', $this->defaultVatTaxes()))
            ->reject(fn ($item) => (int) ($item['id'] ?? 0) === $id)
            ->values()
            ->all();

        $this->putSettingArray('module_business_vat_taxes', $taxes, 'Business VAT and Tax settings');

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Tax deleted successfully.']);
        }

        return back()->with('success', 'Tax deleted successfully.');
    }

    public function themeColors()
    {
        $settings = $this->getSettingArray('module_business_theme_colors', $this->defaultThemeColors());
        $palette = collect($settings['palette'] ?? [])
            ->map(function ($color, $index) {
                if (is_array($color)) {
                    return [
                        'id' => (int) ($color['id'] ?? ($index + 1)),
                        'hex' => strtoupper((string) ($color['hex'] ?? '#000000')),
                    ];
                }

                return [
                    'id' => $index + 1,
                    'hex' => strtoupper((string) $color),
                ];
            })
            ->values()
            ->all();

        $settings['palette'] = $palette;

        return view('admin.business_settings.theme_colors', [
            'settings' => $settings,
        ]);
    }

    public function updateThemeColors(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'primary' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6})$/'],
            'secondary' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6})$/'],
        ]);

        $settings = $this->getSettingArray('module_business_theme_colors', $this->defaultThemeColors());
        $settings['primary'] = strtoupper($validated['primary']);
        $settings['secondary'] = strtoupper($validated['secondary']);
        $settings['palette'] = collect($settings['palette'] ?? [])->values()->all();

        $this->putSettingArray('module_business_theme_colors', $settings, 'Business theme colors');

        return back()->with('success', 'Theme colors updated successfully.');
    }

    public function themePaletteStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hex' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6})$/'],
        ]);

        $settings = $this->getSettingArray('module_business_theme_colors', $this->defaultThemeColors());
        $palette = collect($settings['palette'] ?? [])->map(function ($item, $index) {
            if (is_array($item)) {
                return ['id' => (int) ($item['id'] ?? ($index + 1)), 'hex' => strtoupper((string) ($item['hex'] ?? '#000000'))];
            }
            return ['id' => $index + 1, 'hex' => strtoupper((string) $item)];
        })->values();

        $hex = strtoupper($validated['hex']);
        if ($palette->contains(fn($item) => ($item['hex'] ?? '') === $hex)) {
            return back()->withErrors(['hex' => 'This color already exists in palette.']);
        }

        $palette->push([
            'id' => ((int) $palette->max('id')) + 1,
            'hex' => $hex,
        ]);

        $settings['palette'] = $palette->all();
        $this->putSettingArray('module_business_theme_colors', $settings, 'Business theme colors');

        return back()->with('success', 'Palette color added successfully.');
    }

    public function themePaletteEdit(int $id)
    {
        $settings = $this->getSettingArray('module_business_theme_colors', $this->defaultThemeColors());
        $palette = collect($settings['palette'] ?? [])->map(function ($item, $index) {
            if (is_array($item)) {
                return ['id' => (int) ($item['id'] ?? ($index + 1)), 'hex' => strtoupper((string) ($item['hex'] ?? '#000000'))];
            }
            return ['id' => $index + 1, 'hex' => strtoupper((string) $item)];
        });

        $color = $palette->first(fn($item) => (int) ($item['id'] ?? 0) === $id);
        abort_if(!$color, 404);

        return response()->json($color);
    }

    public function themePaletteUpdate(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'hex' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6})$/'],
        ]);

        $settings = $this->getSettingArray('module_business_theme_colors', $this->defaultThemeColors());
        $hex = strtoupper($validated['hex']);
        $palette = collect($settings['palette'] ?? [])->map(function ($item, $index) use ($id, $hex) {
            $normalized = is_array($item)
                ? ['id' => (int) ($item['id'] ?? ($index + 1)), 'hex' => strtoupper((string) ($item['hex'] ?? '#000000'))]
                : ['id' => $index + 1, 'hex' => strtoupper((string) $item)];

            if ((int) $normalized['id'] === $id) {
                $normalized['hex'] = $hex;
            }

            return $normalized;
        })->values();

        $settings['palette'] = $palette->all();
        $this->putSettingArray('module_business_theme_colors', $settings, 'Business theme colors');

        return back()->with('success', 'Palette color updated successfully.');
    }

    public function themePaletteDelete(int $id)
    {
        $settings = $this->getSettingArray('module_business_theme_colors', $this->defaultThemeColors());
        $palette = collect($settings['palette'] ?? [])->map(function ($item, $index) {
            if (is_array($item)) {
                return ['id' => (int) ($item['id'] ?? ($index + 1)), 'hex' => strtoupper((string) ($item['hex'] ?? '#000000'))];
            }
            return ['id' => $index + 1, 'hex' => strtoupper((string) $item)];
        })
            ->reject(fn($item) => (int) ($item['id'] ?? 0) === $id)
            ->values()
            ->all();

        $settings['palette'] = $palette;
        $this->putSettingArray('module_business_theme_colors', $settings, 'Business theme colors');

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Palette color deleted successfully.']);
        }

        return back()->with('success', 'Palette color deleted successfully.');
    }

    public function socialLinks()
    {
        return view('admin.business_settings.social_links', [
            'links' => collect($this->getSettingArray('module_business_social_links', $this->defaultSocialLinks()))->values(),
        ]);
    }

    public function socialLinksStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'link' => ['nullable', 'url', 'max:255'],
            'icon' => ['nullable', 'string', 'max:80'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $links = collect($this->getSettingArray('module_business_social_links', $this->defaultSocialLinks()))->values();
        $links->push([
            'id' => ((int) $links->max('id')) + 1,
            'name' => $validated['name'],
            'link' => $validated['link'] ?? '',
            'icon' => $validated['icon'] ?? 'fas fa-link',
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->putSettingArray('module_business_social_links', $links->all(), 'Business social links');

        return back()->with('success', 'Social link added successfully.');
    }

    public function socialLinksEdit(int $id)
    {
        $link = collect($this->getSettingArray('module_business_social_links', $this->defaultSocialLinks()))
            ->first(fn ($item) => (int) ($item['id'] ?? 0) === $id);
        abort_if(!$link, 404);

        return response()->json($link);
    }

    public function socialLinksUpdate(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'link' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $links = collect($this->getSettingArray('module_business_social_links', $this->defaultSocialLinks()))
            ->map(function ($item) use ($id, $validated, $request) {
                if ((int) ($item['id'] ?? 0) === $id) {
                    $item['name'] = $validated['name'];
                    $item['link'] = $validated['link'] ?? '';
                    $item['is_active'] = $request->boolean('is_active');
                }
                return $item;
            })->values()->all();

        $this->putSettingArray('module_business_social_links', $links, 'Business social links');

        return back()->with('success', 'Social link updated successfully.');
    }

    public function socialLinksDelete(int $id)
    {
        $links = collect($this->getSettingArray('module_business_social_links', $this->defaultSocialLinks()))
            ->reject(fn ($item) => (int) ($item['id'] ?? 0) === $id)
            ->values()
            ->all();

        $this->putSettingArray('module_business_social_links', $links, 'Business social links');

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Social link deleted successfully.']);
        }

        return back()->with('success', 'Social link deleted successfully.');
    }

    public function ticketIssueTypes()
    {
        return view('admin.business_settings.ticket_issue_types', [
            'types' => collect($this->getSettingArray('module_business_ticket_issue_types', $this->defaultTicketIssueTypes()))->values(),
        ]);
    }

    public function ticketIssueTypesStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $types = collect($this->getSettingArray('module_business_ticket_issue_types', $this->defaultTicketIssueTypes()))->values();
        $types->push([
            'id' => ((int) $types->max('id')) + 1,
            'name' => $validated['name'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->putSettingArray('module_business_ticket_issue_types', $types->all(), 'Business ticket issue types');

        return back()->with('success', 'Ticket issue type added successfully.');
    }

    public function ticketIssueTypesEdit(int $id)
    {
        $type = collect($this->getSettingArray('module_business_ticket_issue_types', $this->defaultTicketIssueTypes()))
            ->first(fn ($item) => (int) ($item['id'] ?? 0) === $id);
        abort_if(!$type, 404);

        return response()->json($type);
    }

    public function ticketIssueTypesUpdate(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $types = collect($this->getSettingArray('module_business_ticket_issue_types', $this->defaultTicketIssueTypes()))
            ->map(function ($item) use ($id, $validated, $request) {
                if ((int) ($item['id'] ?? 0) === $id) {
                    $item['name'] = $validated['name'];
                    $item['is_active'] = $request->boolean('is_active');
                }
                return $item;
            })->values()->all();

        $this->putSettingArray('module_business_ticket_issue_types', $types, 'Business ticket issue types');

        return back()->with('success', 'Ticket issue type updated successfully.');
    }

    public function ticketIssueTypesDelete(int $id)
    {
        $types = collect($this->getSettingArray('module_business_ticket_issue_types', $this->defaultTicketIssueTypes()))
            ->reject(fn ($item) => (int) ($item['id'] ?? 0) === $id)
            ->values()
            ->all();

        $this->putSettingArray('module_business_ticket_issue_types', $types, 'Business ticket issue types');

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Ticket issue type deleted successfully.']);
        }

        return back()->with('success', 'Ticket issue type deleted successfully.');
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

    private function defaultGeneralSettings(): array
    {
        return [
            'basic_info' => [
                'company_name' => '',
                'company_email' => 'support@razinsoft.com',
                'company_phone' => '01711257498',
                'business_model' => 'multi_shop',
                'currency_position' => 'left',
                'time_zone' => 'UTC/GMT +06:00 - Asia/Dhaka',
                'return_order_days' => 3,
                'cash_on_delivery' => true,
                'online_payment' => true,
            ],
            'shops' => [
                'commission_enabled' => true,
                'subscription_enabled' => false,
                'commission_value' => 10,
                'commission_type' => 'fixed',
                'commission_charge' => 'per_order',
                'pos_enabled' => true,
                'shop_registration' => true,
                'need_product_approval' => true,
                'update_product_approval' => true,
            ],
            'withdraw' => [
                'min_withdraw_amount' => 0,
                'max_withdraw_amount' => 0,
                'min_withdraw_days' => 0,
            ],
        ];
    }

    private function defaultBusinessSetupSettings(): array
    {
        return [
            'website_name' => '',
            'website_title' => 'Ready eCommerce',
            'default_currency' => 'USD ($)',
            'currency_position' => 'prefix',
            'mobile_number' => '01711257498',
            'email_address' => 'support@razinsoft.com',
            'address' => 'Shyamoli, Muhammadpur, Dhaka',
            'show_download_app' => true,
            'playstore_link' => '',
            'apple_store_link' => '',
            'media' => [
                'logo' => null,
                'favicon' => null,
                'app_logo' => null,
            ],
        ];
    }

    private function defaultVerificationSettings(): array
    {
        return [
            'customer_registration_otp' => false,
            'verify_on_order' => true,
            'register_otp_method' => 'email',
            'forgot_otp_method' => 'email',
            'registration_phone_required' => true,
            'phone_min_length' => 9,
            'phone_max_length' => 14,
        ];
    }

    private function defaultAiPromptSettings(): array
    {
        return [
            'enabled' => false,
            'provider' => 'openai',
            'model' => 'gpt-4o-mini',
            'temperature' => 0.7,
            'max_tokens' => 1200,
            'system_prompt' => 'You are an assistant for eCommerce operations.',
            'product_prompt' => 'Generate product title, short description, and SEO metadata.',
        ];
    }

    private function defaultCurrencies(): array
    {
        return [
            ['id' => 1, 'name' => 'USD', 'symbol' => '$', 'rate' => 1, 'is_default' => true, 'is_active' => true],
            ['id' => 2, 'name' => 'EUR', 'symbol' => 'EUR', 'rate' => 1, 'is_default' => false, 'is_active' => true],
            ['id' => 3, 'name' => 'INR', 'symbol' => 'INR', 'rate' => 82, 'is_default' => false, 'is_active' => true],
        ];
    }

    private function defaultVatTaxes(): array
    {
        return [
            ['id' => 1, 'name' => 'GST', 'percentage' => 3, 'is_active' => true],
            ['id' => 2, 'name' => 'VAT', 'percentage' => 2, 'is_active' => true],
        ];
    }

    private function defaultThemeColors(): array
    {
        return [
            'primary' => '#eb2e61',
            'secondary' => '#fbd5df',
            'palette' => [
                ['id' => 1, 'hex' => '#FDEAEF'],
                ['id' => 2, 'hex' => '#FBD5DF'],
                ['id' => 3, 'hex' => '#F7ABC0'],
                ['id' => 4, 'hex' => '#F382A0'],
                ['id' => 5, 'hex' => '#EF5881'],
                ['id' => 6, 'hex' => '#EB2E61'],
                ['id' => 7, 'hex' => '#D42957'],
                ['id' => 8, 'hex' => '#BC254E'],
                ['id' => 9, 'hex' => '#A52044'],
                ['id' => 10, 'hex' => '#8D1C3A'],
                ['id' => 11, 'hex' => '#761731'],
            ],
        ];
    }

    private function defaultSocialLinks(): array
    {
        return [
            ['id' => 1, 'name' => 'Facebook', 'link' => 'https://www.facebook.com/', 'icon' => 'fab fa-facebook', 'is_active' => true],
            ['id' => 2, 'name' => 'LinkedIn', 'link' => 'https://www.linkedin.com/', 'icon' => 'fab fa-linkedin', 'is_active' => true],
            ['id' => 3, 'name' => 'Instagram', 'link' => 'https://www.instagram.com/', 'icon' => 'fab fa-instagram', 'is_active' => true],
            ['id' => 4, 'name' => 'YouTube', 'link' => 'https://www.youtube.com/', 'icon' => 'fab fa-youtube', 'is_active' => true],
            ['id' => 5, 'name' => 'WhatsApp', 'link' => 'https://wa.me/', 'icon' => 'fab fa-whatsapp', 'is_active' => true],
            ['id' => 6, 'name' => 'Twitter', 'link' => '', 'icon' => 'fab fa-x-twitter', 'is_active' => false],
            ['id' => 7, 'name' => 'Telegram', 'link' => 'https://telegram.org/', 'icon' => 'fab fa-telegram', 'is_active' => false],
        ];
    }

    private function defaultTicketIssueTypes(): array
    {
        return [
            ['id' => 1, 'name' => 'Order issue', 'is_active' => true],
            ['id' => 2, 'name' => 'Card add issue', 'is_active' => true],
            ['id' => 3, 'name' => 'Error on checkout', 'is_active' => true],
            ['id' => 4, 'name' => 'Product stock issue', 'is_active' => true],
            ['id' => 5, 'name' => 'Product refund issue', 'is_active' => true],
        ];
    }
}
