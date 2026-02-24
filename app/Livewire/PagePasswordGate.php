<?php

namespace App\Livewire;

use App\Models\Page;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class PagePasswordGate extends Component
{
    public Page $page;
    public string $password = '';
    public string $error = '';
    public bool $unlocked = false;

    public function mount(Page $page): void
    {
        $this->page = $page;

        $sessionKey = "page_unlocked_{$this->page->id}";
        if (session($sessionKey)) {
            $this->unlocked = true;
        }
    }

    public function submitPassword(): void
    {
        if (Hash::check($this->password, $this->page->password)) {
            session(["page_unlocked_{$this->page->id}" => true]);
            $this->unlocked = true;
            $this->error = '';
        } else {
            $this->error = 'The password is incorrect.';
            $this->password = '';
        }
    }

    public function render()
    {
        return view('livewire.page-password-gate');
    }
}
