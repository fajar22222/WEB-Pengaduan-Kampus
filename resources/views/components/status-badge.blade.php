@props(['status'])

<span class="badge badge--{{ $status->kelasBadge() }}">
    <span class="badge-dot" aria-hidden="true"></span>
    {{ $status->label() }}
</span>
