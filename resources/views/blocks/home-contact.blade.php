{{--
  Title: Contact Section
  Description: Contact Section for the home page
  Category: layout
  Icon: email
  Keywords: contact home
  Mode: edit
--}}

<section data-{{ $block['id'] }} class="{{ $block['classes'] }} contact" style="background-color:var(--bg-color,#ffffff);padding:0px 0px 50px 0px">
  @php
    $heading = $block['data']['heading'] ?? get_field('heading') ?: 'Get In Touch';
    $phone = $block['data']['phone'] ?? get_field('phone') ?: '+1 (234) 567-89-00';
    $email = $block['data']['email'] ?? get_field('email') ?: 'info@agency.com';
    $address = $block['data']['address'] ?? get_field('address') ?: '';
  @endphp

  <div style="max-width:1280px;margin:0 auto">
    <div style="display:flex;flex-wrap:wrap;gap:60px;align-items:flex-start">
      <div style="flex:1;min-width:280px">
      @if($heading)
        <h3 style="font-size:24px;font-weight:700;line-height:1.33;color:#381300;margin-bottom:20px">{{ $heading }}</h3>
      @endif
        @if($phone)
          <p style="font-size:15px;margin-bottom:8px"><strong>Phone:</strong> {{ $phone }}</p>
        @endif
        @if($email)
          <p style="font-size:15px;margin-bottom:8px"><strong>Email:</strong> <a href="mailto:{{ $email }}" style="color:var(--primary)">{{ $email }}</a></p>
        @endif
        @if($address)
          <p style="font-size:15px;margin-bottom:8px"><strong>Address:</strong> {{ $address }}</p>
        @endif
      </div>
      <div style="flex:1;min-width:280px">
        <form style="display:flex;flex-direction:column;gap:16px">
          <input type="text" placeholder="Your Name" style="padding:14px 18px;border:1px solid #d1d5db;border-radius:8px;font-size:15px" />
          <input type="email" placeholder="Your Email" style="padding:14px 18px;border:1px solid #d1d5db;border-radius:8px;font-size:15px" />
          <textarea rows="5" placeholder="Your Message" style="padding:14px 18px;border:1px solid #d1d5db;border-radius:8px;font-size:15px;resize:vertical"></textarea>
          <button type="submit" style="padding:14px;background:var(--primary);color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>