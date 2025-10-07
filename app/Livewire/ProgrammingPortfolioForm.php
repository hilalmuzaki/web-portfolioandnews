<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ProgrammingPortfolio;
use App\Models\ppProjectType;
use App\Models\ppCategory;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class ProgrammingPortfolioForm extends Component
{
    use WithFileUploads;

    public $title;
    public $pp_project_types_id = 1;
    public $pp_categories_id = 1;
    public $thumbnail;
    public $description;

    protected function rules()
    {
        return [
            'title' => 'required|string',
            'pp_project_types_id' => 'required',
            'pp_categories_id' => 'required',
            'thumbnail' => 'required|image',
            'description' => 'required|string',
        ];
    }

    public function save()
    {
        $validatedData = $this->validate();

        $thumbnailPath = $this->thumbnail->store('thumbnails', 'public');
        $validatedData['thumbnail'] = $thumbnailPath;

        $validatedData['slug'] = Str::slug($this->title);
        $validatedData['user_id'] = Auth::id();

        $validatedData['description'] = clean($this->description);

        ProgrammingPortfolio::create($validatedData);

        session()->flash('message', 'Programming Portfolio is uploaded');
        return $this->redirectRoute('portfolio.index', navigate: true);
    }

    public function render()
    {
        $ppProjectType = ppProjectType::oldest()->get();
        $ppCategory = ppCategory::oldest()->get();

        return view('livewire.programming-portfolio-form', [
            'ppProjectType' => $ppProjectType,
            'ppCategory' => $ppCategory
        ]);
    }
}
