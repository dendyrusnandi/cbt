<?php

class AuthController
{
    public function index()
    {
        if (session('role') === 1) {
            return redirect('/admin');
        }
        if (session('role') === 2) {
            return redirect('/guru');
        }
        if (session('role') === 3) {
            return redirect('/siswa');
        }

        return view('auth.login', [
            'title' => 'Login Form',
            'admin' => Admin::all(),
        ]);
    }

    public function fitur()
    {
        return view('auth.fitur', [
            'title' => 'Fitur Lengkap — Computer Based Test',
        ]);
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = (string) $request->input('password');

        $admin = Admin::firstWhere('email', $email);
        if ($admin) {
            if (Hash::check($password, $admin->password)) {
                session()->put('id', (int) $admin->id);
                session()->put('email', $admin->email);
                session()->put('role', 1);
                return redirect('/admin')->with('pesan', swal_msg('Berhasil!', 'login berhasil', 'success'));
            }
            return redirect('/')->with('pesan', swal_msg('Login Failed!', 'Password salah', 'error'));
        }

        $guru = Guru::firstWhere('email', $email);
        if ($guru) {
            if ((int) $guru->is_active === 0) {
                return redirect('/')->with('pesan', swal_msg('Login Failed!', 'akun tidak aktif', 'error'));
            }
            if (Hash::check($password, $guru->password)) {
                session()->put('id', (int) $guru->id);
                session()->put('email', $guru->email);
                session()->put('nama_guru', $guru->nama_guru);
                session()->put('role', 2);
                return redirect('/guru')->with('pesan', swal_msg('Berhasil!', 'login berhasil', 'success'));
            }
            return redirect('/')->with('pesan', swal_msg('Login Failed!', 'Password salah', 'error'));
        }

        $siswa = Siswa::firstWhere('email', $email);
        if ($siswa) {
            if ((int) $siswa->is_active === 0) {
                return redirect('/')->with('pesan', swal_msg('Login Failed!', 'akun tidak aktif', 'error'));
            }
            if (Hash::check($password, $siswa->password)) {
                session()->put('id', (int) $siswa->id);
                session()->put('email', $siswa->email);
                session()->put('role', 3);
                return redirect('/siswa')->with('pesan', swal_msg('Berhasil!', 'login berhasil', 'success'));
            }
            return redirect('/')->with('pesan', swal_msg('Login Failed!', 'Password salah', 'error'));
        }

        return redirect('/')->with('pesan', swal_msg('Login Failed!', 'Akun tidak ditemukan', 'error'));
    }

    public function install()
    {
        if (Admin::all()->count() != 0) {
            return redirect('/')->with('pesan', swal_msg('Error!', 'Akun admin sudah dibuat', 'error'));
        }

        return view('auth.install', [
            'title' => 'Installasi Admin',
        ]);
    }

