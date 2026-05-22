@php
  $brand = 'JCDEV';
  $title = 'JCDEV | Criação de Sites, Sistemas e Soluções Digitais sob Medida';
  $description =
      'A JCDEV cria sites, landing pages, sistemas personalizados e automações para empresas que querem vender mais, organizar processos e crescer com tecnologia de qualidade.';
  $canonical = url('/');
  $contactEmail = config('services.jcdev.email', 'contato@jcdev.com.br');
  $contactUrl = route('contact.create');
  $whatsappUrl = config('services.jcdev.whatsapp_url');
  $videoUrl = asset('videos/apresentacao-jcdev.mp4');
  $posterUrl = asset('images/apresentacao-jcdev-poster.jpg');
  $schema = [
      '@context' => 'https://schema.org',
      '@graph' => [
          [
              '@type' => 'Organization',
              '@id' => $canonical . '#organization',
              'name' => $brand,
              'url' => $canonical,
              'description' => $description,
              'founder' => [
                  '@type' => 'Person',
                  'name' => 'Josue Carvalho',
                  'jobTitle' => 'Fundador e desenvolvedor',
              ],
              'contactPoint' => [
                  '@type' => 'ContactPoint',
                  'contactType' => 'sales',
                  'email' => $contactEmail,
                  'availableLanguage' => ['Portuguese', 'Brazilian Portuguese'],
              ],
          ],
          [
              '@type' => 'ProfessionalService',
              '@id' => $canonical . '#service',
              'name' => $brand,
              'url' => $canonical,
              'description' =>
                  'Criação de sites profissionais, landing pages, sistemas personalizados, aplicações web e automações.',
              'areaServed' => 'BR',
              'priceRange' => 'R$597+',
              'parentOrganization' => [
                  '@id' => $canonical . '#organization',
              ],
              'serviceType' => [
                  'Criação de sites',
                  'Landing pages',
                  'Sistemas personalizados',
                  'Aplicações web',
                  'Automações',
              ],
          ],
          [
              '@type' => 'WebSite',
              '@id' => $canonical . '#website',
              'name' => $brand,
              'url' => $canonical,
              'publisher' => [
                  '@id' => $canonical . '#organization',
              ],
              'inLanguage' => 'pt-BR',
          ],
          [
              '@type' => 'FAQPage',
              '@id' => $canonical . '#faq',
              'mainEntity' => [
                  [
                      '@type' => 'Question',
                      'name' => 'Eu preciso entender de tecnologia para contratar?',
                      'acceptedAnswer' => [
                          '@type' => 'Answer',
                          'text' =>
                              'Não. O atendimento é feito de forma simples e clara para que você entenda cada etapa do projeto. Você conta o que precisa, e a JCDEV transforma isso em uma solução prática.',
                      ],
                  ],
                  [
                      '@type' => 'Question',
                      'name' => 'Meu negócio ainda é pequeno. Vale a pena investir?',
                      'acceptedAnswer' => [
                          '@type' => 'Answer',
                          'text' =>
                              'Sim. Um site profissional ou um sistema bem feito pode ajudar seu negócio a ganhar credibilidade, automatizar tarefas e vender mais desde o começo.',
                      ],
                  ],
                  [
                      '@type' => 'Question',
                      'name' => 'Quanto tempo demora para entregar?',
                      'acceptedAnswer' => [
                          '@type' => 'Answer',
                          'text' =>
                              'O prazo depende do tamanho do projeto, mas a proposta é trabalhar com entrega rápida sem abrir mão da qualidade.',
                      ],
                  ],
                  [
                      '@type' => 'Question',
                      'name' => 'O valor pode mudar?',
                      'acceptedAnswer' => [
                          '@type' => 'Answer',
                          'text' =>
                              'Sites começam a partir de R$ 597 e sistemas a partir de R$ 1.497. O valor final depende da complexidade e necessidade do projeto.',
                      ],
                  ],
              ],
          ],
      ],
  ];
@endphp

