<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Article;

class ArticleEdit extends Component
{


    use WithFileUploads;
    public $article;
    public $title;
    public $body;
    public $img;
    public $old_img;


    public function articleUpdate()
    {
       $this->article->update([
        'title'=>$this->title,
        'body'=>$this->body,

       ]);

        if($this->img){
            $this->article->update([
                'img'=>$this->img->store('public/img'),
            ]);

            if($this->old_img){
              Storage::delete($this->old_img);
        }
        $this->reset('img');

    }

    return redirect()->route('homepage')->with('successMessage', 'Articolo aggiornato!');


    }


    public function mount(){
        $this->title = $this->article->title;
        $this->body = $this->article->body;
        $this->old_img = $this->article->img;
    }



    public function render()
    {
        return view('livewire.article-edit');
    }
}
