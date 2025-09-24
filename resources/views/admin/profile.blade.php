<div>
    <!-- Act only according to that maxim whereby you can, at the same time, will that it should become a universal law. - Immanuel Kant -->

<h1>Profile Page</h1>
@if(session('user'))
<h3>Welcome to your Page {{session('user')}}</h3>
@else
<h3>NP User found</h3>
@endif

<a href="/admin/logout">Logout</a>
</div>
