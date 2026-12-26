@if (session('success'))
<div style="color: green;">
{{ session('success') }}
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<table border=1>
<!-- tambahkan header disini -->
@foreach ($users as $key => $user)
    <tr>
        <td>{{ $users->firstItem() + $key }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>
            <a href="{{ route('user.edit', $user->id) }}">Edit</a>
            <a href="javascript:delete_data({{ $user->id }});">Delete</a>
        </td>
    </tr>
@endforeach

</table>

{!! $users->links() !!}