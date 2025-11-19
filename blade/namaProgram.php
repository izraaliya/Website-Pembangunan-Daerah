<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APRIDA</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Raleway:wght@300&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Raleway', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }

        .header {
            background: linear-gradient(135deg, #003366, #006699); /* Gradasi biru matang */
            color: white;
            text-align: center;
            padding: 40px 20px;
            border-bottom: 3px solid #004080; /* Garis bawah biru tua */
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            size: 100%;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            width: 200%;
            height: 100%;
            background: rgba(255, 255, 255, 0.15); /* Overlay putih transparan */
            transform: translateX(-50%) rotate(-10deg);
            z-index: 1;
        }

        .header h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 2.5rem;
            margin: 0;
            z-index: 2;
            position: relative;
            font-weight: 700;
        }

        .header span {
            display: block;
            font-size: 1.1rem;
            margin-top: 10px;
            font-weight: 300;
            z-index: 2;
            position: relative;
        }

        .header h3, .header span {
            color: #fff;
        }
    </style>
</head>
<body>
    <header class="header">
        <h3>SISTEM PENDUKUNG KEPUTUSAN <br/>PRIORITAS PEMBANGUNAN DESA RENGEL</h3>
        <span>Menilai dan Memprioritaskan Pembangunan dengan Akurat dan Efisien</span>
    </header>
</body>
</html>
