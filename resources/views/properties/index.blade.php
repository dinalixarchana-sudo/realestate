@extends('layouts.app')
@section('title', request()->routeIs('properties.mine') ? 'My listings' : 'Find your place')
@section('content')
@if(!request()->routeIs('properties.mine'))
<section class="hero"><div class="hero-content"><div class="eyebrow"><i class="bi bi-stars me-2"></i>Find a place to call yours</div><h1>Make room for<br>what matters.</h1><p>Explore homes shared by our community and discover a place that fits the way you want to live.</p><a class="btn btn-warning mt-2" href="{{ route('properties.create') }}">Share your property <i class="bi bi-arrow-up-right ms-1"></i></a></div></section>
@endif
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3 mb-4"><div><div class="eyebrow text-success mb-2">{{ request()->routeIs('properties.mine') ? 'Your homes' : 'The community collection' }}</div><h1 class="section-title mb-1">{{ request()->routeIs('properties.mine') ? 'My listings' : 'Explore properties' }}</h1><p class="section-subtitle mb-0">{{ request()->routeIs('properties.mine') ? 'Keep your property details up to date.' : 'Find a home that feels like the right fit.' }}</p></div>@if(request()->routeIs('properties.mine'))<a class="btn btn-primary" href="{{ route('properties.create') }}"><i class="bi bi-plus-lg me-1"></i>Add a listing</a>@endif</div>
<div class="row g-4">
@forelse($properties as $property)
    <div class="col-md-6 col-lg-4"><article class="listing-card">
        @if($property->property_image)<img class="listing-photo" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($property->property_image) }}" alt="{{ $property->title }}">@else<div class="listing-photo-placeholder"><i class="bi bi-house"></i></div>@endif
        <div class="listing-body"><div class="listing-price">{{ number_format((float)$property->price,2) }}</div><h2 class="listing-title">{{ $property->title }}</h2><div class="listing-location"><i class="bi bi-geo-alt me-1"></i>{{ $property->location }}</div><p class="listing-description mt-3 mb-3">{{ \Illuminate\Support\Str::limit($property->description,145) }}</p><hr class="divider"><div class="listing-meta d-flex justify-content-between gap-2"><span><i class="bi bi-person-circle me-1"></i>{{ $property->user->name }}</span><span>{{ $property->created_at->format('M j, Y') }}</span></div><div class="listing-meta mt-2"><i class="bi bi-telephone me-1"></i>{{ $property->contact_number }}</div>
        @if(auth()->id()===$property->user_id)<div class="d-flex gap-2 mt-3"><a class="btn btn-outline-primary btn-sm" href="{{ route('properties.edit',$property) }}"><i class="bi bi-pencil me-1"></i>Edit</a><form method="POST" action="{{ route('properties.destroy',$property) }}" onsubmit="return confirm('Delete this property listing? This cannot be undone.');">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Delete</button></form></div>@endif
        </div></article></div>
@empty
    <div class="col-12"><div class="empty-state text-center"><div class="brand-mark mx-auto mb-3" style="width:52px;height:52px;font-size:1.3rem"><i class="bi bi-house-heart"></i></div><h2 class="h4 fw-bold">{{ request()->routeIs('properties.mine') ? 'No listings yet' : 'A fresh start' }}</h2><p class="text-muted mb-4">{{ request()->routeIs('properties.mine') ? 'Your properties will appear here once you publish your first listing.' : 'There are no properties to show just yet. Be the first to share one.' }}</p><a class="btn btn-primary" href="{{ route('properties.create') }}">Create a listing</a></div></div>
@endforelse
</div>
@if($properties->hasPages())<div class="mt-4">{{ $properties->links() }}</div>@endif
@endsection
