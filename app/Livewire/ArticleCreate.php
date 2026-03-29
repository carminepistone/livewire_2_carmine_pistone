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

    public function articleStore(){

        $this->user_id = Auth::user()->id;
        if($this->img){
            $this->validate(['img'=>'image']);
        }else{
            $this->validate();
        }

        Article::create([
            'title'   => $this->title,
            'body'    => $this->body,
            'user_id' => Auth::user()->id,
            'img'     => $this->img ? $this->img->store('img', 'public') : null
        ]);


        return redirect()->route('homepage')->with('successMessage','Articolo creato!');
    }


     


    public function render()
    {
        return view('livewire.article-create');
    }
}
