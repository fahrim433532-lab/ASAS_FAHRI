<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f5f5;
        }

        .container {
            width: 100%;
            max-width: 1440px;
            margin: auto;
            background: white;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: #07BCB3;
            height: 114px;
            display: flex;
            align-items: center;
            padding: 0 30px;
            gap: 20px;
        }

        .logo {
            width: 55px;
            height: 55px;
            background: white;
            color: #078f89;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 35px;
            font-weight: bold;
        }

        .navbar h1 {
            font-size: 25px;
            margin-right: auto;
        }

        .navbar a {
            text-decoration: none;
            color: black;
            padding: 12px 20px;
            font-weight: bold;
            font-size: 14px;
        }

        .navbar a.active {
            background: white;
            border-radius: 10px;
        }

        /* Konten */
        .content {
            padding: 25px 35px;
        }

        .intro {
            background: #07BCB3;
            border-radius: 12px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 35px;
            min-height: 185px;
        }

        .intro img {
            width: 175px;
            height: 140px;
            object-fit: cover;
            border-radius: 12px;
        }

        .intro p {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            line-height: 1.5;
            flex: 1;
        }

        /* Fasilitas */
        .fasilitas {
            margin-top: 20px;
        }

        .fasilitas h2 {
            font-size: 22px;
            margin-bottom: 18px;
        }

        .cards {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
        }

        .card {
            width: 130px;
            background: #07BCB3;
            padding: 14px;
            border-radius: 12px;
            text-align: center;
        }

        .card img {
            width: 90px;
            height: 105px;
            object-fit: cover;
            border-radius: 10px;
        }

        .card p {
            margin-top: 10px;
            font-size: 13px;
            font-weight: bold;
        }

        /* Tampilan HP */
        @media (max-width: 600px) {
            .navbar {
                height: auto;
                padding: 15px;
                flex-wrap: wrap;
            }

            .navbar h1 {
                font-size: 20px;
            }

            .navbar a {
                padding: 8px;
                font-size: 12px;
            }

            .content {
                padding: 15px;
            }

            .intro {
                flex-direction: column;
                gap: 15px;
            }

            .intro img {
                width: 100%;
            }

            .cards {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">P</div>
        <h1>PPLG</h1>

        <a href="#" class="active">Dashboard</a>
        <a href="#">Data Guru</a>
        <a href="#">About</a>
    </div>

    <!-- Konten Utama -->
    <div class="content">

        <div class="intro">
            <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=500">

            <p>
                Pengembangan Perangkat Lunak dan Gim (PPLG)
                adalah jurusan di Sekolah Menengah Kejuruan (SMK)
                yang merupakan perubahan nama dari Rekayasa
                Perangkat Lunak (RPL). Jurusan ini fokus pada
                pembuatan, pemeliharaan, pengelolaan kualitas,
                dan pengembangan perangkat lunak, aplikasi,
                situs web, serta gim.
            </p>
        </div>

        <!-- Fasilitas Jurusan -->
        <div class="fasilitas">
            <h2>Fasilitas Jurusan</h2>

            <div class="cards">

                <div class="card">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=300">
                    <p>Lab Komputer</p>
                </div>

                <div class="card">
                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=300">
                    <p>Ruang Pembelajaran</p>
                </div>

                <div class="card">
                    <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=300">
                    <p>Lab Jaringan</p>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>