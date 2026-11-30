@props(['label', 'nilai', 'ikon' => 'document', 'warna' => 'navy'])

<div class="stat stat--{{ $warna }}">
    <div class="stat-head">
        <span class="stat-label">{{ $label }}</span>
        <span class="stat-icon"><x-icon :name="$ikon" /></span>
    </div>
    <div class="stat-value">{{ $nilai }}</div>
</div>
