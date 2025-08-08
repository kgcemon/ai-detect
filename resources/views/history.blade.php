@extends('layouts.user_type.auth')

@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg ">
        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                            <h6>Transaction History</h6>
                            <form action="{{ route('request') }}" method="GET" class="d-flex">
                                <input type="text" name="search" value="{{ request('search') }}"
                                       class="form-control form-control-sm me-2" placeholder="Search by user or type">
                                <button type="submit" class="btn btn-sm btn-primary">Search</button>
                            </form>
                        </div>

                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">User</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Type</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Data</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Amount</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Created At</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($transactions as $transaction)
                                        <tr>
                                            <td class="text-sm">{{ $transaction->id }}</td>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div>
                                                        <img src="{{ $transaction->user->image ?? asset('assets/img/default-avatar.png') }}"
                                                             class="avatar avatar-sm me-3" alt="avatar">
                                                    </div>
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm">{{ $transaction->user->name ?? 'Unknown' }}</h6>
                                                        <p class="text-xs text-secondary mb-0">{{ $transaction->user->email ?? '-' }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-sm">{{ ucfirst($transaction->type) }}</td>
                                            <td class="text-sm">{{ $transaction->data }}</td>
                                            <td class="text-sm text-end">{{ number_format($transaction->amount, 2) }}</td>
                                            <td class="text-sm text-center">{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-secondary py-4">
                                                No transactions found
                                            </td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>

                                <div class="d-flex justify-content-between align-items-center px-4 mt-4">
                                    <div>
                                        <p class="text-sm text-secondary mb-0">
                                            Showing <strong>{{ $transactions->firstItem() }}</strong> to
                                            <strong>{{ $transactions->lastItem() }}</strong> of
                                            <strong>{{ $transactions->total() }}</strong> transactions
                                        </p>
                                    </div>
                                    <div>
                                        {{ $transactions->onEachSide(1)->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
