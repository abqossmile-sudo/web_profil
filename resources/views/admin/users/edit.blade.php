<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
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
            <h2>Edit User</h2>

            <!-- Tombol Logout (menggunakan form POST demi keamanan) -->
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout" onclick="return confirm('Yakin ingin keluar?')">Keluar (Logout)</button>
            </form>
        </div>

        <!-- Isi Dashboard -->
        <form action="{{ route('admin.users.update', $user->id) }}"
            method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name"
                    class="form-control"
                    value="{{ old('name', $user->name) }}"
                    required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                    class="form-control"
                    value="{{ old('email', $user->email) }}"
                    required>
            </div>

            <div class="form-group">
                <label>Password (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Admin</label>
                <select name="is_admin" class="form-control">
                    <option value="0" {{ $user->is_admin == 0 ? 'selected' : '' }}>Tidak</option>
                    <option value="1" {{ $user->is_admin == 1 ? 'selected' : '' }}>Ya</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>
        </form>
    </div>

</body>
</html>
                