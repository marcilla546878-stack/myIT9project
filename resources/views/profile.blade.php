<h2>User Profile</h2>
<p>Name: {{ Auth::user()->firstname }} {{ Auth::user()->lastname }}</p>
<p>Email: {{ Auth::user()->email }}</p>
