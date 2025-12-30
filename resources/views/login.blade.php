
<h2>Admin Login</h2>

<form method="POST" action="/login">
    @csrf
    <input name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    <button>Login</button>
</form>

@if($errors->any())
    <p>{{ $errors->first() }}</p>
@endif
