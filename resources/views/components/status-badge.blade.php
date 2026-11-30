@props(['status'])

<span class="badge badge--{{ $status->kelasBadge() }}">{{ $status->label() }}</span>
