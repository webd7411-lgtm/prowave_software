@extends('layouts.app')
@section('title','Sales Leads')
@section('content')
<style>
    /* Scoping wrapper only - no background override so dark theme is preserved */
    .leads-page-container {
        /* intentionally no background-color - dark/light theme handles it */
    }

    /* Scoped text - no forced color, theme handles it */
    .leads-page-container .leads-page-title {
        font-weight: 800 !important;
        letter-spacing: -0.5px;
    }
    .leads-page-container .leads-page-subtitle {
        font-weight: 500;
        opacity: 0.75;
    }

    /* Scoped form controls - ONLY inside leads-page-container */
    .leads-page-container .form-control,
    .leads-page-container .form-select {
        border: 1.5px solid #cbd5e1 !important;
        color: #0f172a !important;
        font-weight: 500 !important;
        background-color: #ffffff !important;
        border-radius: 8px !important;
    }
    .leads-page-container .form-control:focus,
    .leads-page-container .form-select:focus {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2) !important;
    }
    .leads-page-container .form-label {
        color: #1e293b !important;
        font-weight: 600 !important;
    }
    .leads-page-container .form-check-input {
        width: 1.15rem !important;
        height: 1.15rem !important;
        border: 2px solid #64748b !important;
        border-radius: 4px !important;
        background-color: #ffffff !important;
        cursor: pointer;
    }
    .leads-page-container .form-check-input:checked {
        background-color: #4f46e5 !important;
        border-color: #4f46e5 !important;
    }

    /* Cards Styling - no forced background so dark theme is preserved */
    .luxury-card {
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    }

    /* Table Styling - scoped, no forced background */
    .leads-table-wrapper {
        border: 1.5px solid #cbd5e1;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }
    .leads-table-wrapper .leads-table th {
        background: linear-gradient(135deg, #3730a3 0%, #312e81 100%) !important;
        color: #ffffff !important;
        font-size: 0.7rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.4px !important;
        text-transform: uppercase !important;
        padding: 0.55rem 0.5rem !important;
        border-bottom: none !important;
        white-space: nowrap;
    }
    .leads-table-wrapper .leads-table td {
        padding: 0.6rem 0.5rem !important;
        vertical-align: middle !important;
        border-bottom: 1px solid rgba(0,0,0,0.07) !important;
        font-size: 0.85rem;
    }
    .leads-table-wrapper .leads-table tbody tr {
        transition: background-color 0.15s ease;
    }

    /* Top Action Buttons */
    .btn-top-pipeline { background: #e0e7ff; color: #3730a3; border: 1.5px solid #c7d2fe; font-weight: 600; }
    .btn-top-pipeline:hover { background: #c7d2fe; color: #312e81; }
    
    .btn-top-export { background: #dcfce7; color: #15803d; border: 1.5px solid #bbf7d0; font-weight: 600; }
    .btn-top-export:hover { background: #bbf7d0; color: #166534; }
    
    .btn-top-print { background: #ffedd5; color: #c2410c; border: 1.5px solid #fed7aa; font-weight: 600; }
    .btn-top-print:hover { background: #fed7aa; color: #9a3412; }
    
    .btn-top-import { background: #e0f2fe; color: #0369a1; border: 1.5px solid #bae6fd; font-weight: 600; }
    .btn-top-import:hover { background: #bae6fd; color: #075985; }

    .btn-top-gsheet { background: #ecfdf5; color: #047857; border: 1.5px solid #a7f3d0; font-weight: 600; }
    .btn-top-gsheet:hover { background: #d1fae5; color: #065f46; }

    .btn-top-gsheet-sync { background: #10b981; color: #ffffff; border: 1.5px solid #059669; font-weight: 600; }
    .btn-top-gsheet-sync:hover { background: #059669; color: #ffffff; }

    .btn-top-distribute { background: #eef2ff; color: #4338ca; border: 1.5px solid #c7d2fe; font-weight: 600; }
    .btn-top-distribute:hover { background: #e0e7ff; color: #3730a3; }

    .btn-top-statuses { background: #f3e8ff; color: #7e22ce; border: 1.5px solid #e9d5ff; font-weight: 600; }
    .btn-top-statuses:hover { background: #e9d5ff; color: #6b21a8; }

    .btn-luxury-new {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        color: #ffffff !important;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        box-shadow: 0 4px 14px rgba(79, 70, 229, 0.35);
    }
    .btn-luxury-new:hover {
        background: linear-gradient(135deg, #4338ca 0%, #3730a3 100%);
        box-shadow: 0 6px 18px rgba(79, 70, 229, 0.45);
    }

    /* Action Icons inside Table */
    .btn-action-edit {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        padding: 0.35rem 0.55rem;
        transition: all 0.2s;
    }
    .btn-action-edit:hover { background: #dbeafe; color: #1e40af; }

    .btn-action-delete {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 0.35rem 0.55rem;
        transition: all 0.2s;
    }
    .btn-action-delete:hover { background: #fee2e2; color: #b91c1c; }

    .btn-action-view {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #4f46e5;
        color: #ffffff !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .btn-action-view:hover {
        background: #3730a3;
        transform: translateX(2px);
    }

    /* Pagination - scoped */
    .leads-page-container .pagination svg {
        width: 1rem !important;
        height: 1rem !important;
        vertical-align: middle;
    }
    .leads-page-container .pagination {
        margin-bottom: 0;
        gap: 2px;
    }
    .leads-page-container .pagination .page-item .page-link {
        border-radius: 6px;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        color: #334155;
        border-color: #cbd5e1;
    }
    .leads-page-container .pagination .page-item.active .page-link {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #ffffff;
    }

    /* Lead Status Tabs */
    .leads-status-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        padding: 0.5rem;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: rgba(255, 255, 255, 0.7);
    }
    .leads-status-tab {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.45rem 0.9rem;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
        background: transparent;
        border: 1px solid transparent;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .leads-status-tab:hover {
        background: #eef2ff;
        color: #3730a3;
    }
    .leads-status-tab.active {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
    }
    .leads-status-tab .tab-count {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.1rem 0.45rem;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.08);
        color: inherit;
    }
    .leads-status-tab.active .tab-count {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }
</style>

<div class="leads-page-container">
    <div class="page-header mb-4">
        <div>
            <h1 class="leads-page-title fs-2 mb-1">Sales Leads</h1>
            <p class="leads-page-subtitle mb-0">Capture, qualify and convert every opportunity.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('crm.leads.pipeline') }}" class="btn btn-top-pipeline px-3 rounded-3"><i class="bi bi-kanban me-1"></i>Pipeline</a>
            <a href="{{ route('crm.leads.export', request()->query()) }}" class="btn btn-top-export px-3 rounded-3"><i class="bi bi-download me-1"></i>Export</a>
            <button type="button" class="btn btn-top-print px-3 rounded-3" id="printSelectedBtn"><i class="bi bi-printer me-1"></i>Print</button>
            @if($canAssign)
                <button type="button" class="btn btn-primary d-none px-3 rounded-3" id="bulkAssignBtn" data-bs-toggle="modal" data-bs-target="#bulkAssignModal"><i class="bi bi-person-check-fill me-1"></i>Assign Selected (<span class="selected-assign-count">0</span>)</button>
            @endif
            @can('leads.delete')
                <button type="button" class="btn btn-danger d-none px-3 rounded-3" id="bulkDeleteBtn"><i class="bi bi-trash me-1"></i>Delete Selected (<span id="selectedCount">0</span>)</button>
            @endcan
            @if($canAssign)
                <button type="button" class="btn btn-top-distribute px-3 rounded-3" data-bs-toggle="modal" data-bs-target="#distributeLeadsModal" title="Split & Distribute Leads among Salesmen"><i class="bi bi-diagram-3-fill me-1"></i>Distribute Leads</button>
            @endif
            <button type="button" class="btn btn-top-import px-3 rounded-3" data-bs-toggle="modal" data-bs-target="#importLeadsModal"><i class="bi bi-upload me-1"></i>Import</button>
            @can('leads.create')
                @if(!empty($googleSheetSettings['sheet_url']))
                    <form method="POST" action="{{ route('crm.leads.google-sheet.sync') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-top-gsheet-sync px-3 rounded-3" title="{{ !empty($googleSheetSettings['last_synced_at']) ? 'Last synced: ' . $googleSheetSettings['last_synced_at'] : 'Sync leads from Google Sheet' }}">
                            <i class="bi bi-arrow-repeat me-1"></i>Sync Now
                        </button>
                    </form>
                    <button type="button" class="btn btn-top-gsheet px-2 rounded-3" data-bs-toggle="modal" data-bs-target="#googleSheetModal" title="Google Sheet Settings">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                    </button>
                @else
                    <button type="button" class="btn btn-top-gsheet px-3 rounded-3" data-bs-toggle="modal" data-bs-target="#googleSheetModal">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>Google Sheet
                    </button>
                @endif
            @endcan
            @canany(['leads.statuses_edit', 'leads.statuses_delete'])
                <button type="button" class="btn btn-top-statuses px-3 rounded-3" data-bs-toggle="modal" data-bs-target="#statusesModal"><i class="bi bi-tags me-1"></i>Statuses</button>
            @endcanany
            @can('leads.create')
                <a href="{{ route('crm.leads.create') }}" class="btn btn-luxury-new px-3 py-2"><i class="bi bi-plus-lg me-1"></i>New Lead</a>
            @endcan
        </div>
    </div>

    <!-- Filter Card -->
    <div class="luxury-card p-3 mb-4">
        <form class="row g-2 align-items-end" id="leadsFilterForm" action="{{ route('crm.leads.index') }}" method="GET" onsubmit="return false;">
            <div class="col-12 col-md-3">
                <label class="form-label fs-xs mb-1">Search</label>
                <input name="search" id="filter-search" value="{{ $filters['search']??'' }}" class="form-control auto-filter" placeholder="Search company, contact or phone...">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label fs-xs mb-1">Status</label>
                <select name="status" id="filter-status" class="form-select auto-filter">
                    <option value="">All statuses</option>
                    @foreach($statuses as $s)
                        <option value="{{ $s->slug }}" @selected(($filters['status']??'')===$s->slug)>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label fs-xs mb-1">From Date</label>
                <input type="date" name="from_date" id="filter-from-date" value="{{ $filters['from_date']??'' }}" class="form-control auto-filter">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label fs-xs mb-1">To Date</label>
                <input type="date" name="to_date" id="filter-to-date" value="{{ $filters['to_date']??'' }}" class="form-control auto-filter">
            </div>
            @can('leads.view_all')
                <div class="col-6 col-md-2">
                    <label class="form-label fs-xs mb-1">Owner</label>
                    <select name="owner_id" id="filter-owner" class="form-select auto-filter">
                        <option value="">All owners</option>
                        <option value="unassigned" @selected(($filters['owner_id']??'')==='unassigned')>⚡ Unassigned ({{ $unassignedCount }})</option>
                        @foreach($owners as $id=>$n)
                            <option value="{{ $id }}" @selected(($filters['owner_id']??'')==$id)>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
            @endcan
            <div class="col-6 col-md-1">
                <button type="button" class="btn btn-outline-secondary w-100 fw-semibold" id="resetFilters" style="border-color:#cbd5e1; border-radius:8px;" title="Reset Filters"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
            </div>
        </form>
    </div>

    <!-- Dynamic Container for Leads List & Table -->
    <div id="leadsTableContainer">
        @php
            $leadTabs = [
                'all' => ['label' => 'All Leads', 'count' => $tabCounts['all'] ?? 0],
                'new' => ['label' => 'New', 'count' => $tabCounts['new'] ?? 0],
                'no_need' => ['label' => 'No Need', 'count' => $tabCounts['no_need'] ?? 0],
                'contacted' => ['label' => 'Contacted', 'count' => $tabCounts['contacted'] ?? 0],
                'followup' => ['label' => 'Followup', 'count' => $tabCounts['followup'] ?? 0],
            ];
        @endphp
        <!-- Status Tabs -->
        <div class="leads-status-tabs mb-3" role="tablist" aria-label="Lead status tabs">
            @foreach($leadTabs as $tabKey => $tabInfo)
                <button type="button"
                    class="leads-status-tab {{ ($activeTab ?? 'all') === $tabKey ? 'active' : '' }}"
                    data-tab="{{ $tabKey }}"
                    role="tab"
                    aria-selected="{{ ($activeTab ?? 'all') === $tabKey ? 'true' : 'false' }}">
                    <span>{{ $tabInfo['label'] }}</span>
                    <span class="tab-count">{{ $tabInfo['count'] }}</span>
                </button>
            @endforeach
        </div>

        <!-- Top Controls: Per-Page Dropdown & Showing items summary -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 px-1">
            <div class="d-flex align-items-center gap-2 fs-sm fw-semibold text-slate">
                <span class="text-dark">Show</span>
                <select class="form-select form-select-sm per-page-select" style="width: auto; font-weight:700;" onchange="handlePerPageChange(this.value)">
                    @foreach([10, 25, 50, 100] as $size)
                        <option value="{{ $size }}" @selected((int)request('per_page', 10) === $size)>{{ $size }}</option>
                    @endforeach
                </select>
                <span class="text-dark">entries per page</span>
            </div>
            <div class="fs-xs fw-semibold text-slate">
                Showing <strong class="text-dark">{{ $leads->firstItem() ?? 0 }}</strong> to <strong class="text-dark">{{ $leads->lastItem() ?? 0 }}</strong> of <strong class="text-dark">{{ $leads->total() }}</strong> leads
            </div>
        </div>

        <!-- Mobile & Tablet View Cards (no horizontal scroll below xl) -->
        <div class="d-xl-none">
            <div class="d-flex align-items-center gap-2 mb-2 px-1">
                <input type="checkbox" class="form-check-input" id="selectAllMobile">
                <label for="selectAllMobile" class="fs-xs fw-bold text-dark mb-0">Select all on page</label>
            </div>
            <div class="row g-3">
            @forelse($leads as $lead)
                <div class="col-12 col-md-6">
                <div class="luxury-card h-100 p-3 lead-card-mobile" data-lead-id="{{ $lead->id }}">
                    <div class="d-flex justify-content-between gap-2 mb-2">
                        <div class="d-flex gap-2 min-w-0">
                            <input type="checkbox" class="form-check-input lead-checkbox-mobile flex-shrink-0 mt-1" value="{{ $lead->id }}">
                            <a href="{{ route('crm.leads.show',$lead) }}" class="min-w-0 text-decoration-none text-reset">
                                <div class="fw-bold text-indigo fs-6 text-truncate" style="color:#4f46e5;">
                                    {{ $lead->company_name }}
                                    @if($lead->converted_client_id)
                                        <span class="badge bg-success-subtle text-success fs-xs ms-1" title="Converted to Client"><i class="bi bi-person-check me-1"></i>Client</span>
                                    @endif
                                </div>
                                <div class="fs-xs fw-semibold text-primary">{{ $lead->lead_number }}</div>
                            </a>
                        </div>
                        <span class="badge bg-secondary flex-shrink-0 align-self-start">{{ ucfirst($lead->priority) }}</span>
                    </div>
                    <div class="row g-2 fs-xs fw-semibold text-slate mb-2">
                        <div class="col-6"><i class="bi bi-person text-primary me-1"></i>{{ $lead->contact_person ?: '—' }}</div>
                        <div class="col-6"><i class="bi bi-telephone-fill text-success me-1"></i>{{ $lead->phone ?: '—' }}</div>
                        <div class="col-12"><i class="bi bi-person-badge-fill text-warning me-1"></i>{{ $lead->owner?->name ?? 'Unassigned' }}</div>
                        <div class="col-12"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $lead->address ?: '—' }}</div>
                    </div>
                    <div class="d-flex gap-2 mt-2 align-items-start">
                        <div class="flex-grow-1">
                            @can('leads.edit')
                                <select class="form-select form-select-sm lead-status-dropdown" data-lead-id="{{ $lead->id }}">
                                    @foreach($statuses->where('slug', '!=', 'contacted') as $s)
                                        <option value="{{ $s->slug }}" @selected($lead->status===$s->slug)>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            @else
                                <span class="badge" style="background:{{ $statusColors[$lead->status]??'#6c757d' }}">{{ $statuses->firstWhere('slug',$lead->status)?->name ?? ucwords(str_replace('_',' ',$lead->status)) }}</span>
                            @endcan
                            @if(in_array($lead->status, ['meeting_scheduled', 'call_again', 'call-again']))
                                @php
                                    $fu = $lead->followups->firstWhere('status', 'scheduled') ?? $lead->followups->first();
                                @endphp
                                @if($fu && $fu->follow_up_date)
                                    <div class="fs-xs fw-semibold text-dark mt-1 lead-schedule-info">
                                        <i class="bi bi-clock me-1 text-primary"></i>{{ \Carbon\Carbon::parse($fu->follow_up_date)->format('M d, Y') }}
                                        @if($fu->follow_up_time)
                                            {{ \Carbon\Carbon::parse($fu->follow_up_time)->format('h:i A') }}
                                        @endif
                                    </div>
                                @endif
                            @endif
                        </div>
                        @can('leads.edit')
                            <a class="btn btn-action-edit" href="{{ route('crm.leads.edit',$lead) }}"><i class="bi bi-pencil"></i></a>
                        @endcan
                        @can('leads.delete')
                            <form method="POST" action="{{ route('crm.leads.destroy', $lead) }}" onsubmit="return confirm('Are you sure you want to delete this lead?')" class="d-inline m-0">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-action-delete" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        @endcan
                        <a class="btn btn-action-view" href="{{ route('crm.leads.show',$lead) }}"><i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                </div>
            @empty
                <div class="col-12">
                    <x-empty-state title="No leads found" text="Create a lead to get your sales pipeline moving." />
                </div>
            @endforelse
            </div>
        </div>

        <!-- Desktop View Table -->
        <div class="leads-table-wrapper d-none d-xl-block">
            <div class="table-responsive">
                <table class="table leads-table align-middle mb-0" id="leadsTable">
                    <thead>
                        <tr>
                            <th style="width:32px; padding-left:0.75rem !important;"><input type="checkbox" class="form-check-input" id="selectAllLeads"></th>
                            <th>Company / Business</th>
                            <th>Contact Name</th>
                            <th>Address</th>
                            <th>Owner</th>
                            <th>Status</th>
                            <th class="text-end" style="padding-right: 0.85rem !important;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leads as $lead)
                            <tr class="lead-row" data-lead-id="{{ $lead->id }}">
                                <td style="padding-left:0.75rem !important;"><input type="checkbox" class="form-check-input lead-checkbox" value="{{ $lead->id }}"></td>
                                <td data-label="Company / Business">
                                    <a class="fw-bold text-decoration-none fs-6" style="color:#4f46e5;" href="{{ route('crm.leads.show',$lead) }}">{{ $lead->company_name }}</a>
                                    @if($lead->converted_client_id)
                                        <span class="badge bg-success text-white fs-xs ms-1" title="Converted to Client"><i class="bi bi-person-check me-1"></i>Client</span>
                                    @endif
                                    <div class="fs-xs fw-bold text-slate mt-1" style="color:#64748b;">{{ $lead->lead_number }}</div>
                                </td>
                                <td data-label="Contact Name">
                                    <div class="fw-semibold text-dark">{{ $lead->contact_person ?: '—' }}</div>
                                    @if($lead->phone)
                                        <div class="d-flex align-items-center gap-1 fs-xs fw-semibold mt-1" style="color:#64748b;">
                                            <i class="bi bi-telephone-fill" style="color:#4f46e5;"></i>
                                            <span>{{ $lead->phone }}</span>
                                        </div>
                                    @endif
                                </td>
                                <td data-label="Address">
                                    @if($lead->address)
                                        <div class="d-flex align-items-center gap-1 fw-medium text-slate">
                                            <i class="bi bi-geo-alt-fill text-muted fs-xs"></i>
                                            <span>{{ Str::limit($lead->address, 30) }}</span>
                                        </div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td data-label="Owner" class="fw-semibold text-dark">{{ $lead->owner?->name ?? 'Unassigned' }}</td>
                                <td data-label="Status" class="status-cell">
                                    @can('leads.edit')
                                        <select class="form-select form-select-sm lead-status-dropdown fw-bold" data-lead-id="{{ $lead->id }}" style="width:auto;min-width:130px; border-color:#cbd5e1;">
                                            @foreach($statuses->where('slug', '!=', 'contacted') as $s)
                                                <option value="{{ $s->slug }}" @selected($lead->status===$s->slug)>{{ $s->name }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <span class="badge" style="background:{{ $statusColors[$lead->status]??'#6c757d' }}">{{ $statuses->firstWhere('slug',$lead->status)?->name ?? ucwords(str_replace('_',' ',$lead->status)) }}</span>
                                    @endcan
                                    @if(in_array($lead->status, ['meeting_scheduled', 'call_again', 'call-again']))
                                        @php
                                            $fu = $lead->followups->firstWhere('status', 'scheduled') ?? $lead->followups->first();
                                        @endphp
                                        @if($fu && $fu->follow_up_date)
                                            <div class="fs-xs fw-semibold text-dark mt-1 lead-schedule-info">
                                                <i class="bi bi-clock-fill me-1 text-primary"></i>{{ \Carbon\Carbon::parse($fu->follow_up_date)->format('M d, Y') }}
                                                @if($fu->follow_up_time)
                                                    {{ \Carbon\Carbon::parse($fu->follow_up_time)->format('h:i A') }}
                                                @endif
                                            </div>
                                        @endif
                                    @endif
                                </td>
                                <td data-label="Actions" class="text-end" style="padding-right: 0.85rem !important;">
                                    <div class="d-flex gap-1 justify-content-end align-items-center">
                                        @can('leads.edit')
                                            <a class="btn btn-action-edit" href="{{ route('crm.leads.edit',$lead) }}" title="Edit"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @can('leads.delete')
                                            <form method="POST" action="{{ route('crm.leads.destroy', $lead) }}" onsubmit="return confirm('Are you sure you want to delete this lead?')" class="d-inline m-0">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-action-delete" title="Delete"><i class="bi bi-trash"></i></button>
                                            </form>
                                        @endcan
                                        <a class="btn btn-action-view" href="{{ route('crm.leads.show',$lead) }}" title="View"><i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><x-empty-state title="No leads found" text="Create a lead to get your sales pipeline moving." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bottom Pagination Controls Card -->
        <div class="mt-3 luxury-card p-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="fs-xs fw-semibold text-slate">
                    Showing <span class="fw-bold text-dark">{{ $leads->firstItem() ?? 0 }}</span> to <span class="fw-bold text-dark">{{ $leads->lastItem() ?? 0 }}</span> of <span class="fw-bold text-dark">{{ $leads->total() }}</span> leads
                    @if($leads->lastPage() > 1)
                        <span class="ms-1">(Page <span class="fw-bold text-dark">{{ $leads->currentPage() }}</span> of <span class="fw-bold text-dark">{{ $leads->lastPage() }}</span>)</span>
                    @endif
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="d-flex align-items-center gap-1 fs-xs fw-semibold text-slate">
                        <span>Show:</span>
                        <select class="form-select form-select-sm per-page-select" style="width: auto; font-weight:700;" onchange="handlePerPageChange(this.value)">
                            @foreach([10, 25, 50, 100] as $size)
                                <option value="{{ $size }}" @selected((int)request('per_page', 10) === $size)>{{ $size }}</option>
                            @endforeach
                        </select>
                        <span>per page</span>
                    </div>

                    @if($leads->lastPage() > 1)
                        <form method="GET" action="{{ route('crm.leads.index') }}" class="d-flex align-items-center gap-1 fs-xs fw-semibold text-slate ms-md-2" id="leadsJumpForm">
                            @foreach(request()->except(['page']) as $k => $v)
                                @if(is_array($v))
                                    @foreach($v as $arrVal)
                                        <input type="hidden" name="{{ $k }}[]" value="{{ $arrVal }}">
                                    @endforeach
                                @else
                                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                @endif
                            @endforeach
                            <span>Go to page:</span>
                            <input type="number" name="page" min="1" max="{{ $leads->lastPage() }}" value="{{ $leads->currentPage() }}" class="form-control form-control-sm text-center px-1 fw-bold" style="width: 60px;" required>
                            <button type="submit" class="btn btn-sm btn-primary px-2 py-0 fs-xs fw-bold" style="height:28px;">Go</button>
                        </form>
                    @endif

                    <div class="ms-md-2">
                        {{ $leads->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Scroll to Top Button -->
<button id="scrollToTopBtn" type="button" class="btn btn-primary rounded-circle shadow-lg" style="position: fixed; bottom: 25px; right: 25px; width: 44px; height: 44px; display: none; justify-content: center; align-items: center; z-index: 9999; border: none; background: #4f46e5;" title="Scroll to Top">
    <i class="bi bi-arrow-up fs-5"></i>
</button>

<script>
    // AJAX Page Loader (No Full Page Reload)
    function loadLeadsAjax(url) {
        var container = document.getElementById('leadsTableContainer');
        if (!container) {
            window.location.href = url;
            return;
        }
        container.style.opacity = '0.5';
        
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function(res) { return res.text(); })
        .then(function(html) {
            var parser = new DOMParser();
            var doc = parser.parseFromString(html, 'text/html');
            var newContent = doc.getElementById('leadsTableContainer');
            if (newContent) {
                container.innerHTML = newContent.innerHTML;
                container.style.opacity = '1';
                history.pushState(null, '', url);
                bindEvents();
            } else {
                window.location.href = url;
            }
        })
        .catch(function(err) {
            container.style.opacity = '1';
            window.location.href = url;
        });
    }

    function handlePerPageChange(val) {
        var url = new URL(window.location.href);
        url.searchParams.set('per_page', val);
        url.searchParams.set('page', '1');
        loadLeadsAjax(url.toString());
    }

    function validatePageJump(form, maxPage) {
        var input = form.querySelector('input[name="page"]');
        var val = parseInt(input.value, 10);
        if (isNaN(val) || val < 1 || val > maxPage) {
            alert('Please enter a valid page number between 1 and ' + maxPage);
            return false;
        }
        return true;
    }

    // Scroll Position Persistence
    window.addEventListener('beforeunload', function() {
        sessionStorage.setItem('leads_page_scroll_y', window.scrollY);
    });

    document.addEventListener('DOMContentLoaded', function() {
        var savedY = sessionStorage.getItem('leads_page_scroll_y');
        if (savedY !== null) {
            window.scrollTo({ top: parseInt(savedY, 10), behavior: 'instant' });
        }

        // Scroll to top floating button logic
        var topBtn = document.getElementById('scrollToTopBtn');
        if (topBtn) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 250) {
                    topBtn.style.display = 'flex';
                } else {
                    topBtn.style.display = 'none';
                }
            });
            topBtn.addEventListener('click', function() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        // Filters Auto Submit via AJAX
        var filterForm = document.getElementById('leadsFilterForm');
        var filterTimeout;
        document.querySelectorAll('.auto-filter').forEach(function(sel) {
            if (sel.tagName === 'SELECT') {
                sel.addEventListener('change', function() {
                    triggerFilterAjax();
                });
            } else {
                sel.addEventListener('input', function() {
                    clearTimeout(filterTimeout);
                    filterTimeout = setTimeout(function() {
                        triggerFilterAjax();
                    }, 400);
                });
            }
        });

        function triggerFilterAjax() {
            var params = new URLSearchParams(new FormData(filterForm));
            var currentParams = new URLSearchParams(window.location.search);
            if (currentParams.has('per_page')) {
                params.set('per_page', currentParams.get('per_page'));
            }
            params.set('page', '1');
            loadLeadsAjax(window.location.pathname + '?' + params.toString());
        }

        document.getElementById('resetFilters').addEventListener('click', function() {
            filterForm.reset();
            loadLeadsAjax('{{ route('crm.leads.index') }}');
        });

        // Statuses Modal Inline Edit Toggle
        document.addEventListener('click', function(e) {
            var editBtn = e.target.closest('#statusesModal .status-edit-toggle');
            if (editBtn) {
                var row = editBtn.closest('.status-item-row');
                var form = row ? row.querySelector('.status-edit-form') : null;
                if (form) {
                    form.classList.remove('d-none');
                    form.classList.add('d-flex');
                    var input = form.querySelector('input[name="name"]');
                    if (input) input.focus();
                }
                return;
            }
            var cancelBtn = e.target.closest('#statusesModal .status-edit-cancel');
            if (cancelBtn) {
                var row = cancelBtn.closest('.status-item-row');
                var form = row ? row.querySelector('.status-edit-form') : null;
                if (form) {
                    form.classList.add('d-none');
                    form.classList.remove('d-flex');
                }
            }
        });

        // Lead Status Tabs Click Handler
        document.addEventListener('click', function(e) {
            var tabBtn = e.target.closest('#leadsTableContainer .leads-status-tab');
            if (!tabBtn) return;

            var selectedTab = tabBtn.getAttribute('data-tab') || 'all';
            var statusSelect = document.getElementById('filter-status');
            if (statusSelect) {
                statusSelect.value = '';
            }

            var url = new URL(window.location.href);
            url.searchParams.delete('status');
            if (selectedTab === 'all') {
                url.searchParams.delete('tab');
            } else {
                url.searchParams.set('tab', selectedTab);
            }
            url.searchParams.set('page', '1');
            loadLeadsAjax(url.toString());
        });

        // Intercept Pagination Links Click for AJAX
        document.addEventListener('click', function(e) {
            var pageLink = e.target.closest('#leadsTableContainer .pagination a');
            if (pageLink && pageLink.href) {
                e.preventDefault();
                loadLeadsAjax(pageLink.href);
            }
        });

        // Intercept Page Jump Submit
        document.addEventListener('submit', function(e) {
            var jumpForm = e.target.closest('#leadsJumpForm');
            if (jumpForm) {
                e.preventDefault();
                var maxPage = {{ $leads->lastPage() }};
                if (!validatePageJump(jumpForm, maxPage)) return;
                var pageInput = jumpForm.querySelector('input[name="page"]');
                var url = new URL(window.location.href);
                url.searchParams.set('page', pageInput.value);
                loadLeadsAjax(url.toString());
            }
        });

        // Handle Browser Back/Forward buttons
        window.addEventListener('popstate', function() {
            loadLeadsAjax(window.location.href);
        });

        bindEvents();
    });

    // Helper to re-bind checkboxes and dropdown handlers after AJAX table update
    function bindEvents() {
        var selectAll = document.getElementById('selectAllLeads');
        var selectAllMobile = document.getElementById('selectAllMobile');

        if (selectAll) {
            selectAll.addEventListener('change', function() {
                document.querySelectorAll('.lead-checkbox').forEach(function(cb) {
                    cb.checked = selectAll.checked;
                });
                updateBulkDeleteState();
            });
        }
        if (selectAllMobile) {
            selectAllMobile.addEventListener('change', function() {
                document.querySelectorAll('.lead-checkbox-mobile').forEach(function(cb) {
                    cb.checked = selectAllMobile.checked;
                });
                updateBulkDeleteState();
            });
        }

        document.querySelectorAll('.lead-checkbox, .lead-checkbox-mobile').forEach(function(cb) {
            cb.addEventListener('change', updateBulkDeleteState);
        });

        if (typeof bindStatusDropdowns === 'function') {
            bindStatusDropdowns();
        }
    }

    function updateBulkDeleteState() {
        var ids = [];
        document.querySelectorAll('.lead-checkbox:checked, .lead-checkbox-mobile:checked').forEach(function(cb) {
            if (!ids.includes(cb.value)) ids.push(cb.value);
        });
        var btn = document.getElementById('bulkDeleteBtn');
        var countSpan = document.getElementById('selectedCount');
        if (btn && countSpan) {
            countSpan.textContent = ids.length;
            if (ids.length > 0) {
                btn.classList.remove('d-none');
            } else {
                btn.classList.add('d-none');
            }
        }
        var assignBtn = document.getElementById('bulkAssignBtn');
        var assignCountSpans = document.querySelectorAll('.selected-assign-count');
        if (assignBtn) {
            assignCountSpans.forEach(function(s) { s.textContent = ids.length; });
            if (ids.length > 0) {
                assignBtn.classList.remove('d-none');
            } else {
                assignBtn.classList.add('d-none');
            }
        }
    }
</script>
@endsection

@push('modals')
@can('leads.edit')
<div class="modal fade" id="meetingScheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="scheduleModalTitle"><i class="bi bi-calendar-event text-success me-2" id="scheduleModalIcon"></i><span id="scheduleModalTitleText">Schedule Meeting</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted fs-sm mb-3">Set date &amp; time for <strong id="meetingLeadName"></strong>. A notification will be sent to the owner, Sales Manager, and Admin.</p>
                <div class="row g-3">
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-500">Date <span class="text-danger">*</span></label>
                        <input type="date" id="meetingFollowUpDate" class="form-control" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-500">Time <span class="text-muted fs-xs">(Optional)</span></label>
                        <input type="time" id="meetingFollowUpTime" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="btnConfirmMeeting"><i class="bi bi-check2 me-1"></i><span id="scheduleModalBtnText">Schedule Meeting</span></button>
            </div>
        </div>
    </div>
</div>
@endcan
@endpush

@push('scripts')
@can('leads.edit')
<script>
var bindStatusDropdowns;
(function() {
    var pendingLeadId = null;
    var pendingSelect = null;
    var pendingOriginalValue = null;
    var pendingNewStatus = null;

    function getBootstrapModal(element) {
        var bs = typeof bootstrap !== 'undefined' ? bootstrap : (window.bootstrap || null);
        if (bs && bs.Modal) {
            return bs.Modal.getInstance(element) || new bs.Modal(element);
        }
        return null;
    }

    function notifyToast(type, msg) {
        if (typeof toastr !== 'undefined' && typeof toastr[type] === 'function') {
            toastr[type](msg);
        } else if (typeof window.showToast === 'function') {
            window.showToast(type, msg);
        } else {
            console.log('[' + type + '] ' + msg);
        }
    }

    function formatTime12h(timeStr) {
        if (!timeStr) return '';
        var parts = timeStr.split(':');
        var hours = parseInt(parts[0], 10);
        var minutes = parts[1];
        var ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12;
        return (hours < 10 ? '0' + hours : hours) + ':' + minutes + ' ' + ampm;
    }

    function formatDateFormatted(dateStr) {
        if (!dateStr) return '';
        var d = new Date(dateStr + 'T00:00:00');
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        return months[d.getMonth()] + ' ' + (d.getDate() < 10 ? '0' + d.getDate() : d.getDate()) + ', ' + d.getFullYear();
    }

    function setupMeetingConfirm() {
        var btnConfirm = document.getElementById('btnConfirmMeeting');
        if (!btnConfirm || btnConfirm.dataset.bound) return;
        btnConfirm.dataset.bound = 'true';

        btnConfirm.addEventListener('click', function() {
            var date = document.getElementById('meetingFollowUpDate').value;
            var time = document.getElementById('meetingFollowUpTime').value;
            if (!date) { notifyToast('error', 'Please select date.'); return; }

            if (pendingSelect) {
                pendingSelect.value = pendingNewStatus;
            }
            var modalEl = document.getElementById('meetingScheduleModal');
            var modal = modalEl ? getBootstrapModal(modalEl) : null;
            if (modal) modal.hide();
            notifyToast('info', 'Saving schedule...');

            fetch('{{ url('/crm/leads') }}/' + pendingLeadId + '/status', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ status: pendingNewStatus, follow_up_date: date, follow_up_time: time })
            })
            .then(function(r) {
                return r.json().then(function(data) {
                    return { ok: r.ok, data: data };
                });
            })
            .then(function(res) {
                var data = res.data || {};
                if (res.ok && data.success) {
                    notifyToast('success', data.message || 'Status updated successfully.');
                    pendingOriginalValue = pendingNewStatus;

                    if (pendingSelect) {
                        pendingSelect.dataset.originalValue = pendingNewStatus;
                        var parentDiv = pendingSelect.closest('.flex-grow-1') || pendingSelect.closest('td') || pendingSelect.parentElement;
                        var infoEl = parentDiv.querySelector('.lead-schedule-info');
                        var formattedText = formatDateFormatted(date) + (time ? ' ' + formatTime12h(time) : '');
                        if (infoEl) {
                            infoEl.innerHTML = '<i class="bi bi-clock me-1 text-primary"></i>' + formattedText;
                        } else {
                            var newDiv = document.createElement('div');
                            newDiv.className = 'fs-xs text-muted mt-1 lead-schedule-info';
                            newDiv.innerHTML = '<i class="bi bi-clock me-1 text-primary"></i>' + formattedText;
                            parentDiv.appendChild(newDiv);
                        }
                    }
                    if (typeof loadLeadsAjax === 'function') {
                        loadLeadsAjax(window.location.href);
                    }
                } else {
                    notifyToast('error', data.message || 'Failed to update status.');
                    if (pendingSelect) pendingSelect.value = pendingOriginalValue;
                }
            })
            .catch(function() {
                notifyToast('error', 'Failed to update status.');
                if (pendingSelect) pendingSelect.value = pendingOriginalValue;
            });
        });
    }

    bindStatusDropdowns = function() {
        document.querySelectorAll('.lead-status-dropdown').forEach(function(select) {
            if (select.dataset.bound) return;
            select.dataset.bound = "true";
            select.dataset.originalValue = select.value;

            select.addEventListener('change', function() {
                var leadId = this.getAttribute('data-lead-id');
                var newStatus = this.value;
                var prevStatus = this.dataset.originalValue || '';

                if (newStatus === 'meeting_scheduled' || newStatus === 'call_again' || newStatus === 'call-again') {
                    pendingLeadId = leadId;
                    pendingSelect = this;
                    pendingOriginalValue = prevStatus;
                    pendingNewStatus = newStatus;

                    var isCall = newStatus === 'call_again' || newStatus === 'call-again';
                    document.getElementById('scheduleModalTitleText').textContent = isCall ? 'Schedule Call Again' : 'Schedule Meeting';
                    document.getElementById('scheduleModalBtnText').textContent = isCall ? 'Schedule Call' : 'Schedule Meeting';
                    document.getElementById('scheduleModalIcon').className = isCall ? 'bi bi-telephone-outbound text-warning me-2' : 'bi bi-calendar-event text-success me-2';

                    var rowOrCard = this.closest('tr') || this.closest('.lead-card-mobile');
                    var linkEl = rowOrCard ? rowOrCard.querySelector('a') : null;
                    var name = linkEl ? linkEl.textContent.trim() : 'this lead';
                    document.getElementById('meetingLeadName').textContent = name;
                    document.getElementById('meetingFollowUpDate').value = '';
                    document.getElementById('meetingFollowUpTime').value = '';

                    var modalEl = document.getElementById('meetingScheduleModal');
                    var modal = modalEl ? getBootstrapModal(modalEl) : null;
                    if (modal) modal.show();
                    this.value = prevStatus;
                    return;
                }

                var currentSelect = this;
                fetch('{{ url('/crm/leads') }}/' + leadId + '/status', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(function(r) {
                    return r.json().then(function(data) {
                        return { ok: r.ok, data: data };
                    });
                })
                .then(function(res) {
                    var data = res.data || {};
                    if (res.ok && data.success) {
                        notifyToast('success', data.message || 'Status updated.');
                        currentSelect.dataset.originalValue = newStatus;
                        var parentDiv = currentSelect.closest('.flex-grow-1') || currentSelect.closest('td') || currentSelect.parentElement;
                        var infoEl = parentDiv.querySelector('.lead-schedule-info');
                        if (infoEl) infoEl.remove();
                        if (typeof loadLeadsAjax === 'function') {
                            loadLeadsAjax(window.location.href);
                        }
                    } else {
                        notifyToast('error', data.message || 'Failed to update status.');
                        currentSelect.value = prevStatus;
                    }
                })
                .catch(function() {
                    notifyToast('error', 'Failed to update status.');
                    currentSelect.value = prevStatus;
                });
            });
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            setupMeetingConfirm();
            bindStatusDropdowns();
        });
    } else {
        setupMeetingConfirm();
        bindStatusDropdowns();
    }
})();
</script>
@endcan
<script>
(function() {
    function getSelectedIds() {
        var ids = [];
        document.querySelectorAll('.lead-checkbox:checked, .lead-checkbox-mobile:checked').forEach(function(cb) {
            ids.push(cb.value);
        });
        return ids;
    }

    function getFilterParams() {
        var params = new URLSearchParams(window.location.search);
        var result = {};
        ['search', 'status', 'from_date', 'to_date', 'owner_id'].forEach(function(key) {
            if (params.get(key)) result[key] = params.get(key);
        });
        return result;
    }

    document.addEventListener('DOMContentLoaded', function() {
        var printBtn = document.getElementById('printSelectedBtn');
        if (printBtn) {
            printBtn.addEventListener('click', function() {
                var ids = getSelectedIds();
                var url;
                if (ids.length > 0) {
                    url = '{{ route("crm.leads.print") }}?selected=' + ids.join(',');
                } else {
                    var filters = getFilterParams();
                    var qs = new URLSearchParams(filters).toString();
                    url = '{{ route("crm.leads.print") }}' + (qs ? '?' + qs : '');
                }
                if (typeof printUrlInHiddenFrame === 'function') {
                    printUrlInHiddenFrame(url);
                } else {
                    window.open(url, '_blank');
                }
            });
        }

        var bulkBtn = document.getElementById('bulkDeleteBtn');
        if (bulkBtn) {
            bulkBtn.addEventListener('click', function() {
                var ids = getSelectedIds();
                if (ids.length === 0) {
                    alert('Please select at least one lead to delete.');
                    return;
                }
                if (confirm('Are you sure you want to delete ' + ids.length + ' selected lead(s)?')) {
                    var container = document.getElementById('bulkDeleteInputs');
                    container.innerHTML = '';
                    ids.forEach(function(id) {
                        var input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = id;
                        container.appendChild(input);
                    });
                    document.getElementById('bulkDeleteForm').submit();
                }
            });
        }

        var bulkAssignBtn = document.getElementById('bulkAssignBtn');
        if (bulkAssignBtn) {
            bulkAssignBtn.addEventListener('click', function() {
                var ids = getSelectedIds();
                var container = document.getElementById('bulkAssignHiddenInputs');
                if (container) {
                    container.innerHTML = '';
                    ids.forEach(function(id) {
                        var input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = id;
                        container.appendChild(input);
                    });
                }
                var assignCountSpans = document.querySelectorAll('.selected-assign-count');
                assignCountSpans.forEach(function(s) { s.textContent = ids.length; });
                if (typeof updateBulkSplitPreview === 'function') {
                    updateBulkSplitPreview();
                }
            });
        }

        var distModalEl = document.getElementById('distributeLeadsModal');
        if (distModalEl) {
            distModalEl.addEventListener('show.bs.modal', function() {
                if (typeof updatePoolCounts === 'function') {
                    updatePoolCounts();
                }
            });
        }
    });

    window.poolCounts = {
        unassigned: {{ (int) $unassignedCount }},
        my_leads: {{ (int) $myLeadsCount }},
        all: {{ (int) $totalLeadsCount }}
    };

    window.updatePoolCounts = function() {
        var pool = document.querySelector('input[name="source_pool"]:checked')?.value || 'unassigned';
        var max = window.poolCounts[pool] ?? 0;
        var limitInput = document.getElementById('distributeTotalLimit');
        if (limitInput && limitInput.dataset.userEdited !== 'true') {
            limitInput.placeholder = 'All available (' + max + ' leads)';
        }
        calculateDistributionPreview();
    };

    window.setDistributeMax = function() {
        var pool = document.querySelector('input[name="source_pool"]:checked')?.value || 'unassigned';
        var max = window.poolCounts[pool] ?? 0;
        var limitInput = document.getElementById('distributeTotalLimit');
        if (limitInput) {
            limitInput.value = max;
            limitInput.dataset.userEdited = 'true';
            calculateDistributionPreview();
        }
    };

    window.calculateDistributionPreview = function() {
        var pool = document.querySelector('input[name="source_pool"]:checked')?.value || 'unassigned';
        var maxAvailable = window.poolCounts[pool] ?? 0;
        var limitInput = document.getElementById('distributeTotalLimit');
        var count = limitInput && limitInput.value ? parseInt(limitInput.value, 10) : maxAvailable;
        if (isNaN(count) || count < 0) count = 0;
        if (count > maxAvailable && maxAvailable > 0) count = maxAvailable;

        var checkedSalesmen = document.querySelectorAll('.distribute-salesman-cb:checked');
        var numSalesmen = checkedSalesmen.length;

        var previewText = document.getElementById('distributePreviewText');
        var confirmBtn = document.getElementById('confirmDistributeBtn');

        var mode = document.querySelector('input[name="distribution_mode"]:checked')?.value || 'equal';

        if (mode === 'custom') {
            calculateCustomTotal();
            return;
        }

        if (numSalesmen === 0) {
            if (previewText) previewText.innerHTML = '<span class="text-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>Please select at least 1 salesman.</span>';
            if (confirmBtn) confirmBtn.disabled = true;
            return;
        }

        if (count === 0) {
            if (previewText) previewText.innerHTML = '<span class="text-warning"><i class="bi bi-exclamation-circle-fill me-1"></i>No leads available in selected pool to distribute.</span>';
            if (confirmBtn) confirmBtn.disabled = true;
            return;
        }

        var perPerson = Math.floor(count / numSalesmen);
        var remainder = count % numSalesmen;
        var html = '<strong>' + count.toLocaleString() + ' leads</strong> will be distributed among <strong>' + numSalesmen + ' salesmen</strong>: ~<strong>' + perPerson.toLocaleString() + ' leads each</strong>';
        if (remainder > 0) {
            html += ' <small class="text-muted">(' + remainder + ' remainder distributed round-robin)</small>';
        }
        html += '.';

        if (previewText) previewText.innerHTML = html;
        if (confirmBtn) confirmBtn.disabled = false;
    };

    window.toggleAllDistributeSalesmen = function(check) {
        document.querySelectorAll('.distribute-salesman-cb').forEach(function(cb) {
            cb.checked = check;
        });
        calculateDistributionPreview();
    };

    window.handleDistModeChange = function() {
        var mode = document.querySelector('input[name="distribution_mode"]:checked')?.value || 'equal';
        var customBox = document.getElementById('customCountsContainer');

        if (mode === 'custom') {
            if (customBox) customBox.classList.remove('d-none');
            calculateCustomTotal();
        } else {
            if (customBox) customBox.classList.add('d-none');
            calculateDistributionPreview();
        }
    };

    window.calculateCustomTotal = function() {
        var total = 0;
        document.querySelectorAll('.custom-count-field').forEach(function(input) {
            var val = parseInt(input.value, 10);
            if (!isNaN(val) && val > 0) total += val;
        });
        var summary = document.getElementById('customTotalSummary');
        if (summary) summary.textContent = total.toLocaleString();

        var previewText = document.getElementById('distributePreviewText');
        var confirmBtn = document.getElementById('confirmDistributeBtn');
        if (previewText) {
            previewText.innerHTML = '<strong>' + total.toLocaleString() + ' leads</strong> configured for custom distribution across salesmen.';
        }
        if (confirmBtn) confirmBtn.disabled = (total <= 0);
    };

    window.handleBulkAssignTypeChange = function(type) {
        var singleBox = document.getElementById('bulkAssignSingleContainer');
        var multiBox = document.getElementById('bulkAssignMultiContainer');
        if (singleBox) singleBox.classList.toggle('d-none', type !== 'single');
        if (multiBox) multiBox.classList.toggle('d-none', type !== 'equal');
        if (type === 'equal') {
            updateBulkSplitPreview();
        }
    };

    window.toggleBulkMultiSalesmen = function() {
        var cbs = document.querySelectorAll('.bulk-multi-salesman-cb');
        var anyUnchecked = Array.from(cbs).some(function(cb) { return !cb.checked; });
        cbs.forEach(function(cb) { cb.checked = anyUnchecked; });
        updateBulkSplitPreview();
    };

    window.updateBulkSplitPreview = function() {
        var countSpan = document.querySelector('.selected-assign-count');
        var count = countSpan ? parseInt(countSpan.textContent, 10) : 0;
        var checked = document.querySelectorAll('.bulk-multi-salesman-cb:checked').length;
        var text = document.getElementById('bulkSplitPreviewText');
        if (text) {
            if (checked === 0) {
                text.textContent = 'Please check at least one salesman.';
            } else {
                var per = Math.floor(count / checked);
                text.textContent = count + ' leads ÷ ' + checked + ' salesmen = ~' + per + ' leads each.';
            }
        }
    };

    window.toggleImportAssignOptions = function(opt) {
        var singleBox = document.getElementById('importSingleUserBox');
        var splitBox = document.getElementById('importSplitUsersBox');
        if (singleBox) singleBox.classList.toggle('d-none', opt !== 'single');
        if (splitBox) splitBox.classList.toggle('d-none', opt !== 'split');
    };

    window.toggleImportSplitCheckboxes = function(check) {
        document.querySelectorAll('.import-split-cb').forEach(function(cb) {
            cb.checked = check;
        });
    };

    window.toggleGoogleSheetAssignOptions = function(opt) {
        var singleBox = document.getElementById('gsheetSingleUserBox');
        var splitBox = document.getElementById('gsheetSplitUsersBox');
        if (singleBox) singleBox.classList.toggle('d-none', opt !== 'single');
        if (splitBox) splitBox.classList.toggle('d-none', opt !== 'split');
    };

    window.toggleGoogleSheetSplitCheckboxes = function(check) {
        document.querySelectorAll('.gsheet-split-cb').forEach(function(cb) {
            cb.checked = check;
        });
    };
})();
</script>
@can('leads.delete')
<form id="bulkDeleteForm" method="POST" action="{{ route('crm.leads.bulk-delete') }}" class="d-none">
    @csrf
    <div id="bulkDeleteInputs"></div>
</form>
@endcan
@endpush
@push('modals')
<div class="modal fade" id="importLeadsModal" tabindex="-1" aria-labelledby="importLeadsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="{{ route('crm.leads.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="importLeadsModalLabel"><i class="bi bi-upload me-1 text-primary"></i>Import Leads</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-2">Upload an Excel (.xlsx, .xls) or CSV file to bulk-create leads. <a href="{{ route('crm.leads.import-template') }}" class="text-decoration-none fw-semibold text-primary"><i class="bi bi-filetype-csv me-1"></i>Download template</a></p>
                    <div class="alert alert-info py-2 px-3 mb-3 border-0 bg-info-subtle text-info-emphasis rounded-3">
                        <small class="d-block fw-semibold mb-1">Required fields (must be filled):</small>
                        <small class="d-block">• <strong>Phone Number</strong> — contact mobile number</small>
                        <small class="d-block text-muted mt-1">All other fields are optional and will use defaults if left empty.</small>
                    </div>
                    <input type="file" name="file" class="form-control rounded-3" accept=".xlsx,.xls,.csv,text/csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel" required>

                    @if($canAssign)
                    <div class="mt-3 pt-3 border-top">
                        <label class="form-label fw-bold fs-xs text-uppercase text-muted mb-2"><i class="bi bi-person-gear me-1"></i>Automatic Lead Assignment on Import</label>
                        <div class="d-flex flex-column gap-2 mb-3">
                            <label class="form-check p-2 border rounded-2 cursor-pointer mb-0">
                                <input class="form-check-input import-assign-radio ms-0 me-2" type="radio" name="assign_option" id="importAssignMe" value="me" checked onchange="toggleImportAssignOptions('me')">
                                <span class="fs-xs fw-semibold">Assign all to Me (Admin)</span>
                            </label>
                            <label class="form-check p-2 border rounded-2 cursor-pointer mb-0">
                                <input class="form-check-input import-assign-radio ms-0 me-2" type="radio" name="assign_option" id="importAssignUnassigned" value="unassigned" onchange="toggleImportAssignOptions('unassigned')">
                                <span class="fs-xs fw-semibold text-muted">Leave as Unassigned leads (assign later)</span>
                            </label>
                            <label class="form-check p-2 border rounded-2 cursor-pointer mb-0">
                                <input class="form-check-input import-assign-radio ms-0 me-2" type="radio" name="assign_option" id="importAssignSingle" value="single" onchange="toggleImportAssignOptions('single')">
                                <span class="fs-xs fw-semibold">Assign all to a specific Salesman</span>
                            </label>
                            <label class="form-check p-2 border rounded-2 cursor-pointer mb-0 bg-primary-subtle border-primary-subtle">
                                <input class="form-check-input import-assign-radio ms-0 me-2" type="radio" name="assign_option" id="importAssignSplit" value="split" onchange="toggleImportAssignOptions('split')">
                                <span class="fs-xs fw-bold text-primary"><i class="bi bi-diagram-3-fill me-1"></i>Auto-Split & Distribute equally among Salesmen (e.g. 1000 leads &rarr; 200 each)</span>
                            </label>
                        </div>

                        <div id="importSingleUserBox" class="d-none mb-3">
                            <label class="form-label fs-xs fw-bold text-muted mb-1">Select Salesman:</label>
                            <select name="assign_single_id" class="form-select form-select-sm rounded-2">
                                @foreach($salesTeam as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->roles->pluck('name')->implode(', ') ?: 'Staff' }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="importSplitUsersBox" class="d-none mb-3 p-3 border rounded-3 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fs-xs fw-bold text-dark">Check salesmen to divide imported leads:</span>
                                <div>
                                    <button type="button" class="btn btn-link btn-sm p-0 fs-xs text-decoration-none" onclick="toggleImportSplitCheckboxes(true)">All</button>
                                    <span class="text-muted mx-1">&middot;</span>
                                    <button type="button" class="btn btn-link btn-sm p-0 fs-xs text-decoration-none" onclick="toggleImportSplitCheckboxes(false)">None</button>
                                </div>
                            </div>
                            <div class="row g-2" style="max-height: 160px; overflow-y: auto;">
                                @foreach($salesTeam as $u)
                                    <div class="col-6">
                                        <div class="p-1 px-2 border rounded-2 bg-white d-flex align-items-center gap-2">
                                            <input class="form-check-input import-split-cb mt-0" type="checkbox" name="assign_split_ids[]" value="{{ $u->id }}" id="import_user_{{ $u->id }}" checked>
                                            <label class="form-check-label fs-xs fw-semibold text-truncate mb-0 cursor-pointer" for="import_user_{{ $u->id }}" title="{{ $u->name }}">
                                                {{ $u->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <small class="text-muted d-block mt-2 fs-xs"><i class="bi bi-info-circle me-1"></i>Example: If 1,000 leads are in the file and 5 salesmen are checked, each salesman will automatically get 200 leads upon import.</small>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3"><i class="bi bi-upload me-1"></i>Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

@can('leads.create')
@php
    $gsUrl = $googleSheetSettings['sheet_url'] ?? '';
    $gsAssign = $googleSheetSettings['assign_option'] ?? 'me';
    $gsSingleId = $googleSheetSettings['assign_single_id'] ?? '';
    $gsSplitIds = is_array($googleSheetSettings['assign_split_ids'] ?? null) ? $googleSheetSettings['assign_split_ids'] : [];
@endphp
<div class="modal fade" id="googleSheetModal" tabindex="-1" aria-labelledby="googleSheetModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="{{ route('crm.leads.google-sheet.settings') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="googleSheetModalLabel"><i class="bi bi-file-earmark-spreadsheet me-1 text-success"></i>Connect Google Sheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success py-2 px-3 mb-3 border-0 bg-success-subtle text-success-emphasis rounded-3">
                        <small class="d-block fw-semibold mb-1">Setup Instructions (Works on Local &amp; Live):</small>
                        <small class="d-block">1. Open your Google Sheet → click <strong>Share</strong> → set access to <strong>Anyone with the link (Viewer)</strong> (or <em>File → Share → Publish to web → CSV</em>).</small>
                        <small class="d-block mt-1">2. Make sure column headers match the <a href="{{ route('crm.leads.import-template') }}" class="fw-semibold text-success-emphasis">Import Template</a> (<code>Company *</code>, <code>Phone *</code>, <code>Contact Person</code>, <code>Email</code>, etc.).</small>
                        <small class="d-block mt-1">3. Paste the sheet link below and click <strong>Save &amp; Sync Now</strong>. Duplicate phone numbers are automatically skipped.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Google Sheet URL <span class="text-danger">*</span></label>
                        <input type="url" name="sheet_url" class="form-control rounded-3" placeholder="https://docs.google.com/spreadsheets/d/..." value="{{ old('sheet_url', $gsUrl) }}" required>
                    </div>

                    @if(!empty($googleSheetSettings['last_synced_at']))
                        <div class="p-2 px-3 mb-3 rounded-3 bg-light border small">
                            <div class="fw-semibold text-dark"><i class="bi bi-clock-history me-1 text-success"></i>Last Synced: {{ $googleSheetSettings['last_synced_at'] }}</div>
                            @if(!empty($googleSheetSettings['last_sync_summary']))
                                <div class="text-muted fs-xs mt-1">{{ $googleSheetSettings['last_sync_summary'] }}</div>
                            @endif
                        </div>
                    @endif

                    @if($canAssign)
                    <div class="mt-3 pt-3 border-top">
                        <label class="form-label fw-bold fs-xs text-uppercase text-muted mb-2"><i class="bi bi-person-gear me-1"></i>Automatic Lead Assignment on Sync</label>
                        <div class="d-flex flex-column gap-2 mb-3">
                            <label class="form-check p-2 border rounded-2 cursor-pointer mb-0">
                                <input class="form-check-input ms-0 me-2" type="radio" name="assign_option" value="me" {{ $gsAssign === 'me' ? 'checked' : '' }} onchange="toggleGoogleSheetAssignOptions('me')">
                                <span class="fs-xs fw-semibold">Assign all to Me (Admin)</span>
                            </label>
                            <label class="form-check p-2 border rounded-2 cursor-pointer mb-0">
                                <input class="form-check-input ms-0 me-2" type="radio" name="assign_option" value="unassigned" {{ $gsAssign === 'unassigned' ? 'checked' : '' }} onchange="toggleGoogleSheetAssignOptions('unassigned')">
                                <span class="fs-xs fw-semibold text-muted">Leave as Unassigned leads (assign later)</span>
                            </label>
                            <label class="form-check p-2 border rounded-2 cursor-pointer mb-0">
                                <input class="form-check-input ms-0 me-2" type="radio" name="assign_option" value="single" {{ $gsAssign === 'single' ? 'checked' : '' }} onchange="toggleGoogleSheetAssignOptions('single')">
                                <span class="fs-xs fw-semibold">Assign all to a specific Salesman</span>
                            </label>
                            <label class="form-check p-2 border rounded-2 cursor-pointer mb-0 bg-primary-subtle border-primary-subtle">
                                <input class="form-check-input ms-0 me-2" type="radio" name="assign_option" value="split" {{ $gsAssign === 'split' ? 'checked' : '' }} onchange="toggleGoogleSheetAssignOptions('split')">
                                <span class="fs-xs fw-bold text-primary"><i class="bi bi-diagram-3-fill me-1"></i>Auto-Split &amp; Distribute equally among Salesmen</span>
                            </label>
                        </div>

                        <div id="gsheetSingleUserBox" class="{{ $gsAssign === 'single' ? '' : 'd-none' }} mb-3">
                            <label class="form-label fs-xs fw-bold text-muted mb-1">Select Salesman:</label>
                            <select name="assign_single_id" class="form-select form-select-sm rounded-2">
                                @foreach($salesTeam as $u)
                                    <option value="{{ $u->id }}" {{ (string) $gsSingleId === (string) $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->roles->pluck('name')->implode(', ') ?: 'Staff' }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="gsheetSplitUsersBox" class="{{ $gsAssign === 'split' ? '' : 'd-none' }} mb-3 p-3 border rounded-3 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fs-xs fw-bold text-dark">Check salesmen to divide synced leads:</span>
                                <div>
                                    <button type="button" class="btn btn-link btn-sm p-0 fs-xs text-decoration-none" onclick="toggleGoogleSheetSplitCheckboxes(true)">All</button>
                                    <span class="text-muted mx-1">&middot;</span>
                                    <button type="button" class="btn btn-link btn-sm p-0 fs-xs text-decoration-none" onclick="toggleGoogleSheetSplitCheckboxes(false)">None</button>
                                </div>
                            </div>
                            <div class="row g-2" style="max-height: 160px; overflow-y: auto;">
                                @foreach($salesTeam as $u)
                                    @php $isChecked = empty($gsSplitIds) || in_array($u->id, $gsSplitIds); @endphp
                                    <div class="col-6">
                                        <div class="p-1 px-2 border rounded-2 bg-white d-flex align-items-center gap-2">
                                            <input class="form-check-input gsheet-split-cb mt-0" type="checkbox" name="assign_split_ids[]" value="{{ $u->id }}" id="gsheet_user_{{ $u->id }}" {{ $isChecked ? 'checked' : '' }}>
                                            <label class="form-check-label fs-xs fw-semibold text-truncate mb-0 cursor-pointer" for="gsheet_user_{{ $u->id }}" title="{{ $u->name }}">
                                                {{ $u->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-outline-success rounded-3">Save Only</button>
                    <button type="submit" name="sync_now" value="1" class="btn btn-success rounded-3"><i class="bi bi-arrow-repeat me-1"></i>Save &amp; Sync Now</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan
@endpush
@canany(['leads.statuses_edit', 'leads.statuses_delete'])
@push('modals')
<div class="modal fade" id="statusesModal" tabindex="-1" aria-labelledby="statusesModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="statusesModalLabel"><i class="bi bi-tags me-1 text-primary"></i>Lead Statuses</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">Current statuses. Add a new one — it appears instantly in the filter and lead form.</p>
                @php
                    $protectedStatusSlugs = ['new', 'meeting_scheduled', 'no_need', 'won', 'qualified'];
                @endphp
                <div class="d-flex flex-column gap-2 mb-3">
                    @foreach($statuses as $s)
                    <div class="p-2 rounded-3 border status-item-row">
                        <div class="d-flex align-items-center justify-content-between gap-2 status-view-row">
                            <span class="badge" style="background:{{ $s->color }}">{{ $s->name }}</span>
                            <div class="d-flex align-items-center gap-1">
                                @can('leads.statuses_edit')
                                    <button type="button" class="btn btn-sm btn-action-edit status-edit-toggle" title="Edit Status"><i class="bi bi-pencil"></i></button>
                                @endcan
                                @can('leads.statuses_delete')
                                    @if(! in_array($s->slug, $protectedStatusSlugs, true))
                                        <form method="POST" action="{{ route('crm.leads.statuses.destroy',$s->slug) }}" onsubmit="return confirm('Deactivate &quot;{{ $s->name }}&quot;?')" class="m-0">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-soft-danger" title="Deactivate"><i class="bi bi-x-lg"></i></button>
                                        </form>
                                    @endif
                                @endcan
                            </div>
                        </div>
                        @can('leads.statuses_edit')
                            <form method="POST" action="{{ route('crm.leads.statuses.update', $s->slug) }}" class="d-none align-items-center gap-2 mt-2 status-edit-form">
                                @csrf @method('PATCH')
                                <input type="text" name="name" value="{{ $s->name }}" class="form-control form-control-sm rounded-3" required maxlength="50">
                                <input type="color" name="color" value="{{ $s->color ?: '#6c757d' }}" class="form-control form-control-color form-control-sm rounded-3" style="width:42px;flex-shrink:0;">
                                <button type="submit" class="btn btn-sm btn-primary rounded-3" title="Save"><i class="bi bi-check-lg"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 status-edit-cancel" title="Cancel"><i class="bi bi-x-lg"></i></button>
                            </form>
                        @endcan
                    </div>
                    @endforeach
                </div>
                @can('leads.statuses_edit')
                    <hr>
                    <form method="POST" action="{{ route('crm.leads.statuses.store') }}" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-7">
                            <label class="form-label small fw-semibold">New Status Name</label>
                            <input type="text" name="name" class="form-control rounded-3" placeholder="e.g. Demo Done" required maxlength="50">
                        </div>
                        <div class="col-3">
                            <label class="form-label small fw-semibold">Color</label>
                            <input type="color" name="color" class="form-control form-control-color w-100 rounded-3" value="#6366f1">
                        </div>
                        <div class="col-2">
                            <button type="submit" class="btn btn-primary w-100 rounded-3"><i class="bi bi-plus-lg"></i></button>
                        </div>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</div>
@endpush
@endcanany

@if($canAssign)
@push('modals')
<!-- Distribute / Split Leads Modal -->
<div class="modal fade" id="distributeLeadsModal" tabindex="-1" aria-labelledby="distributeLeadsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="{{ route('crm.leads.distribute') }}" id="distributeLeadsForm">
                @csrf
                <div class="modal-header border-bottom py-3 bg-light rounded-top-4">
                    <h5 class="modal-title fw-bold" id="distributeLeadsModalLabel">
                        <i class="bi bi-diagram-3-fill me-2 text-primary"></i>Split & Distribute Leads
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <!-- Step 1: Select Source Pool -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark mb-2">
                            <span class="badge bg-primary rounded-circle me-1" style="width:22px;height:22px;display:inline-flex;align-items:center;justify-content:center;">1</span>
                            Choose Leads Source Pool
                        </label>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="card p-3 h-100 border cursor-pointer pool-option-card active" style="border-radius:10px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <input class="form-check-input mt-0" type="radio" name="source_pool" value="unassigned" checked onchange="updatePoolCounts()">
                                        <div class="min-w-0">
                                            <div class="fw-bold fs-sm text-dark">Unassigned Leads</div>
                                            <small class="text-primary fw-bold fs-xs"><span id="poolCountUnassigned">{{ $unassignedCount }}</span> leads ready</small>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <label class="card p-3 h-100 border cursor-pointer pool-option-card" style="border-radius:10px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <input class="form-check-input mt-0" type="radio" name="source_pool" value="my_leads" onchange="updatePoolCounts()">
                                        <div class="min-w-0">
                                            <div class="fw-bold fs-sm text-dark">My Leads</div>
                                            <small class="text-muted fw-semibold fs-xs"><span id="poolCountMyLeads">{{ $myLeadsCount }}</span> leads owned</small>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <label class="card p-3 h-100 border cursor-pointer pool-option-card" style="border-radius:10px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <input class="form-check-input mt-0" type="radio" name="source_pool" value="all" onchange="updatePoolCounts()">
                                        <div class="min-w-0">
                                            <div class="fw-bold fs-sm text-dark">All Leads</div>
                                            <small class="text-muted fw-semibold fs-xs">{{ $totalLeadsCount }} total in CRM</small>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Filter by status & quantity -->
                    <div class="row g-3 mb-4 p-3 bg-light rounded-3">
                        <div class="col-md-6">
                            <label class="form-label fs-xs fw-bold text-muted mb-1">Filter by Status (Optional)</label>
                            <select name="status" class="form-select form-select-sm" id="distributeStatus">
                                <option value="">Any Status</option>
                                @foreach($statuses as $s)
                                    <option value="{{ $s->slug }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fs-xs fw-bold text-muted mb-0">Total Leads to Distribute</label>
                                <span class="fs-xs text-primary cursor-pointer fw-semibold" onclick="setDistributeMax()" id="setMaxBtn">Set to All</span>
                            </div>
                            <input type="number" name="total_limit" id="distributeTotalLimit" class="form-control form-control-sm" placeholder="All available ({{ $unassignedCount }} leads)" min="1" oninput="calculateDistributionPreview()">
                        </div>
                    </div>

                    <!-- Step 2: Select Salesmen -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold text-dark mb-0">
                                <span class="badge bg-primary rounded-circle me-1" style="width:22px;height:22px;display:inline-flex;align-items:center;justify-content:center;">2</span>
                                Select Salesmen for Distribution
                            </label>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 fs-xs rounded-pill" onclick="toggleAllDistributeSalesmen(true)">Select All</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 fs-xs rounded-pill" onclick="toggleAllDistributeSalesmen(false)">Deselect All</button>
                            </div>
                        </div>

                        <div class="border rounded-3 p-3 bg-white" style="max-height: 220px; overflow-y: auto;">
                            <div class="row g-2">
                                @forelse($salesTeam as $salesman)
                                    <div class="col-md-6">
                                        <div class="p-2 border rounded-2 d-flex align-items-center justify-content-between bg-white salesman-item">
                                            <div class="d-flex align-items-center gap-2 min-w-0">
                                                <input class="form-check-input distribute-salesman-cb mt-0" type="checkbox" name="salesmen_ids[]" value="{{ $salesman->id }}" id="dist_user_{{ $salesman->id }}" checked onchange="calculateDistributionPreview()">
                                                <label class="form-check-label fs-sm fw-semibold text-truncate mb-0 cursor-pointer" for="dist_user_{{ $salesman->id }}">
                                                    {{ $salesman->name }}
                                                    <span class="badge bg-secondary-subtle text-secondary fs-xs ms-1">{{ $salesman->roles->pluck('name')->first() ?: 'Sales' }}</span>
                                                </label>
                                            </div>
                                            <span class="badge bg-light text-muted border fs-xs" title="Currently assigned leads">{{ $salesman->leads_count }} leads</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center text-muted py-3">No active salesmen found.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Distribution Mode & Live Preview -->
                    <div class="mb-2">
                        <label class="form-label fw-bold text-dark mb-2">
                            <span class="badge bg-primary rounded-circle me-1" style="width:22px;height:22px;display:inline-flex;align-items:center;justify-content:center;">3</span>
                            Distribution Mode
                        </label>
                        <div class="d-flex flex-wrap gap-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="distribution_mode" id="distModeEqual" value="equal" checked onchange="handleDistModeChange()">
                                <label class="form-check-label fw-semibold fs-sm" for="distModeEqual">
                                    Equal Split (Round-Robin) — e.g. 1000 leads &divide; 5 salesmen = 200 each
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="distribution_mode" id="distModeCustom" value="custom" onchange="handleDistModeChange()">
                                <label class="form-check-label fw-semibold fs-sm" for="distModeCustom">
                                    Custom count per salesman
                                </label>
                            </div>
                        </div>

                        <!-- Custom count inputs (hidden by default) -->
                        <div id="customCountsContainer" class="d-none border rounded-3 p-3 mb-3 bg-light">
                            <div class="fs-xs fw-bold text-dark mb-2">Specify number of leads for each selected salesman:</div>
                            <div class="row g-2" id="customInputsList">
                                @foreach($salesTeam as $salesman)
                                    <div class="col-md-6 custom-input-row" data-user-id="{{ $salesman->id }}">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text fw-semibold fs-xs" style="width:55%;">{{ Str::limit($salesman->name, 16) }}</span>
                                            <input type="number" name="custom_counts[{{ $salesman->id }}]" class="form-control custom-count-field" placeholder="Count" min="0" value="0" oninput="calculateCustomTotal()">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="fs-xs text-muted mt-2">Total assigned across custom inputs: <strong id="customTotalSummary">0</strong> leads</div>
                        </div>

                        <!-- Live Preview Banner -->
                        <div class="alert alert-primary d-flex align-items-center gap-2 py-2 px-3 mb-0 rounded-3 border-0" id="distributionPreviewBanner" style="background:#eef2ff; color:#3730a3;">
                            <i class="bi bi-info-circle-fill fs-5"></i>
                            <div class="fs-sm fw-semibold" id="distributePreviewText">
                                Select pool and salesmen to preview distribution.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top py-2 px-4 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-bold" id="confirmDistributeBtn">
                        <i class="bi bi-check2-circle me-1"></i>Distribute Leads Now
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Assign Selected Leads Modal -->
<div class="modal fade" id="bulkAssignModal" tabindex="-1" aria-labelledby="bulkAssignModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="{{ route('crm.leads.bulk-assign') }}" id="bulkAssignForm">
                @csrf
                <div class="modal-header border-bottom py-3 bg-light rounded-top-4">
                    <h5 class="modal-title fw-bold" id="bulkAssignModalLabel">
                        <i class="bi bi-person-check-fill me-2 text-primary"></i>Assign Selected Leads
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="bulkAssignHiddenInputs"></div>

                    <div class="alert alert-info py-2 px-3 mb-3 border-0 rounded-3 fs-sm fw-semibold">
                        You have selected <strong class="text-primary selected-assign-count">0</strong> lead(s).
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold fs-xs text-uppercase text-muted mb-2">Assignment Type</label>
                        <div class="d-flex flex-column gap-2">
                            <label class="border rounded-3 p-2 cursor-pointer d-flex align-items-center gap-2 mb-0">
                                <input type="radio" class="form-check-input mt-0" name="assign_type" value="single" checked onchange="handleBulkAssignTypeChange('single')">
                                <span class="fs-sm fw-semibold">Assign ALL selected leads to ONE Salesman</span>
                            </label>
                            <label class="border rounded-3 p-2 cursor-pointer d-flex align-items-center gap-2 mb-0">
                                <input type="radio" class="form-check-input mt-0" name="assign_type" value="equal" onchange="handleBulkAssignTypeChange('equal')">
                                <span class="fs-sm fw-semibold text-primary">Split & Distribute EQUALLY among multiple Salesmen</span>
                            </label>
                            <label class="border rounded-3 p-2 cursor-pointer d-flex align-items-center gap-2 mb-0">
                                <input type="radio" class="form-check-input mt-0" name="assign_type" value="unassign" onchange="handleBulkAssignTypeChange('unassign')">
                                <span class="fs-sm fw-semibold text-danger">Unassign selected leads</span>
                            </label>
                        </div>
                    </div>

                    <!-- Single Salesman Selection -->
                    <div id="bulkAssignSingleContainer" class="mb-3">
                        <label class="form-label fw-semibold fs-sm">Select Salesman</label>
                        <select name="salesman_id" class="form-select">
                            @foreach($salesTeam as $salesman)
                                <option value="{{ $salesman->id }}">{{ $salesman->name }} ({{ $salesman->roles->pluck('name')->first() ?: 'Staff' }} - {{ $salesman->leads_count }} leads)</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Multi Salesmen Split Selection -->
                    <div id="bulkAssignMultiContainer" class="d-none mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-semibold fs-sm mb-0">Select Salesmen to Share Selected Leads:</label>
                            <button type="button" class="btn btn-link btn-sm p-0 fs-xs text-decoration-none" onclick="toggleBulkMultiSalesmen()">Toggle All</button>
                        </div>
                        <div class="border rounded-3 p-2 bg-light" style="max-height: 180px; overflow-y: auto;">
                            @foreach($salesTeam as $salesman)
                                <div class="form-check py-1">
                                    <input class="form-check-input bulk-multi-salesman-cb" type="checkbox" name="salesmen_ids[]" value="{{ $salesman->id }}" id="bulk_s_{{ $salesman->id }}" checked onchange="updateBulkSplitPreview()">
                                    <label class="form-check-label fs-xs fw-semibold cursor-pointer" for="bulk_s_{{ $salesman->id }}">
                                        {{ $salesman->name }} ({{ $salesman->roles->pluck('name')->first() ?: 'Sales' }})
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <div class="fs-xs fw-semibold text-primary mt-2" id="bulkSplitPreviewText"></div>
                    </div>
                </div>
                <div class="modal-footer border-top py-2 px-4 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-bold">
                        <i class="bi bi-check2-circle me-1"></i>Apply Assignment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush
@endif
