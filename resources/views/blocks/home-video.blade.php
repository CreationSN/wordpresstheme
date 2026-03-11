{{--
  Title: Video Section
  Description: Video Section for the home page
  Category: media
  Icon: video-alt3
  Keywords: video home
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} video" style="background-color:var(--section-dark,#111827);padding:80px 60px">
  @php
    $label = $block['data']['label'] ?? get_field('label') ?: 'Video Reel';
    $heading = $block['data']['heading'] ?? get_field('heading') ?: 'Unlock The Greatest Value Possible';
    $description = $block['data']['description'] ?? get_field('description') ?: 'Design, business understanding, ability to put themselves in the merchant\'s shoes meant to partner.';
    $video_url = $block['data']['video_url'] ?? get_field('video_url') ?: '';
    $thumbnail = get_field('thumbnail');
  @endphp

  <div style="max-width:1280px;margin:0 auto">
    <div style="text-align:center">
      @if($label)
        <span style="display:block;font-size:16px;font-weight:400;color:#ef6d58;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px">{{ $label }}</span>
      @endif
      @if($heading)
        <h2 style="font-size:40px;font-weight:800;line-height:1.2;color:#381300;margin-bottom:20px">{{ $heading }}</h2>
      @endif
      @if($description)
        <p style="font-size:16px;font-weight:400;color:#ffffff;opacity:0.85;line-height:1.75;margin-bottom:28px">{{ $description }}</p>
      @endif
      @if($video_url)
        <div style="position:relative;padding-bottom:56.25%;height:0;margin-top:40px;border-radius:16px;overflow:hidden">
          <iframe src="{{ $video_url }}" frameborder="0" allowfullscreen
                  style="position:absolute;top:0;left:0;width:100%;height:100%"></iframe>
        </div>
      @else
        <div style="margin-top:40px;min-height:380px;background:#1f2937;border-radius:16px;display:flex;align-items:center;justify-content:center">
          <div style="width:72px;height:72px;border-radius:50%;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;cursor:pointer">
            <svg width='28' height='28' viewBox='0 0 24 24' fill='white'><path d='M8 5v14l11-7z'/></svg>
          </div>
        </div>
      @endif
    </div>
  </div>
</section>