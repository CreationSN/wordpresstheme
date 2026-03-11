{{--
  Title: Stats Section
  Description: Stats Section for the home page
  Category: layout
  Icon: chart-bar
  Keywords: stats home
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} stats" style="background-color:var(--bg-color,#ffffff);padding:80px 60px">
  @php
  @endphp

  <div style="max-width:1280px;margin:0 auto">
    @if(get_field('items'))
      <div style="display:flex;flex-wrap:wrap;gap:48px;justify-content:center;margin-top:16px">
        @while(have_rows('items')) @php the_row(); @endphp
          <div style="text-align:center">
            <span style="display:block;font-size:48px;font-weight:800;color:var(--primary)">{{ get_sub_field('value') }}</span>
            <span style="display:block;font-size:15px;font-weight:500;color:var(--text-color,#444);margin-top:4px">{{ get_sub_field('label') }}</span>
          </div>
        @endwhile
      </div>
    @endif
  </div>
</section>