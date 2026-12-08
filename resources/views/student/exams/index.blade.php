<x-layouts.app title="Sınavlar">
    <div class="page-heading">
        <h1>Sınavlar</h1>
    </div>
    <div class="card list-card">
        @forelse ($exams as $exam)
            @php($submission = $exam->question->submissions->first())
            <div class="list-row">
                <div>
                    <span class="row-title">{{ $exam->title }}</span>
                    <p class="muted">{{ $exam->question->maxPoints() }} puan · 1 yazılı soru</p>
                </div>
                @if ($submission)
                    <a href="{{ route('student.submissions.show', $submission) }}" class="button secondary small">{{ $submission->published_at ? 'Sonucu gör' : 'Teslimi gör' }}</a>
                @else
                    <a href="{{ route('student.exams.take', $exam) }}" class="button small">Sınavı yanıtla</a>
                @endif
            </div>
        @empty
            <p class="empty">Henüz yanıtlanabilecek sınav yok.</p>
        @endforelse
    </div>
</x-layouts.app>
