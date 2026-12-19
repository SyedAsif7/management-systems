@extends('layouts.master')
@section('page_title', 'Website Traffic & Analytics')
@section('content')

<style>
    .traffic-hero {
        border-radius: 14px;
        background: linear-gradient(135deg, #063D2E 0%, #0A5C45 65%, #134E3E 100%);
        border: 2px solid #C9A35A;
        box-shadow: 0 8px 22px rgba(6, 61, 46, 0.2);
        color: #FFFFFF;
    }
    .traffic-range-pill {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none !important;
        border: 1px solid rgba(201, 163, 90, 0.45);
        color: rgba(255, 255, 255, 0.88);
        background: rgba(255, 255, 255, 0.08);
        transition: all 0.16s ease;
    }
    .traffic-range-pill:hover {
        background: rgba(201, 163, 90, 0.24);
        color: #FFFFFF;
    }
    .traffic-range-pill.active {
        background: linear-gradient(135deg, #C9A35A, #DFBA6B);
        color: #063D2E !important;
        border-color: #DFBA6B;
    }
    .traffic-kpi-card {
        border-radius: 14px;
        border: 1px solid #E6E0D3;
        background: #FFFFFF;
        box-shadow: 0 4px 14px rgba(6, 61, 46, 0.06);
        height: 100%;
    }
    .traffic-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(6, 61, 46, 0.08);
        border: 1px solid rgba(201, 163, 90, 0.45);
        color: #063D2E;
        display: grid;
        place-items: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .traffic-card {
        border-radius: 14px;
        border: 1px solid #E6E0D3;
        background: #FFFFFF;
        box-shadow: 0 4px 16px rgba(6, 61, 46, 0.05);
    }
    .traffic-card-header {
        background: #FAF9F5;
        border-bottom: 1px solid #EDE7D9;
        border-radius: 14px 14px 0 0;
        padding: 14px 18px;
    }
    .traffic-bars-wrap {
        display: flex;
        align-items: flex-end;
        gap: 6px;
        height: 210px;
        padding: 18px 8px 6px;
        border-bottom: 1px solid #EAE4D7;
        overflow-x: auto;
    }
    .traffic-bar-col {
        flex: 1 1 24px;
        min-width: 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        height: 100%;
        justify-content: flex-end;
    }
    .traffic-bar-stack {
        width: 100%;
        max-width: 34px;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        gap: 3px;
        height: 158px;
    }
    .traffic-bar-views {
        flex: 1;
        background: linear-gradient(180deg, #0A5C45 0%, #063D2E 100%);
        border-radius: 5px 5px 2px 2px;
        min-height: 4px;
        transition: opacity 0.15s ease;
    }
    .traffic-bar-visitors {
        flex: 1;
        background: linear-gradient(180deg, #DFBA6B 0%, #C9A35A 100%);
        border-radius: 5px 5px 2px 2px;
        min-height: 4px;
        transition: opacity 0.15s ease;
    }
    .traffic-bar-col:hover .traffic-bar-views,
    .traffic-bar-col:hover .traffic-bar-visitors {
        opacity: 0.85;
    }
    .traffic-bar-date {
        font-size: 0.68rem;
        color: #5F7369;
        margin-top: 6px;
        white-space: nowrap;
        font-weight: 600;
    }
    .traffic-progress {
        height: 7px;
        border-radius: 999px;
        background: #F1ECE1;
        overflow: hidden;
    }
    .traffic-progress-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #063D2E, #0A5C45);
    }
    .traffic-progress-fill.gold {
        background: linear-gradient(90deg, #C9A35A, #DFBA6B);
    }
</style>

@if(session('flash_success'))
    <div class="alert alert-success border-0 alert-dismissible fade show" style="border-radius: 10px;">
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        <i class="icon-checkmark-circle mr-1"></i> {{ session('flash_success') }}
    </div>
@endif

@if(!$tableReady)
    <div class="alert alert-warning border-0" style="border-radius: 10px;">
        <strong>Database migration pending:</strong> Run <code>php artisan migrate</code> to create the <code>site_visits</code> table and start collecting built-in visitor statistics.
    </div>
@endif

{{-- Header Banner + Range Filter --}}
<div class="card traffic-hero mb-4">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between" style="gap: 16px;">
            <div>
                <span class="badge px-2 py-1 mb-2" style="background: rgba(201, 163, 90, 0.22); color: #F4EFE6; border: 1px solid #C9A35A; font-size: 0.7rem; letter-spacing: 0.8px;">
                    LIVE SITE ANALYTICS &bull; BUILT-IN + GA4
                </span>
                <h3 class="mb-1 font-weight-bold text-white" style="font-family: 'Playfair Display', Georgia, serif;">
                    Website Traffic &amp; Visitor Insights
                </h3>
                <p class="mb-0 font-size-sm" style="color: rgba(255, 255, 255, 0.85);">
                    Track daily visitors, top courses, traffic sources, devices, and connect Google Analytics 4 across AL-TAQWA Institute.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                @foreach(['today' => 'Today', '7d' => 'Last 7 Days', '30d' => 'Last 30 Days', '90d' => 'Last 90 Days'] as $key => $label)
                    <a href="{{ route('admin.traffic.index', ['range' => $key]) }}"
                       class="traffic-range-pill {{ $range === $key ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Row 1: 4 Executive Traffic KPIs --}}
<div class="row mx-n2 mb-3">
    <div class="col-6 col-xl-3 px-2 mb-3">
        <div class="card traffic-kpi-card p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div style="min-width: 0;">
                    <div class="text-uppercase font-weight-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.06em;">Total Page Views</div>
                    <h2 class="mb-1 font-weight-bold mt-1" style="color: #063D2E;">{{ number_format($summary['total_views']) }}</h2>
                    <div class="font-size-xs text-muted">
                        Today: <strong style="color: #0A5C45;">{{ number_format($summary['today_views']) }}</strong> views
                    </div>
                </div>
                <div class="traffic-kpi-icon d-none d-sm-grid">
                    <i class="icon-eye"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3 px-2 mb-3">
        <div class="card traffic-kpi-card p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div style="min-width: 0;">
                    <div class="text-uppercase font-weight-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.06em;">Unique Visitors</div>
                    <h2 class="mb-1 font-weight-bold mt-1" style="color: #063D2E;">{{ number_format($summary['unique_visitors']) }}</h2>
                    <div class="font-size-xs text-muted">
                        Today: <strong style="color: #0A5C45;">{{ number_format($summary['today_visitors']) }}</strong> unique
                    </div>
                </div>
                <div class="traffic-kpi-icon d-none d-sm-grid" style="background: rgba(201, 163, 90, 0.16); color: #8A6D2B;">
                    <i class="icon-users4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3 px-2 mb-3">
        <div class="card traffic-kpi-card p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div style="min-width: 0;">
                    <div class="text-uppercase font-weight-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.06em;">Audience Mix</div>
                    <h2 class="mb-1 font-weight-bold mt-1" style="color: #063D2E;">{{ number_format($summary['guest_views']) }}</h2>
                    <div class="font-size-xs text-muted">
                        Guests &middot; <strong style="color: #0A5C45;">{{ number_format($summary['member_views']) }}</strong> Logged-in
                    </div>
                </div>
                <div class="traffic-kpi-icon d-none d-sm-grid">
                    <i class="icon-user-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3 px-2 mb-3">
        <div class="card traffic-kpi-card p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div style="min-width: 0;">
                    <div class="text-uppercase font-weight-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.06em;">Google Analytics 4</div>
                    @if($gaId !== '')
                        <div class="mt-2 mb-1">
                            <span class="badge px-2 py-1" style="background: rgba(10, 92, 69, 0.12); color: #063D2E; border: 1px solid #0A5C45; font-size: 0.75rem;">
                                <i class="icon-checkmark-circle mr-1"></i> Connected
                            </span>
                        </div>
                        <div class="font-size-xs text-muted text-truncate"><code>{{ $gaId }}</code></div>
                    @else
                        <div class="mt-2 mb-1">
                            <span class="badge px-2 py-1" style="background: rgba(201, 163, 90, 0.18); color: #8A6D2B; border: 1px solid #C9A35A; font-size: 0.75rem;">
                                Not Connected
                            </span>
                        </div>
                        <div class="font-size-xs text-muted">Add Measurement ID below</div>
                    @endif
                </div>
                <div class="traffic-kpi-icon d-none d-sm-grid" style="background: rgba(201, 163, 90, 0.16); color: #8A6D2B;">
                    <i class="icon-stats-growth"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Row 2: Daily Traffic Trend Chart + Google Analytics 4 Connection Card --}}
<div class="row mx-n2 mb-3">
    <div class="col-lg-8 px-2 mb-3">
        <div class="card traffic-card h-100">
            <div class="traffic-card-header d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
                <div>
                    <h6 class="mb-0 font-weight-bold" style="color: #063D2E;">
                        <i class="icon-stats-bars2 mr-1" style="color: #C9A35A;"></i>
                        Daily Traffic Trend ({{ $days === 1 ? 'Today' : "Last {$days} Days" }})
                    </h6>
                </div>
                <div class="d-flex align-items-center font-size-xs" style="gap: 14px;">
                    <span><span style="display:inline-block;width:10px;height:10px;border-radius:3px;background:#063D2E;margin-right:4px;"></span> Page Views</span>
                    <span><span style="display:inline-block;width:10px;height:10px;border-radius:3px;background:#C9A35A;margin-right:4px;"></span> Unique Visitors</span>
                </div>
            </div>
            <div class="card-body p-3">
                @php
                    $maxDailyViews = max(1, collect($dailySeries)->max('views') ?: 1);
                    $chartSeries = $days > 30 ? array_slice($dailySeries, -30) : $dailySeries;
                @endphp

                @if($summary['total_views'] === 0)
                    <div class="text-center py-5 text-muted">
                        <i class="icon-graph mb-2 d-block" style="font-size: 2rem; color: #C9A35A;"></i>
                        <div class="font-weight-semibold" style="color: #063D2E;">No visits recorded in this date range yet</div>
                        <small>Real visitor page views are recorded automatically as users browse your storefront and academy pages.</small>
                    </div>
                @else
                    <div class="traffic-bars-wrap">
                        @foreach($chartSeries as $day)
                            @php
                                $vPct = max(4, (int) round(($day['views'] / $maxDailyViews) * 100));
                                $uPct = $day['visitors'] > 0 ? max(4, (int) round(($day['visitors'] / $maxDailyViews) * 100)) : 0;
                            @endphp
                            <div class="traffic-bar-col" title="{{ $day['date'] }} — {{ $day['views'] }} page views, {{ $day['visitors'] }} unique visitors">
                                <div class="font-size-xs text-muted mb-1" style="font-size: 0.65rem;">{{ $day['views'] }}</div>
                                <div class="traffic-bar-stack">
                                    <div class="traffic-bar-views" style="height: {{ $vPct }}%;"></div>
                                    @if($uPct > 0)
                                        <div class="traffic-bar-visitors" style="height: {{ $uPct }}%;"></div>
                                    @endif
                                </div>
                                <div class="traffic-bar-date">{{ $day['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                    @if($days > 30)
                        <div class="font-size-xs text-muted mt-2">Showing the latest 30 days in chart; KPI totals above reflect all {{ $days }} days.</div>
                    @endif
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4 px-2 mb-3">
        <div class="card traffic-card h-100">
            <div class="traffic-card-header">
                <h6 class="mb-0 font-weight-bold" style="color: #063D2E;">
                    <i class="icon-google mr-1" style="color: #C9A35A;"></i>
                    Google Analytics 4 Setup
                </h6>
            </div>
            <div class="card-body p-3">
                <form method="POST" action="{{ route('admin.traffic.ga_settings') }}">
                    @csrf
                    <div class="form-group mb-2">
                        <label for="ga4_measurement_id" class="font-weight-semibold font-size-sm" style="color: #063D2E;">
                            GA4 Measurement ID
                        </label>
                        <input type="text"
                               id="ga4_measurement_id"
                               name="ga4_measurement_id"
                               class="form-control @error('ga4_measurement_id') is-invalid @enderror"
                               value="{{ old('ga4_measurement_id', $gaId) }}"
                               placeholder="G-XXXXXXXXXX"
                               style="border-radius: 8px; border-color: #D5CEBE; text-transform: uppercase;">
                        @error('ga4_measurement_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Paste your free GA4 Measurement ID to automatically track live users, countries, and Google search sources across all pages. Leave blank to turn off GA4.
                        </small>
                    </div>
                    <button type="submit" class="btn btn-block font-weight-semibold text-white mt-2" style="background: linear-gradient(135deg, #063D2E, #0A5C45); border-radius: 8px;">
                        <i class="icon-floppy-disk mr-1"></i> Save Google Analytics Settings
                    </button>
                </form>

                <hr class="my-3">
                <div class="font-size-xs text-muted" style="line-height: 1.6;">
                    <strong class="d-block mb-1" style="color: #063D2E;">How to get your free GA4 ID:</strong>
                    1. Open <a href="https://analytics.google.com/" target="_blank" rel="noopener" style="color: #0A5C45; font-weight: 600;">analytics.google.com</a> &amp; create a Web property.<br>
                    2. Enter URL <code>https://www.altaqwauniversity.com</code>.<br>
                    3. Copy the <code>G-XXXXXXXXXX</code> Measurement ID &amp; save above.
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Row 3: Top Pages, Referrers & Devices/Countries --}}
<div class="row mx-n2 mb-3">
    <div class="col-lg-5 px-2 mb-3">
        <div class="card traffic-card h-100">
            <div class="traffic-card-header">
                <h6 class="mb-0 font-weight-bold" style="color: #063D2E;">
                    <i class="icon-file-text2 mr-1" style="color: #C9A35A;"></i>
                    Top Visited Pages
                </h6>
            </div>
            <div class="card-body p-3">
                @if($topPages->isEmpty())
                    <p class="text-muted font-size-sm mb-0">No page views recorded yet.</p>
                @else
                    @php $maxPageViews = max(1, (int) $topPages->max('views')); @endphp
                    @foreach($topPages as $page)
                        @php $pct = (int) round(($page->views / $maxPageViews) * 100); @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1" style="gap: 8px;">
                                <span class="font-size-sm font-weight-semibold text-truncate" style="color: #14261F;" title="{{ $page->path }}">
                                    <code>{{ $page->path }}</code>
                                </span>
                                <span class="font-size-xs text-muted text-nowrap">
                                    <strong style="color: #063D2E;">{{ number_format($page->views) }}</strong> views ({{ number_format($page->visitors) }} unique)
                                </span>
                            </div>
                            <div class="traffic-progress">
                                <div class="traffic-progress-fill" style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4 px-2 mb-3">
        <div class="card traffic-card h-100">
            <div class="traffic-card-header">
                <h6 class="mb-0 font-weight-bold" style="color: #063D2E;">
                    <i class="icon-link2 mr-1" style="color: #C9A35A;"></i>
                    Traffic Sources &amp; Referrers
                </h6>
            </div>
            <div class="card-body p-3">
                @if($topReferrers->isEmpty())
                    <p class="text-muted font-size-sm mb-0">No referrer data recorded yet.</p>
                @else
                    @php $maxRefViews = max(1, (int) $topReferrers->max('views')); @endphp
                    @foreach($topReferrers as $ref)
                        @php $pct = (int) round(($ref->views / $maxRefViews) * 100); @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="font-size-sm font-weight-semibold" style="color: #14261F;">
                                    {{ $ref->referer_host === 'direct' ? 'Direct / Bookmark' : $ref->referer_host }}
                                </span>
                                <span class="font-size-xs text-muted">
                                    <strong style="color: #063D2E;">{{ number_format($ref->views) }}</strong> ({{ number_format($ref->visitors) }})
                                </span>
                            </div>
                            <div class="traffic-progress">
                                <div class="traffic-progress-fill gold" style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-3 px-2 mb-3">
        <div class="card traffic-card h-100">
            <div class="traffic-card-header">
                <h6 class="mb-0 font-weight-bold" style="color: #063D2E;">
                    <i class="icon-mobile mr-1" style="color: #C9A35A;"></i>
                    Devices &amp; Regions
                </h6>
            </div>
            <div class="card-body p-3">
                <div class="font-size-xs text-uppercase font-weight-bold text-muted mb-2">Devices</div>
                @if($devices->isEmpty())
                    <p class="text-muted font-size-sm mb-3">No device data yet.</p>
                @else
                    @php $devTotal = max(1, (int) $devices->sum('views')); @endphp
                    @foreach($devices as $dev)
                        @php $pct = (int) round(($dev->views / $devTotal) * 100); @endphp
                        <div class="d-flex justify-content-between font-size-sm mb-1">
                            <span class="text-capitalize font-weight-semibold">{{ $dev->device_type }}</span>
                            <span>{{ $pct }}% ({{ number_format($dev->views) }})</span>
                        </div>
                        <div class="traffic-progress mb-2">
                            <div class="traffic-progress-fill" style="width: {{ $pct }}%;"></div>
                        </div>
                    @endforeach
                @endif

                <div class="font-size-xs text-uppercase font-weight-bold text-muted mt-3 mb-2">Top Browsers</div>
                @if($browsers->isEmpty())
                    <p class="text-muted font-size-sm mb-2">No browser data yet.</p>
                @else
                    <div class="d-flex flex-wrap mb-2" style="gap: 6px;">
                        @foreach($browsers as $br)
                            <span class="badge px-2 py-1" style="background: #F4EFE6; color: #063D2E; border: 1px solid #E5DEC9;">
                                {{ $br->browser }}: {{ number_format($br->views) }}
                            </span>
                        @endforeach
                    </div>
                @endif

                <div class="font-size-xs text-uppercase font-weight-bold text-muted mt-3 mb-2">Countries (Live Edge)</div>
                @if($countries->isEmpty())
                    <p class="text-muted font-size-xs mb-0">Populated automatically on Vercel production visits.</p>
                @else
                    <div class="d-flex flex-wrap" style="gap: 6px;">
                        @foreach($countries as $ct)
                            <span class="badge px-2 py-1" style="background: rgba(6, 61, 46, 0.08); color: #063D2E; border: 1px solid rgba(6, 61, 46, 0.2);">
                                {{ $ct->country_code }}: {{ number_format($ct->views) }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Row 4: Recent Page Views --}}
<div class="card traffic-card">
    <div class="traffic-card-header d-flex align-items-center justify-content-between">
        <h6 class="mb-0 font-weight-bold" style="color: #063D2E;">
            <i class="icon-history mr-1" style="color: #C9A35A;"></i>
            Recent Visitor Activity (Latest 20)
        </h6>
        <span class="font-size-xs text-muted">Bots &amp; static files excluded</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 font-size-sm">
            <thead style="background: #FAF9F5;">
                <tr>
                    <th>Time</th>
                    <th>Page</th>
                    <th>Visitor Role</th>
                    <th>Device</th>
                    <th>Browser</th>
                    <th>Source</th>
                    <th>Country</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentVisits as $visit)
                    <tr>
                        <td class="text-nowrap text-muted">{{ $visit->created_at ? $visit->created_at->format('d M, h:i A') : $visit->visit_date }}</td>
                        <td class="text-nowrap"><code>{{ $visit->path }}</code></td>
                        <td>
                            <span class="badge text-capitalize" style="background: {{ $visit->user_role === 'guest' ? '#F3EFE6' : 'rgba(10, 92, 69, 0.12)' }}; color: #063D2E;">
                                {{ $visit->user_role }}
                            </span>
                        </td>
                        <td class="text-capitalize">{{ $visit->device_type }}</td>
                        <td>{{ $visit->browser ?? '—' }}</td>
                        <td>{{ $visit->referer_host === 'direct' ? 'Direct' : $visit->referer_host }}</td>
                        <td>{{ $visit->country_code ?: '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No visits recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
