<!DOCTYPE html>
<html lang="en">
<head>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body {
            background-color: #e7e7e7;
            min-height: 100vh;
        }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MID_Project</title>
</head>
<body>
    <div class="container">
        <div>
        <h1 class="text-center mt-4">Daftar Karyawan PT Londo Bell</h1>
    
        <table class="table table-hover mt-4">
            <thead class="table-dark">
                <tr>
                <th scope="col">#</th>
                <th scope="col">Nama</th>
                <th scope="col">Umur</th>
                <th scope="col">Alamat</th>
                <th scope="col">Telepon</th>
                <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                <tr>
                    <td scope="row">{{ $loop->iteration }}</td>
                    <td>{{ $employee->nama }}</td>
                    <td>{{ $employee->umur }}</td>
                    <td>{{ $employee->alamat }}</td>
                    <td>{{ $employee->nomor_telpon }}</td>
                    <td>
                        <a href="{{ route('create-employees.edit', $employee->id) }}" 
                            class="btn btn-outline-primary btn-sm">
                            Edit
                        </a>
                        <form action="{{ route('create-employees.destroy',  $employee->id) }}" 
                            method="POST" 
                            style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Apakah Anda Yakin untuk Menghapus Data ini?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ route('create-employees.create') }}" class="btn btn-primary">
            Create Employees
        </a>
        </div>
    </div>

    


   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>