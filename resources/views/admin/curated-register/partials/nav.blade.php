@if(request()->filled('a'))
@if(request()->input('a') === 'rj')
<div class="alert alert-danger">
    <p class="font-weight-bold mb-0"><i class="far fa-info-circle mr-2"></i>Successfully rejected application!</p>
</div>
@endif
@if(request()->input('a') === 'aj')
<div class="alert alert-success">
    <p class="font-weight-bold mb-0"><i class="far fa-info-circle mr-2"></i>Successfully accepted application!</p>
</div>
@endif
@endif

<div class="row mb-3 justify-content-between align-items-center">
    <div class="col-12 col-md-9">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link {{ request()->is('*home') && (!request()->has('filter') || request()->filter == 'open') ? 'active' : '' }}" href="/i/admin/curated-onboarding/home">Open Applications</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{request()->has('filter') && request()->filter == 'responses' ? 'active':''}}" href="/i/admin/curated-onboarding/home?filter=responses">User Response Replies</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{request()->has('filter') && request()->filter == 'awaiting' ? 'active':''}}" href="/i/admin/curated-onboarding/home?filter=awaiting">Awaiting User Response</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{request()->has('filter') && request()->filter == 'approved' ? 'active':''}}" href="/i/admin/curated-onboarding/home?filter=approved&sort=desc">Approved Applications</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{request()->has('filter') && request()->filter == 'rejected' ? 'active':''}}" href="/i/admin/curated-onboarding/home?filter=rejected&sort=desc">Rejected Applications</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{request()->has('filter') && request()->filter == 'all' ? 'active':''}}" href="/i/admin/curated-onboarding/home?filter=all&sort=desc">All Applications</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('*templates*') ? 'active' : ''}}" href="/i/admin/curated-onboarding/templates">Templates</a>
            </li>
        </ul>
    </div>
    @unless(request()->is('*templates*'))
    @php
        $currentSort = request()->input('sort', 'asc');
        $nextSort = $currentSort === 'asc' ? 'desc' : 'asc';
    @endphp
    <div class="col-12 col-md-3 d-flex justify-content-md-end mt-2 mt-md-0">
        <a href="{{ request()->fullUrlWithQuery(['sort' => $nextSort]) }}" class="btn btn-sm btn-outline-secondary">
            <i class="far fa-sort mr-1"></i> {{ $currentSort === 'asc' ? 'Oldest first' : 'Newest first' }}
        </a>
    </div>
    @endunless
</div>


@push('scripts')

@endpush
