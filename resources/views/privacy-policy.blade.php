@extends('layouts.app')

@section('title', 'Privacy Policy | Ready Made Swimming Pool in Ranchi')

@section('head')
    <meta name="description" content="Learn how Ready Made Swimming Pool in Ranchi collects, uses, protects and manages customer inquiry and quotation information.">
@endsection

@section('content')
<section class="bg-gradient-to-br from-[#0b2545] via-[#103c68] to-[#0b2545] text-white">
    <div class="container mx-auto px-6 py-14 md:py-20">
        <div class="mx-auto max-w-4xl">
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.2em] text-sky-300">Your information</p>
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl md:text-5xl">Privacy Policy</h1>
            <p class="mt-4 max-w-2xl text-sm leading-7 text-blue-100 sm:text-base">
                This policy describes how Gaurav International, providing swimming pool services as Ready Made
                Swimming Pool in Ranchi, handles information you share with us.
            </p>
            <p class="mt-5 text-xs text-blue-200">Last updated: 4 December 2026</p>
        </div>
    </div>
</section>

<section class="container mx-auto px-6 py-10 md:py-14">
    <article class="mx-auto max-w-4xl rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-9">
        <div class="space-y-8 text-sm leading-7 text-gray-600 sm:text-base">
            <section>
                <h2 class="mb-2 text-xl font-bold text-[#0b2545]">1. Information we collect</h2>
                <p>
                    When you contact us or request a quotation, we may collect your name, phone number, email address,
                    city, project or site location, preferred contact method and details about your pool requirements.
                    We may also receive information you choose to provide during a phone call, WhatsApp conversation,
                    site visit, project or service engagement.
                </p>
                <p class="mt-3">
                    Our website and service providers may process basic technical information needed to deliver and
                    protect the site, such as browser and device details, approximate usage data, and cookie or
                    security identifiers.
                </p>
            </section>

            <section>
                <h2 class="mb-2 text-xl font-bold text-[#0b2545]">2. How we use your information</h2>
                <p>We use information you provide to:</p>
                <ul class="mt-3 list-disc space-y-2 pl-6 marker:text-sky-600">
                    <li>respond to inquiries and understand your pool, installation or maintenance requirements;</li>
                    <li>arrange site visits, prepare estimates and quotations, and plan agreed project work;</li>
                    <li>send project, delivery, appointment and service updates and provide customer support;</li>
                    <li>maintain business records, protect our website and services, and meet legal obligations; and</li>
                    <li>improve our website and customer experience where appropriate.</li>
                </ul>
            </section>

            <section>
                <h2 class="mb-2 text-xl font-bold text-[#0b2545]">3. Phone, email and WhatsApp communications</h2>
                <p>
                    If you submit an inquiry or ask us to contact you, you consent to our using the contact details
                    you provide to respond about that inquiry, arrange a site visit, discuss a quotation or provide
                    related project support by phone, email or WhatsApp. You can ask us to stop non-essential
                    communications at any time. We may still contact you where necessary to complete a service you
                    requested or meet a legal obligation.
                </p>
            </section>

            <section>
                <h2 class="mb-2 text-xl font-bold text-[#0b2545]">4. Sharing and service providers</h2>
                <p>
                    We do not sell your personal contact information. We may share the minimum information needed
                    with our authorised staff and project partners, or with service providers that help us operate
                    the website and business. Depending on the service in use, these may include Vercel for website
                    hosting, Neon for database services, Filebase for website media storage, and phone, email or
                    WhatsApp providers for communications. Analytics services may also process usage information
                    where enabled.
                </p>
                <p class="mt-3">
                    Providers process information to deliver their services and may handle it in locations outside
                    your city or state. We take reasonable steps to use providers appropriate to the task. We may
                    also disclose information when required by law or when reasonably necessary to protect rights,
                    safety and security.
                </p>
            </section>

            <section>
                <h2 class="mb-2 text-xl font-bold text-[#0b2545]">5. Security and retention</h2>
                <p>
                    We use reasonable administrative and technical safeguards to protect information from
                    unauthorised access, loss or misuse. No website, messaging service or electronic storage method
                    can be guaranteed completely secure. We retain inquiry and project information for as long as
                    needed to respond, provide services, maintain appropriate business records and meet legal
                    requirements, then delete or securely dispose of it where appropriate.
                </p>
            </section>

            <section>
                <h2 class="mb-2 text-xl font-bold text-[#0b2545]">6. Cookies and similar technologies</h2>
                <p>
                    Our website may use essential cookies or similar technologies for core functionality, security
                    and remembering necessary preferences. Where analytics or embedded third-party services are
                    enabled, those services may use their own technologies under their respective privacy policies.
                    You can manage cookies through your browser settings; disabling some cookies may affect site
                    functionality.
                </p>
            </section>

            <section>
                <h2 class="mb-2 text-xl font-bold text-[#0b2545]">7. Your choices and requests</h2>
                <p>
                    You may ask us to update or correct your contact details, request deletion of information that is
                    no longer needed, or withdraw consent for optional communications. We may need to verify your
                    identity and may retain information where required for an ongoing project, legitimate business
                    records or applicable law. We will respond to requests in accordance with applicable
                    requirements.
                </p>
            </section>

            <section>
                <h2 class="mb-2 text-xl font-bold text-[#0b2545]">8. Contact us about privacy</h2>
                <p>
                    For a privacy question or request to update or delete contact information, reach us using the
                    contact details below. Please include enough information for us to identify your inquiry without
                    sending sensitive documents unless we ask for them.
                </p>
                <div class="mt-4 rounded-xl border border-gray-100 bg-gray-50 p-5 text-sm">
                    <p class="font-semibold text-[#0b2545]">Gaurav International</p>
                    <p>{{ $siteSettings['address'] ?? 'Argora Chowk, Ranchi, Jharkhand' }}</p>
                    @if(!empty($siteSettings['email']))
                        <p class="mt-2">
                            Email:
                            <a href="mailto:{{ $siteSettings['email'] }}"
                                class="font-medium text-blue-700 hover:text-blue-900">{{ $siteSettings['email'] }}</a>
                        </p>
                    @else
                        <p class="mt-2">Email: <a href="mailto:info@gauravinternational.in"
                                class="font-medium text-blue-700 hover:text-blue-900">info@gauravinternational.in</a></p>
                    @endif
                    @if(!empty($siteSettings['phone']))
                        <p class="mt-1">
                            Phone:
                            <a href="tel:{{ $siteSettings['phone'] }}"
                                class="font-medium text-blue-700 hover:text-blue-900">{{ $siteSettings['phone'] }}</a>
                        </p>
                    @else
                        <p class="mt-1">Phone: <a href="tel:+919717485190"
                                class="font-medium text-blue-700 hover:text-blue-900">+91-9717485190</a></p>
                    @endif
                </div>
            </section>

            <p class="border-t border-gray-100 pt-6 text-sm text-gray-500">
                We may update this policy when our practices or legal requirements change. The latest version will
                be published on this page.
            </p>
        </div>
    </article>
</section>
@endsection
