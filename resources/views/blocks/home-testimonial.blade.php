{{--
  Title: Testimonial Section
  Description: Testimonial Section for the home page
  Category: layout
  Icon: format-quote
  Keywords: testimonial home
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} testimonial" style="background-color:var(--bg-color,#ffffff);padding:80px 60px">
  @php
    $label = $block['data']['label'] ?? get_field('label') ?: 'Testimonials';
    $heading = $block['data']['heading'] ?? get_field('heading') ?: 'What Our Clients Saying';
    $quote = $block['data']['quote'] ?? get_field('quote') ?: 'A digital agency is a business you hire to outsource your digital marketing efforts, instead of handling in-house. They can provide your business with a variety of digital solutions to promote your product or service online and help you.';
    $author_name = $block['data']['author_name'] ?? get_field('author_name') ?: 'Testimonials';
    $author_role = $block['data']['author_role'] ?? get_field('author_role') ?: '';
    $image = get_field('image');
  @endphp

  <div style="max-width:1280px;margin:0 auto">
    <div style="max-width:800px;margin:0 auto;text-align:center">
      @if($label)
        <span style="display:block;font-size:16px;font-weight:400;color:#ef6d58;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px">{{ $label }}</span>
      @endif
      @if($heading)
        <h1 style="font-size:56px;font-weight:800;line-height:1.14;color:#381300;margin-bottom:20px">{{ $heading }}</h1>
      @endif
      @if($quote)
        <p style="font-size:16px;font-weight:400;color:#391400;opacity:0.85;line-height:1.75;margin-bottom:28px">{{ $quote }}</p>
      @endif
      @if($author_name)
        <div style="display:flex;align-items:center;justify-content:center;gap:12px;margin-top:28px">
          @if(get_field('image'))
            @php $timg = get_field('image'); @endphp
            <img src="{{ $timg['url'] }}" alt="{{ $timg['alt'] }}"
                 style="width:52px;height:52px;border-radius:50%;object-fit:cover" />
          @endif
          <div style="text-align:left">
            <span style="display:block;font-size:15px;font-weight:700;color:var(--text-color,#111)">{{ $author_name }}</span>
            @if($author_role)
              <span style="font-size:13px;color:var(--primary)">{{ $author_role }}</span>
            @endif
          </div>
        </div>
      @endif
    </div>
  </div>
</section>