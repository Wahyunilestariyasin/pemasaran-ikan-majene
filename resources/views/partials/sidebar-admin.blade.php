
<aside style="width:255px;min-height:100vh;background:#244b70;color:white;padding:25px 18px;box-sizing:border-box;display:flex;flex-direction:column;">

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:48px;">
        <div style="width:38px;height:38px;border-radius:50%;background:#e4f5ef;color:#08765f;display:flex;align-items:center;justify-content:center;font-weight:bold;">
            IM
        </div>
        <div style="font-size:19px;font-weight:bold;line-height:1.5;">
            PEMASARAN<br>IKAN MAJENE
        </div>
    </div>

    <p style="font-size:13px;color:#b9ccdc;font-weight:bold;margin-bottom:20px;">
        MENU ADMIN
    </p>

    <a href="{{ route('admin.dashboard') }}"
       style="display:block;padding:13px 16px;margin-bottom:8px;text-decoration:none;border-radius:9px;background:{{ request()->routeIs('admin.dashboard') ? '#e0f2ed' : 'transparent' }};color:{{ request()->routeIs('admin.dashboard') ? '#08765f' : 'white' }};">
        ▦ &nbsp; Dashboard
    </a>

    <a href="{{ route('admin.pengguna.index') }}"
       style="display:block;padding:13px 16px;margin-bottom:8px;text-decoration:none;border-radius:9px;color:{{ request()->routeIs('admin.pengguna.*') ? '#08765f' : 'white' }};background:{{ request()->routeIs('admin.pengguna.*') ? '#e0f2ed' : 'transparent' }};">
        ♙ &nbsp; Kelola Pengguna
    </a>

    <div style="margin-top:auto;border-top:1px solid #ffffff44;padding-top:30px;">

        <div style="display:flex;align-items:center;gap:12px;margin-bottom:28px;">
            <div style="width:48px;height:48px;border-radius:50%;background:#e4f5ef;color:#08765f;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:18px;">
                A
            </div>
            <div>
                <div style="font-size:17px;font-weight:500;">
                    {{ auth()->user()->nama ?? 'Administrator Utama' }}
                </div>
                <div style="font-size:14px;margin-top:5px;">
                    Administrator
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    style="background:none;border:0;color:#f2c5c5;font-size:16px;cursor:pointer;padding:0;">
                ⇥ &nbsp; Keluar
            </button>
        </form>

    </div>
</aside>
