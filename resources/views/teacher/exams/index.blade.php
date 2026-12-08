<x-layouts.app title="Sınavlarım">
    <div class="page-heading split-heading">
        <h1>Sınavlarım</h1>
        <a href="{{ route('teacher.exams.create') }}" class="button">Sınav oluştur</a>
    </div>

    <div class="card list-card">
        @forelse ($exams as $exam)
            <div class="list-row">
                <div>
                    <a href="{{ route('teacher.exams.show', $exam) }}" class="row-title">{{ $exam->title }}</a>
                    <p class="muted">{{ $exam->question->maxPoints() }} puan · 1 yazılı soru</p>
                </div>
                <a href="{{ route('teacher.exams.show', $exam) }}" class="button secondary small" aria-label="{{ $exam->title }} sınavının teslimleri">Teslimleri gör</a>
            </div>
        @empty
            <p class="empty">İlk sınavınızı oluşturduğunuzda burada görünecek.</p>
        @endforelse
    </div>
</x-layouts.app>
