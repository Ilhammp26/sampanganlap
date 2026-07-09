<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $email, $password;

    public function render()
    {
        $title['title'] = 'MITRA | Login';
        return view('livewire.auth.login')->layoutData($title);
    }

    public function login(){
        $this->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        //dd($this->email, $this->password); 

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->regenerate(); // Tambahkan ini untuk menyegarkan session keamanan
            
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->route('dashboard');
            }
            return redirect()->route('beranda');
        }
        
        session()->flash('error', 'Email atau password salah.');
        }
}
