@extends('layouts.public')

@section('content')
    <section>
        <div class="container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: start;">
            <div>
                <h1 class="text-gradient"
                    style="font-family: 'Outfit', sans-serif; font-size: 3.5rem; margin-bottom: 1.5rem;">Let's Talk Security
                </h1>
                <p style="color: var(--text-dim); font-size: 1.1rem; margin-bottom: 3rem;">Ready to protect your
                    intellectual property? Our engineers and sales team are here to help you design the perfect licensing
                    strategy.</p>

                <div style="margin-bottom: 2rem;">
                    <h4 style="font-family: 'Outfit', sans-serif; margin-bottom: 0.5rem;">Office Location</h4>
                    <p style="color: var(--text-dim);">100 Silicon Way, Tech City, TC 10101</p>
                </div>

                <div style="margin-bottom: 2rem;">
                    <h4 style="font-family: 'Outfit', sans-serif; margin-bottom: 0.5rem;">Global Sales</h4>
                    <p style="color: var(--text-dim);">sales@momotruck.com</p>
                </div>

                <div>
                    <h4 style="font-family: 'Outfit', sans-serif; margin-bottom: 0.5rem;">Technical Support</h4>
                    <p style="color: var(--text-dim);">support@momotruck.com</p>
                </div>
            </div>

            <div style="background: var(--surface); border: 1px solid var(--border); padding: 3rem; border-radius: 2rem;">
                @if(session('success'))
                    <div
                        style="background: rgba(16, 185, 129, 0.1); color: var(--accent); padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; border: 1px solid rgba(16, 185, 129, 0.2);">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 1.5rem;">
                        <label
                            style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-dim);">Full
                            Name</label>
                        <input type="text" name="name" required
                            style="width: 100%; padding: 0.75rem; background: var(--bg); border: 1px solid var(--border); border-radius: 0.5rem; color: white;">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label
                            style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-dim);">Email
                            Address</label>
                        <input type="email" name="email" required
                            style="width: 100%; padding: 0.75rem; background: var(--bg); border: 1px solid var(--border); border-radius: 0.5rem; color: white;">
                    </div>
                    <div style="margin-bottom: 2rem;">
                        <label
                            style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-dim);">Message</label>
                        <textarea name="message" rows="5" required
                            style="width: 100%; padding: 0.75rem; background: var(--bg); border: 1px solid var(--border); border-radius: 0.5rem; color: white;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                </form>
            </div>
        </div>
    </section>
@endsection