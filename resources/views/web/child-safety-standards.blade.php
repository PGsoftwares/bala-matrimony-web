@extends('web.layouts.layout')
@section('title', $metaTags->title ?? 'Child Safety Standards Policy | Bala Matrimony')
@section('description', $metaTags->description ?? 'Bala Matrimony Child Safety Standards Policy. Our standards prohibit child sexual abuse and exploitation and explain how to report child-safety concerns.')
@section('keywords', $metaTags->keywords ?? '')

@section('content')
    @include('web.includes.header')

    {{-- Banner Section --}}
    <section style="background-image: url('{{ asset('asset/img/banner/breadcrumb-banner.jpg') }}'); background-repeat: no-repeat; background-size: cover;" class="text-light">
        <div class="bg-overlay" style="background: rgba(0, 0, 0, 0.85);"></div>
        <div class="container">
            <div class="py-5 text-center">
                <h1 class="display-5 fw-bold text-white">Child Safety Standards Policy</h1>
                <p class="mb-0 text-white-50">Our commitment to preventing child sexual abuse and exploitation</p>
            </div>
        </div>
    </section>
    {{-- End: Banner Section --}}

    {{-- Content Section --}}
    <section class="py-5 bg-light-primary">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm">
                        <div class="p-3 mb-4 rounded-3 bg-light-primary" style="border-left: 4px solid var(--color-primary);">
                            <strong class="primary_color">Zero tolerance:</strong>
                            <span class="text-dark">Bala Matrimony strictly prohibits Child Sexual Abuse and Exploitation (CSAE), including child sexual abuse material (CSAM), grooming, and any conduct that sexually exploits or endangers children.</span>
                        </div>

                        <p class="text-muted mb-4"><strong>Last updated:</strong> November 26, 2026</p>

                        <h2 class="h5 fw-bold mt-4 mb-2" style="color: var(--color-primary-dark);">1. Introduction</h2>
                        <p class="text-muted">Bala Matrimony, operated by PG Softwares, is committed to maintaining a safe platform. This Child Safety Standards Policy applies to the Bala Matrimony mobile application and its associated services.</p>

                        <h2 class="h5 fw-bold mt-4 mb-2" style="color: var(--color-primary-dark);">2. Prohibited Conduct</h2>
                        <p class="text-muted mb-2">The following conduct is strictly prohibited on Bala Matrimony:</p>
                        <ul class="text-muted">
                            <li class="mb-1">Creating, uploading, sharing, requesting, or distributing child sexual abuse material (CSAM).</li>
                            <li class="mb-1">Grooming, attempting to groom, or sexually exploiting a child.</li>
                            <li class="mb-1">Using the service to facilitate, promote, or encourage child sexual abuse or exploitation.</li>
                            <li class="mb-1">Sharing sexualized content involving children or attempting to contact children for exploitative purposes.</li>
                            <li class="mb-1">Any other activity that sexually abuses, exploits, or endangers a child.</li>
                        </ul>
                        <p class="text-muted">Accounts found to violate these standards may be restricted, suspended, or permanently terminated, as appropriate.</p>

                        <h2 class="h5 fw-bold mt-4 mb-2" style="color: var(--color-primary-dark);">3. Reporting and User Feedback</h2>
                        <p class="text-muted">Users can report suspicious profiles or content through the Report Profile feature in the Bala Matrimony application. Users may also report child-safety concerns using the contact details below.</p>
                        <p class="text-muted">Reports should include relevant details so that the responsible team can review them. The Bala Matrimony team will assess reports and take appropriate action in accordance with its procedures and applicable law.</p>

                        <h2 class="h5 fw-bold mt-4 mb-2" style="color: var(--color-primary-dark);">4. Handling of Suspected CSAM</h2>
                        <p class="text-muted">Reports or detections involving suspected child sexual abuse material are treated as a priority. Where appropriate and legally permitted, Bala Matrimony will take steps to restrict access to or remove violating material, preserve relevant information as required by law, take action against associated accounts, and make reports to the appropriate authorities or designated reporting channels when legally required.</p>

                        <h2 class="h5 fw-bold mt-4 mb-2" style="color: var(--color-primary-dark);">5. Legal Compliance and Cooperation</h2>
                        <p class="text-muted">Bala Matrimony is committed to complying with applicable child-protection laws and regulations. We will cooperate with relevant law-enforcement authorities and competent agencies in accordance with applicable legal requirements.</p>

                        <h2 class="h5 fw-bold mt-4 mb-2" style="color: var(--color-primary-dark);">6. Child Safety Contact</h2>
                        <div class="p-4 rounded-3 border bg-light mb-4">
                            <p class="mb-1 text-dark"><strong>App name:</strong> Bala Matrimony</p>
                            <p class="mb-1 text-dark"><strong>Developer:</strong> PG Softwares</p>
                            <p class="mb-1 text-dark"><strong>Child safety contact team:</strong> Bala Matrimony Child Safety Team</p>
                            <p class="mb-2 text-dark"><strong>Email:</strong> <a class="primary_color fw-semibold" href="mailto:balaservicebala@gmail.com">balaservicebala@gmail.com</a></p>
                            <p class="mb-0 text-muted">Please use this email to report CSAE, suspected CSAM, or other child-safety concerns.</p>
                        </div>

                        <h2 class="h5 fw-bold mt-4 mb-2" style="color: var(--color-primary-dark);">7. Policy Updates</h2>
                        <p class="text-muted mb-0">We may update this policy to reflect changes in our services, safety practices, or applicable legal requirements. The latest version will be published on this page.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- End: Content Section --}}

    @include('web.includes.footer')
@endsection
