<x-layout title="Administrator sign-in | QMA" description="Administrator sign-in for Quilon Management Association." :noindex="true">
    <main class="admin-login" id="main">
        <div class="admin-login-story">
            <div class="admin-login-brand"><x-brand /></div>
            <div class="admin-login-story-copy">
                <p class="eyebrow">Website administration</p>
                <h2>QMA<br>Administration</h2>
                <p>Review website content and publications from one dashboard.</p>
            </div>
            <x-photo file="committee.jpg" alt="" :height="492" sizes="(min-width: 900px) 51vw, 100vw" priority />
        </div>

        <div class="admin-login-main">
            <div class="admin-login-form">
                <a class="admin-return" href="{{ route('home') }}"><span aria-hidden="true">←</span> Back to the website</a>
                <h1>Administrator sign-in</h1>
                <p class="admin-login-intro">Use your QMA administrator account.</p>

                @if (session('status'))
                    <p class="admin-notice" role="status">{{ session('status') }}</p>
                @endif
                @error('login')
                    <p id="login-error" class="admin-notice admin-notice-error" role="alert">{{ $message }}</p>
                @enderror

                <form method="post" action="{{ route('admin.authenticate') }}" class="enquiry-form" @error('login') aria-describedby="login-error" @enderror>
                    @csrf
                    <div>
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="admin@example.com" autocomplete="username" maxlength="254" required>
                    </div>
                    <div>
                        <label for="password">Password</label>
                        <div class="admin-password-field">
                            <input id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" maxlength="72" required>
                            <button type="button" data-password-toggle aria-controls="password" aria-pressed="false" hidden>Show</button>
                        </div>
                    </div>
                    <button class="button button-dark admin-submit" type="submit">Sign in <span aria-hidden="true">→</span></button>
                </form>
            </div>
        </div>
    </main>
</x-layout>
