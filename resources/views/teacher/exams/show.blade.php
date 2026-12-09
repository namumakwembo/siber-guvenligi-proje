<x-layouts.app :title="$exam->title">
    <a href="{{ route('teacher.exams.index') }}" class="back-link">← Sınavlarım</a>
    <div class="page-heading split-heading">
        <h1 class="exam-title">{{ $exam->title }}</h1>
        <span class="pill">{{ $exam->question->maxPoints() }} puan</span>
    </div>

    <section class="card stack">
        <h2>Yazılı soru</h2>
        <p class="preserve-text">{{ $exam->question->prompt }}</p>

        <div class="rubric-section">
            <h2>Puanlama ölçütleri</h2>
            <ul class="rubric-list">
                @foreach ($exam->question->rubric as $criterion)
                    <li><span>{{ $criterion['description'] }}</span><strong>{{ $criterion['max_points'] }} puan</strong></li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section-gap">
        <h2 class="section-heading">Teslimler</h2>
        <div class="card list-card">
            @forelse ($submissions as $submission)
                <div class="list-row">
                    <div>
                        <a href="{{ route('teacher.submissions.review', $submission) }}" class="row-title">{{ $submission->student->name }}</a>
                        <p class="muted">{{ $submission->created_at->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</p>
                    </div>
                    <span class="pill {{ $submission->published_at ? 'published' : 'pending' }}">{{ $submission->published_at ? 'Yayımlandı' : 'Değerlendirme bekleniyor' }}</span>
                </div>
            @empty
                <p class="empty">Henüz cevap teslim edilmedi.</p>
            @endforelse
        </div>
    </section>
</x-layouts.app>
