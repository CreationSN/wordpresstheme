{{--
  Title: Portfolio Section
  Description: Portfolio Section for the home page
  Category: layout
  Icon: format-gallery
  Keywords: portfolio home
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} portfolio" style="background-color:var(--section-alt-bg,#f9fafb);padding:80px 60px">
  @php
    $label = $block['data']['label'] ?? get_field('label') ?: 'Portfolio';
    $heading = $block['data']['heading'] ?? get_field('heading') ?: 'Latest Work';
  @endphp

  <div style="max-width:1280px;margin:0 auto">
    <div style="text-align:center;margin-bottom:8px">
      @if($label)
        <span style="display:block;font-size:16px;font-weight:400;color:#ef6d58;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px">{{ $label }}</span>
      @endif
      @if($heading)
        <h1 style="font-size:56px;font-weight:800;line-height:1.14;color:#ffffff;margin-bottom:20px">{{ $heading }}</h1>
      @endif
    </div>
    @if(get_field('items'))
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px;margin-top:48px">
        @while(have_rows('items')) @php the_row(); @endphp
          @php $pimg = get_sub_field('image'); @endphp
          <div style="border-radius:16px;overflow:hidden;border:1px solid #e5e7eb">
            @if($pimg)
              <img src="{{ $pimg['url'] }}" alt="{{ $pimg['alt'] }}"
                   style="width:100%;height:220px;object-fit:cover" />
            @else
              <div style="width:100%;height:220px;background:#e5e7eb"></div>
            @endif
            <div style="padding:20px">
              <h3 style="font-size:16px;font-weight:700;color:var(--text-color,#111)">{{ get_sub_field('title') }}</h3>
              <span style="font-size:13px;color:var(--primary)">{{ get_sub_field('category') }}</span>
            </div>
          </div>
        @endwhile
      </div>
    @endif
  </div>
</section>