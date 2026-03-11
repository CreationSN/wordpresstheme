{{--
  Title: Features Section
  Description: Features Section for the home page
  Category: layout
  Icon: star-filled
  Keywords: features home
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} features" style="background-color:var(--bg-color,#ffffff);padding:80px 60px">
  @php
    $label = $block['data']['label'] ?? get_field('label') ?: 'Features';
    $heading = $block['data']['heading'] ?? get_field('heading') ?: 'Give Your Site A New Look';
    $description = $block['data']['description'] ?? get_field('description') ?: 'Service range including technical skills, design, business understanding.';
    $image = get_field('image');
  @endphp

  <div style="max-width:1280px;margin:0 auto">
    <div style="display:flex;flex-wrap:wrap;gap:171px;align-items:center">
      <div style="flex:1;min-width:280px">
      @if($label)
        <span style="display:block;font-size:16px;font-weight:400;color:#ef6d58;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px">{{ $label }}</span>
      @endif
      @if($heading)
        <h1 style="font-size:56px;font-weight:800;line-height:1.14;color:#381300;margin-bottom:20px">{{ $heading }}</h1>
      @endif
      @if($description)
        <p style="font-size:18px;font-weight:400;color:var(--text-color,#444444);opacity:0.85;line-height:1.75;margin-bottom:28px">{{ $description }}</p>
      @endif
    @if(get_field('items'))
      <ul style="list-style:none;padding:0;margin:24px 0;display:flex;flex-direction:column;gap:12px">
        @while(have_rows('items')) @php the_row(); @endphp
          <li style="display:flex;align-items:center;gap:12px">
            <span style="width:22px;height:22px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0">
              <svg width='10' height='10' viewBox='0 0 10 10' fill='none'><path d='M1 5l3 3 5-6' stroke='#fff' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/></svg>
            </span>
            <span style="font-size:15px;color:var(--text-color,#333)">{{ get_sub_field('text') }}</span>
          </li>
        @endwhile
      </ul>
    @endif
      </div>
      <div style="flex:1;min-width:280px">
      @if($image)
        <img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}" style="width:100%;height:auto;border-radius:12px;object-fit:cover" />
      @else
        <div style="width:100%;min-height:380px;background:#eeeeee;border-radius:12px;display:flex;align-items:center;justify-content:center;border:2px dashed #cccccc">
          <span style="color:#999999;font-size:14px">Upload image in WordPress</span>
        </div>
      @endif
      </div>
    </div>
  </div>
</section>