{{--
  Title: Pricing Section
  Description: Pricing Section for the blog page
  Category: layout
  Icon: cart
  Keywords: pricing blog
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} blog-pricing bg-gray-50">
  @php
    $label   = get_field('label');
    $heading = get_field('heading');
    $plans   = get_field('plans');
  @endphp

  <div class="max-w-7xl mx-auto px-6 py-24">

    <div class="text-center mb-16">
      @if($label)
        <span class="block text-sm font-semibold uppercase tracking-widest mb-4"
              style="color:var(--primary)">{{ $label }}</span>
      @endif
      @if($heading)
        <h2 class="text-4xl font-bold text-gray-900">{{ $heading }}</h2>
      @endif
    </div>

    @if($plans)
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-start">
        @foreach($plans as $index => $plan)
          @php $featured = ($index === 1); @endphp
          <div class="rounded-3xl p-8 relative {{ $featured ? 'shadow-2xl' : 'bg-white shadow-sm' }}"
               @if($featured) style="background-color:var(--primary)" @endif>
            @if($featured)
              <div class="absolute -top-4 left-1/2 -translate-x-1/2">
                <span class="bg-yellow-400 text-yellow-900 text-xs font-bold uppercase tracking-wider px-4 py-1.5 rounded-full">
                  Most Popular
                </span>
              </div>
            @endif
            @if(!empty($plan['name']))
              <h3 class="text-lg font-bold mb-2 {{ $featured ? 'text-white' : 'text-gray-900' }}">
                {{ $plan['name'] }}
              </h3>
            @endif
            @if(!empty($plan['price']))
              <div class="text-5xl font-extrabold mb-1 {{ $featured ? 'text-white' : 'text-gray-900' }}">
                {{ $plan['price'] }}
              </div>
              <div class="text-sm mb-6 {{ $featured ? 'text-white opacity-70' : 'text-gray-400' }}">
                per month
              </div>
            @endif
            @if(!empty($plan['description']))
              <p class="text-sm leading-relaxed mb-8 {{ $featured ? 'text-white opacity-80' : 'text-gray-500' }}">
                {{ $plan['description'] }}
              </p>
            @endif
            @if(!empty($plan['cta_text']))
              <a href="{{ $plan['cta_url'] ?? '#' }}"
                 class="block text-center px-6 py-3 rounded-xl font-semibold transition hover:opacity-90 {{ $featured ? 'bg-white' : 'text-white' }}"
                 @if(!$featured) style="background-color:var(--primary)" @endif
                 @if($featured) style="color:var(--primary)" @endif>
                {{ $plan['cta_text'] }}
              </a>
            @endif
          </div>
        @endforeach
      </div>
    @else
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @for($i = 0; $i < 3; $i++)
          <div class="bg-white rounded-3xl p-8 shadow-sm border-2 border-dashed border-gray-200">
            <div class="h-5 bg-gray-200 rounded w-1/3 mb-6"></div>
            <div class="h-12 bg-gray-100 rounded w-1/2 mb-6"></div>
            <div class="h-3 bg-gray-100 rounded w-full mb-2"></div>
            <div class="h-3 bg-gray-100 rounded w-4/5 mb-8"></div>
            <div class="h-12 rounded-xl" style="background-color:var(--primary);opacity:0.2"></div>
          </div>
        @endfor
      </div>
    @endif

  </div>
</section>