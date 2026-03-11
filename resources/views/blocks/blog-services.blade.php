{{--
  Title: Services Section
  Description: Services Section for the blog page
  Category: layout
  Icon: list-view
  Keywords: services blog
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} services" style="background-color:var(--bg-color,#ffffff);padding:0px 0px 62px 0px">
  @php
    $label = $block['data']['label'] ?? get_field('label') ?: 'Agency';
    $heading = $block['data']['heading'] ?? get_field('heading') ?: 'Menu';
  @endphp

  <div style="max-width:1280px;margin:0 auto">
    <div style="text-align:center;margin-bottom:8px">
      @if($label)
        <span style="display:block;font-size:16px;font-weight:400;color:#ef6d58;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px">{{ $label }}</span>
      @endif
      @if($heading)
        <h3 style="font-size:24px;font-weight:700;line-height:1.33;color:#381300;margin-bottom:20px">{{ $heading }}</h3>
      @endif
    </div>
    @if(get_field('items'))
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:32px;margin-top:48px">
        @while(have_rows('items')) @php the_row(); @endphp
          <div style="background:#ffffff;border:1px solid #e5e7eb;border-radius:16px;padding:32px;box-shadow:0 1px 3px rgba(0,0,0,.08)">
            <h3 style="font-size:18px;font-weight:700;color:var(--text-color,#111);margin-bottom:12px">{{ get_sub_field('title') }}</h3>
            <p style="font-size:15px;color:var(--text-color,#444);opacity:.85;line-height:1.65">{{ get_sub_field('description') }}</p>
          </div>
        @endwhile
      </div>
    @else
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:32px;margin-top:48px">
        @foreach(range(1,3) as $i)
          <div style="background:#ffffff;border:1px solid #e5e7eb;border-radius:16px;padding:32px">
            <div style="width:44px;height:44px;border-radius:10px;background:var(--primary);opacity:.15;margin-bottom:20px"></div>
            <div style="height:18px;background:#e5e7eb;border-radius:4px;margin-bottom:12px"></div>
            <div style="height:14px;background:#f3f4f6;border-radius:4px"></div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>