@extends('auth.app')

@section('content')
<style>
    .listing-area {
        text-align: center;
        padding: 100px 15px;
        background-color: #f5f5f5;
        min-height: 70vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .error-container {
        max-width: 600px;
        background: #fff;
        padding: 50px 30px;
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    .error-container h1 {
        font-size: 80px;
        color: #e74c3c;
        margin-bottom: 20px;
    }
    .error-container p {
        font-size: 18px;
        margin-bottom: 20px;
        color: #333;
    }
    .btn-home {
        display: inline-block;
        padding: 12px 30px;
        font-size: 18px;
        color: #fff;
        background-color: #007bff;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        transition: background 0.3s ease, transform 0.2s ease;
    }
    .btn-home:hover {
        background-color: #0056b3;
        transform: scale(1.05);
    }
</style>
<br><br>
<section class="listing-area">
    <div class="error-container">
        <h1>404</h1>
        <p>Oops! Page Not Found.</p>
        <p>You will be redirected to the home page in 5 seconds.</p>
        <a href="{{ url('/') }}" class="btn-home">Go to Home Page</a>
    </div>
</section>

<script>
    // Auto redirect after 5 seconds
    setTimeout(function() {
        window.location.href = "{{ url('/') }}";
    }, 5000);
</script>
@endsection
