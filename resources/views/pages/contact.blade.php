<x-layouts.app title="Contact">
    <div class="grid gap-6 xl:grid-cols-[.9fr_1.1fr]">
        <section class="neo-card-yellow">
            <h2 class="text-3xl">Let's talk.</h2>
            <p class="mt-4 font-semibold">Need help with employee records, department configuration, or account access? Reach out through the contact form and the UI will handle the submission dynamically.</p>
            <div class="mt-6 space-y-3 font-semibold">
                <p><span class="font-black uppercase">Email:</span> hello@ems.test</p>
                <p><span class="font-black uppercase">Phone:</span> +63 917 000 0000</p>
                <p><span class="font-black uppercase">Office:</span> Manila Operations Center</p>
            </div>
        </section>
        <div data-vue-component="contact-panel" data-props='@json(['endpoint' => route('contact.submit')])'></div>
    </div>
</x-layouts.app>
