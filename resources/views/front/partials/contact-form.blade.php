<form class="rvg-form" data-ajax-form method="POST" action="{{ route('contact.store') }}">
    @csrf
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5">
        <div><label for="contact-name">Your name *</label><input id="contact-name" name="name" autocomplete="name"
                placeholder="Full name" maxlength="255" value="{{ old('name') }}" required></div>
        <div><label for="contact-phone">Phone number *</label><input id="contact-phone" name="phone" type="tel"
                autocomplete="tel" placeholder="Your contact number" maxlength="20" value="{{ old('phone') }}"
                required></div>
    </div>
    <label for="contact-email">Email address</label><input id="contact-email" name="email" type="email"
        autocomplete="email" placeholder="you@company.com" maxlength="255" value="{{ old('email') }}">
    <label for="contact-subject">What can we help with?</label><select id="contact-subject" name="subject">
        @if (request('service'))
            <option value="{{ request('service') }}" selected>{{ request('service') }}</option>
        @endif
        <option value="Website development">Website development</option>
        <option value="Branding and design">Branding and design</option>
        <option value="Digital marketing">Digital marketing</option>
        <option value="App development">App development</option>
        <option value="Social media content">Social media content</option>
        <option value="Business solutions">Business solutions</option>
        <option value="Something else">Something else</option>
    </select>
    <label for="contact-message">Tell us a little about your project</label>
    <textarea id="contact-message" name="message" rows="4" placeholder="Your idea, goals and what you have in mind…"
        maxlength="3000">{{ old('message') }}</textarea>
    <p style="font-size:11px">By submitting, you agree to our <a href="{{ route('privacy-policy') }}"
            style="text-decoration:underline">privacy policy</a>.</p><button type="submit" class="rvg-btn">Send your
        enquiry </button>
    <div class="rvg-status" role="status" aria-live="polite" hidden></div>
</form>
