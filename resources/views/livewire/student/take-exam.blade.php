<div class="form-page">
    <a href="{{ route('student.exams.index') }}" class="back-link">← Sınavlar</a>
    <div class="page-heading split-heading">
        <h1>{{ $exam->title }}</h1>
        <span class="pill">{{ $exam->question->maxPoints() }} puan</span>
    </div>

    <section class="card stack">
        <h2>Yazılı soru</h2>
        <p class="preserve-text">{{ $exam->question->prompt }}</p>
    </section>

    @if ($submission)
        <div class="section-gap">
            <a href="{{ route('student.submissions.show', $submission) }}" class="button">Tesliminizi gör</a>
        </div>
    @else
        <form wire:submit="submitAnswer" class="card stack section-gap">
            <div class="field">
                <label for="answer">Cevabınız</label>
                <textarea id="answer" wire:model="answer" rows="7" maxlength="8000" required></textarea>
                <x-field-error name="answer" />
            </div>
            <div class="form-actions">
                <span class="muted">Her sınav için bir cevap teslim edebilirsiniz.</span>
                <button type="submit" class="button" wire:loading.attr="disabled">Cevabı teslim et</button>
            </div>
        </form>
    @endif
</div>
