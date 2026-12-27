@props(['amount'])
<span {{ $attributes->class('num') }}>{{ $amount ? number_format($amount, 0, ',', "\u{00a0}")."\u{00a0}DH" : __('Gratuit') }}</span>
