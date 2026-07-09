<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Register extends Component
{
    public $name;
    public $email;
    public $phone;
    public $role;
    public $password;
    public $password_confirmation;

    public function render(){
        $title['title'] = 'MITRA | Register';
        return view('livewire.auth.register')->layoutData($title);
    }

    public function register(){
        // $validated = $this->validate();
        // dd('Livewire berjalan');
        $this->validate([
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => ['required','digits_between:10,15',
                        'regex:/^(08|628)[0-9]+$/'],
            'password' => 'required|string|min:8|confirmed'
            ],[
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.string' => 'Nama lengkap harus berupa teks.',
            'name.min' => 'Nama lengkap minimal 3 karakter.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Nomor WhatsApp harus diawali 08 atau 628.',
            'phone.digits_between' => 'Nomor WhatsApp harus 10–15 digit.',
            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.'
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => 'user',
            'password' => Hash::make($this->password),
        ]);

        session()->flash(
            'success',
            'Registrasi berhasil. Silahkan login!'
        );
        return redirect()->route('login');
    }    
}