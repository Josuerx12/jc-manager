@php
  $brand = 'JCDEV';
  $title = 'Contato | Solicite um orçamento com a JCDEV';
  $description = 'Fale com a JCDEV para criar sites, landing pages, sistemas personalizados e automações sob medida para o seu negócio.';
  $canonical = route('contact.create');
@endphp

<x-layouts::app :title="$title" :description="$description" :canonical="$canonical">
  <x-slot:head>
    <meta name="author" content="JCDEV">
    <meta name="theme-color" content="#0f172a">
    <style>
      html {
        scroll-behavior: smooth;
      }
    </style>
  </x-slot:head>

  <div class="min-h-screen bg-white text-slate-900 selection:bg-cyan-200 selection:text-slate-950">
    <header class="border-b border-slate-200/80 bg-white/90 backdrop-blur-xl">
      <div class="mx-auto flex min-h-20 w-[min(100%-2rem,1180px)] items-center justify-between gap-5">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-3 font-extrabold tracking-normal text-slate-950" aria-label="Voltar para a home da JCDEV">
          <span class="grid size-10 place-items-center rounded-xl bg-gradient-to-br from-blue-600 to-cyan-500 text-white shadow-lg shadow-blue-600/25" aria-hidden="true">
            <svg class="size-5" viewBox="0 0 24 24" fill="none">
              <path d="M7 8L3 12L7 16" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M17 8L21 12L17 16" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M14 4L10 20" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" />
            </svg>
          </span>
          {{ $brand }}
        </a>

        <a class="hidden min-h-12 items-center justify-center rounded-full border border-slate-200 bg-white px-5 text-sm font-bold text-slate-800 transition hover:-translate-y-0.5 hover:border-blue-300 sm:inline-flex" href="{{ url('/') }}">
          Voltar para o site
        </a>
      </div>
    </header>

    <main>
      <section class="relative overflow-hidden bg-[linear-gradient(135deg,#0f172a_0%,#1e3a8a_56%,#2563eb_100%)] py-16 text-white sm:py-24">
        <div class="absolute -right-28 -top-28 size-80 rounded-full bg-cyan-400/20 blur-2xl" aria-hidden="true"></div>
        <div class="absolute -bottom-28 -left-28 size-72 rounded-full bg-blue-200/10 blur-2xl" aria-hidden="true"></div>

        <div class="relative mx-auto grid w-[min(100%-2rem,1180px)] gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:items-start">
          <div class="max-w-2xl">
            <span class="mb-4 inline-flex text-sm font-extrabold uppercase tracking-normal text-cyan-200">Contato JCDEV</span>
            <h1 class="text-4xl font-extrabold leading-tight tracking-normal sm:text-5xl">
              Conte sobre seu projeto e receba um orçamento claro.
            </h1>
            <p class="mt-6 text-lg leading-8 text-white/80">
              Quanto melhor entendermos sua necessidade, mais objetiva será a proposta. Use o formulário para detalhar o projeto ou fale diretamente pelo WhatsApp.
            </p>

            <div class="mt-8 grid gap-4">
              <div class="rounded-3xl border border-white/15 bg-white/10 p-5 backdrop-blur">
                <strong class="block text-xl">Retorno consultivo</strong>
                <p class="mt-2 leading-7 text-white/75">A resposta considera escopo, prazo, orçamento e melhor caminho técnico para sua necessidade.</p>
              </div>
              <div class="rounded-3xl border border-white/15 bg-white/10 p-5 backdrop-blur">
                <strong class="block text-xl">Atendimento direto</strong>
                <p class="mt-2 leading-7 text-white/75">Você fala com quem entende do projeto, sem camadas desnecessárias no processo.</p>
              </div>
            </div>

            <div class="mt-8 flex flex-col gap-4 sm:flex-row">
              @if ($whatsappUrl)
                <a class="inline-flex min-h-[52px] items-center justify-center rounded-full bg-emerald-500 px-7 py-4 font-bold text-white transition hover:-translate-y-0.5 hover:bg-emerald-600" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
                  Falar direto no WhatsApp
                </a>
              @endif
              <a class="inline-flex min-h-[52px] items-center justify-center rounded-full border border-white/25 bg-white px-7 py-4 font-bold text-slate-950 transition hover:-translate-y-0.5 hover:border-cyan-200" href="mailto:{{ $contactEmail }}">
                Enviar e-mail
              </a>
            </div>
          </div>

          <div class="rounded-[2rem] border border-white/15 bg-white p-4 shadow-2xl shadow-slate-950/25 sm:p-6">
            @if (session('success'))
              <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold leading-6 text-emerald-700">
                {{ session('success') }}
              </div>
            @endif

            <form class="grid gap-5" action="{{ route('contact.store') }}" method="POST">
              @csrf

              <div class="grid gap-5 sm:grid-cols-2">
                <label class="grid gap-2">
                  <span class="text-sm font-bold text-slate-800">Nome completo</span>
                  <input class="min-h-12 rounded-2xl border border-slate-200 bg-white px-4 text-slate-950 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
                  @error('name') <span class="text-sm font-semibold text-red-600">{{ $message }}</span> @enderror
                </label>

                <label class="grid gap-2">
                  <span class="text-sm font-bold text-slate-800">E-mail</span>
                  <input class="min-h-12 rounded-2xl border border-slate-200 bg-white px-4 text-slate-950 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                  @error('email') <span class="text-sm font-semibold text-red-600">{{ $message }}</span> @enderror
                </label>
              </div>

              <div class="grid gap-5 sm:grid-cols-2">
                <label class="grid gap-2">
                  <span class="text-sm font-bold text-slate-800">WhatsApp / telefone</span>
                  <input class="min-h-12 rounded-2xl border border-slate-200 bg-white px-4 text-slate-950 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required>
                  @error('phone') <span class="text-sm font-semibold text-red-600">{{ $message }}</span> @enderror
                </label>

                <label class="grid gap-2">
                  <span class="text-sm font-bold text-slate-800">Empresa ou projeto</span>
                  <input class="min-h-12 rounded-2xl border border-slate-200 bg-white px-4 text-slate-950 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" type="text" name="company" value="{{ old('company') }}" autocomplete="organization">
                  @error('company') <span class="text-sm font-semibold text-red-600">{{ $message }}</span> @enderror
                </label>
              </div>

              <div class="grid gap-5 sm:grid-cols-2">
                <label class="grid gap-2">
                  <span class="text-sm font-bold text-slate-800">Tipo de solução</span>
                  <select class="min-h-12 rounded-2xl border border-slate-200 bg-white px-4 text-slate-950 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" name="service_type" required>
                    <option value="">Selecione</option>
                    @foreach ($serviceTypes as $value => $label)
                      <option value="{{ $value }}" @selected(old('service_type') === $value)>{{ $label }}</option>
                    @endforeach
                  </select>
                  @error('service_type') <span class="text-sm font-semibold text-red-600">{{ $message }}</span> @enderror
                </label>

                <label class="grid gap-2">
                  <span class="text-sm font-bold text-slate-800">Orçamento estimado</span>
                  <select class="min-h-12 rounded-2xl border border-slate-200 bg-white px-4 text-slate-950 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" name="budget_range">
                    <option value="">Selecione</option>
                    @foreach ($budgetRanges as $value => $label)
                      <option value="{{ $value }}" @selected(old('budget_range') === $value)>{{ $label }}</option>
                    @endforeach
                  </select>
                  @error('budget_range') <span class="text-sm font-semibold text-red-600">{{ $message }}</span> @enderror
                </label>
              </div>

              <div class="grid gap-5 sm:grid-cols-2">
                <label class="grid gap-2">
                  <span class="text-sm font-bold text-slate-800">Prazo desejado</span>
                  <select class="min-h-12 rounded-2xl border border-slate-200 bg-white px-4 text-slate-950 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" name="project_deadline">
                    <option value="">Selecione</option>
                    @foreach ($deadlines as $value => $label)
                      <option value="{{ $value }}" @selected(old('project_deadline') === $value)>{{ $label }}</option>
                    @endforeach
                  </select>
                  @error('project_deadline') <span class="text-sm font-semibold text-red-600">{{ $message }}</span> @enderror
                </label>

                <label class="grid gap-2">
                  <span class="text-sm font-bold text-slate-800">Preferência de contato</span>
                  <select class="min-h-12 rounded-2xl border border-slate-200 bg-white px-4 text-slate-950 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" name="preferred_contact" required>
                    @foreach ($preferredContacts as $value => $label)
                      <option value="{{ $value }}" @selected(old('preferred_contact', 'whatsapp') === $value)>{{ $label }}</option>
                    @endforeach
                  </select>
                  @error('preferred_contact') <span class="text-sm font-semibold text-red-600">{{ $message }}</span> @enderror
                </label>
              </div>

              <label class="grid gap-2">
                <span class="text-sm font-bold text-slate-800">Descreva sua necessidade</span>
                <textarea class="min-h-36 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-950 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" name="message" required>{{ old('message') }}</textarea>
                @error('message') <span class="text-sm font-semibold text-red-600">{{ $message }}</span> @enderror
              </label>

              <label class="flex gap-3 rounded-2xl bg-slate-50 p-4 text-sm font-semibold leading-6 text-slate-600">
                <input class="mt-1 size-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" type="checkbox" name="accepted_privacy_terms" value="1" @checked(old('accepted_privacy_terms')) required>
                <span>Autorizo a JCDEV a usar os dados enviados para responder esta solicitação de contato.</span>
              </label>
              @error('accepted_privacy_terms') <span class="-mt-3 text-sm font-semibold text-red-600">{{ $message }}</span> @enderror

              <button class="inline-flex min-h-[56px] items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 px-8 py-4 font-bold text-white shadow-xl shadow-blue-600/25 transition hover:-translate-y-0.5 hover:opacity-95" type="submit">
                Enviar solicitação
              </button>
            </form>
          </div>
        </div>
      </section>
    </main>
  </div>
</x-layouts::app>
