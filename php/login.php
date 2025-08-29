<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Formdan gelen veriler
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    // Kullanıcı adı ve sifre kontrolü
    if ($email == "mariam.gasanova@ogr.sakarya.edu.tr" && $password == "b231210567") {
        $username = explode('@', $email)[0];

        // Basarılı giris icin hos geldin sayfası
        echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta http-equiv='X-UA-Compatible' content='IE=edge'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Hoşgeldiniz</title>
            <link rel='stylesheet' href='https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css'>
            <link href='https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&family=Poppins:wght@400;600;700&family=Roboto:wght@400;500&display=swap' rel='stylesheet'>
            <style>
                body {
                    background-color: #121212;
                    color: #E0E0E0;
                    font-family: 'Roboto', sans-serif;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                    text-align: center;
                }
                .welcome-container {
                    padding: 40px;
                    border-radius: 15px;
                    background-color: #1E1E1E;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
                    animation: fadeIn 1s ease-out;
                }
                .welcome-container h1 {
                    font-family: 'Montserrat', sans-serif;
                    font-weight: 700;
                    color: #BB86FC;
                    font-size: 3em;
                    margin-bottom: 20px;
                }
                .welcome-container p {
                    font-size: 1.2em;
                    color: #B0B0B0;
                }
                @keyframes fadeIn {
                    from { opacity: 0; transform: scale(0.9); }
                    to { opacity: 1; transform: scale(1); }
                }
            </style>
            <script>
                setTimeout(function(){
                    window.location.href = '../index1.html';
                }, 5000);
            </script>
        </head>
        <body>
            <div class='welcome-container'>
                <h1>Hoşgeldiniz, $username!</h1>
                <p>5 saniye sonra anasayfaya yönlendirileceksiniz.</p>
            </div>
        </body>
        </html>
        ";
    } else {
        // Giris basarısızsa hata mesajı
        echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta http-equiv='X-UA-Compatible' content='IE=edge'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Giriş Başarısız</title>
            <link rel='stylesheet' href='https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css'>
            <link href='https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&family=Poppins:wght@400;600;700&family=Roboto:wght@400;500&display=swap' rel='stylesheet'>
            <style>
                body {
                    background-color: #121212;
                    color: #E0E0E0;
                    font-family: 'Roboto', sans-serif;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                    text-align: center;
                }
                .error-container {
                    padding: 40px;
                    border-radius: 15px;
                    background-color: #1E1E1E;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
                    animation: fadeIn 1s ease-out;
                }
                .error-container h1 {
                    font-family: 'Montserrat', sans-serif;
                    font-weight: 700;
                    color: #CF6679;
                    font-size: 3em;
                    margin-bottom: 20px;
                }
                .error-container p {
                    font-size: 1.2em;
                    color: #B0B0B0;
                }
                @keyframes fadeIn {
                    from { opacity: 0; transform: scale(0.9); }
                    to { opacity: 1; transform: scale(1); }
                }
            </style>
            <script>
                setTimeout(function(){
                    window.history.back();
                }, 5000);
            </script>
        </head>
        <body>
            <div class='error-container'>
                <h1>Giriş Başarısız!</h1>
                <p>Geçersiz e-posta veya şifre. 5 saniye sonra geri döneceksiniz.</p>
            </div>
        </body>
        </html>
        ";
    }
} else {
    echo "Lütfen formu gönderin.";
}
?>