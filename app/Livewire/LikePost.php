<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LikePost extends Component
{
    public $post;
    public $isLiked;
    public $likes;

    public function mount($post){
        $this->isLiked = $post->checkLike(Auth::user());
        $this->likes = $post->likes->count();
    }

    public function like()
    {
        if($this->post->checkLike(Auth::user())){
            $this->post->likes()->where('post_id', $this->post->id)->delete(); //del usuario traes todos los likes y de ahi filtras por el id del post y lo borras
            $this->isLiked = false;
            $this->likes--;
        }else{
            $this->post->likes()->create([
                'user_id' => Auth::user()->id,
            ]);
        $this->isLiked = true;
        $this->likes++;
        return back();
        }
    }
    public function render()
    {
        return view('livewire.like-post');
    }
}
