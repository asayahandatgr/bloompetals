<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteButton extends Component
{
    public int $flowerId;
    public bool $isFavorite = false;

    public function mount(int $flowerId)
    {
        $this->flowerId = $flowerId;

        if (Auth::check()) {
            $this->isFavorite = Favorite::where('user_id', Auth::id())
                ->where('flower_id', $this->flowerId)
                ->exists();
        }
    }

    public function toggle()
    {
        if (!Auth::check()) return redirect()->route('login');

        $fav = Favorite::where('user_id', Auth::id())
            ->where('flower_id', $this->flowerId)
            ->first();

        if ($fav) {
            $fav->delete();
            $this->isFavorite = false;
        } else {
            Favorite::create([
                'user_id' => Auth::id(),
                'flower_id' => $this->flowerId,
            ]);
            $this->isFavorite = true;
        }
    }

    public function render()
    {
        return view('livewire.favorite-button', [
            'isFavorite' => $this->isFavorite
        ]);
    }
}
