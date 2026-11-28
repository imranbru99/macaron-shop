@extends('layouts.app')
@section('title', 'Contact Shellora')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (617) 555-0164, WhatsApp, or send a note — Boston, MA crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (617) 555-0164</p>
                <p><strong>Email:</strong> hello@shelloramacarons.example</p>
                <p><strong>Address:</strong> 200 Newbury Street, Suite 2F, Boston, MA 02116</p>
                <p><strong>Hours:</strong> Wed–Sun boutique 11am–6pm · wholesale trays Mon–Thu</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
