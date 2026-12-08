<x-layouts.app title="Giriş yap">
    <div class="login-layout">
        <div class="login-intro">
            <h1>ChatGPT Entegreli Güvenli Sınav Değerlendirme Sistemi</h1>
            <p>Yazılı cevapları ölçüt bazında değerlendirin. Öğrenciler sonuçlarını öğretmen onayından sonra görür.</p>
        </div>

        <section class="card login-card" aria-labelledby="login-heading">
            <h2 id="login-heading">Giriş yap</h2>
            <form method="POST" action="{{ route('login.store') }}" class="stack">
                @csrf
                <div class="field">
                    <label for="email">E-posta adresi</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
                    <x-field-error name="email" />
                </div>
                <div class="field">
                    <label for="password">Parola</label>
                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                    <x-field-error name="password" />
                </div>
                <button type="submit" class="button">Giriş yap</button>
            </form>
        </section>
    </div>
</x-layouts.app>
