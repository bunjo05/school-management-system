<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Basic page styling for printing */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f4f7fc;
        }

        /* Page layout for the receipt */
        .receipt-wrapper {
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
            padding: 30px;
            border: 1px solid #dcdcdc;
            border-radius: 12px;
            background-color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #3949AB;
            padding-bottom: 10px;
            margin-bottom: 5px;
        }

        /* School logo */
        .logo img {
            width: 150px;
            height: 150px;
            border-radius: 8px;
        }

               /* School information */
        .school-info {
            font-size: 1rem;
            color: #555;
            text-align: right;
            line-height: 1.2;
        }

        .school-info span {
            display: block;
        }

        /* Receipt content */
        .receipt-content {
            margin-top: 10px;
            font-size: 1rem;
            color: #333;
        }

        /* Footer styling */
        .receipt-footer {
            text-align: center;
            margin-top: 40px;
            font-size: 0.9rem;
            color: #777;
        }

        .receipt-footer p {
            margin: 5px 0;
        }

        /* For printing */
        @media print {
            body {
                margin: 0;
                padding: 0;
                background-color: #fff;
            }

            .receipt-wrapper {
                border: none;
                max-width: 100%;
                padding: 10px;
                font-size: 0.9rem;
                box-shadow: none;
            }

            .header {
                display: block;
                text-align: center;
            }

            .header .logo {
                display: inline-block;
                margin-bottom: 10px;
            }



            .school-info {
                text-align: center;
                font-size: 1.1rem;
                line-height: 1.4;
                margin-top: 5px;
            }

            .receipt-footer {
                margin-top: 20px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>

    <div class="receipt-wrapper">
        <div class="header">
            <!-- School logo -->
            <div class="logo">
                <img src="{{ asset('storage/badge.png') }}" alt="School Logo">
            </div>
            <!-- School name and contact info -->
            <div>
                <div class="font-bold text-[25px]">{{ config('app.name') }}</div>
                <div class="school-info">
                    <span>Address: {{ env('APP_ADDRESS') }}</span>
                    <span>Phone: {{ env('APP_PHONE') }}</span>
                    <span>Email: {{ env('APP_EMAIL') }}</span>
                </div>
            </div>
        </div>

        <main class="receipt-content">
            @yield('content')
        </main>

        <div class="receipt-footer">
            <p>@yield('footer')</p>
            <p>&copy; {{date("F Y")}} {{ config('app.name') }}</p>
        </div>
    </div>

</body>
</html>
