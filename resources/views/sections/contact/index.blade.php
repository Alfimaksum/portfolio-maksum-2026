<section id="contact" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 pb-24">
    <!-- Section Header -->
    <div class="text-center max-w-2xl mx-auto mb-16">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50/80 border border-blue-100 text-blue-700 text-xs font-semibold tracking-wide uppercase mb-3">
            <span>Mari Berkolaborasi</span>
        </div>
        <h2 class="font-display font-bold text-3xl sm:text-4xl text-slate-900">
            Hubungi Saya
        </h2>
        <p class="text-slate-600 mt-3 text-base">
            Tertarik membangun sistem digital, merancang desain merek/apparel, atau mendiskusikan peluang kerja sama? Silakan kirimkan pesan Anda melalui formulir di bawah ini.
        </p>
    </div>

    <!-- Contact Content Layout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 max-w-5xl mx-auto items-start">
        <!-- Direct Channels (5 cols) -->
        <div class="lg:col-span-5">
            @include('sections.contact.social-info')
        </div>

        <!-- Dispatch Form (7 cols) -->
        <div class="lg:col-span-7">
            @include('sections.contact.form')
        </div>
    </div>
</section>
