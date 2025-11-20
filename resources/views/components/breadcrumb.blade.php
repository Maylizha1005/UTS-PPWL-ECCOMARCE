@props(['items' => []])

@if(count($items) > 0)
<div class="d-flex justify-content-between align-items-center mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            @foreach($items as $label => $url)
                @if($loop->last)
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $label }}
                    </li>
                @else
                    <li class="breadcrumb-item">
                        <a href="{{ $url }}" class="text-muted">
                            {{ $label }}
                        </a>
                    </li>
                @endif
            @endforeach
        </ol>
    </nav>
</div>
@endif