<x-layouts::app :title="$title" :description="$description" :canonical="$canonical">
  <x-slot:head>
    <meta name="author" content="JCDEV">
    <meta name="theme-color" content="#0f172a">
    <meta name="keywords"
      content="JCDEV, criação de sites, desenvolvimento de sistemas, landing pages, sistemas personalizados, automação de processos, desenvolvimento web">
    <style>
      html {
        scroll-behavior: smooth;
      }

      [id] {
        scroll-margin-top: 96px;
      }

      @media (prefers-reduced-motion: reduce) {
        html {
          scroll-behavior: auto;
        }
      }
    </style>
    <script type="application/ld+json">
      {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
  </x-slot:head>

  <div class="min-h-screen scroll-smooth bg-white text-slate-900 selection:bg-cyan-200 selection:text-slate-950">
    <header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl"
      aria-label="Cabeçalho principal">
      <div class="mx-auto flex min-h-20 w-[min(100%-2rem,1180px)] items-center justify-between gap-5">
        <a href="#inicio" class="inline-flex items-center gap-3 font-extrabold tracking-normal text-slate-950"
          aria-label="Início da JCDEV">
          <span
            class="grid size-10 place-items-center rounded-xl bg-gradient-to-br from-blue-600 to-cyan-500 text-white shadow-lg shadow-blue-600/25"
            aria-hidden="true">
            <svg class="size-5" viewBox="0 0 24 24" fill="none">
              <path d="M7 8L3 12L7 16" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                stroke-linejoin="round" />
              <path d="M17 8L21 12L17 16" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                stroke-linejoin="round" />
              <path d="M14 4L10 20" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" />
            </svg>
          </span>
          {{ $brand }}
        </a>

        <nav class="hidden items-center gap-6 text-sm font-bold text-slate-500 lg:flex" aria-label="Menu principal">
          <a class="site-nav-link transition hover:text-blue-600 focus:text-blue-600" href="#inicio">Início</a>
          <a class="site-nav-link transition hover:text-blue-600 focus:text-blue-600" href="#servicos">Serviços</a>
          <a class="site-nav-link transition hover:text-blue-600 focus:text-blue-600" href="#beneficios">Benefícios</a>
          <a class="site-nav-link transition hover:text-blue-600 focus:text-blue-600" href="#precos">Preços</a>
          <a class="site-nav-link transition hover:text-blue-600 focus:text-blue-600" href="#garantia">Garantia</a>
          <a class="site-nav-link transition hover:text-blue-600 focus:text-blue-600" href="#contato">Contato</a>
        </nav>

        <div class="hidden items-center gap-3 lg:flex">
          <a class="inline-flex min-h-12 items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 px-6 text-sm font-bold text-white shadow-lg shadow-blue-600/25 transition hover:-translate-y-0.5 hover:opacity-95"
            href="{{ $contactUrl }}">
            Faça um orçamento
          </a>
        </div>

        <button
          class="group inline-flex size-11 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-900 shadow-sm transition hover:border-blue-200 hover:text-blue-600 lg:hidden"
          id="mobile-menu-button" type="button" aria-expanded="false" aria-controls="mobile-menu"
          aria-label="Abrir menu">
          <svg class="size-5 group-aria-expanded:hidden" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M4 7H20M4 12H20M4 17H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
          </svg>
          <svg class="hidden size-5 group-aria-expanded:block" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
          </svg>
        </button>
      </div>

      <div
        class="invisible fixed inset-0 top-20 z-40 bg-slate-950/20 opacity-0 backdrop-blur-sm transition duration-300 lg:hidden"
        id="mobile-menu-backdrop" aria-hidden="true"></div>
      <nav
        class="invisible fixed left-4 right-4 top-24 z-50 grid origin-top gap-2 rounded-3xl border border-slate-200 bg-white p-3 text-sm font-bold text-slate-700 opacity-0 shadow-2xl shadow-slate-950/15 ring-1 ring-white/80 transition duration-300 ease-out -translate-y-3 scale-95 lg:hidden"
        id="mobile-menu" aria-label="Menu mobile">
        <a class="site-nav-link rounded-2xl px-4 py-3 transition hover:bg-blue-50 hover:text-blue-600"
          href="#inicio">Início</a>
        <a class="site-nav-link rounded-2xl px-4 py-3 transition hover:bg-blue-50 hover:text-blue-600"
          href="#servicos">Serviços</a>
        <a class="site-nav-link rounded-2xl px-4 py-3 transition hover:bg-blue-50 hover:text-blue-600"
          href="#beneficios">Benefícios</a>
        <a class="site-nav-link rounded-2xl px-4 py-3 transition hover:bg-blue-50 hover:text-blue-600"
          href="#precos">Preços</a>
        <a class="site-nav-link rounded-2xl px-4 py-3 transition hover:bg-blue-50 hover:text-blue-600"
          href="#garantia">Garantia</a>
        <a class="site-nav-link rounded-2xl px-4 py-3 transition hover:bg-blue-50 hover:text-blue-600"
          href="#contato">Contato</a>
        <a class="mt-2 inline-flex min-h-[48px] items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 px-5 font-bold text-white shadow-lg shadow-blue-600/20"
          href="{{ $contactUrl }}">
          Faça um orçamento
        </a>
      </nav>
    </header>

    <main>
      <section id="inicio"
        class="relative overflow-hidden bg-[linear-gradient(135deg,#0f172a_0%,#1e3a8a_56%,#2563eb_100%)] text-white">
        <div class="absolute -right-28 -top-28 size-80 rounded-full bg-cyan-400/20 blur-2xl" aria-hidden="true"></div>
        <div class="absolute -bottom-28 -left-28 size-72 rounded-full bg-blue-200/10 blur-2xl" aria-hidden="true"></div>

        <div
          class="relative mx-auto grid w-[min(100%-2rem,1180px)] gap-12 py-20 lg:grid-cols-[0.9fr_1.1fr] lg:items-center lg:py-28">
          <div class="max-w-2xl">
            <div class="mb-7 flex flex-wrap gap-3" aria-label="Destaques rápidos">
              <span
                class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white">+50
                clientes satisfeitos</span>
              <span
                class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white">Entrega
                rápida</span>
              <span
                class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white">Preço
                justo</span>
            </div>

            <p class="mb-4 text-sm font-extrabold uppercase tracking-normal text-cyan-200">JCDEV | Tecnologia sob medida
            </p>
            <h1 class="text-4xl font-extrabold leading-tight tracking-normal sm:text-5xl lg:text-6xl">
              Sites e sistemas profissionais para transformar sua ideia em resultado real
            </h1>
            <p class="mt-6 max-w-2xl text-lg leading-8 text-white/80">
              Criamos sites, sistemas e soluções digitais sob medida para empresas e profissionais que querem vender
              mais, automatizar processos e crescer com tecnologia de qualidade.
            </p>

            <div class="mt-9 flex flex-col gap-4 sm:flex-row">
              <a class="inline-flex min-h-[52px] items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-cyan-400 px-7 py-4 font-bold text-white shadow-xl shadow-blue-700/30 transition hover:-translate-y-0.5 hover:opacity-95"
                href="{{ $contactUrl }}">
                Faça um orçamento agora
              </a>
              <a class="inline-flex min-h-[52px] items-center justify-center rounded-full border border-white/25 bg-white px-7 py-4 font-bold text-slate-950 transition hover:-translate-y-0.5 hover:border-cyan-200"
                href="#servicos">
                Conhecer soluções
              </a>
            </div>

            <div class="mt-9 flex flex-wrap gap-x-5 gap-y-3 text-sm font-semibold text-white/85">
              <span>✓ Atendimento humanizado</span>
              <span>✓ Suporte pré e pós-compra</span>
              <span>✓ Garantia de qualidade</span>
            </div>
          </div>

          <div
            class="rounded-[2rem] border border-white/15 bg-white/10 p-3 shadow-2xl shadow-slate-950/30 backdrop-blur-xl">
            <div class="overflow-hidden rounded-[1.5rem] bg-slate-950 shadow-2xl">
              <div class="flex items-center justify-between border-b border-white/10 bg-slate-900 px-5 py-4">
                <div class="flex gap-2" aria-hidden="true">
                  <span class="size-3 rounded-full bg-red-400"></span>
                  <span class="size-3 rounded-full bg-amber-300"></span>
                  <span class="size-3 rounded-full bg-emerald-400"></span>
                </div>
                <span class="text-xs font-bold uppercase tracking-normal text-white/50">Apresentação JCDEV</span>
              </div>
              <div class="relative aspect-video bg-slate-950">
                <video class="h-full w-full object-cover" controls preload="metadata" poster="{{ $posterUrl }}"
                  aria-label="Vídeo de apresentação da JCDEV">
                  <source src="{{ $videoUrl }}" type="video/mp4">
                  Seu navegador não suporta vídeo HTML5.
                </video>
                <div
                  class="pointer-events-none absolute inset-x-6 bottom-6 rounded-2xl border border-white/10 bg-slate-950/75 p-4 backdrop-blur">
                  <p class="text-sm font-bold text-white">Uma conversa direta sobre como a JCDEV transforma necessidade
                    de negócio em software funcional.</p>
                </div>
              </div>
            </div>
            <div class="mt-4 grid gap-3 text-white sm:grid-cols-3">
              <div class="rounded-2xl bg-white/10 p-4">
                <strong class="block text-2xl">+50</strong>
                <span class="text-sm text-white/70">clientes atendidos</span>
              </div>
              <div class="rounded-2xl bg-white/10 p-4">
                <strong class="block text-2xl">7 dias</strong>
                <span class="text-sm text-white/70">garantia de qualidade</span>
              </div>
              <div class="rounded-2xl bg-white/10 p-4">
                <strong class="block text-2xl">Sob medida</strong>
                <span class="text-sm text-white/70">sem pacote engessado</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="py-16 sm:py-24" id="problemas">
        <div class="mx-auto grid w-[min(100%-2rem,1180px)] gap-8 lg:grid-cols-2 lg:items-start">
          <div>
            <span class="mb-4 inline-flex text-sm font-extrabold uppercase tracking-normal text-blue-600">O
              problema</span>
            <h2 class="text-3xl font-bold leading-tight tracking-normal text-slate-950 sm:text-4xl">Você sabe que
              precisa estar no digital, mas tecnologia não precisa ser complicada.</h2>
            <p class="mt-5 text-lg leading-8 text-slate-500">
              Você não precisa entender de programação, servidores ou termos técnicos. Você precisa de uma equipe que
              entenda o seu negócio, traduza sua necessidade em uma solução clara e entregue algo que realmente
              funcione.
            </p>
          </div>

          <div class="h-full rounded-3xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-900/5">
            <h3 class="text-2xl font-bold text-slate-950">Talvez você já tenha passado por isso:</h3>
            <ul class="mt-6 grid gap-4 text-slate-500">
              <li class="flex gap-3"><span
                  class="grid size-6 shrink-0 place-items-center rounded-full bg-blue-600 text-xs font-extrabold text-white">!</span>Um
                site bonito, mas que não gera contatos.</li>
              <li class="flex gap-3"><span
                  class="grid size-6 shrink-0 place-items-center rounded-full bg-blue-600 text-xs font-extrabold text-white">!</span>Um
                sistema lento, confuso ou limitado, que mais atrapalha do que ajuda.</li>
              <li class="flex gap-3"><span
                  class="grid size-6 shrink-0 place-items-center rounded-full bg-blue-600 text-xs font-extrabold text-white">!</span>Processos
                manuais que tomam tempo todos os dias.</li>
              <li class="flex gap-3"><span
                  class="grid size-6 shrink-0 place-items-center rounded-full bg-blue-600 text-xs font-extrabold text-white">!</span>Orçamentos
                altos demais para algo que você nem sabe se vai resolver o seu problema.</li>
            </ul>
          </div>
        </div>
      </section>

      <section class="bg-slate-50 py-16 sm:py-24" id="servicos">
        <div class="mx-auto grid w-[min(100%-2rem,1180px)] gap-8 lg:grid-cols-2 lg:items-start">
          <div>
            <span class="mb-4 inline-flex text-sm font-extrabold uppercase tracking-normal text-blue-600">A
              solução</span>
            <h2 class="text-3xl font-bold leading-tight tracking-normal text-slate-950 sm:text-4xl">Desenvolvemos
              soluções digitais personalizadas para qualidade, agilidade e custo-benefício.</h2>
            <div class="mt-6 grid gap-5 text-lg leading-8 text-slate-500">
              <p>Se você precisa de um site para apresentar sua empresa, captar clientes e passar mais credibilidade,
                criamos uma estrutura pensada para conversão.</p>
              <p>Se você precisa de um sistema mais completo, criamos soluções sob medida para organizar processos,
                automatizar tarefas, melhorar a gestão e aumentar a eficiência do seu negócio.</p>
              <p>Tudo com uma comunicação simples, acompanhamento próximo e suporte antes e depois da entrega.</p>
            </div>
          </div>

          <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-900/5">
            <h3 class="text-2xl font-bold text-slate-950">O que você pode criar conosco</h3>
            <div class="mt-7 grid gap-4 sm:grid-cols-2">
              @foreach (['Sites profissionais', 'Landing pages', 'Sistemas personalizados', 'Aplicações web', 'Automações', 'Soluções digitais'] as $index => $service)
                <div
                  class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 font-bold text-slate-900">
                  <span
                    class="grid size-9 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-blue-600 to-cyan-500 text-sm text-white">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                  {{ $service }}
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </section>

      <section class="py-16 sm:py-24" id="beneficios">
        <div class="mx-auto w-[min(100%-2rem,1180px)]">
          <div class="mx-auto mb-12 max-w-3xl text-center">
            <span
              class="mb-4 inline-flex text-sm font-extrabold uppercase tracking-normal text-blue-600">Benefícios</span>
            <h2 class="text-3xl font-bold leading-tight tracking-normal text-slate-950 sm:text-4xl">Ao contratar a
              JCDEV, você conta com uma solução clara, estratégica e personalizada.</h2>
          </div>

          <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([['↗', 'Mais confiança e conversão', 'Sites profissionais para gerar mais credibilidade, melhorar sua presença digital e transformar visitantes em contatos.'], ['⌘', 'Sistemas sob medida', 'Soluções completas e personalizadas para sua necessidade, sem pacotes engessados.'], ['⚡', 'Entrega rápida', 'Processos organizados para entregar com agilidade sem abrir mão da qualidade.'], ['💬', 'Atendimento humanizado', 'Comunicação simples do início ao fim, pensada para clientes leigos e profissionais.'], ['✓', 'Suporte próximo', 'Suporte pré e pós-compra para tirar dúvidas e garantir uma experiência mais segura.'], ['⏱', 'Automações e crescimento', 'Possibilidade de automações para economizar tempo e estrutura preparada para o crescimento do negócio.']] as [$icon, $heading, $copy])
              <article
                class="h-full rounded-3xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-900/5 transition hover:-translate-y-1 hover:shadow-blue-600/15">
                <div
                  class="mb-6 grid size-12 place-items-center rounded-2xl bg-blue-600/10 text-xl font-bold text-blue-600"
                  aria-hidden="true">{{ $icon }}</div>
                <h3 class="text-xl font-bold text-slate-950">{{ $heading }}</h3>
                <p class="mt-3 leading-7 text-slate-500">{{ $copy }}</p>
              </article>
            @endforeach
          </div>
        </div>
      </section>

      <section class="bg-slate-950 py-16 text-white sm:py-24" id="diferenciais">
        <div class="mx-auto w-[min(100%-2rem,1180px)]">
          <div class="mx-auto mb-12 max-w-3xl text-center">
            <span
              class="mb-4 inline-flex text-sm font-extrabold uppercase tracking-normal text-cyan-200">Diferenciais</span>
            <h2 class="text-3xl font-bold leading-tight tracking-normal sm:text-4xl">Por que escolher a JCDEV?</h2>
            <p class="mt-5 text-lg leading-8 text-white/70">
              Nada de pacotes prontos que não se encaixam no seu negócio. Analisamos sua necessidade e criamos uma
              solução de acordo com seu objetivo, seu público e seu orçamento.
            </p>
          </div>

          <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([['Atendimento simples e direto', 'Você não precisa falar “a língua da tecnologia”. Nós entendemos sua necessidade e explicamos tudo de forma clara.'], ['Solução sob medida', 'Criamos sites e sistemas de acordo com seu objetivo, seu público e seu orçamento.'], ['Entrega rápida', 'Trabalhamos com processos organizados para entregar com agilidade e responsabilidade.'], ['Preço justo', 'Você investe em tecnologia sem precisar pagar valores fora da realidade do seu momento.'], ['Suporte próximo', 'Nossa relação não termina na entrega. Estamos ao seu lado no pré e no pós-projeto.'], ['Foco em resultado', 'Cada projeto é desenvolvido com foco em clareza, performance, usabilidade e conversão.']] as [$heading, $copy])
              <article class="h-full rounded-3xl border border-white/10 bg-slate-900 p-8">
                <h3 class="text-xl font-bold">{{ $heading }}</h3>
                <p class="mt-3 leading-7 text-white/70">{{ $copy }}</p>
              </article>
            @endforeach
          </div>
        </div>
      </section>

      <section class="bg-slate-50 py-16 sm:py-24" id="precos">
        <div class="mx-auto w-[min(100%-2rem,1180px)]">
          <div class="mx-auto mb-12 max-w-3xl text-center">
            <span class="mb-4 inline-flex text-sm font-extrabold uppercase tracking-normal text-blue-600">Oferta</span>
            <h2 class="text-3xl font-bold leading-tight tracking-normal text-slate-950 sm:text-4xl">Escolha a solução
              ideal para o seu momento</h2>
            <p class="mt-5 text-lg leading-8 text-slate-500">
              O valor pode variar conforme o tamanho e a necessidade do projeto, mas você sempre receberá uma proposta
              clara, transparente e alinhada ao que precisa.
            </p>
          </div>

          <div class="grid gap-8 lg:grid-cols-2">
            <article
              class="flex h-full flex-col rounded-3xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-900/5">
              <span
                class="mb-5 inline-flex self-start rounded-full bg-blue-600/10 px-4 py-2 text-sm font-extrabold text-blue-600">Criação
                de Sites</span>
              <h3 class="text-2xl font-bold text-slate-950">Sites profissionais</h3>
              <div class="my-5 text-4xl font-extrabold tracking-normal text-blue-600">A partir de R$ 597</div>
              <p class="leading-7 text-slate-500">Ideal para empresas, profissionais autônomos, prestadores de serviço
                e negócios que desejam ter presença digital, captar clientes e transmitir mais confiança.</p>
              <ul class="my-8 grid gap-4 text-slate-500">
                @foreach (['Estrutura profissional', 'Layout alinhado ao seu negócio', 'Página focada em conversão', 'Botões de contato e chamada para ação', 'Suporte durante o processo', 'Orientação clara do início ao fim'] as $feature)
                  <li class="flex gap-3"><span
                      class="grid size-6 shrink-0 place-items-center rounded-full bg-emerald-500 text-xs font-extrabold text-white">✓</span>{{ $feature }}
                  </li>
                @endforeach
              </ul>
              <a class="mt-auto inline-flex min-h-[52px] items-center justify-center rounded-full border border-slate-200 bg-white px-7 py-4 font-bold text-slate-950 transition hover:-translate-y-0.5 hover:border-blue-300"
                href="{{ $contactUrl }}">
                Solicitar orçamento para site
              </a>
            </article>

            <article
              class="flex h-full flex-col rounded-3xl border-2 border-blue-600 bg-white p-8 shadow-2xl shadow-blue-600/15">
              <span
                class="mb-5 inline-flex self-start rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 px-4 py-2 text-sm font-extrabold text-white">Mais
                completo</span>
              <h3 class="text-2xl font-bold text-slate-950">Sistemas personalizados</h3>
              <div class="my-5 text-4xl font-extrabold tracking-normal text-blue-600">A partir de R$ 1.497</div>
              <p class="leading-7 text-slate-500">Ideal para empresas e profissionais que precisam de uma solução mais
                robusta, personalizada e eficiente.</p>
              <ul class="my-8 grid gap-4 text-slate-500">
                @foreach (['Levantamento da necessidade', 'Planejamento da solução', 'Desenvolvimento sob medida', 'Funcionalidades personalizadas', 'Testes e ajustes', 'Suporte pré e pós-entrega'] as $feature)
                  <li class="flex gap-3"><span
                      class="grid size-6 shrink-0 place-items-center rounded-full bg-emerald-500 text-xs font-extrabold text-white">✓</span>{{ $feature }}
                  </li>
                @endforeach
              </ul>
              <a class="mt-auto inline-flex min-h-[52px] items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 px-7 py-4 font-bold text-white shadow-xl shadow-blue-600/25 transition hover:-translate-y-0.5 hover:opacity-95"
                href="{{ $contactUrl }}">
                Solicitar orçamento para sistema
              </a>
            </article>
          </div>

          <p class="mt-6 rounded-2xl bg-blue-600/10 p-5 text-sm font-semibold leading-7 text-slate-500">
            O valor final pode variar conforme o tamanho, complexidade e necessidade do projeto.
          </p>
        </div>
      </section>

      <section class="py-16 sm:py-24" id="prova-social">
        <div class="mx-auto w-[min(100%-2rem,1180px)]">
          <div
            class="relative overflow-hidden rounded-[2rem] bg-[linear-gradient(135deg,#0f172a_0%,#1e3a8a_56%,#2563eb_100%)] p-8 text-white shadow-2xl shadow-blue-600/15 sm:p-12">
            <div class="absolute -right-20 -top-20 size-60 rounded-full bg-white/10" aria-hidden="true"></div>
            <div class="relative grid gap-8 lg:grid-cols-[0.7fr_1.3fr] lg:items-center">
              <div>
                <div class="text-6xl font-extrabold leading-none tracking-normal sm:text-8xl">+50</div>
                <h2 class="mt-3 text-3xl font-bold">clientes satisfeitos</h2>
              </div>
              <div>
                <p class="text-lg leading-8 text-white/80">
                  Mais de 50 clientes satisfeitos já confiaram em nossas soluções para tirar ideias do papel, melhorar
                  sua presença digital e criar sistemas mais eficientes.
                </p>
                <blockquote class="mt-6 border-l-4 border-cyan-300 pl-5 text-lg font-semibold leading-8 text-white/90">
                  “O objetivo não é apenas entregar um site ou sistema. É entregar uma solução que ajude o cliente a
                  vender melhor, organizar melhor e crescer com mais segurança.”
                </blockquote>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="bg-slate-50 py-16 sm:py-24" id="garantia">
        <div class="mx-auto w-[min(100%-2rem,1180px)]">
          <div class="grid gap-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-8 sm:grid-cols-[auto_1fr]">
            <div
              class="grid size-16 place-items-center rounded-2xl bg-white text-emerald-500 shadow-xl shadow-slate-900/5"
              aria-hidden="true">
              <svg class="size-8" viewBox="0 0 24 24" fill="none">
                <path d="M12 3L19 6V11C19 15.5 16.2 19.4 12 21C7.8 19.4 5 15.5 5 11V6L12 3Z" stroke="currentColor"
                  stroke-width="2" stroke-linejoin="round" />
                <path d="M9 12L11 14L15.5 9.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                  stroke-linejoin="round" />
              </svg>
            </div>
            <div>
              <span
                class="mb-4 inline-flex text-sm font-extrabold uppercase tracking-normal text-blue-600">Garantia</span>
              <h2 class="text-3xl font-bold leading-tight tracking-normal text-slate-950 sm:text-4xl">Garantia de
                qualidade de 7 dias</h2>
              <p class="mt-4 text-lg leading-8 text-slate-500">
                Você conta com uma garantia de qualidade de 7 dias, feita em conjunto com o cliente. Durante esse
                período, avaliamos a entrega, ajustamos pontos necessários dentro do escopo combinado e garantimos que a
                solução esteja alinhada com o que foi proposto.
              </p>
              <p class="mt-4 font-bold text-emerald-600">Mais segurança para você investir com tranquilidade.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="py-16 sm:py-24" id="faq">
        <div class="mx-auto w-[min(100%-2rem,1180px)]">
          <div class="mx-auto mb-12 max-w-3xl text-center">
            <span class="mb-4 inline-flex text-sm font-extrabold uppercase tracking-normal text-blue-600">FAQ</span>
            <h2 class="text-3xl font-bold leading-tight tracking-normal text-slate-950 sm:text-4xl">Dúvidas comuns
              antes de contratar</h2>
          </div>

          <div class="grid items-start gap-5 lg:grid-cols-2">
            @foreach ([
        ['Eu preciso entender de tecnologia para contratar?', 'Não. O atendimento é feito de forma simples e clara para que você entenda cada etapa do projeto. Você nos conta o que precisa, e nós transformamos isso em uma solução prática.'],
        ['Meu negócio ainda é pequeno. Vale a pena investir?', 'Sim. Um site profissional ou um sistema bem feito pode ajudar seu negócio a ganhar credibilidade, automatizar tarefas e vender mais desde o começo.'],
        ['Quanto tempo demora para entregar?', 'O prazo depende do tamanho do projeto, mas a proposta é trabalhar com entrega rápida sem abrir mão da qualidade.'],
        ['O valor pode mudar?', 'Sites começam a partir de R$ 597 e sistemas a partir de R$ 1.497. O valor final depende da complexidade e necessidade do projeto.'],
        ['Vocês fazem apenas sites simples?', 'Não. Criamos desde sites institucionais e landing pages até sistemas avançados, aplicações, automações e soluções personalizadas.'],
        ['Tenho suporte depois da entrega?', 'Sim. Existe suporte pré e pós-compra, além da garantia de qualidade de 7 dias para ajustes dentro do escopo combinado.'],
    ] as $index => [$question, $answer])
              <div
                class="faq-item group self-start rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-900/5 transition duration-300"
                data-open="{{ $index === 0 ? 'true' : 'false' }}">
                <button
                  class="faq-trigger flex w-full cursor-pointer items-center justify-between gap-4 text-left text-lg font-extrabold text-slate-950"
                  type="button" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                  aria-controls="faq-answer-{{ $index }}">
                  {{ $question }}
                  <span
                    class="faq-icon grid size-8 shrink-0 place-items-center rounded-full bg-blue-600/10 text-blue-600 transition duration-300 {{ $index === 0 ? 'rotate-45' : '' }}"
                    aria-hidden="true">+</span>
                </button>
                <div
                  class="faq-answer overflow-hidden transition-[height,opacity] duration-300 ease-out {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                  id="faq-answer-{{ $index }}" style="{{ $index === 0 ? '' : 'height: 0px;' }}">
                  <p class="pt-4 leading-7 text-slate-500">{{ $answer }}</p>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </section>

      <section
        class="relative overflow-hidden bg-[linear-gradient(135deg,#0f172a_0%,#1e3a8a_56%,#2563eb_100%)] py-16 text-white sm:py-24"
        id="contato">
        <div
          class="absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(6,182,212,0.24),transparent_28%),radial-gradient(circle_at_90%_70%,rgba(255,255,255,0.14),transparent_24%)]"
          aria-hidden="true"></div>
        <div class="relative mx-auto max-w-4xl px-4 text-center">
          <span class="mb-4 inline-flex text-sm font-extrabold uppercase tracking-normal text-cyan-200">Próximo
            passo</span>
          <h2 class="text-3xl font-bold leading-tight tracking-normal sm:text-5xl">Está pronto para tirar sua ideia do
            papel?</h2>
          <p class="mx-auto mt-5 max-w-3xl text-lg leading-8 text-white/80">
            Fale com a JCDEV e solicite um orçamento personalizado. Faça um orçamento agora e descubra a melhor solução
            para o seu projeto.
          </p>
          <div class="mt-9 flex flex-col justify-center gap-4 sm:flex-row">
            <a class="inline-flex min-h-[52px] items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-cyan-400 px-7 py-4 font-bold text-white shadow-xl shadow-blue-700/30 transition hover:-translate-y-0.5 hover:opacity-95"
              href="{{ $contactUrl }}">
              Faça um orçamento agora
            </a>
            @if ($whatsappUrl)
              <a class="inline-flex min-h-[52px] items-center justify-center rounded-full bg-emerald-500 px-7 py-4 font-bold text-white transition hover:-translate-y-0.5 hover:bg-emerald-600"
                href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
                Falar no WhatsApp
              </a>
            @endif
          </div>
        </div>
      </section>
    </main>

    <footer class="border-t border-white/10 bg-slate-950 py-10 text-white">
      <div
        class="mx-auto flex w-[min(100%-2rem,1180px)] flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
        <div>
          <a href="#inicio" class="inline-flex items-center gap-3 font-extrabold tracking-normal text-white"
            aria-label="Início da JCDEV">
            <span
              class="grid size-10 place-items-center rounded-xl bg-gradient-to-br from-blue-600 to-cyan-500 text-white shadow-lg shadow-blue-600/25"
              aria-hidden="true">
              <svg class="size-5" viewBox="0 0 24 24" fill="none">
                <path d="M7 8L3 12L7 16" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                  stroke-linejoin="round" />
                <path d="M17 8L21 12L17 16" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                  stroke-linejoin="round" />
                <path d="M14 4L10 20" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" />
              </svg>
            </span>
            {{ $brand }}
          </a>
          <p class="mt-3 text-sm text-white/65">Sites, sistemas e engenharia de software sob medida.</p>
        </div>
        <nav class="flex flex-wrap gap-5 text-sm text-white/65" aria-label="Links do rodapé">
          <a class="hover:text-white" href="#servicos">Serviços</a>
          <a class="hover:text-white" href="#precos">Preços</a>
          <a class="hover:text-white" href="#faq">FAQ</a>
          <a class="hover:text-white" href="#contato">Contato</a>
        </nav>
        <p class="text-sm text-white/65">© {{ now()->year }} JCDEV. Todos os direitos reservados.</p>
      </div>
    </footer>

    @if ($whatsappUrl)
      <a class="fixed bottom-5 right-5 z-50 grid size-14 place-items-center rounded-full bg-emerald-500 text-white shadow-2xl shadow-emerald-500/30 transition hover:-translate-y-1 hover:bg-emerald-600"
        href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Falar no WhatsApp">
        <svg class="size-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path
            d="M7.5 19.5L3.5 20.5L4.6 16.7C3.9 15.4 3.5 13.9 3.5 12.4C3.5 7.5 7.4 3.7 12.3 3.7C17.1 3.7 21 7.5 21 12.3C21 17.1 17.1 21 12.3 21C10.5 21 8.8 20.5 7.5 19.5Z"
            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
          <path
            d="M9.2 8.8C9.4 8.4 9.6 8.4 9.9 8.4H10.3C10.5 8.4 10.7 8.5 10.8 8.8L11.4 10.2C11.5 10.5 11.5 10.6 11.3 10.9L10.9 11.4C11.5 12.5 12.4 13.3 13.6 13.9L14.1 13.4C14.3 13.2 14.5 13.2 14.8 13.3L16.2 14C16.5 14.1 16.6 14.3 16.6 14.6V14.9C16.6 15.4 16.2 15.9 15.7 16C14.8 16.2 13.2 15.9 11.5 14.6C9.7 13.2 8.6 11.4 8.5 10.2C8.5 9.7 8.8 9.2 9.2 8.8Z"
            fill="currentColor" />
        </svg>
      </a>
    @endif

    <script>
      (() => {
        const menuButton = document.querySelector('#mobile-menu-button');
        const mobileMenu = document.querySelector('#mobile-menu');
        const backdrop = document.querySelector('#mobile-menu-backdrop');
        const anchorLinks = document.querySelectorAll('a[href^="#"]');
        const navLinks = document.querySelectorAll('.site-nav-link');
        const sections = [...document.querySelectorAll('main section[id]')];
        const faqItems = document.querySelectorAll('.faq-item');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const openClasses = ['visible', 'opacity-100', 'translate-y-0', 'scale-100'];
        const closedClasses = ['invisible', 'opacity-0', '-translate-y-3', 'scale-95'];

        const setMenu = (isOpen) => {
          if (!menuButton || !mobileMenu || !backdrop) return;

          menuButton.setAttribute('aria-expanded', String(isOpen));
          menuButton.setAttribute('aria-label', isOpen ? 'Fechar menu' : 'Abrir menu');

          mobileMenu.classList.toggle('pointer-events-auto', isOpen);
          mobileMenu.classList.toggle('pointer-events-none', !isOpen);
          openClasses.forEach((className) => mobileMenu.classList.toggle(className, isOpen));
          closedClasses.forEach((className) => mobileMenu.classList.toggle(className, !isOpen));

          backdrop.classList.toggle('visible', isOpen);
          backdrop.classList.toggle('invisible', !isOpen);
          backdrop.classList.toggle('opacity-100', isOpen);
          backdrop.classList.toggle('opacity-0', !isOpen);
        };

        const scrollToHash = (hash) => {
          const target = document.querySelector(hash);
          if (!target) return;

          const headerOffset = 92;
          const top = Math.max(target.getBoundingClientRect().top + window.scrollY - headerOffset, 0);
          window.scrollTo({
            top,
            behavior: reduceMotion ? 'auto' : 'smooth'
          });
          history.pushState(null, '', hash);
        };

        menuButton?.addEventListener('click', () => {
          setMenu(menuButton.getAttribute('aria-expanded') !== 'true');
        });

        backdrop?.addEventListener('click', () => setMenu(false));

        document.addEventListener('keydown', (event) => {
          if (event.key === 'Escape') setMenu(false);
        });

        anchorLinks.forEach((link) => {
          link.addEventListener('click', (event) => {
            const hash = link.getAttribute('href');
            if (!hash || hash === '#') return;

            const target = document.querySelector(hash);
            if (!target) return;

            event.preventDefault();
            setMenu(false);
            scrollToHash(hash);
          });
        });

        const markActiveLink = () => {
          const active = sections.reduce((current, section) => {
            const distance = Math.abs(section.getBoundingClientRect().top - 110);
            return distance < current.distance ? {
              id: section.id,
              distance
            } : current;
          }, {
            id: sections[0]?.id,
            distance: Number.POSITIVE_INFINITY
          });

          navLinks.forEach((link) => {
            const isActive = link.getAttribute('href') === `#${active.id}`;
            link.classList.toggle('text-blue-600', isActive);
            link.classList.toggle('bg-blue-50', isActive && Boolean(link.closest('#mobile-menu')));
          });
        };

        const setFaqItem = (item, isOpen, animate = true) => {
          const trigger = item.querySelector('.faq-trigger');
          const answer = item.querySelector('.faq-answer');
          const icon = item.querySelector('.faq-icon');

          if (!trigger || !answer || !icon) return;

          trigger.setAttribute('aria-expanded', String(isOpen));
          item.dataset.open = String(isOpen);
          icon.classList.toggle('rotate-45', isOpen);
          answer.classList.toggle('opacity-100', isOpen);
          answer.classList.toggle('opacity-0', !isOpen);

          if (reduceMotion || !animate) {
            answer.style.height = isOpen ? 'auto' : '0px';
            return;
          }

          if (isOpen) {
            answer.style.height = '0px';
            answer.offsetHeight;
            answer.style.height = `${answer.scrollHeight}px`;

            answer.addEventListener('transitionend', function handleOpen(event) {
              if (event.propertyName !== 'height') return;
              answer.style.height = 'auto';
              answer.removeEventListener('transitionend', handleOpen);
            });

            return;
          }

          answer.style.height = `${answer.scrollHeight}px`;
          answer.offsetHeight;
          answer.style.height = '0px';
        };

        faqItems.forEach((item) => {
          const isOpen = item.dataset.open === 'true';
          const trigger = item.querySelector('.faq-trigger');

          setFaqItem(item, isOpen, false);

          trigger?.addEventListener('click', () => {
            setFaqItem(item, item.dataset.open !== 'true');
          });
        });

        window.addEventListener('resize', () => {
          faqItems.forEach((item) => {
            if (item.dataset.open === 'true') {
              const answer = item.querySelector('.faq-answer');
              if (answer) answer.style.height = 'auto';
            }
          });
        });

        markActiveLink();
        window.addEventListener('scroll', markActiveLink, {
          passive: true
        });
      })();
    </script>
  </div>
</x-layouts::app>
