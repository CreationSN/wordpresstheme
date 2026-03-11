{{--
  Title: Contact Section
  Description: Contact Section for the blog page
  Category: layout
  Icon: email
  Keywords: contact blog
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} blog-contact bg-white">
  @php
    $heading = get_field('heading');
    $phone   = get_field('phone');
    $email   = get_field('email');
    $address = get_field('address');
  @endphp

  <div class="max-w-7xl mx-auto px-6 py-24">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">

      <div>
        @if($heading)
          <h2 class="text-4xl font-bold text-gray-900 mb-6">{{ $heading }}</h2>
        @endif
        <p class="text-lg text-gray-600 leading-relaxed">
          We would love to hear from you. Reach out through any of the channels below.
        </p>
      </div>

      <div class="space-y-6">
        @if($phone)
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 text-white"
                 style="background-color:var(--primary)">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
              </svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-1">Phone</p>
              <a href="tel:{{ $phone }}" class="text-lg font-medium text-gray-900 hover:underline">
                {{ $phone }}
              </a>
            </div>
          </div>
        @endif

        @if($email)
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 text-white"
                 style="background-color:var(--primary)">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-1">Email</p>
              <a href="mailto:{{ $email }}" class="text-lg font-medium text-gray-900 hover:underline">
                {{ $email }}
              </a>
            </div>
          </div>
        @endif

        @if($address)
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 text-white"
                 style="background-color:var(--primary)">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-1">Address</p>
              <p class="text-lg font-medium text-gray-900 whitespace-pre-line">{{ $address }}</p>
            </div>
          </div>
        @endif
      </div>

    </div>
  </div>
</section>