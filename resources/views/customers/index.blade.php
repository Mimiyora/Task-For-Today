@extends('layouts.app')

@section('title', 'Customer Accounts')
@section('page', 'customers')

@section('content')
<section class="directory-header directory-header--sage"><div class="shell directory-header__grid"><div><p class="context-line">Around our table</p><h1>Customer accounts</h1><p>Regulars, neighbors, and new friends who gather at Tahanan.</p></div><div class="directory-total"><strong>{{ count($customers) }}</strong><span>customers</span></div></div></section>
<section class="directory-section"><div class="shell">
    <div class="directory-tools"><label class="search-box" for="customer-search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16 16 5 5"></path></svg><span class="sr-only">Search customers</span><input id="customer-search" type="search" data-table-search="customer-table" aria-controls="customer-table" placeholder="Search customers"></label></div>
    <div class="table-wrap"><table id="customer-table"><thead><tr><th>Customer</th><th>Email address</th><th>Phone number</th></tr></thead><tbody>
        @foreach ($customers as $customer)
            <tr><td data-label="Customer"><div class="identity"><span class="avatar">{{ collect(explode(' ', $customer['name']))->map(fn ($part) => $part[0])->take(2)->join('') }}</span><strong>{{ $customer['name'] }}</strong></div></td><td data-label="Email"><a href="mailto:{{ $customer['email'] }}">{{ $customer['email'] }}</a></td><td data-label="Phone"><a href="tel:{{ str_replace(' ', '', $customer['phone']) }}">{{ $customer['phone'] }}</a></td></tr>
        @endforeach
    </tbody></table><div class="empty-state" role="status" hidden>No customers match your search.</div></div>
</div></section>
@endsection
