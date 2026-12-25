<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Akun CBT Project</title>
</head>
<body>
    <div style="padding: 10px;">
        <div style="font-family: `Segoe UI`, Tahoma, Geneva, Verdana, sans-serif; font-size: 20px; color: #1C3FAA; font-weight: bold;">
        CBT Project
        </div>
        <small style="color: #000;">Computer Base Test | by itparanoid Project </small>
        <p style="font-family: `Segoe UI`, Tahoma, Geneva, Verdana, sans-serif; color: #000;">
            Halo <?= e($details['nama']) ?>, Admin telah menambahkan kamu kedalam aplikasi CBT Project, berikut merupakan informasi akunmu :
        </p>
        <table style="font-family: `Segoe UI`, Tahoma, Geneva, Verdana, sans-serif; color: #000;">
            <tr>
                <td>Email</td>
                <td> : <?= e($details['email']) ?></td>
            </tr>
            <tr>
                <td>Password</td>
                <td> : <?= e($details['password']) ?></td>
            </tr>
        </table>
        <p style="font-family: `Segoe UI`, Tahoma, Geneva, Verdana, sans-serif; color: #000;">
            silahkan login untuk masuk kedalam aplikasi menggunakan informasi akun di atas.
        </p>
        <a href="<?= e(url('/')) ?>" style="display: inline-block; width: 100px; height: 30px; background: #1C3FAA; color: #fff; text-decoration: none; border-radius: 5px; text-align: center; line-height: 30px; font-family: `Segoe UI`, Tahoma, Geneva, Verdana, sans-serif;">
            Login
        </a>
    </div> 
</body>
</html>