<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Genesis Login — Rusorasa Makmur</title>
  
  <!-- Fontshare (General Sans) & Google Fonts (DM Sans, JetBrains Mono) -->
  <link href="https://api.fontshare.com/v2/css?f[]=general-sans@400,500,600,700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
  
  <!-- Vite Styles -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    body {
      font-family: 'DM Sans', sans-serif;
      background-color: #FAFAFA;
      color: #0A0A0A;
    }
    
    .focus-ring {
      transition: box-shadow 120ms cubic-bezier(0.4, 0, 0.2, 1);
    }
    .focus-ring:focus-visible {
      outline: none;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12), 0 0 0 1px #6366F1;
    }
    
    .dot-grid {
      background-image: radial-gradient(#E8E8EC 1.5px, transparent 1.5px);
      background-size: 24px 24px;
    }
  </style>
</head>
<body class="bg-genesis-bg text-genesis-textPrimary antialiased overflow-x-hidden dot-grid flex items-center justify-center min-h-screen p-6">

  <!-- ==================== LOGIN SCREEN ==================== -->
  <div class="w-full max-w-[420px] bg-genesis-surface border border-genesis-borderSubtle p-8 rounded-[12px] shadow-[0_8px_30px_rgba(0,0,0,0.04)]">
    <div class="text-center mb-8">
      <span class="text-genesis-indigo font-display text-[11px] uppercase tracking-wider font-bold block mb-2">Genesis Editorial System</span>
      <h1 class="font-display font-bold text-3xl tracking-tight text-genesis-textPrimary">PT Rusorasa Makmur</h1>
      <p class="text-[14px] text-genesis-textSecondary mt-2">Masukkan kredensial admin untuk mengakses dashboard.</p>
    </div>
    
    @if($errors->any())
      <div class="mb-5 bg-genesis-error/10 text-genesis-error p-3 rounded-[6px] text-xs font-medium">
        @foreach($errors->all() as $error)
          <div class="mb-1 last:mb-0">{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <form action="{{ url('/admin/login') }}" method="POST" class="space-y-5">
      @csrf
      <div>
        <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5 text-left" for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', 'admin@rusorasamakmur.com') }}" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2.5 px-3.5 text-[14px] text-genesis-textPrimary placeholder-genesis-neutral focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none transition-all focus-ring" required>
      </div>
      <div>
        <label class="block text-[13px] font-medium text-genesis-textPrimary mb-1.5 text-left" for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="••••••••" class="w-full bg-white border border-genesis-borderSubtle rounded-[6px] py-2.5 px-3.5 text-[14px] text-genesis-textPrimary placeholder-genesis-neutral focus:border-genesis-indigo focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none transition-all focus-ring" required>
        <span class="text-[12px] text-genesis-textSecondary block mt-1.5 text-left">Kunci: <code class="font-mono text-xs">admin123</code></span>
      </div>
      <button type="submit" class="w-full py-[10px] bg-genesis-indigo text-white font-medium rounded-[6px] transition-all duration-200 hover:bg-genesis-indigoHover hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(99,102,241,0.35)] focus:ring-[3px] focus:ring-genesis-indigo/12 outline-none cursor-pointer">
        Masuk Halaman
      </button>
    </form>
  </div>

</body>
</html>
