<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        body {
            background-color: #f4f6f9;
            display: flex;
            height: 100vh;
        }
        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: #fff;
            display: flex;
            flex-direction: column;
        }
        .sidebar-header {
            padding: 20px;
            background-color: #212529;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }
        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
            flex: 1;
        }
        .sidebar-menu li a {
            display: block;
            padding: 12px 20px;
            color: #c2c7d0;
            text-decoration: none;
            transition: 0.2s;
        }
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background-color: #007bff;
            color: #fff;
        }
        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }
        .navbar {
            background-color: #ffffff;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h2 {
            color: #333;
            font-size: 20px;
        }
        .btn-logout {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.2s;
            text-decoration: none;
        }
        .btn-logout:hover {
            background-color: #c82333;
        }
        .content-body {
            padding: 30px;
        }
        .card {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .card h3 {
            margin-bottom: 10px;
            color: #333;
        }
        .card p {
            color: #666;
            font-size: 14px;
        }
        .table-grid th,
        .table-grid td {
        border: 1px solid #111111 !important;
        padding: 8px 10px;
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigasi Admin -->
    <div class="sidebar">
        <div class="sidebar-header">
            ⚡ Admin Panel
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active">📊 Dashboard</a></li>
            <li><a href="{{ route('aktivitas.index') }}">📋 Kelola Aktivitas</a></li>
            <li><a href="{{ route('Beranda') }}" target="_blank">🌐 Lihat Website</a></li>
            <li><a href="{{ route('admin.users.index') }}">👥 Kelola User</a></li>
        </ul>
    </div>

    <!-- Konten Utama -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="navbar">
            <h2>Kelola User</h2>
            
            <!-- Tombol Logout (menggunakan form POST demi keamanan) -->
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout" onclick="return confirm('Yakin ingin keluar?')">Keluar (Logout)</button>
            </form>
        </div>

        <!-- Isi Dashboard -->
        <div class="content-fluid">
            <h3>Daftar User</h3>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3">Tambah User</a>
            <table class="table table-bordered table-grid bg-white mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Admin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->is_admin ? 'Ya' : 'Tidak' }}</td>
                            <td>
                                <button type="button"
                                        class="btn btn-warning"
                                        onclick="window.location.href='{{ route('admin.users.edit', $user->id) }}'">
                                    Edit
                                </button>

                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
    </div>

</body>
</html>