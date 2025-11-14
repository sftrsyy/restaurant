@php
    $user = auth()->user();
    $role = $user->role ?? null;

    // Determine dashboard route based on role
    if ($role === 'admin') {
        $dashboardRoute = 'admin.dashboard';
    } elseif ($role === 'waiters') {
        $dashboardRoute = 'waiters.dashboard';
    } elseif ($role === 'kasir') {
        $dashboardRoute = 'kasir.dashboard';
    } elseif ($role === 'owner') {
        $dashboardRoute = 'owner.dashboard';
    } else {
        $dashboardRoute = 'auth.index';
    }

    // Allow overriding label and class from include params
    $buttonLabel = $label ?? 'Back';
    $buttonClass = $class ?? 'btn btn-secondary';
@endphp

<a href="{{ route($dashboardRoute) }}" class="{{ $buttonClass }}">{{ $buttonLabel }}</a>












