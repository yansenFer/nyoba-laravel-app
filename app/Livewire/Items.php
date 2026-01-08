<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;


class Items extends Component
{
    use WithPagination;
    public $active;
    public $q;
    public $confirmingItemDeletion = false;
    public $confirmingItemAdd = false;
    public $editItem = false;
    public $id;
    public $name;
    public $price;
    public $status;

    protected $queryString = [
        'active' => ['except' => false],
        'q' => ['except' => ''],
    ];

   protected $rules = [
        'name' => 'required|string|min:4',
        'price' => 'required|numeric|between:1,1000000',
        'status' => 'required|string'
    ];

    public function render()
    {
        $items = Item::where('user_id', Auth::id())
            ->when($this->q, function ($query) {
            return $query->where(function ($query) {
                $query->where('name', 'like', '%' . $this->q . '%')
                    ->orWhere('description', 'like', '%' . $this->q . '%');
            });
            })
            ->when($this->active, function ($query) {
            return $query->active();
            })
            ->orderByDesc('created_at');

            $items = $items->paginate(10);

        return view('livewire.items', [
            'items' => $items,
            ]
        );
    }

   public function updatedActive()
    {
        $this->resetPage();
    }

    public function updatedQ()
    {
        $this->resetPage();
    }

    public function confirmItemDeletion($id)
    {
        $this->confirmingItemDeletion = $id;
    }

    public function deleteItem(Item $item)
    {
        $item->delete();
        $this->confirmingItemDeletion = false;
    }

    public function confirmItemAdd()
    {
        $this->confirmingItemAdd = true;
    }

    public function saveItem()
    {
        $this->validate();

        if(isset($this->editItem)) {
            Item::where('id', $this->id)->update([
                'name'   => $this->name,
                'price'  => $this->price,
                'status' => $this->status,
            ]);
            $this->editItem = false;
            $this->confirmingItemAdd = false;
        } else {
            Item::create([
                'user_id' => Auth::id(),
                'name' => $this->name,
                'price' => $this->price,
                'status' => $this->status,
            ]);

            $this->confirmingItemAdd = false;
            $this->reset(['name', 'price', 'status']);
        }

    }

    public function confirmItemEdit($id)
    {
        $item = Item::findOrFail($id);
        $this->id = $item->id;
        $this->name = $item->name;
        $this->price = $item->price;
        $this->status = $item->status;
        $this->editItem = true;
        $this->confirmingItemAdd = true;
    }
}
