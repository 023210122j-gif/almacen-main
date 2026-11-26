<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

new class extends Component {
    public $email = '';
    public $password = '';

    public function ingresar()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $clave = 'login:' . $this->email;

        if (RateLimiter::tooManyAttempts($clave, 5)) {
            $this->addError('email', 'Demasiados intentos. Espera ' . RateLimiter::availableIn($clave) . ' segundos.');
            return;
        }

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            RateLimiter::clear($clave);
            session()->regenerate();
            return redirect('/productos');
        }

        RateLimiter::hit($clave, 60);
        $this->addError('email', 'Correo o contraseña incorrectos.');
    }
};
?>

<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow">
    <h2 class="text-xl font-bold mb-4 text-center">Iniciar Sesión</h2>

    <div class="space-y-4">
        <div>
            <input type="email" wire:model="email" placeholder="Correo" class="w-full border p-2 rounded">
            @error('email') 
                <span class="text-red-600 text-sm">{{ $message }}</span> 
            @enderror
        </div>

        <div>
            <input type="password" wire:model="password" placeholder="Contraseña" class="w-full border p-2 rounded">
            @error('password') 
                <span class="text-red-600 text-sm">{{ $message }}</span> 
            @enderror
        </div>

        <button type="button" wire:click="ingresar" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
            Ingresar
        </button>
    </div>
</div>
