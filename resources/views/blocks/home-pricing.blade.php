{{--
  Title: Pricing Section
  Description: Pricing Section for the home page
  Category: layout
  Icon: cart
  Keywords: pricing home
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} pricing" style="background-color:var(--section-alt-bg,#f9fafb);padding:80px 60px">
  @php
    $label = $block['data']['label'] ?? get_field('label') ?: 'Pricing';
    $heading = $block['data']['heading'] ?? get_field('heading') ?: 'Check Our Pricing Plans';
  @endphp

  <div style="max-width:1280px;margin:0 auto">
    <div style="text-align:center;margin-bottom:8px">
      @if($label)
        <span style="display:block;font-size:16px;font-weight:400;color:#ef6d58;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px">{{ $label }}</span>
      @endif
      @if($heading)
        <h1 style="font-size:56px;font-weight:800;line-height:1.14;color:#381300;margin-bottom:20px">{{ $heading }}</h1>
      @endif
    </div>
    @if(get_field('plans'))
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:28px;margin-top:48px">
        @while(have_rows('plans')) @php the_row(); @endphp
          <div style="padding:40px;background:#ffffff;border-radius:20px;border:1px solid #e5e7eb;text-align:center">
            <h3 style="font-size:20px;font-weight:700;color:var(--text-color,#111);margin-bottom:8px">{{ get_sub_field('name') }}</h3>
            <div style="font-size:48px;font-weight:800;color:var(--primary);margin:20px 0">{{ get_sub_field('price') }}</div>
            <p style="font-size:14px;color:var(--text-color,#666);margin-bottom:28px">{{ get_sub_field('description') }}</p>
            <a href="{{ get_sub_field('cta_url') ?: '#' }}"
               style="display:block;padding:14px;background:var(--primary);color:#fff;border-radius:10px;text-decoration:none;font-weight:600">
              {{ get_sub_field('cta_text') ?: 'Get Started' }}
            </a>
          </div>
        @endwhile
      </div>
    @endif
  </div>
</section>