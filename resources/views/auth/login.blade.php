<!DOCTYPE html>
<html lang="fa" dir="rtl">
<body class="bg-base-200 min-h-screen flex items-center justify-center p-4">
    <div class="card bg-base-100 shadow-xl w-full max-w-sm">
        <div class="card-body p-6">
            <h1 class="text-2xl font-bold text-center">ورود به Banner PM</h1>

            @if ($errors->any())
                <ul class="alert alert-error mt-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="label" for="email"><span class="label-text">ایمیل</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        class="input input-bordered w-full" autocomplete="email" required />
                </div>
                <div>
                    <label class="label" for="password"><span class="label-text">رمزعبور</span></label>
                    <input id="password" type="password" name="password"
                        class="input input-bordered w-full" autocomplete="current-password" required />
                </div>
                <button type="submit" class="btn btn-primary w-full">ورود</button>
            </form>

            <p class="text-xs text-base-content/50 text-center mt-4">
                حساب ندارید؟
                <a href="{{ route('login') }}" class="link link-primary">برای دمو تماس بگیرید</a>
                (کاربر دمو توسط seeder ایجاد می‌شود)
            </p>
        </div>
    </div>
</body>
</html>
