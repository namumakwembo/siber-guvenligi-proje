@php
    $steps = [
        ['İstek hazırlanıyor', 'İstek OpenAI’a gönderildi'],
        ['OpenAI yanıtı bekleniyor', 'OpenAI yanıtı alındı'],
        ['Puanlar doğrulanıyor', 'Puanlar doğrulandı'],
        ['Öneri kaydediliyor', 'Tamamlandı. Öneri kaydedildi.'],
    ];
@endphp

@foreach ($steps as $index => [$running, $completed])
    @if ($activeStep === $index)
        <li aria-current="step">{{ $running }}</li>
        @break
    @endif

    <li>{{ $completed }}</li>
@endforeach
