{{--
  Title: Hero Section
  Description: Hero Section for the blog page
  Category: layout
  Icon: cover-image
  Keywords: hero blog
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} hero" style="background-color:#ef6d58;padding:55px 100px 55px 100px">
  @php
    $label = $block['data']['label'] ?? get_field('label') ?: '';
    $heading = $block['data']['heading'] ?? get_field('heading') ?: 'We’re Help To Build Your Dream Project';
    $description = $block['data']['description'] ?? get_field('description') ?: 'A digital agency is a business you hire to outsource your digital marketing efforts, instead of handling in-house.';
    $cta_text = $block['data']['cta_text'] ?? get_field('cta_text') ?: 'Contact Us';
    $cta_url = $block['data']['cta_url'] ?? get_field('cta_url') ?: '';
    $image = get_field('image');
  @endphp

  <div style="max-width:1280px;margin:0 auto">
    <div style="display:flex;flex-wrap:wrap;gap:86px;align-items:center">
    <div style="flex:1;min-width:280px">
      @if($label)
        <span style="display:block;font-size:12px;font-weight:600;color:var(--primary);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px">{{ $label }}</span>
      @endif
      @if($heading)
        <h1 style="font-size:56px;font-weight:800;line-height:1.14;color:#ffffff;margin-bottom:20px">{{ $heading }}</h1>
      @endif
      @if($description)
        <p style="font-size:16px;font-weight:400;color:#ffffff;opacity:0.85;line-height:1.75;margin-bottom:28px">{{ $description }}</p>
      @endif
      @if($cta_text)
        <a href="{{ $cta_url ?: '#' }}" style="display:inline-block;font-size:14px;font-weight:900;padding:14px 36px;background:var(--primary);color:#ffffff;border-radius:8px;text-decoration:none;margin-top:8px">{{ $cta_text }}</a>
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