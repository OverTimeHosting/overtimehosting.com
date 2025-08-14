<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Onboarding extends Component
{
    public $step = 1;

    // User data fields
    public $name, $email, $email_confirmation, $password, $password_confirmation, $phone_number;
    public $country, $city, $address;

    public function render()
    {
        return view('livewire.onboarding');
    }

    // Navigate to the next step
    public function nextStep()
    {
        $this->validateStep();
        $this->step++;
    }

    // Navigate to the previous step
    public function previousStep()
    {
        $this->step--;
    }

    // Validate the fields for each step
    protected function validateStep()
    {
        if ($this->step == 2) {
            $this->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|confirmed|unique:users,email',
                'password' => 'required|min:8|confirmed',
                'phone_number' => 'required|string|max:15',
                'country' => 'required|string|max:100',
                'city' => 'required|string|max:100',
                'address' => 'required|string',
            ]);
        }
    }

    public function register()
    {
        $this->validateStep();

        // Create the user in the `users` table
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'phone_number' => $this->phone_number,
            'country' => $this->country,
            'city' => $this->city,
            'address' => $this->address,
        ]);

        // Send email verification notification
        $user->sendEmailVerificationNotification();

        // Log in the user
        Auth::login($user);

        // Move to the final step (Thank You Screen)
        $this->step++;
    }
}
