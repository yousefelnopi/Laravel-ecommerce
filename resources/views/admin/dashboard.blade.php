@extends('Layouts.pages')

@section('title', 'Admin Dashboard')
@section('page-name', 'Dashboard')

@section('content')
    <div class="container-fluid py-4">

        {{-- Header + Quick actions --}}
        @php
            use App\Models\User;
        @endphp

        <div class="d-flex flex-wrap gap-3">
            @if (Auth::check() && Auth::user()->role == User::ROLE_OWNER)
                @if (Auth::user()->ownerData)
                    {{-- لو الأونر عنده بيانات --}}
                    <a href="{{ route('owners.edit', Auth::user()->ownerData->id) }}" class="btn btn-warning">
                        <i class="fas fa-user-edit"></i> Update Info
                    </a>
                @else
                    {{-- لو الأونر معندوش بيانات --}}
                    <a href="{{ route('owners.create') }}" class="btn btn-warning">
                        <i class="fas fa-user-plus"></i> Add Your Info
                    </a>
                @endif
            @endif
            {{-- زرار إضافة Admin --}}
            <a href="{{ route('admin.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Admin
            </a>
        </div>

        {{-- Stats Cards with Links --}}
        <div class="row g-3">
            @php
                $cards = [
                    [
                        'title' => 'Total Users',
                        'count' => $users_count,
                        'icon' => 'fa-users',
                        'color' => 'primary',
                        'route' => route('admin.users'),
                    ],
                    [
                        'title' => 'Categories',
                        'count' => $categories_count,
                        'icon' => 'fa-list',
                        'color' => 'success',
                        'route' => route('categories.index'),
                    ],
                    [
                        'title' => 'Products',
                        'count' => $products_count,
                        'icon' => 'fa-box',
                        'color' => 'info',
                        'route' => route('categories.index'),
                    ],
                    [
                        'title' => 'Orders',
                        'count' => $orders_count,
                        'icon' => 'fa-shopping-cart',
                        'color' => 'warning',
                        'route' => route('admin.order'),
                    ],
                    [
                        'title' => 'Messages',
                        'count' => $unread_messages_count,
                        'icon' => 'fa-envelope',
                        'color' => 'danger',
                        'route' => route('admin.messages'),
                    ],
                ];
            @endphp

            @foreach ($cards as $c)
                <div class="col-xl-3 col-md-6">
                    <a href="{{ $c['route'] }}" class="text-decoration-none">
                        <div class="card dashboard-card h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-uppercase text-muted small">{{ $c['title'] }}</div>
                                    <div class="fs-3 fw-bold">
                                        {{ $c['count'] }}
                                        @if ($c['title'] == 'Messages' && $unread_messages_count > 0)
                                            <span class="badge bg-danger ms-2">{{ $unread_messages_count }}</span>
                                        @endif
                                    </div>
                                </div>
                                <i class="fas {{ $c['icon'] }} fa-2x text-{{ $c['color'] }} opacity-50"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        {{-- Extra CSS --}}
        <style>
            .dashboard-card {
                border: none;
                border-radius: 1rem;
                transition: all 0.3s ease-in-out;
                background-color: #fff;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            }

            .dashboard-card:hover {
                background-color: #f8f9fa;
                /* رمادي فاتح */
                transform: translateY(-4px);
                box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
            }

            .dashboard-card .card-body {
                padding: 1.5rem;
            }

            .dashboard-card i {
                transition: transform 0.3s ease;
            }

            .dashboard-card:hover i {
                transform: scale(1.2);
            }
        </style>



        {{-- Charts --}}
        <div class="row g-3 mt-1">
            <div class="col-lg-7">
                <div class="card shadow-sm rounded-4 border-0 h-100">
                    <div class="card-header bg-light border-0">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-chart-line me-2 text-primary"></i> Sales (Last 30 days)
                        </h6>
                    </div>
                    <div class="card-body">
                        <canvas id="salesChart" height="120"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card shadow-sm rounded-4 border-0 h-100">
                    <div class="card-header bg-light border-0">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-user-plus me-2 text-success"></i> New Users (Last 30 days)
                        </h6>
                    </div>
                    <div class="card-body">
                        <canvas id="usersChart" height="120"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Orders + Users + Messages --}}
        <div class="row g-3 mt-1">
            {{-- Recent Orders --}}
            <div class="col-lg-7">
                <div class="card shadow-sm rounded-4 border-0">
                    <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-receipt me-2 text-warning"></i> Recent Orders</h6>
                        <a href="{{ route('admin.order') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table align-middle table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_orders as $o)
                                    <tr>
                                        <td>{{ $o->id }}</td>
                                        <td>{{ optional($o->user)->name ?? '—' }}</td>
                                        <td class="fw-semibold">${{ number_format($o->total, 2) }}</td>
                                        <td>
                                            <span
                                                class="badge
                                            @class([
                                                'bg-success' => in_array($o->status, ['finished', 'paid', 'completed']),
                                                'bg-warning' => in_array($o->status, ['pending', 'processing']),
                                                'bg-danger' => in_array($o->status, ['canceled', 'refunded']),
                                                'bg-secondary' => true,
                                            ])">
                                                {{ ucfirst($o->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $o->created_at->format('d M, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No recent orders</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Recent Users + Messages --}}
            <div class="col-lg-5">
                <div class="card shadow-sm rounded-4 border-0 mb-3">
                    <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-user-clock me-2 text-info"></i> Recent Users</h6>
                        <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            @forelse($recent_users as $u)
                                <li class="list-group-item d-flex align-items-center">
                                    <img src="{{ $u->image ? asset('storage/' . $u->image) : asset('default-avatar.png') }}"
                                        class="rounded-circle me-3 border" style="width:40px;height:40px;object-fit:cover"
                                        alt="{{ $u->name }}">
                                    <div class="flex-fill">
                                        <div class="fw-semibold">{{ $u->name }}</div>
                                        <div class="small text-muted">{{ $u->email }}</div>
                                    </div>
                                    <span class="badge @class([
                                        'bg-primary' => $u->role === 'admin',
                                        'bg-danger' => $u->role === 'owner',
                                        'bg-secondary' => !in_array($u->role, ['admin', 'owner']),
                                    ])">{{ ucfirst($u->role) }}</span>
                                </li>
                            @empty
                                <li class="list-group-item text-muted text-center">No users found</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="card shadow-sm rounded-4 border-0">
                    <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-envelope-open-text me-2 text-success"></i> Recent Messages
                        </h6>
                        <a href="{{ route('admin.messages') }}" class="btn btn-sm btn-outline-success">Inbox</a>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            @forelse($recent_messages as $m)
                                <li class="list-group-item d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <i
                                            class="fas fa-envelope me-3 {{ !$m->status ? 'text-success' : 'text-muted' }}"></i>
                                        <div class="flex-fill">
                                            <div class="fw-semibold">{{ $m->subject }}</div>
                                            <div class="small text-muted">{{ $m->name }} —
                                                {{ $m->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>

                                    <!-- Delete button -->
                                    <form action="{{ route('admin.messages.destroy', $m->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this message?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </li>

                            @empty
                                <li class="list-group-item text-muted text-center">No messages</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = @json($labels);
        const salesData = @json($sales_series);
        const newUsersData = @json($new_users_series);

        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Sales',
                    data: salesData,
                    fill: true,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13,110,253,.1)',
                    tension: 0.35,
                    borderWidth: 2
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        new Chart(document.getElementById('usersChart'), {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'New Users',
                    data: newUsersData,
                    backgroundColor: 'rgba(25,135,84,.7)',
                    borderColor: '#198754',
                    borderWidth: 1
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection

@section('styles')
    <style>
        .hover-card {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .hover-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, .12);
        }
    </style>
@endsection
