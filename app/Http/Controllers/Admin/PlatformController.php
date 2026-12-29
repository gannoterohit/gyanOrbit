<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AutomationRule;
use App\Models\ContentType;
use App\Models\ContentTypeField;
use App\Models\FinancialTransaction;
use App\Models\HomepageSection;
use App\Models\PlatformLead;
use App\Models\PlatformModule;
use App\Models\RevenueSource;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PlatformController extends Controller
{
    private function guard(string $permission = 'automations.manage'): void
    {
        abort_unless(auth()->user()->hasPermission($permission), 403);
    }

    // ------------------------------------------------------------------
    // 1. Dynamic Module & Feature Toggle Manager
    // ------------------------------------------------------------------
    public function modules(): View
    {
        $this->guard();

        return view('admin.platform.modules', [
            'modules' => PlatformModule::query()->orderBy('display_order')->get(),
        ]);
    }

    public function toggleModule(PlatformModule $module, ActivityLogger $logger): RedirectResponse
    {
        $this->guard();
        $module->update(['is_enabled' => ! $module->is_enabled]);
        $state = $module->is_enabled ? 'enabled' : 'disabled';
        $logger->log('module.toggled', "Module {$module->slug} {$state}", $module, [], auth()->user());

        return back()->with('status', "{$module->name} {$state}.");
    }

    // ------------------------------------------------------------------
    // 2. Dynamic Content Types & No-Code Custom Fields
    // ------------------------------------------------------------------
    public function contentTypes(): View
    {
        $this->guard('builder.manage');

        return view('admin.platform.content-types', [
            'types' => ContentType::query()->with('fields')->orderBy('display_order')->get(),
        ]);
    }

    public function storeContentType(Request $request): RedirectResponse
    {
        $this->guard('builder.manage');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:80', 'unique:content_types,slug'],
            'description' => ['nullable', 'string', 'max:300'],
        ]);

        ContentType::query()->create([
            'name' => $data['name'],
            'slug' => ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']),
            'description' => $data['description'] ?? null,
            'is_active' => true,
            'display_order' => (int) ContentType::query()->max('display_order') + 1,
        ]);

        return back()->with('status', 'Content type created.');
    }

    public function toggleContentType(ContentType $contentType): RedirectResponse
    {
        $this->guard('builder.manage');
        $contentType->update(['is_active' => ! $contentType->is_active]);

        return back()->with('status', 'Content type status updated.');
    }

    public function storeContentField(Request $request, ContentType $contentType): RedirectResponse
    {
        $this->guard('builder.manage');

        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'field_key' => ['nullable', 'string', 'max:80'],
            'field_type' => ['required', 'in:text,number,url,date,textarea,select,checkbox,image'],
            'options_raw' => ['nullable', 'string', 'max:1000'],
            'is_required' => ['nullable', 'boolean'],
        ]);

        $key = Str::snake(! empty($data['field_key']) ? $data['field_key'] : $data['label']);
        $options = null;
        if ($data['field_type'] === 'select' && ! empty($data['options_raw'])) {
            $options = array_values(array_filter(array_map('trim', explode(',', $data['options_raw']))));
        }

        ContentTypeField::query()->updateOrCreate(
            ['content_type_id' => $contentType->id, 'field_key' => $key],
            [
                'label' => $data['label'],
                'field_type' => $data['field_type'],
                'options' => $options,
                'is_required' => $request->boolean('is_required'),
                'display_order' => (int) $contentType->fields()->max('display_order') + 1,
            ]
        );

        return back()->with('status', "Custom field '{$data['label']}' added to {$contentType->name}.");
    }

    public function destroyContentField(ContentTypeField $field): RedirectResponse
    {
        $this->guard('builder.manage');
        $field->delete();

        return back()->with('status', 'Custom field removed.');
    }

    // ------------------------------------------------------------------
    // 3. Homepage Section Builder
    // ------------------------------------------------------------------
    public function homepage(): View
    {
        $this->guard('builder.manage');

        return view('admin.platform.homepage', [
            'sections' => HomepageSection::query()->orderBy('display_order')->get(),
        ]);
    }

    public function updateHomepage(Request $request): RedirectResponse
    {
        $this->guard('builder.manage');

        $validated = $request->validate([
            'sections' => ['required', 'array'],
            'sections.*.id' => ['required', 'integer', 'exists:homepage_sections,id'],
            'sections.*.title' => ['required', 'string', 'max:160'],
            'sections.*.display_order' => ['required', 'integer', 'min:0', 'max:100'],
            'sections.*.is_enabled' => ['nullable', 'boolean'],
        ]);

        foreach ($validated['sections'] as $row) {
            HomepageSection::query()->where('id', $row['id'])->update([
                'title' => $row['title'],
                'display_order' => (int) $row['display_order'],
                'is_enabled' => ! empty($row['is_enabled']),
            ]);
        }

        return back()->with('status', 'Homepage sections updated.');
    }

    // ------------------------------------------------------------------
    // 4. Custom Revenue Sources & Central Financial Ledger
    // ------------------------------------------------------------------
    public function finance(Request $request): View
    {
        $this->guard('finance.manage');

        $sources = RevenueSource::query()->orderBy('name')->get();
        $q = FinancialTransaction::query()->with('revenueSource');

        if ($request->filled('type')) {
            $q->where('type', (string) $request->query('type'));
        }
        if ($request->filled('status')) {
            $q->where('status', (string) $request->query('status'));
        }
        if ($request->filled('source_id')) {
            $q->where('revenue_source_id', (int) $request->query('source_id'));
        }

        $receivedIncome = (float) FinancialTransaction::query()->where('type', 'income')->where('status', 'received')->sum('net_amount');
        $approvedIncome = (float) FinancialTransaction::query()->where('type', 'income')->where('status', 'approved')->sum('net_amount');
        $pendingEstimated = (float) FinancialTransaction::query()->where('type', 'income')->whereIn('status', ['estimated', 'pending'])->sum('net_amount');
        $totalExpenses = (float) FinancialTransaction::query()->where('type', 'expense')->whereIn('status', ['approved', 'received'])->sum('net_amount');

        $bySource = RevenueSource::query()
            ->withSum(['transactions as received_total' => fn ($s) => $s->where('type', 'income')->where('status', 'received')], 'net_amount')
            ->withSum(['transactions as pending_total' => fn ($s) => $s->where('type', 'income')->whereIn('status', ['estimated', 'pending', 'approved'])], 'net_amount')
            ->orderByDesc('received_total')
            ->get();

        return view('admin.platform.finance', [
            'sources' => $sources,
            'transactions' => $q->latest('transaction_date')->paginate(25)->withQueryString(),
            'bySource' => $bySource,
            'summary' => [
                'received' => $receivedIncome,
                'approved' => $approvedIncome,
                'pending_estimated' => $pendingEstimated,
                'expenses' => $totalExpenses,
                'net_profit' => $receivedIncome - $totalExpenses,
            ],
        ]);
    }

    public function storeRevenueSource(Request $request): RedirectResponse
    {
        $this->guard('finance.manage');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'slug' => ['nullable', 'string', 'max:80', 'unique:revenue_sources,slug'],
            'category' => ['required', 'string', 'max:60'],
            'tracking_method' => ['required', 'in:manual,csv,api,webhook'],
            'commission_type' => ['required', 'in:fixed,percentage,mixed'],
            'currency' => ['required', 'string', 'max:10'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $data['slug'] = ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['is_active'] = true;

        RevenueSource::query()->create($data);

        return back()->with('status', 'Custom revenue source added.');
    }

    public function storeTransaction(Request $request): RedirectResponse
    {
        $this->guard('finance.manage');

        $data = $request->validate([
            'revenue_source_id' => ['nullable', 'exists:revenue_sources,id'],
            'transaction_ref' => ['required', 'string', 'max:140', 'unique:financial_transactions,transaction_ref'],
            'type' => ['required', 'in:income,expense'],
            'description' => ['required', 'string', 'max:300'],
            'gross_amount' => ['required', 'numeric', 'min:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'fee_amount' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
            'status' => ['required', 'in:estimated,pending,approved,received,rejected,cancelled,refunded,reversed'],
            'transaction_date' => ['required', 'date'],
            'received_date' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $tax = (float) ($data['tax_amount'] ?? 0);
        $fee = (float) ($data['fee_amount'] ?? 0);
        $data['tax_amount'] = $tax;
        $data['fee_amount'] = $fee;
        $data['net_amount'] = max(0, (float) $data['gross_amount'] - $tax - $fee);

        FinancialTransaction::query()->create($data);

        return back()->with('status', 'Transaction recorded in Central Ledger.');
    }

    public function updateTransactionStatus(Request $request, FinancialTransaction $transaction): RedirectResponse
    {
        $this->guard('finance.manage');

        $validated = $request->validate([
            'status' => ['required', 'in:estimated,pending,approved,received,rejected,cancelled,refunded,reversed'],
        ]);

        $transaction->update([
            'status' => $validated['status'],
            'received_date' => $validated['status'] === 'received' ? ($transaction->received_date ?? now()->toDateString()) : $transaction->received_date,
        ]);

        return back()->with('status', 'Transaction status updated.');
    }

    public function exportFinance(): StreamedResponse
    {
        $this->guard('finance.manage');

        return response()->streamDownload(function (): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Ref', 'Type', 'Source', 'Description', 'Gross', 'Tax', 'Fee', 'Net', 'Currency', 'Status', 'Method']);
            FinancialTransaction::query()->with('revenueSource')->latest('transaction_date')->chunk(200, function ($rows) use ($out): void {
                foreach ($rows as $t) {
                    fputcsv($out, \App\Support\CsvSanitizer::row([
                        $t->transaction_date?->toDateString(),
                        $t->transaction_ref,
                        $t->type,
                        $t->revenueSource?->name,
                        $t->description,
                        $t->gross_amount,
                        $t->tax_amount,
                        $t->fee_amount,
                        $t->net_amount,
                        $t->currency,
                        $t->status,
                        $t->payment_method,
                    ]));
                }
            });
            fclose($out);
        }, 'gyanorbit-ledger-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    // ------------------------------------------------------------------
    // 5. Universal Leads / Sponsors / Advertisers / Guest Posts / Donations
    // ------------------------------------------------------------------
    public function leads(Request $request): View
    {
        $this->guard('leads.manage');

        $q = PlatformLead::query();
        if ($request->filled('form_type')) {
            $q->where('form_type', (string) $request->query('form_type'));
        }
        if ($request->filled('status')) {
            $q->where('status', (string) $request->query('status'));
        }

        return view('admin.platform.leads', [
            'leads' => $q->latest('id')->paginate(25)->withQueryString(),
        ]);
    }

    public function storeLead(Request $request): RedirectResponse
    {
        $this->guard('leads.manage');

        $data = $request->validate([
            'form_type' => ['required', 'in:general,sponsored,advertiser,guest_post,donation'],
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:160'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        PlatformLead::query()->create($data);

        return back()->with('status', 'Lead recorded.');
    }

    public function updateLeadStatus(Request $request, PlatformLead $lead): RedirectResponse
    {
        $this->guard('leads.manage');

        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,approved,closed'],
        ]);

        $lead->update(['status' => $validated['status']]);

        return back()->with('status', 'Lead status updated.');
    }

    public function destroyLead(PlatformLead $lead): RedirectResponse
    {
        $this->guard('leads.manage');
        $lead->delete();

        return back()->with('status', 'Lead deleted.');
    }

    // ------------------------------------------------------------------
    // 6. Automation Rules & System Health
    // ------------------------------------------------------------------
    public function automations(): View
    {
        $this->guard();

        $dbOk = true;
        try {
            DB::select('SELECT 1');
        } catch (\Throwable) {
            $dbOk = false;
        }

        $backupDir = storage_path('app/backups');
        $backupCount = is_dir($backupDir) ? count(glob($backupDir.'/*.sql') ?: []) : 0;

        return view('admin.platform.automations', [
            'rules' => AutomationRule::query()->orderBy('id')->get(),
            'health' => [
                'php' => PHP_VERSION,
                'laravel' => app()->version(),
                'db_ok' => $dbOk,
                'backups' => $backupCount,
                'env' => app()->environment(),
                'debug' => (bool) config('app.debug'),
                'cache_driver' => config('cache.default'),
                'queue_driver' => config('queue.default'),
            ],
        ]);
    }

    public function toggleAutomation(AutomationRule $rule): RedirectResponse
    {
        $this->guard();
        $rule->update(['is_active' => ! $rule->is_active]);

        return back()->with('status', "Automation '{$rule->name}' updated.");
    }
}
