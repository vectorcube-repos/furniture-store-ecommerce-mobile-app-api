<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Smart Furniture Mart</title>
    <meta
      name="description"
      content="Smart Furniture Mart combines a polished furniture shopping app with a powerful admin panel for managing products, orders, and analytics."
    />
    <meta property="og:title" content="Smart Furniture Mart" />
    <meta
      property="og:description"
      content="Beautiful mobile storefront + powerful admin dashboard for your furniture business."
    />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="/assets/admin-dashboard-z0UwyWZC.png" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Smart Furniture Mart" />
    <meta
      name="twitter:description"
      content="Beautiful mobile storefront + powerful admin dashboard for your furniture business."
    />
    <meta name="twitter:image" content="/assets/admin-dashboard-z0UwyWZC.png" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap"
      rel="stylesheet"
    />

    <link
      rel="preload"
      as="image"
      href="/assets/admin-dashboard-D7gTxnqJ.avif"
      type="image/avif"
      fetchpriority="high"
    />

    <script type="module" crossorigin src="/assets/index-D525Wf6V.js"></script>
    <link rel="stylesheet" crossorigin href="/assets/index-BwDBC0ul.css">
  </head>
  <body class="overflow-x-hidden bg-white text-pageText antialiased">
    <nav
      class="fixed left-0 right-0 top-0 z-50 border-b border-borderSoft/60 bg-white/90 backdrop-blur-md"
    >
      <div
        class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4"
      >
        <a
          href="#home"
          class="flex items-center gap-2 text-base font-bold text-brand sm:text-xl"
        >
          <svg
            class="h-6 w-6"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <circle cx="8" cy="19" r="2" />
            <circle cx="18" cy="19" r="2" />
            <path
              d="M2 3h3l2.5 10.5a2 2 0 0 0 2 1.5h7.8a2 2 0 0 0 2-1.6L21 7H6"
            />
          </svg>
          Smart Furniture Mart
        </a>

        <div class="hidden items-center gap-8 md:flex">
          <a
            href="#home"
            class="text-sm font-bold text-pageText/70 transition hover:text-brand"
            >Home</a
          >
          <a
            href="#admin"
            class="text-sm font-bold text-pageText/70 transition hover:text-brand"
            >Admin Panel</a
          >
          <a
            href="#screenshots"
            class="text-sm font-bold text-pageText/70 transition hover:text-brand"
            >Screenshots</a
          >
          <a
            href="#download"
            class="text-sm font-bold text-pageText/70 transition hover:text-brand"
            >Download</a
          >
          <a href="#download" class="btn-dark px-5 py-2 text-sm">Download App</a>
        </div>

        <button
          id="menu-toggle"
          class="menu-toggle-btn inline-flex items-center gap-2 p-2 text-pageText md:hidden"
          type="button"
          aria-label="Toggle menu"
          aria-expanded="false"
          aria-controls="mobile-menu"
        >
          <svg
            id="menu-open"
            class="h-5 w-5"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <line x1="4" y1="6" x2="20" y2="6" />
            <line x1="4" y1="12" x2="20" y2="12" />
            <line x1="4" y1="18" x2="20" y2="18" />
          </svg>
          <svg
            id="menu-close"
            class="hidden h-5 w-5"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <line x1="18" y1="6" x2="6" y2="18" />
            <line x1="6" y1="6" x2="18" y2="18" />
          </svg>
          <span class="text-xs font-semibold uppercase tracking-wide">Menu</span>
        </button>
      </div>

      <div
        id="mobile-menu"
        class="mobile-menu-panel border-t border-borderSoft bg-white px-4 pb-4 md:hidden"
      >
        <a href="#home" class="mobile-link">Home</a>
        <a href="#admin" class="mobile-link">Admin Panel</a>
        <a href="#screenshots" class="mobile-link">Screenshots</a>
        <a href="#download" class="mobile-link">Download</a>
        <a href="#download" class="btn-dark mt-2 inline-block px-5 py-2 text-sm"
          >Download App</a
        >
      </div>
    </nav>

    <section
      id="home"
      class="relative flex min-h-[90vh] items-center overflow-hidden bg-brand"
    >

      <div class="relative mx-auto w-full max-w-7xl px-4 pb-14 pt-24 sm:pb-16 sm:pt-28">
        <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-12">
          <div
            id="hero-copy"
            class="translate-y-6 space-y-6 text-center text-white opacity-0 transition-all duration-700 ease-out sm:space-y-7 lg:text-left"
          >
            <h1
              class="text-3xl font-bold leading-[1.05] drop-shadow-md sm:text-4xl md:text-5xl lg:text-6xl"
            >
              Flutter Furniture Ecommerce App with Laravel Admin Panel
            </h1>
            <p class="mx-auto max-w-xl text-base leading-relaxed opacity-95 drop-shadow-sm sm:text-lg lg:mx-0">
              A seamless furniture shopping experience for iOS and Android,
              powered by Flutter and backed by Laravel for managing products,
              orders, and everything in between.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 lg:justify-start">
              <a
                href="https://apps.apple.com/"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex transition hover:opacity-90"
              >
                <img
                  src="/assets/app-store-badge-Bw36Ky4f.svg"
                  alt="Download on the App Store"
                  class="h-11 w-auto rounded-md md:h-12"
                  width="120"
                  height="40"
                  loading="lazy"
                  decoding="async"
                />
              </a>
              <a
                href="https://play.google.com/store"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex transition hover:opacity-90"
              >
                <img
                  src="/assets/google-play-badge-DVbUjTfg.svg"
                  alt="Get it on Google Play"
                  class="h-11 w-auto md:h-12"
                  width="135"
                  height="40"
                  loading="lazy"
                  decoding="async"
                />
              </a>
            </div>
            <div class="space-y-2 pt-1 text-center lg:text-left">
              <p class="text-sm leading-relaxed font-medium text-white/80">
                See the mobile app and admin panel in action.
              </p>
              <div class="flex flex-wrap items-center justify-center gap-4 lg:justify-start">
                <a
                  href="https://youtube.com/watch?v=demo123"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="inline-flex w-full items-center justify-center gap-3 rounded-xl border border-white/20 bg-red-500/90 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-500 sm:w-auto"
                >
                  <svg
                    class="h-5 w-5 shrink-0"
                    viewBox="0 0 24 24"
                    fill="currentColor"
                    aria-hidden="true"
                  >
                    <path
                      d="M23.5 6.2a3 3 0 0 0-2.1-2.12C19.54 3.5 12 3.5 12 3.5s-7.54 0-9.4.58A3 3 0 0 0 .5 6.2 31.2 31.2 0 0 0 0 12a31.2 31.2 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.12c1.86.58 9.4.58 9.4.58s7.54 0 9.4-.58a3 3 0 0 0 2.1-2.12A31.2 31.2 0 0 0 24 12a31.2 31.2 0 0 0-.5-5.8ZM9.6 15.7V8.3l6.4 3.7-6.4 3.7Z"
                    />
                  </svg>
                  Watch demo on YouTube
                  <svg
                    class="h-4 w-4 shrink-0"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    aria-hidden="true"
                  >
                    <path d="M14 5h5v5" />
                    <path d="M10 14 19 5" />
                    <path d="M19 14v5h-14v-14h5" />
                  </svg>
                </a>
              </div>
            </div>
            <div class="space-y-3 pt-4 text-center lg:text-left">
              <p class="text-sm font-medium text-white/75">
                Source code
              </p>
              <div class="flex flex-wrap items-center justify-center gap-3 lg:justify-start">
                <a
                  href="https://github.com/example/furniture-mobile-app"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="inline-flex items-center gap-2.5 rounded-full border border-white/25 bg-white/12 px-4 py-2 text-[15px] font-semibold text-white shadow-lg shadow-black/10 backdrop-blur-sm transition hover:bg-white/20"
                >
                  <svg
                    class="h-6 w-6 shrink-0"
                    viewBox="0 0 24 24"
                    fill="currentColor"
                    aria-hidden="true"
                  >
                    <path
                      d="M12 2C6.48 2 2 6.58 2 12.22c0 4.5 2.87 8.32 6.84 9.67.5.1.68-.22.68-.49 0-.24-.01-1.04-.01-1.88-2.78.62-3.37-1.2-3.37-1.2-.45-1.18-1.11-1.49-1.11-1.49-.91-.64.07-.63.07-.63 1 .07 1.53 1.05 1.53 1.05.9 1.58 2.35 1.12 2.92.86.09-.67.35-1.12.63-1.38-2.22-.26-4.56-1.14-4.56-5.08 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.31.1-2.72 0 0 .84-.27 2.75 1.05A9.35 9.35 0 0 1 12 6.84c.85 0 1.71.12 2.51.35 1.91-1.32 2.75-1.05 2.75-1.05.55 1.41.2 2.46.1 2.72.64.72 1.03 1.63 1.03 2.75 0 3.95-2.34 4.82-4.57 5.08.36.32.68.95.68 1.91 0 1.38-.01 2.49-.01 2.83 0 .27.18.6.69.49A10.23 10.23 0 0 0 22 12.22C22 6.58 17.52 2 12 2Z"
                    />
                  </svg>
                  Mobile app source code
                  <svg
                    class="h-3.5 w-3.5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    aria-hidden="true"
                  >
                    <path d="M14 5h5v5" />
                    <path d="M10 14 19 5" />
                    <path d="M19 14v5h-14v-14h5" />
                  </svg>
                </a>
                <a
                  href="https://github.com/example/furniture-admin-panel"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="inline-flex items-center gap-2.5 rounded-full border border-white/25 bg-white/12 px-4 py-2 text-[15px] font-semibold text-white shadow-lg shadow-black/10 backdrop-blur-sm transition hover:bg-white/20"
                >
                  <svg
                    class="h-6 w-6 shrink-0"
                    viewBox="0 0 24 24"
                    fill="currentColor"
                    aria-hidden="true"
                  >
                    <path
                      d="M12 2C6.48 2 2 6.58 2 12.22c0 4.5 2.87 8.32 6.84 9.67.5.1.68-.22.68-.49 0-.24-.01-1.04-.01-1.88-2.78.62-3.37-1.2-3.37-1.2-.45-1.18-1.11-1.49-1.11-1.49-.91-.64.07-.63.07-.63 1 .07 1.53 1.05 1.53 1.05.9 1.58 2.35 1.12 2.92.86.09-.67.35-1.12.63-1.38-2.22-.26-4.56-1.14-4.56-5.08 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.31.1-2.72 0 0 .84-.27 2.75 1.05A9.35 9.35 0 0 1 12 6.84c.85 0 1.71.12 2.51.35 1.91-1.32 2.75-1.05 2.75-1.05.55 1.41.2 2.46.1 2.72.64.72 1.03 1.63 1.03 2.75 0 3.95-2.34 4.82-4.57 5.08.36.32.68.95.68 1.91 0 1.38-.01 2.49-.01 2.83 0 .27.18.6.69.49A10.23 10.23 0 0 0 22 12.22C22 6.58 17.52 2 12 2Z"
                    />
                  </svg>
                  Admin panel source code
                  <svg
                    class="h-3.5 w-3.5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    aria-hidden="true"
                  >
                    <path d="M14 5h5v5" />
                    <path d="M10 14 19 5" />
                    <path d="M19 14v5h-14v-14h5" />
                  </svg>
                </a>
              </div>
            </div>
          </div>

          <div
            class="animate-fade-up flex items-end justify-center gap-3 sm:gap-4 lg:justify-end lg:gap-6"
            style="animation-delay: 0.3s"
          >
            <div class="relative -mb-4 w-[220px] sm:-mb-6 sm:w-[240px] md:w-[260px] lg:-mb-8 lg:w-[250px] xl:w-[290px]">
              <div class="overflow-hidden rounded-[2.5rem] shadow-2xl">
                <picture>
                  <source
                    srcset="/assets/mobile-product-android-CLgdSqY4.avif"
                    type="image/avif"
                  />
                  <source
                    srcset="/assets/mobile-product-android-CdGEYiz7.webp"
                    type="image/webp"
                  />
                  <img
                    src="/assets/mobile-product-android-DM-Rl_yz.png"
                    alt="Android product screen"
                    width="424"
                    height="873"
                    class="w-full"
                    decoding="async"
                  />
                </picture>
              </div>
              <p class="mt-3 text-center text-[11px] font-semibold uppercase tracking-[0.18em] text-white/70 sm:mt-4 sm:text-xs">
                Android
              </p>
            </div>
            <div class="relative w-[240px] sm:w-[260px] md:w-[280px] lg:w-[270px] xl:w-[310px]">
              <div class="overflow-hidden rounded-[2.5rem] shadow-2xl">
                <picture>
                  <source srcset="/assets/mobile-home-DvS5uzj0.avif" type="image/avif" />
                  <source srcset="/assets/mobile-home-a_J0clhv.webp" type="image/webp" />
                  <img
                    src="/assets/mobile-home-MtCmuajq.png"
                    alt="Home screen"
                    width="457"
                    height="914"
                    class="w-full"
                    decoding="async"
                  />
                </picture>
              </div>
              <p class="mt-3 text-center text-[11px] font-semibold uppercase tracking-[0.18em] text-white/70 sm:mt-4 sm:text-xs">
                iOS
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="screenshots" class="bg-white py-24 md:py-32" data-reveal>
      <div
        class="mx-auto max-w-7xl translate-y-6 px-4 opacity-0 transition-all duration-700"
        data-reveal-target
      >
        <div class="mx-auto mb-16 max-w-2xl text-center">
          <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-brand">
            App Preview
          </p>
          <h2 class="mb-4 text-3xl font-bold text-pageText md:text-4xl">
            Designed for a Delightful Experience
          </h2>
          <p class="leading-relaxed text-mutedText">
            Clean, intuitive screens that make browsing and buying furniture a
            pleasure.
          </p>
        </div>

        <div class="mx-auto grid max-w-4xl grid-cols-2 gap-6 md:grid-cols-4 md:gap-8">
          <div class="flex flex-col items-center gap-4">
            <div class="overflow-hidden rounded-2xl shadow-lg transition hover:scale-[1.03]">
              <picture>
                <source srcset="/assets/mobile-home-DvS5uzj0.avif" type="image/avif" />
                <source srcset="/assets/mobile-home-a_J0clhv.webp" type="image/webp" />
                <img
                  src="/assets/mobile-home-MtCmuajq.png"
                  alt="Home"
                  width="457"
                  height="914"
                  class="w-full"
                  loading="lazy"
                  decoding="async"
                />
              </picture>
            </div>
            <span class="text-sm font-medium text-mutedText">Home</span>
          </div>

          <div class="flex flex-col items-center gap-4">
            <div class="overflow-hidden rounded-2xl shadow-lg transition hover:scale-[1.03]">
              <picture>
                <source srcset="/assets/mobile-filters-k7zzkV0N.avif" type="image/avif" />
                <source srcset="/assets/mobile-filters-BkuZgAjk.webp" type="image/webp" />
                <img
                  src="/assets/mobile-filters-DhipBmrW.png"
                  alt="Filters"
                  width="457"
                  height="914"
                  class="w-full"
                  loading="lazy"
                  decoding="async"
                />
              </picture>
            </div>
            <span class="text-sm font-medium text-mutedText">Filters</span>
          </div>

          <div class="flex flex-col items-center gap-4">
            <div class="overflow-hidden rounded-2xl shadow-lg transition hover:scale-[1.03]">
              <picture>
                <source srcset="/assets/mobile-product-c_Fh9YNK.avif" type="image/avif" />
                <source srcset="/assets/mobile-product-O9DlAMCP.webp" type="image/webp" />
                <img
                  src="/assets/mobile-product-Djln6-uv.png"
                  alt="Product Details"
                  width="457"
                  height="914"
                  class="w-full"
                  loading="lazy"
                  decoding="async"
                />
              </picture>
            </div>
            <span class="text-sm font-medium text-mutedText">Product Details</span>
          </div>

          <div class="flex flex-col items-center gap-4">
            <div class="overflow-hidden rounded-2xl shadow-lg transition hover:scale-[1.03]">
              <picture>
                <source srcset="/assets/mobile-profile-DSu7HzWW.avif" type="image/avif" />
                <source srcset="/assets/mobile-profile-DSM5lBJZ.webp" type="image/webp" />
                <img
                  src="/assets/mobile-profile-BbGpzcy-.png"
                  alt="Profile"
                  width="457"
                  height="914"
                  class="w-full"
                  loading="lazy"
                  decoding="async"
                />
              </picture>
            </div>
            <span class="text-sm font-medium text-mutedText">Profile</span>
          </div>
        </div>
      </div>
    </section>

    <section id="admin" class="bg-surfaceLight py-24 md:py-32" data-reveal>
      <div
        class="mx-auto max-w-7xl translate-y-6 px-4 opacity-0 transition-all duration-700"
        data-reveal-target
      >
        <div class="mx-auto mb-14 max-w-2xl text-center">
          <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-brand">
            Admin Panel
          </p>
          <h2 class="mb-4 text-3xl font-bold text-pageText md:text-4xl">
            Powerful Management Dashboard
          </h2>
          <p class="leading-relaxed text-mutedText">
            A complete admin panel to manage categories, products, orders,
            banners, colors, materials and more.
          </p>
        </div>

        <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-2">
          <article
            class="flex h-full flex-col overflow-hidden rounded-2xl border border-borderSoft bg-white shadow-xl shadow-brand/5 transition hover:-translate-y-1"
          >
            <button
              type="button"
              class="admin-image-trigger group block w-full text-left"
              data-full-image="/assets/admin-login.png"
              data-full-image-alt="Admin secure login"
            >
              <div class="aspect-[1886/798] overflow-hidden bg-slate-100">
                <picture>
                  <source srcset="/assets/admin-login-BwYsl3sF.avif" type="image/avif" />
                  <source srcset="/assets/admin-login-Gi6iOcLy.webp" type="image/webp" />
                  <img
                    src="/assets/admin-login-DrJRCo3X.png"
                    alt="Admin secure login"
                    width="1886"
                    height="798"
                    class="h-full w-full object-contain object-top transition duration-300 group-hover:scale-[1.02]"
                    loading="lazy"
                    decoding="async"
                  />
                </picture>
              </div>
            </button>
            <div class="mt-auto space-y-2 px-6 py-5">
              <h3 class="text-lg font-semibold text-pageText">Secure Login</h3>
              <p class="text-sm leading-relaxed text-mutedText">
                Give administrators protected access with a focused and secure login flow.
              </p>
            </div>
          </article>

          <article
            class="flex h-full flex-col overflow-hidden rounded-2xl border border-borderSoft bg-white shadow-xl shadow-brand/5 transition hover:-translate-y-1"
          >
            <button
              type="button"
              class="admin-image-trigger group block w-full text-left"
              data-full-image="/assets/admin-dashboard.png"
              data-full-image-alt="Admin dashboard overview"
            >
              <div class="aspect-[1886/798] overflow-hidden bg-slate-100">
                <picture>
                  <source srcset="/assets/admin-dashboard-D7gTxnqJ.avif" type="image/avif" />
                  <source srcset="/assets/admin-dashboard-BGJ1vEk2.webp" type="image/webp" />
                  <img
                    src="/assets/admin-dashboard-z0UwyWZC.png"
                    alt="Admin dashboard overview"
                    width="1886"
                    height="798"
                    class="h-full w-full object-contain object-top transition duration-300 group-hover:scale-[1.02]"
                    loading="lazy"
                    decoding="async"
                  />
                </picture>
              </div>
            </button>
            <div class="mt-auto space-y-2 px-6 py-5">
              <h3 class="text-lg font-semibold text-pageText">Dashboard</h3>
              <p class="text-sm leading-relaxed text-mutedText">
                Overview of orders, revenue, and key business metrics at a glance.
              </p>
            </div>
          </article>

          <article
            class="flex h-full flex-col overflow-hidden rounded-2xl border border-borderSoft bg-white shadow-xl shadow-brand/5 transition hover:-translate-y-1"
          >
            <button
              type="button"
              class="admin-image-trigger group block w-full text-left"
              data-full-image="/assets/admin-products.png"
              data-full-image-alt="Admin products management"
            >
              <div class="aspect-[1886/798] overflow-hidden bg-slate-100">
                <picture>
                  <source srcset="/assets/admin-products-BEAqMlQq.avif" type="image/avif" />
                  <source srcset="/assets/admin-products-Cze5WBnl.webp" type="image/webp" />
                  <img
                    src="/assets/admin-products-DQxRhIbA.png"
                    alt="Admin products management"
                    width="1886"
                    height="798"
                    class="h-full w-full object-contain object-top transition duration-300 group-hover:scale-[1.02]"
                    loading="lazy"
                    decoding="async"
                  />
                </picture>
              </div>
            </button>
            <div class="mt-auto space-y-2 px-6 py-5">
              <h3 class="text-lg font-semibold text-pageText">Products</h3>
              <p class="text-sm leading-relaxed text-mutedText">
                Manage the furniture catalog with product details, categories, and updates.
              </p>
            </div>
          </article>

          <article
            class="flex h-full flex-col overflow-hidden rounded-2xl border border-borderSoft bg-white shadow-xl shadow-brand/5 transition hover:-translate-y-1"
          >
            <button
              type="button"
              class="admin-image-trigger group block w-full text-left"
              data-full-image="/assets/admin-orders.png"
              data-full-image-alt="Admin orders management"
            >
              <div class="aspect-[1886/798] overflow-hidden bg-slate-100">
                <picture>
                  <source srcset="/assets/admin-orders-O4eQOSde.avif" type="image/avif" />
                  <source srcset="/assets/admin-orders-NjNeFNv5.webp" type="image/webp" />
                  <img
                    src="/assets/admin-orders-C4jfySVT.png"
                    alt="Admin orders management"
                    width="1886"
                    height="798"
                    class="h-full w-full object-contain object-top transition duration-300 group-hover:scale-[1.02]"
                    loading="lazy"
                    decoding="async"
                  />
                </picture>
              </div>
            </button>
            <div class="mt-auto space-y-2 px-6 py-5">
              <h3 class="text-lg font-semibold text-pageText">Orders</h3>
              <p class="text-sm leading-relaxed text-mutedText">
                Track customer orders, payment progress, delivery status, and fulfillment.
              </p>
            </div>
          </article>

        </div>
      </div>
    </section>

    <div
      id="image-lightbox"
      class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm"
      aria-hidden="true"
    >
      <button
        type="button"
        id="image-lightbox-close"
        class="absolute right-4 top-4 inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-white/10 text-white transition hover:bg-white/20"
        aria-label="Close image preview"
      >
        <svg
          class="h-5 w-5"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          aria-hidden="true"
        >
          <line x1="18" y1="6" x2="6" y2="18" />
          <line x1="6" y1="6" x2="18" y2="18" />
        </svg>
      </button>
      <div class="w-full max-w-6xl">
        <img
          id="image-lightbox-preview"
          src=""
          alt=""
          class="max-h-[88vh] w-full rounded-2xl object-contain shadow-2xl"
        />
      </div>
    </div>

    <section id="download" class="section-brand py-24 md:py-32" data-reveal>
      <div
        class="mx-auto max-w-7xl translate-y-6 px-4 text-center opacity-0 transition-all duration-700"
        data-reveal-target
      >
        <h2 class="mb-4 text-3xl font-bold md:text-4xl">Get Smart Furniture Mart Today</h2>
        <p class="mx-auto mb-10 max-w-lg leading-relaxed opacity-90">
          Download the app and start furnishing your space with style. Available
          on iOS and Android.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
          <a
            href="https://apps.apple.com/"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex transition hover:opacity-90"
            ><img
              src="/assets/app-store-badge-Bw36Ky4f.svg"
              alt="Download on the App Store"
              class="h-11 w-auto rounded-md md:h-12"
              width="120"
              height="40"
              loading="lazy"
              decoding="async"
            /></a
          >
          <a
            href="https://play.google.com/store"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex transition hover:opacity-90"
            ><img
              src="/assets/google-play-badge-DVbUjTfg.svg"
              alt="Get it on Google Play"
              class="h-11 w-auto md:h-12"
              width="135"
              height="40"
              loading="lazy"
              decoding="async"
            /></a
          >
        </div>
      </div>
    </section>

    <footer class="bg-pageText py-12 text-white/70">
      <div class="mx-auto max-w-7xl px-4">
        <div class="flex flex-col items-center justify-between gap-6 md:flex-row">
          <a href="#home" class="flex items-center gap-2 text-lg font-bold text-white">
            <svg
              class="h-5 w-5"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <circle cx="8" cy="19" r="2" />
              <circle cx="18" cy="19" r="2" />
              <path
                d="M2 3h3l2.5 10.5a2 2 0 0 0 2 1.5h7.8a2 2 0 0 0 2-1.6L21 7H6"
              />
            </svg>
            Smart Furniture Mart
          </a>
          <div class="flex gap-6 text-sm">
            <a href="#admin" class="transition-colors hover:text-white">Admin</a>
            <a href="#screenshots" class="transition-colors hover:text-white"
              >Screenshots</a
            >
            <a href="#download" class="transition-colors hover:text-white"
              >Download</a
            >
          </div>
          <p class="text-xs opacity-60">
            &copy; <span id="year"></span> Smart Furniture Mart. All rights reserved.
          </p>
        </div>
      </div>
    </footer>

  </body>
</html>
