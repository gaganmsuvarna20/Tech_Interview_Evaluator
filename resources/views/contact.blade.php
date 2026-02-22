@extends('layout')

@section('title', 'Contact Us')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4 mt-4">
                <h1>Contact Us</h1>
                <p class="lead">Have questions or need help? Reach out to our team.</p>

                <ul class="list-unstyled">
                    <li><strong>Email:</strong> <a class="footer-link" href="mailto:support@techinteva.example">support@techinteva.example</a></li>
                    <li><strong>Phone:</strong> <span class="footer-link">+1 (555) 123-4567</span></li>
                </ul>

                <h5 class="mt-3">Send us a message</h5>
                <form method="POST" action="#">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input id="name" name="name" class="form-control bg-dark text-light border-1" />
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" class="form-control bg-dark text-light border-1" />
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea id="message" name="message" class="form-control bg-dark text-light" rows="4"></textarea>
                    </div>
                    <button class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
@endsection
