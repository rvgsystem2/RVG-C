<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact | Real Victory Groups</title>
    <meta name="description" content="Speak to Real Victory Groups about websites, apps, design and digital marketing.">
    <meta name="robots" content="index,follow">
    <link rel="icon" href="{{ asset('logo.png') }}">
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f3f5f4;color:#17352f;font:16px/1.6 Arial,sans-serif}a{color:inherit}header{background:white;border-bottom:1px solid #dce4df}nav{max-width:1150px;margin:auto;padding:22px 24px;display:flex;justify-content:space-between;gap:20px;align-items:center}.brand{font-weight:800;text-decoration:none;font-size:21px}nav a:last-child{font-size:14px}main{max-width:1150px;margin:auto;padding:65px 24px}.eyebrow{color:#a83e32;font-size:13px;font-weight:700;letter-spacing:2px;text-transform:uppercase}h1{font-size:clamp(36px,5vw,60px);line-height:1.12;margin:16px 0 24px;letter-spacing:-2px}h2{font-size:26px;margin:0 0 8px}p{color:#53675f}.grid{display:grid;grid-template-columns:1fr 1.1fr;gap:60px;align-items:start}.card{background:white;border:1px solid #dce4df;border-radius:20px;padding:32px;box-shadow:0 15px 45px #17352f08}.detail{margin-top:28px}.detail small{display:block;color:#61736b;margin-bottom:4px}.detail a{overflow-wrap:anywhere}.detail address{font-style:normal}label{display:block;font-weight:600;font-size:14px;margin-top:18px}input,select,textarea{font:inherit;width:100%;padding:12px;border:1px solid #b7c9bf;border-radius:7px;background:#fff;color:#17352f;margin-top:6px}textarea{resize:vertical}button{width:100%;border:0;border-radius:8px;padding:15px;background:#173e34;color:white;font:700 16px Arial,sans-serif;cursor:pointer;margin-top:22px}button:hover{background:#245c4d}:focus-visible{outline:3px solid #b7663d;outline-offset:3px}.notice{padding:16px 20px;border-radius:9px;margin-bottom:24px;border:1px solid #90bb9b;background:#e7f5eb}.error{border-color:#d9a19b;background:#fff1ef;color:#8a2921}.error ul{margin-bottom:0}.required{font-size:13px}.privacy{font-size:12px;margin-bottom:0}.hp{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}footer{max-width:1150px;margin:auto;padding:24px;border-top:1px solid #dce4df;color:#61736b;font-size:13px}@media(max-width:760px){main{padding-top:35px}.grid{grid-template-columns:1fr;gap:32px}.card{padding:23px}nav{align-items:start}.brand{font-size:17px}}
    </style>
</head>
<body>
<header><nav aria-label="Main navigation"><a class="brand" href="{{ route('home') }}">REAL VICTORY GROUPS</a><a href="{{ route('home') }}">Back to home</a></nav></header>
<main>
    @if(session('success'))
        <div class="notice" role="status">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="notice error" role="alert"><strong>Please check your details:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <div class="grid">
        <section aria-labelledby="contact-heading">
            <div class="eyebrow">Let's connect</div>
            <h1 id="contact-heading">Your next idea<br>starts here.</h1>
            <p>Tell us about your business and what you need. Our team will get in touch.</p>
            <div class="detail"><small>Call us</small><a href="tel:+918299012292">+91 82990 12292</a></div>
            <div class="detail"><small>Email us</small><a href="mailto:realvictorygroups@gmail.com">realvictorygroups@gmail.com</a></div>
            <div class="detail"><small>Visit our studio</small><address>73 Basement, Ekta Enclave Society,<br>Lakhanpur, Khyora, Kanpur,<br>Uttar Pradesh 208024</address></div>
            <div class="detail"><a href="https://wa.me/918299012292" target="_blank" rel="noopener noreferrer">Chat on WhatsApp ↗</a></div>
        </section>
        <section class="card" aria-labelledby="enquiry-heading">
            <h2 id="enquiry-heading">Send an enquiry</h2>
            <p class="required">Fields marked * are required.</p>
            <form method="POST" action="{{ route('contact.store') }}">
                @csrf
                <label for="name">Full name *</label>
                <input id="name" name="name" value="{{ old('name') }}" maxlength="255" autocomplete="name" required>
                <label for="phone">Phone number *</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="20" inputmode="tel" autocomplete="tel" required>
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email">
                <label for="subject">Service</label>
                <select id="subject" name="subject">
                    <option value="">Select a service</option>
                    @php
                        $services = ['Website development', 'Branding and design', 'Digital marketing', 'App development', 'Social media content', 'Business solutions', 'Something else'];
                        $selectedService = old('subject', request('service'));
                    @endphp
                    @if(is_string($selectedService) && $selectedService !== '' && !in_array($selectedService, $services, true))
                        <option value="{{ $selectedService }}" selected>{{ $selectedService }}</option>
                    @endif
                    @foreach($services as $service)
                        <option value="{{ $service }}" @selected($selectedService === $service)>{{ $service }}</option>
                    @endforeach
                </select>
                <label for="message">About your project</label>
                <textarea id="message" name="message" rows="4" maxlength="3000" placeholder="Share your idea or requirement">{{ old('message') }}</textarea>
                <p class="privacy">We use these details to respond to your enquiry. Read our <a href="{{ route('privacy-policy') }}">privacy policy</a>.</p>
                <button type="submit">Send enquiry</button>
            </form>
        </section>
    </div>
</main>
<footer>© {{ date('Y') }} Real Victory Groups</footer>
</body>
</html>
