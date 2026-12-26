<div>
    <form action="{{ $targetForm }}" method="POST">
        @method($methodForm)
        @csrf

        <div>
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name ?? '') }}">
            @error('name')
              	<div style="color: red">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" value="{{ old('email;', $user->email ?? '') }}">
            @error('email')
              	<div style="color: red">{{ $message }}</div>
            @enderror

        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" name="password" id="password">
            @error('password')
              	<div style="color: red">{{ $message }}</div>
            @enderror

        </div>
       <div>
            <label for="password_confirmation">Confirm Password:</label>
            <input type="password" name="password_confirmation" 
                    id="password_confirmation">
        </div>
        <button type="submit">Submit</button>
    </form>
</div>
