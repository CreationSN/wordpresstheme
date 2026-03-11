{{--
  Title: Events Section
  Description: Events Section for the home page
  Category: layout
  Icon: calendar
  Keywords: events home
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} events" style="background-color:var(--bg-color,#ffffff);padding:80px 60px">
  @php
    $label = $block['data']['label'] ?? get_field('label') ?: 'Events';
    $heading = $block['data']['heading'] ?? get_field('heading') ?: 'Explore Future Conferences';
  @endphp

  <div style="max-width:1280px;margin:0 auto">
    <div style="text-align:center;margin-bottom:8px">
      @if($label)
        <span style="display:block;font-size:16px;font-weight:400;color:#ef6d58;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px">{{ $label }}</span>
      @endif
      @if($heading)
        <h3 style="font-size:24px;font-weight:700;line-height:1.33;color:#ffffff;margin-bottom:20px">{{ $heading }}</h3>
      @endif
    </div>
    @if(get_field('events'))
      <div style="display:flex;flex-direction:column;gap:24px;margin-top:48px">
        @while(have_rows('events')) @php the_row(); @endphp
          <div style="display:flex;gap:24px;align-items:flex-start;padding:28px;background:#ffffff;border-radius:16px;border:1px solid #e5e7eb">
            <div style="min-width:60px;text-align:center;padding:12px;background:var(--primary);border-radius:12px;color:#fff">
              <span style="display:block;font-size:20px;font-weight:800">{{ get_sub_field('date') }}</span>
            </div>
            <div>
              <h3 style="font-size:18px;font-weight:700;color:var(--text-color,#111);margin-bottom:6px">{{ get_sub_field('title') }}</h3>
              <p style="font-size:14px;color:var(--text-color,#666)">{{ get_sub_field('description') }}</p>
            </div>
          </div>
        @endwhile
      </div>
    @endif
  </div>
</section>