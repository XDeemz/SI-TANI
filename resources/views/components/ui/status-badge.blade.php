@props([
    'status',
    'type' => null,
    'label' => null,
])

@php
    $normalizedStatus = strtolower((string) $status);

    $config = match ($normalizedStatus) {
        'open' => [
            'label' => 'Dibuka',
            'classes' => 'bg-[#23834B]/10 text-success border-[#23834B]/25',
            'dot' => 'bg-success',
        ],
        'pending' => [
            'label' => 'Menunggu',
            'classes' => 'bg-[#B7791F]/10 text-warning border-[#B7791F]/25',
            'dot' => 'bg-warning',
        ],
        'approved' => [
            'label' => 'Disetujui',
            'classes' => 'bg-[#23834B]/10 text-success border-[#23834B]/25',
            'dot' => 'bg-success',
        ],
        'rejected' => [
            'label' => 'Ditolak',
            'classes' => 'bg-[#C43D3D]/10 text-error border-[#C43D3D]/25',
            'dot' => 'bg-error',
        ],
        'ready' => [
            'label' => 'Siap Dimulai',
            'classes' => 'bg-[#3478B9]/10 text-info border-[#3478B9]/25',
            'dot' => 'bg-info',
        ],
        'active' => [
            'label' => 'Aktif',
            'classes' => 'bg-[#23834B]/10 text-success border-[#23834B]/25',
            'dot' => 'bg-success',
        ],
        'paid' => [
            'label' => 'Lunas / Selesai',
            'classes' => 'bg-[#23834B]/10 text-success border-[#23834B]/25',
            'dot' => 'bg-success',
        ],
        'closed' => $type === 'commodity'
            ? [
                'label' => 'Ditutup',
                'classes' => 'bg-[#C43D3D]/10 text-error border-[#C43D3D]/25',
                'dot' => 'bg-error',
            ]
            : [
                'label' => 'Menunggu Pembayaran',
                'classes' => 'bg-[#B7791F]/10 text-warning border-[#B7791F]/25',
                'dot' => 'bg-warning',
            ],
        default => [
            'label' => ucfirst($normalizedStatus),
            'classes' => 'bg-neutral-50 text-neutral-700 border-neutral-200',
            'dot' => 'bg-neutral-500',
        ],
    };

    $displayLabel = $label ?? $config['label'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium border {$config['classes']}"]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $config['dot'] }}"></span>
    {{ $displayLabel }}
</span>
