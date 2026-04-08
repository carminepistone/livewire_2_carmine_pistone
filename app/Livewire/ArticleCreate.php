<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use App\Models\Article;

class ArticleCreate extends Component
{

    use WithFileUploads;

    public $title;
    public $body;
    public $user_id;
    public $img;


    protected $rules = [
        'title'=>'required',
        'body'=> 'required',
        
    ];

    protected $messages = [
          '*.required'=> 'Il campo :attribute è richiesto'  
    ];

public function articleStore()
{

    $this->validate([
        'title' => 'required',
        'body'  => 'required',
        'img'   => 'nullable|image|max:2048',
    ]);

    $imgPath = null;
    if ($this->img) {
        $imgPath = $this->img->store('img', 'public');
    }

    Article::create([
        'title'   => $this->title,
        'body'    => $this->body,
        'user_id' => Auth::user()->id,
        'img'     => $imgPath,
    ]);

    return redirect()->route('homepage')->with('successMessage', 'Articolo creato!');
}


     


    public function render()
    {
        return view('livewire.article-create');
    }
}
