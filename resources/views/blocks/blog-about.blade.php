{{--
  Title: About Section
  Description: About Section for the blog page
  Category: layout
  Icon: admin-users
  Keywords: about blog
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} blog-about bg-gray-50">
  @php
    $label       = get_field('label');
    $heading     = get_field('heading');
    $description = get_field('description');
    $cta_text    = get_field('cta_text');
    $image       = get_field('image');
  @endphp

  <div class="max-w-7xl mx-auto px-6 py-24">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

      <div>
        @if($image)
          <img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}"
               class="w-full h-auto rounded-2xl shadow-xl object-cover">
        @else
          <div class="w-full h-[420px] bg-gray-200 rounded-2xl flex flex-col items-center justify-center border-2 border-dashed border-gray-300">
            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="text-sm text-gray-400 font-medium">About Image — upload in WordPress</span>
          </div>
        @endif
      </div>

      <div>
        @if($label)
          <span class="block text-sm font-semibold uppercase tracking-widest mb-4"
                style="color:var(--primary)">{{ $label }}</span>
        @endif
        @if($heading)
          <h2 class="text-4xl font-bold text-gray-900 leading-tight mb-6">{{ $heading }}</h2>
        @endif
        @if($description)
          <p class="text-lg text-gray-600 leading-relaxed mb-8">{{ $description }}</p>
        @endif
        @if($cta_text)
          <a href="#"
             class="inline-block px-8 py-3 rounded-lg text-white font-semibold hover:opacity-90 transition"
             style="background-color:var(--primary)">
            {{ $cta_text }}
          </a>
        @endif
      </div>

    </div>
  </div>
</section>