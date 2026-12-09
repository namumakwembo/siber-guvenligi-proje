<x-layouts.app :title="$examTitle">
    <a href="{{ route('student.exams.index') }}" class="back-link">← Sınavlar</a>
    <div class="page-heading split-heading">
        <h1>{{ $examTitle }}</h1>
        @if ($points !== null)
            <span class="pill published">Not yayımlandı</span>
        @else
            <span class="pill pending">Değerlendirme bekleniyor</span>
        @endif
    </div>

    <div class="review-columns">
        <section class="card stack">
            <h2>Yazılı soru</h2>
            <p class="preserve-text">{{ $prompt }}</p>

            <h2>Cevabınız</h2>
            <div class="answer-block preserve-text">{{ $answer }}</div>
            <p class="muted">Teslim tarihi {{ $submittedAt->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</p>
        </section>

        <section class="card stack">
            @if ($points !== null)
                <h2>Sonuç</h2>
                <p class="score"><strong>{{ $points }}</strong> / {{ $maxPoints }} puan</p>
                <p class="muted">Yayım tarihi {{ $publishedAt->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</p>
                <div>
                    <h3 class="row-title">Öğretmen geri bildirimi</h3>
                    <ul class="result-list">
                        @foreach ($feedback as $comment)
                            <li class="preserve-text">{{ $comment }}</li>
                        @endforeach
                    </ul>
                </div>
            @else
                <h2>Sonuç</h2>
                <p class="muted">Öğretmeniniz notu yayımladığında puanınız ve geri bildirim burada görünecek.</p>
            @endif
        </section>
    </div>
</x-layouts.app>
