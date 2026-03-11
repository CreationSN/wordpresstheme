{{--
  Title: Newsletter Section
  Description: Newsletter Section for the home page
  Category: widgets
  Icon: email-alt
  Keywords: newsletter home
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} newsletter" style="background-color:var(--bg-color,#ffffff);padding:0px 134px 0px 134px">
  @php
    $label = $block['data']['label'] ?? get_field('label') ?: 'Newsletter';
    $description = $block['data']['description'] ?? get_field('description') ?: '';
    $button_text = $block['data']['button_text'] ?? get_field('button_text') ?: 'Subscribe';
  @endphp

  <div style="max-width:1280px;margin:0 auto">
    <div style="text-align:center;max-width:640px;margin:0 auto">
      @if($label)
        <span style="display:block;font-size:16px;font-weight:400;color:#391400;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px">{{ $label }}</span>
      @endif
      @if($description)
        <p style="font-size:18px;font-weight:400;color:var(--text-color,#444444);opacity:0.85;line-height:1.75;margin-bottom:28px">{{ $description }}</p>
      @endif
      @if($button_text)
        <a href="#" style="display:inline-block;font-size:16px;font-weight:600;padding:14px 36px;background:var(--primary);color:#ffffff;border-radius:8px;text-decoration:none">{{ $button_text }}</a>
      @endif
      <form style="display:flex;gap:12px;margin-top:28px;justify-content:center;flex-wrap:wrap">
        <input type="email" placeholder="Your email" style="flex:1;min-width:200px;padding:14px 20px;border:1px solid #d1d5db;border-radius:8px;font-size:15px" />
        @if($button_text)
          <button type="submit" style="padding:14px 28px;background:var(--primary);color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer">{{ $button_text }}</button>
        @else
          <button type="submit" style="padding:14px 28px;background:var(--primary);color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer">Subscribe</button>
        @endif
      </form>
    </div>
  </div>
</section>