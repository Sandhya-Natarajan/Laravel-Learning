<div>
    <!-- Waste no more time arguing wha<t a good man should be, be one. - Marcus Aurelius -->
<h2>User Form</h2>

<form action="{{ url('/add-student') }}" method="post">
    @csrf
    <p><input type="text" name="name" placeholder="Enter your Student Name" required /></p>
    <p><input type="text" name="age" placeholder="Enter your Age" required /></p>
    <p><input type="text" name="phone" placeholder="Enter your Phone" required /></p>
    <p><input type="submit" value="Submit" name="submit" /></p>

    </form>
    </div>
