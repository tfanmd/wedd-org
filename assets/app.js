(function () {
  const data = window.TENDAINAJA_DATA;
  if (!data) return;

  const { company, categories, products, projects, testimonials } = data;
  const categoryMap = new Map(categories.map((c) => [c.slug, c]));

  function escapeHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function formatRupiah(amount) {
    return 'Rp' + Number(amount || 0).toLocaleString('id-ID');
  }

  function rentalUnit(product) {
    return product.type === 'package' ? 'paket' : 'unit';
  }

  function whatsappUrl(message) {
    const phone = String(company.whatsapp || '').replace(/\D/g, '');
    const text = encodeURIComponent(message || '');
    return `https://wa.me/${phone}${text ? `?text=${text}` : ''}`;
  }

  function productWhatsappDraft(product) {
    const unit = rentalUnit(product);
    return `Halo ${company.name}, saya ingin menanyakan ketersediaan ${product.name}.\nTanggal acara: \nJumlah ${unit}: `;
  }

  function renderHeaderFooter(activePage) {
    const menus = [
      { key: 'home', href: 'index.html', label: 'Beranda' },
      { key: 'about', href: 'tentang-kami.html', label: 'Tentang Kami' },
      { key: 'catalog', href: 'perlengkapan.html', label: 'Perlengkapan' },
      { key: 'projects', href: 'dokumentasi.html', label: 'Dokumentasi' },
      { key: 'testimonials', href: 'testimoni.html', label: 'Testimoni' },
      { key: 'contact', href: 'kontak.html', label: 'Kontak' },
    ];

    const headerEl = document.getElementById('site-header');
    if (headerEl) {
      const waGeneral = whatsappUrl(
        `Halo ${company.name}, saya ingin bertanya tentang sewa perlengkapan event.`
      );

      headerEl.innerHTML = `
        <div class="public-contact-strip">
          <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-5 px-4 sm:px-6 lg:px-8">
            ${company.whatsapp ? `<a href="${escapeHtml(waGeneral)}">WhatsApp</a>` : ''}
            ${company.email ? `<p class="min-w-0 break-words py-2">Email <span class="sr-only">bisnis</span> · ${escapeHtml(company.email)}</p>` : ''}
          </div>
        </div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="flex min-h-[84px] items-center justify-between gap-4 lg:min-h-24 lg:gap-6">
            <a href="index.html"
               class="rounded text-[1.75rem] font-bold leading-tight tracking-tight lg:text-[2rem]
                      focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4">
              ${escapeHtml(company.name)}<span class="public-header-dot" aria-hidden="true">.</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex">
              ${menus
                .map(
                  (m) => `
                <a href="${m.href}"
                   ${activePage === m.key ? 'aria-current="page"' : ''}
                   class="whitespace-nowrap rounded-md px-3 py-3 text-base font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                  ${escapeHtml(m.label)}
                </a>`
                )
                .join('')}
            </nav>

            <button type="button"
                    id="mobile-menu-toggle"
                    aria-expanded="false"
                    aria-controls="menu-publik"
                    class="min-h-11 rounded-md border border-gray-300 px-4 text-base font-semibold
                           focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 lg:hidden">
              Buka menu
            </button>
          </div>

          <nav id="menu-publik"
               hidden
               aria-label="Navigasi utama HP"
               class="space-y-1 border-t border-gray-200 py-3 lg:hidden">
            ${menus
              .map(
                (m) => `
              <a href="${m.href}"
                 ${activePage === m.key ? 'aria-current="page"' : ''}
                 class="block rounded-md px-4 py-3 text-base font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                ${escapeHtml(m.label)}
              </a>`
              )
              .join('')}
          </nav>
        </div>
      `;

      const toggleBtn = document.getElementById('mobile-menu-toggle');
      const mobileMenu = document.getElementById('menu-publik');
      if (toggleBtn && mobileMenu) {
        const setOpen = (open) => {
          toggleBtn.setAttribute('aria-expanded', String(open));
          toggleBtn.textContent = open ? 'Tutup menu' : 'Buka menu';
          mobileMenu.hidden = !open;
        };
        toggleBtn.addEventListener('click', () => {
          setOpen(mobileMenu.hidden);
        });
        window.addEventListener('keydown', (e) => {
          if (e.key === 'Escape' && !mobileMenu.hidden) {
            setOpen(false);
            toggleBtn.focus();
          }
        });
      }
    }

    const footerEl = document.getElementById('site-footer');
    if (footerEl) {
      footerEl.innerHTML = `
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
          <div class="grid gap-5 md:grid-cols-2 md:gap-8">
            <div class="flex min-w-0 flex-wrap items-center gap-x-5 gap-y-2">
              <p class="min-w-0 break-words text-2xl font-bold tracking-tight">
                ${escapeHtml(company.name)}
              </p>
              ${
                company.serviceArea
                  ? `<p class="min-w-0 break-words text-sm text-[#4D5749] md:border-l md:border-[#D8D0BF] md:pl-5">
                      <span class="font-semibold">Wilayah layanan</span>
                      <span class="block">${escapeHtml(company.serviceArea)}</span>
                    </p>`
                  : ''
              }
            </div>

            <div class="min-w-0 md:text-right">
              ${
                company.email
                  ? `<p class="break-words text-sm text-[#4D5749]">
                      <span class="block font-semibold">Email</span>
                      ${escapeHtml(company.email)}
                    </p>`
                  : ''
              }
              <a href="kontak.html"
                 class="inline-flex min-h-11 items-center gap-2 rounded-sm text-sm font-semibold text-[#344632]
                        underline underline-offset-4 hover:text-[#293C2A]
                        focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
                Hubungi Kami <span aria-hidden="true">→</span>
              </a>
            </div>
          </div>

          <p class="mt-5 break-words border-t border-[#D8D0BF] pt-4 text-sm text-[#4D5749]">
            &copy; ${new Date().getFullYear()} ${escapeHtml(company.name)}
          </p>
        </div>
      `;
    }
  }

  function renderTestimonialCard(t) {
    const maxRating = 5;
    let starsHtml = '';
    if (t.rating !== null && t.rating !== undefined) {
      const r = Math.max(1, Math.min(maxRating, Number(t.rating)));
      starsHtml = `
        <span class="testimonial-stars" role="img" aria-label="Rating ${r} dari ${maxRating} bintang">
          <span aria-hidden="true">${'★'.repeat(r)}</span><span aria-hidden="true" class="testimonial-stars-empty">${'☆'.repeat(maxRating - r)}</span>
        </span>
      `;
    }
    return `
      <figure class="testimonial-card">
        ${starsHtml}
        <blockquote class="home-description break-words">${escapeHtml(t.message)}</blockquote>
        <figcaption class="break-words">${escapeHtml(t.name)}</figcaption>
      </figure>
    `;
  }

  function renderProductCard(product, priority) {
    const unit = rentalUnit(product);
    const itemsHtml =
      product.type === 'package' && product.items && product.items.length
        ? `<ul aria-label="Isi paket" class="mt-3 list-disc space-y-1 break-words pl-5 text-sm text-[#4D5749]">
            ${product.items.map((it) => `<li>${escapeHtml(it.quantity)} ${escapeHtml(it.name)}</li>`).join('')}
          </ul>`
        : '';

    return `
      <article class="flex min-w-0 flex-col overflow-hidden rounded-lg border border-[#D8D0BF] bg-[#F7F3EA]">
        <a href="produk.html?slug=${encodeURIComponent(product.slug)}"
           class="group block focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-[#344632]">
          <img src="${escapeHtml(product.image)}" alt="" width="640" height="480"
               decoding="async" ${priority ? 'fetchpriority="high"' : 'loading="lazy"'}
               class="aspect-[4/3] w-full object-cover">
          <h2 class="break-words px-4 pt-4 text-xl font-semibold leading-tight group-hover:underline">${escapeHtml(product.name)}</h2>
        </a>
        <div class="flex flex-1 flex-col px-4 pb-4 pt-2">
          <div class="text-xl">
            <div class="space-y-1">
              <p class="break-words font-semibold tabular-nums">${escapeHtml(formatRupiah(product.price))} / ${unit} / hari</p>
              <p class="text-sm text-gray-600">Minimum ${escapeHtml(product.minimumQuantity)} ${unit}</p>
            </div>
          </div>
          ${itemsHtml}
          <div class="mt-auto pt-4">
            <a href="${escapeHtml(whatsappUrl(productWhatsappDraft(product)))}"
               class="flex min-h-11 items-center justify-center rounded-md bg-[#344632] px-4 py-2 text-center font-semibold text-white
                      hover:bg-[#293C2A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#344632]"
               aria-label="Tanya ${escapeHtml(product.name)} via WhatsApp">Tanya via WhatsApp</a>
          </div>
        </div>
      </article>
    `;
  }

  function initHomePage() {
    const heroArea = document.getElementById('hero-area-name');
    if (heroArea) heroArea.textContent = company.serviceArea;

    const introEl = document.getElementById('home-intro');
    if (introEl) introEl.textContent = company.introduction;

    const stepBrand = document.getElementById('step-brand-name');
    if (stepBrand) stepBrand.textContent = company.name;

    // Hero slider
    const heroSection = document.getElementById('home-hero-section');
    const heroMedia = document.getElementById('home-hero-media');
    const heroControls = document.getElementById('home-hero-controls');
    const photos = company.heroImages || [];

    if (heroSection && heroMedia && photos.length) {
      heroSection.classList.add('home-hero-photo');
      if (photos.length > 1) heroSection.classList.add('home-hero-slider');

      heroMedia.innerHTML = photos
        .map(
          (img, idx) => `
          <img class="home-hero-image"
               src="${escapeHtml(img.src)}"
               ${img.srcset ? `srcset="${escapeHtml(img.srcset)}" sizes="100vw"` : ''}
               alt="${escapeHtml(img.alt || '')}"
               width="1440" height="960"
               ${idx === 0 ? 'fetchpriority="high"' : 'hidden loading="lazy"'}>
        `
        )
        .join('');

      if (photos.length > 1 && heroControls) {
        heroControls.hidden = false;
        let current = 0;
        const imgs = Array.from(heroMedia.querySelectorAll('img'));
        const status = document.getElementById('hero-slider-status');
        const showPhoto = (next) => {
          current = (next + imgs.length) % imgs.length;
          imgs.forEach((im, i) => {
            im.hidden = i !== current;
          });
          if (status) status.textContent = `Foto ${current + 1} dari ${imgs.length}`;
        };
        document.getElementById('hero-prev')?.addEventListener('click', () => showPhoto(current - 1));
        document.getElementById('hero-next')?.addEventListener('click', () => showPhoto(current + 1));
      }
    }

    // Categories
    const catNav = document.getElementById('home-categories');
    if (catNav) {
      const activeCats = categories.filter((c) => products.some((p) => p.categorySlug === c.slug));
      catNav.innerHTML = activeCats
        .map(
          (c) => `<a href="perlengkapan.html?kategori=${encodeURIComponent(c.slug)}">${escapeHtml(c.name)}</a>`
        )
        .join('');
    }

    // Products (limit 4)
    const offersEl = document.getElementById('home-offers');
    if (offersEl) {
      const featured = products.slice(0, 4);
      offersEl.innerHTML = featured.length
        ? featured
            .map((p) => {
              const cat = categoryMap.get(p.categorySlug);
              const unit = rentalUnit(p);
              const pkgText =
                p.type === 'package' && p.items && p.items.length
                  ? `<p class="home-package">${escapeHtml(p.items.map((i) => `${i.quantity} ${i.name}`).join(' · '))}</p>`
                  : '';
              return `
                <article class="home-offer">
                  <a href="produk.html?slug=${encodeURIComponent(p.slug)}" class="home-offer-photo" aria-label="Lihat ${escapeHtml(p.name)}">
                    <img src="${escapeHtml(p.image)}" alt="" width="640" height="320" loading="lazy" decoding="async">
                  </a>
                  <div class="home-offer-info">
                    <p class="home-category">${escapeHtml(cat ? cat.name : '')}</p>
                    <h3><a href="produk.html?slug=${encodeURIComponent(p.slug)}">${escapeHtml(p.name)}</a></h3>
                    <p class="home-price"><strong>${escapeHtml(formatRupiah(p.price))}</strong> / ${unit} / hari</p>
                    <p>Minimum ${escapeHtml(p.minimumQuantity)} ${unit}</p>
                    ${pkgText}
                    <a class="home-link home-link-outline" href="${escapeHtml(whatsappUrl(productWhatsappDraft(p)))}"
                       aria-label="Tanya ${escapeHtml(p.name)} via WhatsApp">Tanya via WhatsApp</a>
                  </div>
                </article>
              `;
            })
            .join('')
        : '<p>Belum ada perlengkapan yang dipublikasikan.</p>';
    }

    // Projects (limit 4)
    const projEl = document.getElementById('home-projects');
    if (projEl) {
      const featuredProjects = projects.slice(0, 4);
      projEl.innerHTML = featuredProjects.length
        ? featuredProjects
            .map((pr) => {
              const shortDesc = pr.description.length > 120 ? pr.description.slice(0, 119).trimEnd() + '…' : pr.description;
              return `
                <article class="home-project">
                  <img src="${escapeHtml(pr.image)}" alt="Dokumentasi ${escapeHtml(pr.name)}" width="480" height="270" loading="lazy" decoding="async">
                  <div class="home-project-panel">
                    <h3>${escapeHtml(pr.name)}</h3>
                    <p class="home-description">${escapeHtml(shortDesc)}</p>
                    <a class="home-link home-project-detail" href="dokumentasi.html"
                       aria-label="Detail ${escapeHtml(pr.name)} di halaman Dokumentasi">
                      Detail <span aria-hidden="true">→</span>
                    </a>
                  </div>
                </article>
              `;
            })
            .join('')
        : '<p>Belum ada dokumentasi yang dipublikasikan.</p>';
    }

    // Testimonials slider
    const trackEl = document.getElementById('ulasan-beranda');
    const controlsEl = document.getElementById('home-testimonial-controls');
    if (trackEl) {
      if (!testimonials.length) {
        trackEl.innerHTML = '<p>Belum ada testimoni yang dipublikasikan.</p>';
      } else {
        trackEl.innerHTML = testimonials.map((t) => `<div>${renderTestimonialCard(t)}</div>`).join('');
        if (testimonials.length > 1 && controlsEl) {
          controlsEl.hidden = false;
          const items = Array.from(trackEl.children);
          let activeReview = 0;
          const desktop = window.matchMedia('(min-width: 1024px)');
          const statusEl = document.getElementById('home-testimonial-status');

          const renderOrder = () => {
            const perView = desktop.matches ? 3 : 1;
            items.forEach((el, idx) => {
              const pos = (idx - activeReview + items.length) % items.length;
              el.hidden = pos >= perView;
              el.style.order = pos;
            });
          };

          const moveReview = (dir, announce) => {
            activeReview = (activeReview + dir + items.length) % items.length;
            renderOrder();
            if (announce && statusEl) {
              statusEl.textContent = `Mulai dari ulasan ${activeReview + 1} dari ${items.length}`;
            }
          };

          renderOrder();
          desktop.addEventListener('change', renderOrder);
          document.getElementById('review-prev')?.addEventListener('click', () => moveReview(-1, true));
          document.getElementById('review-next')?.addEventListener('click', () => moveReview(1, true));

          const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
          const sectionEl = document.getElementById('testimoni');
          window.setInterval(() => {
            if (!document.hidden && !reducedMotion.matches && sectionEl && !sectionEl.matches(':hover, :focus-within')) {
              moveReview(1, false);
            }
          }, 8000);
        }
      }
    }
  }

  function initAboutPage() {
    document.title = `Tentang Kami — ${company.name}`;
    const nameEl = document.getElementById('about-company-name');
    const descEl = document.getElementById('about-company-desc');
    const areaEl = document.getElementById('about-service-area');
    if (nameEl) nameEl.textContent = company.name;
    if (descEl) descEl.textContent = company.description;
    if (areaEl) areaEl.textContent = company.serviceArea;
  }

  function initCatalogPage() {
    const params = new URLSearchParams(window.location.search);
    const activeSlug = params.get('kategori');
    const activeCategory = activeSlug ? categoryMap.get(activeSlug) || null : null;

    document.title = `${activeCategory ? activeCategory.name : 'Perlengkapan'} — ${company.name}`;
    const headingEl = document.getElementById('judul-katalog');
    if (headingEl) {
      headingEl.textContent = activeCategory ? activeCategory.name : 'Perlengkapan Event';
    }

    const filterNav = document.getElementById('catalog-filters');
    if (filterNav) {
      const filterClasses =
        'inline-flex min-h-11 max-w-full items-center rounded-md border border-[#D8D0BF] bg-[#F7F3EA] px-4 py-2 text-sm font-semibold hover:border-[#344632] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#344632] aria-[current=page]:border-[#344632] aria-[current=page]:bg-[#344632] aria-[current=page]:text-white';
      const activeCats = categories.filter((c) => products.some((p) => p.categorySlug === c.slug));
      filterNav.innerHTML = `
        <a href="perlengkapan.html" ${!activeCategory ? 'aria-current="page"' : ''} class="${filterClasses}">
          Semua kategori
        </a>
        ${activeCats
          .map(
            (c) => `
          <a href="perlengkapan.html?kategori=${encodeURIComponent(c.slug)}"
             ${activeCategory && activeCategory.slug === c.slug ? 'aria-current="page"' : ''}
             class="${filterClasses}">
            <span class="min-w-0 break-words">${escapeHtml(c.name)}</span>
          </a>`
          )
          .join('')}
      `;
    }

    const gridEl = document.getElementById('catalog-grid');
    if (gridEl) {
      const filtered = activeCategory
        ? products.filter((p) => p.categorySlug === activeCategory.slug)
        : products;
      gridEl.innerHTML = filtered.length
        ? filtered.map((p, idx) => renderProductCard(p, idx === 0)).join('')
        : '<p class="text-[#4D5749] sm:col-span-2 lg:col-span-3">Belum ada perlengkapan yang dipublikasikan.</p>';
    }
  }

  function initProductPage() {
    const params = new URLSearchParams(window.location.search);
    const slug = params.get('slug');
    const product = products.find((p) => p.slug === slug) || products[0];
    const container = document.getElementById('product-detail');
    if (!container) return;

    if (!product) {
      container.innerHTML = '<p class="text-[#4D5749]">Perlengkapan tidak ditemukan.</p>';
      return;
    }

    document.title = `${product.name} — ${company.name}`;
    const unit = rentalUnit(product);
    const itemsSection =
      product.type === 'package' && product.items && product.items.length
        ? `
          <section class="border-t border-[#D8D0BF] pt-4">
            <h2 class="text-xl font-semibold">Isi Paket</h2>
            <ul class="mt-2 list-disc space-y-1 pl-5">
              ${product.items.map((it) => `<li class="break-words">${escapeHtml(it.name)} · ${escapeHtml(it.quantity)} unit</li>`).join('')}
            </ul>
          </section>
        `
        : '';

    container.innerHTML = `
      <h1 id="judul-produk" class="min-w-0 break-words text-4xl font-bold leading-tight tracking-tight sm:text-5xl lg:col-start-2">
        ${escapeHtml(product.name)}
      </h1>
      <img src="${escapeHtml(product.image)}" alt="${escapeHtml(product.name)}"
           width="800" height="600" fetchpriority="high" decoding="async"
           class="aspect-[4/3] w-full rounded-lg object-cover lg:col-start-1 lg:row-span-2 lg:row-start-1">
      <div class="min-w-0 space-y-5 lg:col-start-2 lg:row-start-2">
        <div class="rounded-md bg-[#E9DEC9] px-4 py-4 text-2xl sm:px-5">
          <div class="space-y-1">
            <p class="break-words font-semibold tabular-nums">${escapeHtml(formatRupiah(product.price))} / ${unit} / hari</p>
            <p class="text-sm text-gray-600">Minimum ${escapeHtml(product.minimumQuantity)} ${unit}</p>
          </div>
        </div>
        <p class="max-w-prose whitespace-pre-line break-words leading-relaxed text-[#4D5749]">${escapeHtml(product.description)}</p>
        ${itemsSection}
        <a href="${escapeHtml(whatsappUrl(productWhatsappDraft(product)))}"
           class="flex min-h-11 w-full items-center justify-center rounded-md bg-[#344632] px-5 py-3 text-center font-semibold text-white
                  hover:bg-[#293C2A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#344632] sm:w-fit"
           aria-label="Tanya ${escapeHtml(product.name)} via WhatsApp">Tanya via WhatsApp</a>
      </div>
    `;
  }

  function initProjectsPage() {
    document.title = `Dokumentasi — ${company.name}`;
    const listEl = document.getElementById('projects-list');
    if (!listEl) return;

    listEl.innerHTML = projects.length
      ? projects
          .map(
            (pr, idx) => `
          <article class="relative min-w-0 border-b border-[#A6AA98] pb-6 last:border-b-0 last:pb-0
                          lg:border-b-0 lg:pb-0 lg:even:before:absolute lg:even:before:inset-y-0
                          lg:even:before:-left-5 lg:even:before:w-px lg:even:before:bg-[#A6AA98]">
            <img src="${escapeHtml(pr.image)}" alt="Dokumentasi ${escapeHtml(pr.name)}"
                 width="960" height="640" decoding="async"
                 ${idx === 0 ? 'fetchpriority="high"' : 'loading="lazy"'}
                 class="aspect-[3/2] w-full rounded-sm object-cover lg:aspect-[2/1]">
            <h2 class="mt-3 break-words text-xl font-semibold leading-tight tracking-tight">${escapeHtml(pr.name)}</h2>
            <p class="mt-2 max-w-prose whitespace-pre-line break-words leading-relaxed text-[#4D5749]">${escapeHtml(pr.description)}</p>
          </article>
        `
          )
          .join('')
      : '<p class="text-[#4D5749] lg:col-span-2">Belum ada dokumentasi yang dipublikasikan.</p>';
  }

  function initTestimonialsPage() {
    document.title = `Testimoni — ${company.name}`;
    const listEl = document.getElementById('testimonials-list');
    if (listEl) {
      listEl.innerHTML = testimonials.length
        ? testimonials.map(renderTestimonialCard).join('')
        : '<p class="text-[#4D5749]">Belum ada testimoni yang dipublikasikan.</p>';
    }

    const form = document.getElementById('testimonial-wa-form');
    if (form) {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('name')?.value.trim() || '';
        const message = document.getElementById('message')?.value.trim() || '';
        const rating = form.querySelector('input[name="rating"]:checked')?.value || '';
        const draft = `Halo ${company.name}, saya ingin mengirim testimoni:\nNama: ${name}\nRating: ${rating}/5 bintang\nPesan: ${message}`;
        window.open(whatsappUrl(draft), '_blank', 'noopener');
      });
    }
  }

  function initContactPage() {
    document.title = `Kontak — ${company.name}`;
    const waBtn = document.getElementById('contact-whatsapp-btn');
    if (waBtn) {
      waBtn.href = whatsappUrl(
        `Halo ${company.name}, saya ingin berkonsultasi tentang perlengkapan event.`
      );
    }
    const mapLocation = company.address || company.serviceArea || '';
    const mapQuery = encodeURIComponent(mapLocation);
    const mapIframe = document.getElementById('contact-map-iframe');
    const mapLink = document.getElementById('contact-map-link');
    if (mapIframe && mapQuery) {
      mapIframe.src = `https://maps.google.com/maps?q=${mapQuery}&output=embed`;
      mapIframe.title = `Peta Google Maps: ${mapLocation}`;
    }
    if (mapLink && mapQuery) {
      mapLink.href = `https://www.google.com/maps/search/?api=1&query=${mapQuery}`;
    }
  }

  const page = document.body.dataset.page || 'home';
  renderHeaderFooter(page);

  if (page === 'home') initHomePage();
  else if (page === 'about') initAboutPage();
  else if (page === 'catalog') initCatalogPage();
  else if (page === 'product') initProductPage();
  else if (page === 'projects') initProjectsPage();
  else if (page === 'testimonials') initTestimonialsPage();
  else if (page === 'contact') initContactPage();
})();
