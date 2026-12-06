<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class Profile extends Component
{
    use WithFileUploads;
    public $name;
    public $email;
    public $phone;
    public $address;
    public $photo;
    public $current_password;
    public $password;
    public $password_confirmation;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'photo' => 'nullable|image|max:2048',
        ];
    }

    protected $messages = [
        'name.required' => 'Имя обязательно',
        'email.required' => 'Email обязателен',
        'email.email' => 'Некорректный email',
        'email.unique' => 'Этот email уже занят',
        'photo.image' => 'Файл должен быть картинкой',
        'photo.max' => 'Максимальный размер — 2 МБ',
    ];

    public function mount()
    {
        $this->name = auth()->user()->name;
        $this->email = auth()->user()->email;
        $this->phone = auth()->user()->phone;
        $this->address = auth()->user()->address;
    }

    public function update() 
    {
        $this->validate();

        $user = auth()->user();

        $user->name = $this->name;
        $user->email = $this->email;
        $user->phone = $this->phone;
        $user->address = $this->address;

        if ($this->photo) {
            $user->avatar = $this->photo->store('avatars', 'public');
        }

        $user->save();

        Log::info('Профиль обновлён', [
            'user_id' => auth()->id(),
            'changed' => array_keys($user->getChanges()),
        ]);

        session()->flash('success', 'Профиль обновлён');
    }

    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($this->current_password, auth()->user()->password)) {
            $this->addError('current_password', 'Текущий пароль неверный');
            return;
        }

        auth()->user()->update([
            'password' => Hash::make($this->password),
        ]);

        $this->reset(['current_password', 'password', 'password_confirmation']);

        Log::info('Пароль изменён', [
            'user_id' => auth()->id(),
        ]);

        session()->flash('password_success', 'Пароль обновлён');

    }

    public function render()
    {
        $orders = auth()->user()->orders()->latest()->limit(5)->get();
        return view('livewire.profile', compact('orders'));
    }
}
