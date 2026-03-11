{{--
  Title: Blog Section
  Description: Blog Section for the blog page
  Category: widgets
  Icon: admin-post
  Keywords: blog blog
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} blog" style="background-color:var(--section-alt-bg,#f9fafb);padding:80px 60px">
  @php
    $label = $block['data']['label'] ?? get_field('label') ?: 'Stories';
    $heading = $block['data']['heading'] ?? get_field('heading') ?: 'Performance marketing agencies specialize';
    $count = $block['data']['count'] ?? get_field('count') ?: '';
  @endphp

  <div style="max-width:1280px;margin:0 auto">
    <div style="text-align:center;margin-bottom:16px">
      @if($label)
        <span style="display:block;font-size:20px;font-weight:400;color:#381300;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px">{{ $label }}</span>
      @endif
      @if($heading)
        <h2 style="font-size:40px;font-weight:800;line-height:1.2;color:#381300;margin-bottom:20px">{{ $heading }}</h2>
      @endif
    </div>
    @php
      $blog_count = intval($count ?: 3);
      $blog_query = new WP_Query([
        'post_type' => 'post', 'posts_per_page' => $blog_count,
        'post_status' => 'publish',
      ]);
    @endphp
    @if($blog_query->have_posts())
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:28px;margin-top:48px">
        @while($blog_query->have_posts()) @php $blog_query->the_post(); @endphp
          <article style="border-radius:16px;overflow:hidden;border:1px solid #e5e7eb">
            @if(has_post_thumbnail())
              <img src="{{ get_the_post_thumbnail_url() }}" alt="{{ the_title_attribute() }}"
                   style="width:100%;height:200px;object-fit:cover" />
            @endif
            <div style="padding:24px">
              <h3 style="font-size:17px;font-weight:700;color:var(--text-color,#111);margin-bottom:8px">{!! get_the_title() !!}</h3>
              <p style="font-size:14px;color:var(--text-color,#666)">{!! wp_trim_words(get_the_excerpt(),18) !!}</p>
              <a href="{{ get_permalink() }}" style="display:inline-block;margin-top:16px;font-size:14px;font-weight:600;color:var(--primary)">Read more →</a>
            </div>
          </article>
        @endwhile
        @php wp_reset_postdata(); @endphp
      </div>
    @endif
  </div>
</section>