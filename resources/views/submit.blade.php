<!DOCTYPE html>
<html>
<head>
    <title>User Management System</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    
    <nav>
        <a href="{{ url('/') }}">Home</a> | 
        <a href="{{ url('/submit') }}">Users</a>
    </nav>
    
    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif
    
    @if(isset($errors) && $errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if(session('user_name'))
        <h2>Welcome, {{ session('user_name') }}!</h2>
        <p>Email: {{ session('user_email') }}</p>
        <a href="{{ route('logout') }}">Logout</a>
        
        <hr>
        
        <h2>All Registered Users</h2>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
            @php
                $users = App\Models\Profile::all();
                $editingUser = request()->get('edit');
            @endphp
            @foreach($users as $user)
            <tr>
                @if($editingUser == $user->id)
                    <!-- Edit mode for this user -->
                    <form method="POST" action="{{ route('update.user', $user->id) }}">
                        @csrf
                        <td>{{ $user->id }}</td>
                        <td><input type="text" name="firstname" value="{{ $user->firstname }}" required></td>
                        <td><input type="text" name="lastname" value="{{ $user->lastname }}" required></td>
                        <td><input type="email" name="email" value="{{ $user->email }}" required></td>
                        <td>
                            <button type="submit">Save</button> | 
                            <a href="{{ url('/submit') }}">Cancel</a>
                        </td>
                    </form>
                @else
                    <!-- Normal view mode -->
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->firstname }}</td>
                    <td>{{ $user->lastname }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <a href="{{ url('/submit?edit=' . $user->id) }}">Edit</a> | 
                        <a href="{{ route('delete.user', $user->id) }}" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                @endif
            </tr>
            @endforeach
        </table>
    @else
        <div id="loginSection">
            <h2>Login</h2>
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                <p>
                    <label for="email">Email:</label><br>
                    <input type="email" id="email" name="email" required>
                </p>
                <p>
                    <label for="password">Password:</label><br>
                    <input type="password" id="password" name="password" required>
                </p>
                <button type="submit">Login</button>
            </form>
            <p><a href="#" onclick="toggleForms()">Don't have an account? Register here</a></p>
        </div>

        <div id="registerSection" style="display: none;">
            <h2>Register</h2>
            <form method="POST" action="{{ route('register.submit') }}">
                @csrf
                <p>
                    <label for="firstname">First Name:</label><br>
                    <input type="text" id="firstname" name="firstname" required>
                </p>
                <p>
                    <label for="lastname">Last Name:</label><br>
                    <input type="text" id="lastname" name="lastname" required>
                </p>
                <p>
                    <label for="register_email">Email:</label><br>
                    <input type="email" id="register_email" name="email" required>
                </p>
                <p>
                    <label for="register_password">Password:</label><br>
                    <input type="password" id="register_password" name="password" required>
                </p>
                <button type="submit">Register</button>
            </form>
            <p><a href="#" onclick="toggleForms()">Already have an account? Login here</a></p>
        </div>
    @endif

    <script>
        function toggleForms() {
            const loginSection = document.getElementById('loginSection');
            const registerSection = document.getElementById('registerSection');
            
            if (loginSection.style.display === 'none') {
                loginSection.style.display = 'block';
                registerSection.style.display = 'none';
            } else {
                loginSection.style.display = 'none';
                registerSection.style.display = 'block';
            }
        }
    </script>
    <script src="{{ asset('js/components/submit.js') }}"></script>
</body>
</html>
