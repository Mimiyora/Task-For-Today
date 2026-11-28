@extends('layouts.app')

@section('title', 'User Accounts')
@section('page', 'users')

@section('content')
<section class="directory-header directory-header--espresso"><div class="shell directory-header__grid"><div><p class="context-line">Behind the counter</p><h1>User accounts</h1><p>Meet the team members who keep each Tahanan shift running smoothly.</p></div><div class="directory-total"><strong>{{ count($users) }}</strong><span>users</span></div></div></section>
<section class="directory-section"><div class="shell">
    <div class="directory-tools"><label class="search-box" for="user-search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16 16 5 5"></path></svg><span class="sr-only">Search users</span><input id="user-search" type="search" data-table-search="user-table" aria-controls="user-table" placeholder="Search users"></label></div>
    <div class="table-wrap"><table id="user-table"><thead><tr><th>User</th><th>Username</th><th>Email address</th></tr></thead><tbody>
        @foreach ($users as $user)
            <tr><td data-label="User"><div class="identity"><span class="avatar">{{ collect(explode(' ', $user['name']))->map(fn ($part) => $part[0])->take(2)->join('') }}</span><strong>{{ $user['name'] }}</strong></div></td><td data-label="Username"><span class="username">{{ '@' . $user['username'] }}</span></td><td data-label="Email"><a href="mailto:{{ $user['email'] }}">{{ $user['email'] }}</a></td></tr>
        @endforeach
    </tbody></table><div class="empty-state" role="status" hidden>No users match your search.</div></div>
</div></section>
@endsection
