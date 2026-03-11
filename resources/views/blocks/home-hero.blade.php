{{--
  Title: Hero Section
  Description: Hero Section for the home page
  Category: layout
  Icon: cover-image
  Keywords: hero home
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} hero" style="background-color:#28293e;padding:16px 135px 56px 135px">
  @php
    $label = $block['data']['label'] ?? get_field('label') ?: 'Modern Studio';
    $heading = $block['data']['heading'] ?? get_field('heading') ?: 'We’re Help To Build Your Dream Project';
    $description = $block['data']['description'] ?? get_field('description') ?: 'Agency provides a full service range including technical skills, design, business understanding.';
    $cta_text = $block['data']['cta_text'] ?? get_field('cta_text') ?: 'Contact Us';
    $cta_url = $block['data']['cta_url'] ?? get_field('cta_url') ?: '';
    $image = get_field('image');
  @endphp

  <div style="max-width:1280px;margin:0 auto">
    <div style="display:flex;flex-wrap:wrap;gap:114px;align-items:center">
    <div style="flex:1;min-width:280px">
      @if($label)
        <span style="display:block;font-size:16px;font-weight:400;color:#ffffff;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px">{{ $label }}</span>
      @endif
      @if($heading)
        <h3 style="font-size:24px;font-weight:700;line-height:1.33;color:#ffffff;margin-bottom:20px">{{ $heading }}</h3>
      @endif
      @if($description)
        <p style="font-size:16px;font-weight:400;color:#ffffff;opacity:0.85;line-height:1.75;margin-bottom:28px">{{ $description }}</p>
      @endif
      @if($cta_text)
        <a href="{{ $cta_url ?: '#' }}" style="display:inline-block;font-size:16px;font-weight:400;padding:14px 36px;background:var(--primary);color:#ffffff;border-radius:8px;text-decoration:none;margin-top:8px">{{ $cta_text }}</a>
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