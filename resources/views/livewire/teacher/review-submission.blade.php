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
                    <h2 id="suggestion-heading">Yapay zekâ önerisi</h2>
                    @if ($submission->ai_suggestion)
                        <p class="score"><strong>{{ $submission->ai_suggestion['total'] }}</strong> / {{ $submission->question->maxPoints() }} puan</p>
                        <ul class="result-list">
                            @foreach ($submission->question->rubric as $index => $criterion)
                                <li>
                                    <div class="rubric-line">
                                        <strong>{{ $criterion['description'] }}</strong>
                                        <span>{{ $submission->ai_suggestion['criteria'][$index]['points'] }} / {{ $criterion['max_points'] }}</span>
                                    </div>
                                    <p class="muted preserve-text">{{ $submission->ai_suggestion['criteria'][$index]['feedback'] }}</p>
                                </li>
                            @endforeach
                        </ul>
                        @unless ($submission->published_at)
                            <button type="button" class="button secondary self-start justify-self-start" wire:click="copySuggestion" wire:confirm="Öneri, formdaki puan ve geri bildirimlerin yerini alacak. Devam edilsin mi?">Öneriyi forma aktar</button>
                        @endunless
                    @else
                        <p class="muted">OpenAI, soruyu, ölçütleri ve öğrenci cevabını kullanarak puan ve gerekçe önerir.</p>
                        <button type="button" class="button secondary justify-self-start" wire:click="requestSuggestion" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="requestSuggestion">Yapay zekâ önerisi al</span>
                            <span wire:loading wire:target="requestSuggestion">Öneri hazırlanıyor…</span>
                        </button>
                    @endif
                    @if ($suggestionNotice)
                        <p class="muted" role="status">{{ $suggestionNotice }}</p>
                    @endif
                </section>
            @endif
        </div>

        <section class="card stack" aria-labelledby="grade-heading">
            <h2 id="grade-heading">{{ $submission->published_at ? 'Yayımlanan değerlendirme' : 'Puanlama ve geri bildirim' }}</h2>
            <x-field-error name="grade" />
            @if ($submission->published_at)
                <p class="score"><strong>{{ $submission->final_grade['total'] }}</strong> / {{ $submission->question->maxPoints() }} puan</p>
                <p class="muted">Yayım tarihi {{ $submission->published_at->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</p>
                <ul class="result-list">
                    @foreach ($submission->question->rubric as $index => $criterion)
                        <li>
                            <div class="rubric-line">
                                <strong>{{ $criterion['description'] }}</strong>
                                <span>{{ $submission->final_grade['criteria'][$index]['points'] }} / {{ $criterion['max_points'] }}</span>
                            </div>
                            <p class="muted preserve-text">{{ $submission->final_grade['criteria'][$index]['feedback'] }}</p>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="muted">Öğrenci, notu yayımladığınızda toplam puanı ve buraya yazdığınız geri bildirimleri görür.</p>
                <form wire:submit="publish" class="stack">
                    @foreach ($submission->question->rubric as $criterion)
                        <fieldset class="grade-criterion">
                            <legend>{{ $criterion['description'] }}</legend>
                            <div class="field points-field">
                                <label for="grade-points-{{ $criterion['id'] }}">Puan (0–{{ $criterion['max_points'] }})</label>
                                <input id="grade-points-{{ $criterion['id'] }}" type="number" min="0" max="{{ $criterion['max_points'] }}" step="1" wire:model="grade.{{ $criterion['id'] }}.points" required>
                                <x-field-error :name="'grade.'.$criterion['id'].'.points'" />
                            </div>
                            <div class="field">
                                <label for="grade-feedback-{{ $criterion['id'] }}">Geri bildirim</label>
                                <textarea id="grade-feedback-{{ $criterion['id'] }}" wire:model="grade.{{ $criterion['id'] }}.feedback" rows="2" maxlength="1000" required></textarea>
                                <x-field-error :name="'grade.'.$criterion['id'].'.feedback'" />
                            </div>
                        </fieldset>
                    @endforeach
                    <div class="form-actions">
                        <span class="muted">Azami toplam {{ $submission->question->maxPoints() }} puan</span>
                        <button type="submit" class="button" wire:loading.attr="disabled">Notu yayımla</button>
                    </div>
                </form>
            @endif
        </section>
    </div>
</div>
