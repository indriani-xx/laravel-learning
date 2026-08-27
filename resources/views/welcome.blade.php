<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>My Favorites Portfolio</title>
        <link rel="stylesheet" href="style.css">
        <link
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;1,700&display=swap"
            rel="stylesheet">

    </head>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-width: 100vh;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 40px 0;
            overflow-x: hidden;
            overflow-y: auto;
            color: #2d3436;
        }

        .container {
            text-align: center;
            z-index: 10;
            padding: 20px;
            width: 100%;
            max-width: 800px;
        }

        .header-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 10px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .header-content p {
            font-weight: 300;
            font-style: italic;
            margin-bottom: 40px;
            color: #636e72;
        }

        .button-group {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .btn {
            text-decoration: none;
            background: rgba(255, 255, 255, 0.7);
            padding: 20px 40px;
            border-radius: 15px;
            color: #2d3436;
            font-weight: 400;
            transition: all 0.4s ease;
            border: 1px solid rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        }

        .btn span {
            font-size: 1.2rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn small {
            margin-top: 5px;
            font-size: 0.8rem;
            color: #b2bec3;
            transition: color 0.4s ease;
        }

        /* Efek Hover */
        .btn:hover {
            transform: translateY(-5px);
            background: #ffffff;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            border-color: #2d3436;
        }

        .btn:hover small {
            color: #636e72;
        }

        /* Tambahkan styling tabel agar terlihat modern */
        .table-container {
            margin-top: 40px;
            overflow-x: auto;
            /* Agar tabel bisa di-scroll di HP */
            background: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            padding: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        td,
        th {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: rgba(0, 0, 0, 0.05);
            font-weight: 600;
        }

        /* Responsif Mobile */
        @media (max-width: 480px) {
            .header-content h1 {
                font-size: 2rem;
            }
        }
    </style>
    <body>

        <div class="overlay"></div>

        <main class="container">
            <header class="header-content">
                <h1>My Passions</h1>
                <p>Eksplorasi hal-hal yang menginspirasi kreativitas saya sehari-hari.</p>
            </header>

            <nav class="button-group">
                <a href="{{ route('Aplikasi')}}" class="btn">
                    <span>Music</span>
                    <small>Bernyanyi sepanjang hari</small>
                </a>
                <a href="{{ route('MobilePage')}}" class="btn">
                    <span>Mobile Design</span>
                    <small>Crafting Experiences</small>
                </a>
                <a href="{{ route('MoviePage')}}" class="btn">
                    <span>Waching Movie</span>
                    <small>Nontonnnn pas sedih</small>
                </a>

            </nav>
            <a href="{{ route('books.index') }}" class="btn" style="margin-top: 20px;">
                <span>Lihat Buku</span>
                <small>Kelola daftar buku(crud)</small>
            </a>
            <table class="table table-bordered">
                <tr>
                    <th>No</th>
                    <th>Id</th>
                    <th>Nama Jurusan</th>
                    <th>Jurusan</th>
                    <th>Create At</th>
                    <th>Update At</th>
                </tr>
                @foreach ($IndriModels as $IndriModel)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $IndriModel->id }}</td>
                    <td>{{ $IndriModel->nama_jurusan }}</td>
                    <td>{{ $IndriModel->jurusan }}</td>
                    <td>{{ $IndriModel->created_at }}</td>
                    <td>{{ $IndriModel->updated_at }}</td>
                </tr>
                @endforeach
            </table>
            //percobaan untuk menampilkan data dari database

        </main>

    </body>
</html>