@extends('layouts.app')
@section('content')
<h2>Request Role (Imam/Admin)</h2>
<form method="POST" action="{{ route('request.role.store') }}" enctype="multipart/form-data">
    @csrf
    <label>Role</label>
    <select name="requested_role"><option value="imam">Imam</option><option value="admin">Admin</option></select>
    <label>Message</label><textarea name="message"></textarea>
    <label>Evidence (image/pdf)</label><input type="file" name="evidence" />
    <button>Submit</button>
</form>
@endsection
