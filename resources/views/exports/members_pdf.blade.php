<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Anggota</title>
</head>
<body>
    <h2>Data Anggota Perpustakaan</h2>
    <table border="1" cellpadding="4" cellspacing="0" width="100%">
        <thead>
            <tr><th>Nama</th><th>Email</th><th>Telepon</th></tr>
        </thead>
        <tbody>
            @foreach($members as $member)
                <tr><td>{{ $member->name }}</td><td>{{ $member->email }}</td><td>{{ $member->phone }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
