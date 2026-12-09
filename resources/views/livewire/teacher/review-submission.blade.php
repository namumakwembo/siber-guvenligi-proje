<div>
    <a href="{{ route('teacher.exams.show', $submission->question->exam) }}" class="back-link">← {{ $submission->question->exam->title }}</a>
    <div class="page-heading split-heading">
        <div>
            <h1>Cevabı değerlendir</h1>
            <p>{{ $submission->student->name }}</p>
        </div>
        @if ($submission->published_at)
            <span class="pill published">Not yayımlandı</span>
        @else
            <span class="pill pending">Değerlendirme bekleniyor</span>
        @endif
    </div>

    <div class="review-columns">
        <div class="stack">
            <section class="card stack" aria-labelledby="answer-heading">
                <h2 id="answer-heading">Öğrencinin cevabı</h2>
                <p class="preserve-text">{{ $submission->question->prompt }}</p>
                <div class="answer-block preserve-text">{{ $submission->answer }}</div>
            </section>

            @if ($submission->ai_suggestion || ! $submission->published_at)
                <section class="card stack" aria-labelledby="suggestion-heading">
                    <h2 id="suggestion-heading">Yapay zekâ değerlendirmesi</h2>
                    @if ($submission->ai_suggestion)
                        <div class="suggestion-progress">
                            <h3>Değerlendirme adımları</h3>
                            <ol @class(['suggestion-steps', 'suggestion-steps-reveal' => $revealCompletedSteps])>
                                @include('livewire.teacher.suggestion-steps', ['activeStep' => null])
                            </ol>
                            @if (isset($submission->ai_suggestion['created_at']))
                                <time class="suggestion-completed-at" datetime="{{ $submission->ai_suggestion['created_at'] }}">{{ \Illuminate\Support\Carbon::parse($submission->ai_suggestion['created_at'])->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</time>
                            @endif
                        </div>
                    @else
                        <button type="button" class="button secondary justify-self-start" wire:click="requestSuggestion" wire:loading.attr="disabled" wire:target="requestSuggestion">
                            <span wire:loading.remove wire:target="requestSuggestion">Yapay zekâ önerisi al</span>
                            <span wire:loading wire:target="requestSuggestion">Öneri hazırlanıyor…</span>
                        </button>
                        <div class="suggestion-progress" role="status" aria-atomic="false" wire:loading.block wire:target="requestSuggestion">
                            <h3>Değerlendirme adımları</h3>
                            <ol class="suggestion-steps" wire:stream="suggestion-progress">
                                @include('livewire.teacher.suggestion-steps', ['activeStep' => 0])
                            </ol>
                        </div>
                    @endif
                    @if ($suggestionNotice && ! $submission->ai_suggestion)
                        <p class="muted" role="status" wire:loading.remove wire:target="requestSuggestion">{{ $suggestionNotice }}</p>
                    @endif
                </section>
            @endif
        </div>

        <section class="card stack" aria-labelledby="grade-heading">
            <h2 id="grade-heading">{{ $submission->published_at ? 'Yayımlanan değerlendirme' : 'Yapay zekâ sonucu' }}</h2>
            <x-field-error name="grade" />

            @php($result = $submission->published_at ? $submission->final_grade : $submission->ai_suggestion)
            @if ($result)
                <p class="score"><strong>{{ $result['total'] }}</strong> / {{ $submission->question->maxPoints() }} puan</p>

                @if ($submission->published_at)
                    <p class="muted">Yayım tarihi {{ $submission->published_at->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</p>
                @endif

                <ul class="result-list">
                    @foreach ($submission->question->rubric as $index => $criterion)
                        <li>
                            <div class="rubric-line">
                                <strong>{{ $criterion['description'] }}</strong>
                                <span>{{ $result['criteria'][$index]['points'] }} / {{ $criterion['max_points'] }}</span>
                            </div>
                            <p class="muted preserve-text">{{ $result['criteria'][$index]['feedback'] }}</p>
                        </li>
                    @endforeach
                </ul>

                @unless ($submission->published_at)
                    <p class="muted">Öğrenci, puanı ve geri bildirimi yayımdan sonra görür.</p>
                    <div class="form-actions">
                        <button
                            type="button"
                            class="button secondary"
                            wire:click="resetSuggestion"
                            wire:confirm="Yapay zekâ önerisi silinsin mi? Sonrasında yeniden öneri alabilirsiniz."
                            wire:loading.attr="disabled"
                            wire:target="resetSuggestion, publish"
                        >Öneriyi sil</button>
                        <button type="button" class="button" wire:click="publish" wire:loading.attr="disabled" wire:target="resetSuggestion, publish">Notu yayımla</button>
                    </div>
                @endunless
            @else
                <p class="muted">Öneri hazır olduğunda toplam puan ve her ölçüt için geri bildirim burada görünür.</p>
            @endif
        </section>
    </div>
</div>