    public function install_(Request $request)
    {
        $validate = $request->validate([
            'nama_admin' => 'required',
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $validate['password'] = Hash::make($validate['password']);
        Admin::create($validate);

        return redirect('/')->with('pesan', swal_msg('Berhasil!', 'Akun admin berhasil dibuat', 'success'));
    }

    public function register()
    {
        if (Admin::all()->count() == 0) {
            return redirect('/');
        }

        return view('auth.register', [
            'title' => 'Daftar Akun CBT Project',
            'kelas' => Kelas::all(),
        ]);
    }

    public function register_(Request $request)
    {
        if ($request->input('saya_siswa')) {
            $request->validate(['email' => 'unique:admins']);
            $request->validate(['email' => 'unique:guru']);
            $validate = $request->validate([
                'nis' => 'required|unique:siswa',
                'nama' => 'required',
                'gender' => 'required',
                'kelas_id' => 'required',
                'email' => 'required|email|unique:siswa',
                'password' => 'required',
            ]);

            $tokenStr = Str::random(40);
            Siswa::create([
                'nis' => $validate['nis'],
                'nama_siswa' => $validate['nama'],
                'gender' => $validate['gender'],
                'kelas_id' => $validate['kelas_id'],
                'email' => $validate['email'],
                'password' => Hash::make($validate['password']),
            ]);
            Token::create([
                'token' => $tokenStr,
                'email' => $validate['email'],
                'key' => 'aktivasi',
                'role' => 3,
            ]);
            MailHelper::send($validate['email'], 'Verifikasi Akun', 'Aktivasi: ' . url('/aktivasi/' . $tokenStr));

            return redirect('/')->with('pesan', swal_msg('Berhasil!', 'silahkan buka email untuk aktivasi akunmu', 'success'));
        }

        $request->validate(['email' => 'unique:admins']);
        $request->validate(['email' => 'unique:siswa']);
        $validate = $request->validate([
            'nama' => 'required',
            'gender' => 'required',
            'email' => 'required|email|unique:guru',
            'password' => 'required',
        ]);

        $tokenStr = Str::random(40);
        Guru::create([
            'nama_guru' => $validate['nama'],
            'gender' => $validate['gender'],
            'email' => $validate['email'],
            'password' => Hash::make($validate['password']),
        ]);
        Token::create([
            'token' => $tokenStr,
            'email' => $validate['email'],
            'key' => 'aktivasi',
            'role' => 2,
        ]);
        MailHelper::send($validate['email'], 'Verifikasi Akun', 'Aktivasi: ' . url('/aktivasi/' . $tokenStr));

        return redirect('/')->with('pesan', swal_msg('Berhasil!', 'silahkan buka email untuk aktivasi akunmu', 'success'));
    }

    public function aktivasi(Token $token)
    {
        if ($token->created_at && $token->created_at->diffInMinutes() > 60) {
            if ((int) $token->role === 2) {
                Guru::where('email', $token->email)->delete();
            } else {
                Siswa::where('email', $token->email)->delete();
            }
            Token::where('id', $token->id)->delete();
            return redirect('/')->with('pesan', swal_msg('Token Expired!', 'token sudah kadaluarsa, silahkan lakukan daftar ulang', 'warning'));
        }

        if ((int) $token->role === 2) {
            Guru::where('email', $token->email)->update(['is_active' => 1]);
        } else {
            Siswa::where('email', $token->email)->update(['is_active' => 1]);
        }

        Token::where('id', $token->id)->delete();
        return redirect('/')->with('pesan', swal_msg('Success!', 'Akun sudah aktif, silahkan login', 'success'));
    }

    public function recovery()
    {
        if (Admin::all()->count() == 0) {
            return redirect('/')->with('pesan', swal_msg('Error!', 'Akun admin belum dibuat', 'error'));
        }

        return view('auth.recovery', [
            'title' => 'Lupa Password',
        ]);
    }

    public function recovery_(Request $request)
    {
        $email = $request->input('email');
        $user = Admin::firstWhere('email', $email)
            ?? Guru::firstWhere('email', $email)
            ?? Siswa::firstWhere('email', $email);

        if ($user === null) {
            return redirect('/recovery')->with('pesan', swal_msg('Error!', 'email tidak ditemukan, silahkan coba lagi', 'error'));
        }

        $tokenStr = Str::random(40);
        Token::create([
            'token' => $tokenStr,
            'email' => $email,
            'key' => 'password',
            'role' => $user->role,
        ]);
        MailHelper::send($email, 'Lupa Password', 'Reset password: ' . url('/change_password/' . $tokenStr));

        return redirect('/')->with('pesan', swal_msg('Berhasil!', 'silahkan buka email untuk validasi lupa password', 'success'));
    }

    public function change_password(Token $token)
    {
        if ($token->created_at && $token->created_at->diffInMinutes() > 60) {
            Token::where('id', $token->id)->delete();
            return redirect('/')->with('pesan', swal_msg('Token Expired!', 'token sudah kadaluarsa, silahkan ulangi proses', 'warning'));
        }

        return view('auth.change-password', [
            'token' => $token,
        ]);
    }

    public function change_password_(Token $token, Request $request)
    {
        $password = bcrypt((string) $request->password);
        if ((int) $token->role === 1) {
            Admin::where('email', $token->email)->update(['password' => $password]);
        } elseif ((int) $token->role === 2) {
            Guru::where('email', $token->email)->update(['password' => $password]);
        } elseif ((int) $token->role === 3) {
            Siswa::where('email', $token->email)->update(['password' => $password]);
        }
        Token::where('id', $token->id)->delete();

        return redirect('/')->with('pesan', swal_msg('Berhasil!', 'password telah di ubah, silahkan login', 'success'));
    }

    public function logout()
    {
        session()->remove('id');
        session()->remove('email');
        session()->remove('role');
        session()->remove('nama_guru');

        return redirect('/')->with('pesan', swal_msg('Berhasil!', 'Anda telah logout', 'success'));
    }
}
