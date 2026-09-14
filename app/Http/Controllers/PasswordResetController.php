<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    /**
     * Menampilkan halaman permintaan reset password.
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Mengirim tautan reset password ke email pengguna.
     */
    public function sendResetLink(Request $request)
    {
        $data = $request->validate(
            [
                'email' => [
                    'required',
                    'email',
                ],
            ],
            [
                'email.required' =>
                'Email wajib diisi.',

                'email.email' =>
                'Format email tidak valid.',
            ]
        );

        /*
         * Reset mandiri hanya diberikan kepada akun
         * yang terdaftar dan masih berstatus Aktif.
         */
        $user = User::query()
            ->where('email', $data['email'])
            ->where('status', 'Aktif')
            ->first();

        /*
         * Pesan dibuat umum agar informasi akun
         * tidak mudah ditebak oleh pihak lain.
         */
        if (!$user) {
            return back()
                ->with(
                    'status',
                    'Jika email terdaftar dan akun masih aktif, tautan reset password akan dikirim.'
                )
                ->withInput(
                    $request->only('email')
                );
        }

        $status = Password::sendResetLink([
            'email' => $data['email'],
        ]);

        if ($status === Password::ResetLinkSent) {
            return back()
                ->with(
                    'status',
                    'Tautan reset password berhasil dikirim. Silakan periksa email Anda.'
                )
                ->withInput(
                    $request->only('email')
                );
        }

        return back()
            ->withErrors([
                'email' =>
                'Tautan reset password belum dapat dikirim. Silakan coba kembali.',
            ])
            ->withInput(
                $request->only('email')
            );
    }

    /**
     * Menampilkan halaman pembuatan password baru.
     */
    public function showResetPassword(
        Request $request,
        string $token
    ) {
        return view(
            'auth.reset-password',
            [
                'token' => $token,
                'email' => $request->query('email'),
            ]
        );
    }

    /**
     * Menyimpan password baru.
     */
    public function resetPassword(Request $request)
    {
        $data = $request->validate(
            [
                'token' => [
                    'required',
                ],

                'email' => [
                    'required',
                    'email',
                ],

                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed',
                ],
            ],
            [
                'token.required' =>
                'Token reset password tidak tersedia.',

                'email.required' =>
                'Email wajib diisi.',

                'email.email' =>
                'Format email tidak valid.',

                'password.required' =>
                'Password baru wajib diisi.',

                'password.min' =>
                'Password baru minimal 8 karakter.',

                'password.confirmed' =>
                'Konfirmasi password baru tidak sesuai.',
            ]
        );

        $status = Password::reset(
            [
                'email' =>
                $data['email'],

                'password' =>
                $data['password'],

                'password_confirmation' =>
                $request->password_confirmation,

                'token' =>
                $data['token'],
            ],
            function (
                User $user,
                string $password
            ) {
                $user->forceFill([
                    'password' =>
                    Hash::make($password),
                ]);

                $user->setRememberToken(
                    Str::random(60)
                );

                $user->save();

                event(
                    new PasswordReset($user)
                );
            }
        );

        if ($status === Password::PasswordReset) {
            return redirect()
                ->route('login')
                ->with(
                    'status',
                    'Password berhasil diperbarui. Silakan login menggunakan password baru.'
                );
        }

        return back()
            ->withErrors([
                'email' =>
                'Tautan reset password tidak valid atau sudah kedaluwarsa.',
            ])
            ->withInput(
                $request->only('email')
            );
    }
}
