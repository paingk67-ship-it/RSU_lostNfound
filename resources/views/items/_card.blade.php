<div class="card item">
    <div class="item-top">
        <span class="badge {{ $item->type }}">{{ ucfirst($item->type) }}</span>
        <span class="badge {{ $item->status }}">{{ ucfirst($item->status) }}</span>
    </div>
    <strong>{{ $item->name }}</strong>
    <small>{{ $item->category }}</small>
    <small>Location: {{ $item->location }}</small>
    <small>Date: {{ $item->date->format('d M Y') }}</small>
    <p style="margin:10px 0 0"><a class="btn btn-outline btn-sm" href="{{ route('items.show', $item) }}">View Details</a></p>
</div>
