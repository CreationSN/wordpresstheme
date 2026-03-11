{{--
  Title: Portfolio Section
  Description: Portfolio Section for the blog page
  Category: layout
  Icon: format-gallery
  Keywords: portfolio blog
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} blog-portfolio bg-gray-50">
  @php
    $label   = get_field('label');
    $heading = get_field('heading');
    $items   = get_field('items');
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

    @if($items)
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($items as $item)
          <div class="group rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition bg-white">
            @if(!empty($item['image']))
              <img src="{{ $item['image']['url'] }}" alt="{{ $item['image']['alt'] }}"
                   class="w-full h-64 object-cover group-hover:scale-105 transition duration-500">
            @else
              <div class="w-full h-64 bg-gray-200 flex flex-col items-center justify-center border-b border-gray-100">
                <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="text-xs text-gray-400">Upload project image</span>
              </div>
            @endif
            <div class="p-6">
              @if(!empty($item['category']))
                <span class="text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2 block">
                  {{ $item['category'] }}
                </span>
              @endif
              @if(!empty($item['title']))
                <h3 class="text-lg font-bold text-gray-900">{{ $item['title'] }}</h3>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @for($i = 0; $i < 3; $i++)
          <div class="bg-white rounded-2xl overflow-hidden border-2 border-dashed border-gray-200">
            <div class="w-full h-64 bg-gray-100 flex items-center justify-center">
              <span class="text-xs text-gray-400">Project Image</span>
            </div>
            <div class="p-6">
              <div class="h-3 bg-gray-100 rounded w-1/3 mb-3"></div>
              <div class="h-5 bg-gray-200 rounded w-2/3"></div>
            </div>
          </div>
        @endfor
      </div>
    @endif

  </div>
</section>