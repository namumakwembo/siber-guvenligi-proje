<div class="form-page">
    <a href="{{ route('teacher.exams.index') }}" class="back-link">← Sınavlarım</a>
    <div class="page-heading">
        <h1>Sınav oluştur</h1>
        <p>Bir yazılı soru yazın ve beklediğiniz cevabı puanlanabilir parçalara ayırın.</p>
    </div>

    <form wire:submit="save" class="stack">
        <section class="card stack" aria-labelledby="question-heading">
            <h2 id="question-heading">Sınav ve soru</h2>
            <div class="field">
                <label for="exam-title">Sınav adı</label>
                <input id="exam-title" type="text" wire:model="title" maxlength="120" required>
                <x-field-error name="title" />
            </div>
            <div class="field">
                <label for="exam-prompt">Yazılı soru</label>
                <textarea id="exam-prompt" wire:model="prompt" rows="3" maxlength="2000" required></textarea>
                <x-field-error name="prompt" />
            </div>
        </section>

        <section class="card stack" aria-labelledby="rubric-heading" aria-describedby="rubric-help">
            <h2 id="rubric-heading">Puanlama ölçütleri</h2>
            <div id="rubric-help" class="muted">
                <p>Her ölçüt, puan kazanmak için cevabın ne içermesi gerektiğini açıklar. Örneğin “Kavramı doğru tanımlar” için 4, “Bir örnekle açıklar” için 6 puan belirleyebilirsiniz. Azami puan, ölçüt tam karşılandığında verilecek puandır.</p>
                <p>Bu ölçütler öğretmene özeldir. Yapay zekâ her ölçüt için ayrı puan önerir ve gerekçesini açıklar.</p>
            </div>
            <x-field-error name="criteria" />
            @foreach ($criteria as $index => $criterion)
                <div class="criterion-fields" wire:key="criterion-{{ $index }}">
                    <div class="field">
                        <label for="description-{{ $index }}">Ölçüt açıklaması</label>
                        <input id="description-{{ $index }}" type="text" wire:model="criteria.{{ $index }}.description" maxlength="500" required>
                        <x-field-error :name="'criteria.'.$index.'.description'" />
                    </div>
                    <div class="field points-field">
                        <label for="points-{{ $index }}">Azami puan</label>
                        <input id="points-{{ $index }}" type="number" wire:model="criteria.{{ $index }}.max_points" min="1" max="100" step="1" required>
                        <x-field-error :name="'criteria.'.$index.'.max_points'" />
                    </div>
                    @if (count($criteria) > 1)
                        <button type="button" wire:click="removeCriterion({{ $index }})" class="button secondary small" aria-label="{{ $loop->iteration }}. ölçütü kaldır">Kaldır</button>
                    @endif
                </div>
            @endforeach
            @if (count($criteria) < 10)
                <button type="button" wire:click="addCriterion" class="button secondary self-start">+ Ölçüt ekle</button>
            @endif
        </section>

        <div class="form-actions">
            <button type="submit" class="button" wire:loading.attr="disabled">Sınavı oluştur</button>
        </div>
    </form>
</div>
