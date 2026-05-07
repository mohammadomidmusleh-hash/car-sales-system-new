@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .profit-positive {
        color: #22c55e;
        font-weight: 700;
    }

    .profit-negative {
        color: #ef4444;
        font-weight: 700;
    }

    .chart-container {
        position: relative;
        height: 260px;
    }
</style>
@endpush

@section('content')

{{-- ===== STAT CARDS ===== --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon yellow">&#9632;</div>
            <div>
                <div class="stat-value">{{ $totalCars }}</div>
                <div class="stat-label">Total Cars</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green">&#9650;</div>
            <div>
                <div class="stat-value">{{ $availableCars }}</div>
                <div class="stat-label">Available Cars</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon red">&#9660;</div>
            <div>
                <div class="stat-value">{{ $soldCars }}</div>
                <div class="stat-label">Sold Cars</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon blue">&#9670;</div>
            <div>
                <div class="stat-value {{ $totalProfit >= 0 ? 'profit-positive' : 'profit-negative' }}">
                    ${{ number_format($totalProfit, 0) }}
                </div>
                <div class="stat-label">Total Profit</div>
            </div>
        </div>
    </div>
</div>

{{-- ===== CHART + SUMMARY ===== --}}
<div class="row g-3 mb-4">
    {{-- Revenue vs Cost Chart --}}
    <div class="col-lg-8">
        <div class="card-dark">
            <div class="card-header">Revenue & Costs — Last 6 Months</div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary box --}}
    <div class="col-lg-4">
        <div class="card-dark h-100">
            <div class="card-header">Financial Summary</div>
            <div class="card-body">
                <table style="width:100%; font-size:0.875rem;">
                    <tr>
                        <td style="color:var(--text-secondary); padding:10px 0; border-bottom:1px solid var(--card-border);">Total Revenue</td>
                        <td style="text-align:right; font-weight:600; color:#22c55e; padding:10px 0; border-bottom:1px solid var(--card-border);">
                            ${{ number_format($totalSaleRevenue, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-secondary); padding:10px 0; border-bottom:1px solid var(--card-border);">Purchase Costs</td>
                        <td style="text-align:right; font-weight:600; color:#ef4444; padding:10px 0; border-bottom:1px solid var(--card-border);">
                            ${{ number_format($totalPurchaseCost, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-secondary); padding:10px 0; border-bottom:1px solid var(--card-border);">Expenses</td>
                        <td style="text-align:right; font-weight:600; color:#f59e0b; padding:10px 0; border-bottom:1px solid var(--card-border);">
                            ${{ number_format($totalExpenses, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-primary); font-weight:600; padding:10px 0;">Net Profit</td>
                        <td style="text-align:right; font-weight:700; font-size:1.1rem; padding:10px 0;"
                            class="{{ $totalProfit >= 0 ? 'profit-positive' : 'profit-negative' }}">
                            ${{ number_format($totalProfit, 2) }}
                        </td>
                    </tr>
                </table>

                <div style="margin-top: 20px;">
                    <a href="{{ route('reports.profits') }}" class="btn-accent" style="display:block; text-align:center; padding:10px; border-radius:8px; text-decoration:none; font-weight:600; color:#0d0f14;">
                        View Full Report
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== RECENT SALES ===== --}}
<div class="card-dark">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
        <span>Recent Sales</span>
        <a href="{{ route('sales.index') }}" class="btn-outline-ghost">View All</a>
    </div>
    <div class="card-body" style="padding:0;">
        @if($recentSales->isEmpty())
        <p style="padding:20px; color:var(--text-muted); text-align:center;">No sales recorded yet.</p>
        @else
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>Car</th>
                    <th>Customer</th>
                    <th>Sale Price</th>
                    <th>Date</th>
                    <th>Profit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentSales as $sale)
                <tr>
                    <td>
                        <div style="font-weight:500;">{{ $sale->car->full_name }}</div>
                    </td>
                    <td style="color:var(--text-secondary);">{{ $sale->customer->name }}</td>
                    <td style="font-weight:600; color:#22c55e;">${{ number_format($sale->price, 2) }}</td>
                    <td style="color:var(--text-secondary);">{{ $sale->date->format('d M Y') }}</td>
                    <td>
                        @php $profit = $sale->profit; @endphp
                        @if($profit !== null)
                        <span class="{{ $profit >= 0 ? 'profit-positive' : 'profit-negative' }}">
                            {{ $profit >= 0 ? '+' : '' }}${{ number_format($profit, 2) }}
                        </span>
                        @else
                        <span style="color:var(--text-muted);">N/A</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/js/chart.min.js') }}"></script>
<script>
    // Prepare data from controller
    const monthlySales = @json($monthlySales);
    const monthlyPurchases = @json($monthlyPurchases);

    // Build a unified set of months
    const allMonths = [...new Set([
        ...monthlySales.map(m => m.month),
        ...monthlyPurchases.map(m => m.month)
    ])].sort();

    const salesMap = Object.fromEntries(monthlySales.map(m => [m.month, parseFloat(m.total)]));
    const purchaseMap = Object.fromEntries(monthlyPurchases.map(m => [m.month, parseFloat(m.total)]));

    const labels = allMonths.map(m => {
        const [y, mo] = m.split('-');
        return new Date(y, mo - 1).toLocaleString('default', {
            month: 'short',
            year: '2-digit'
        });
    });
    const revenueData = allMonths.map(m => salesMap[m] || 0);
    const costData = allMonths.map(m => purchaseMap[m] || 0);
    const profitData = allMonths.map((m, i) => revenueData[i] - costData[i]);

    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                    label: 'Revenue',
                    data: revenueData,
                    backgroundColor: 'rgba(34,197,94,0.6)',
                    borderColor: '#22c55e',
                    borderWidth: 1,
                    borderRadius: 4,
                },
                {
                    label: 'Costs',
                    data: costData,
                    backgroundColor: 'rgba(239,68,68,0.5)',
                    borderColor: '#ef4444',
                    borderWidth: 1,
                    borderRadius: 4,
                },
                {
                    label: 'Profit',
                    data: profitData,
                    type: 'line',
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245,158,11,0.08)',
                    borderWidth: 2,
                    pointRadius: 4,
                    pointBackgroundColor: '#f59e0b',
                    fill: true,
                    tension: 0.3,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: '#8b90a0',
                        font: {
                            size: 12
                        }
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: '#555b70'
                    },
                    grid: {
                        color: 'rgba(255,255,255,0.04)'
                    }
                },
                y: {
                    ticks: {
                        color: '#555b70',
                        callback: v => '$' + v.toLocaleString()
                    },
                    grid: {
                        color: 'rgba(255,255,255,0.04)'
                    }
                }
            }
        }
    });
</script>
@endpush