<div class="flex flex-col px-3 py-5 gap-5">
    <span class="font-bold text-xl flex justify-between">
        items
        <x-button wire:click="confirmItemAdd">Add Item</x-button>
    </span>
    <div class="flex w-full justify-between">
        <div>
            <input wire:model.live="q" type="search" placeholder="Search items..." class="shadow border rounded w-full py-2 px-3" />
        </div>
        <div class="mr-2 ">
            <input type="checkbox" class="mr-2 leading-tight" wire:model.live="active" />Available Only?
        </div>
    </div>
    <table class="table-auto w-full">
        <thead>
            <tr>
                <th class="px-4 py-2">
                    <span class="flex items-center">ID</span>
                </th>
                <th class="px-4 py-2">
                    <span class="flex items-center">Name</span>
                </th>
                <th class="px-4 py-2">
                    <span class="flex items-center">Price</span>
                </th>
                <th class="px-4 py-2">
                    <span class="flex items-center">Status</span>
                </th>
                <th class="px-4 py-2">
                    <span class="flex items-center">Actions</span>
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td class='border px-4 py-2'>{{ $item->id }}</td>
                    <td class='border px-4 py-2'>{{ $item->name }}</td>
                    <td class='border px-4 py-2'>{{ $item->price }}</td>
                    <td class='border px-4 py-2'>{{ $item->status}}</td>
                    <td class='border px-4 py-2'>
                        @if($item->status === 'available')
                        <x-button wire:click="confirmItemEdit({{ $item->id }})" class="bg-yellow-600">
                            Edit
                        </x-button>
                        <x-danger-button class="ms-3" wire:click="confirmItemDeletion({{ $item->id }})" wire:loading.attr="disabled">
                            Delete
                        </x-danger-button>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class='mt-5'>
        {{ $items->links() }}
    </div>

    {{-- modal confirm delete --}}
    <x-dialog-modal wire:model.live="confirmingItemDeletion">
        <x-slot name="title">
            {{ __('Delete Item') }}
        </x-slot>

        <x-slot name="content">
            {{ __('Are you sure you want to delete your item?') }}
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('confirmingItemDeletion', false)" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-danger-button class="ms-3" wire:click="deleteItem({{ $confirmingItemDeletion }})" wire:loading.attr="disabled">
                {{ __('Delete') }}
            </x-danger-button>
        </x-slot>
    </x-dialog-modal>


    {{-- modal confirm add --}}
    <x-dialog-modal wire:model.live="confirmingItemAdd">
        <x-slot name="title">
            {{ isset($this->editItem) ? 'Edit Item' : "Add Item"}}
        </x-slot>

        <x-slot name="content">
            {{-- form input --}}
            <div class="flex flex-col gap-5">
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="name" value="{{ __('Name') }}" />
                    <x-input id="name" type="text" class="mt-1 block w-full" wire:model="name" />
                    <x-input-error for="name" class="mt-2" />
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="price" value="{{ __('Price') }}" />
                    <x-input id="price" type="text" class="mt-1 block w-full" wire:model="price" />
                    <x-input-error for="price" class="mt-2" />
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="status" value="{{ __('Status') }}" />
                    <select id="status" class="mt-1 block w-full border-gray-300 rounded-md" wire:model="status">
                        <option value="">Select Status</option>
                        <option value="available">Available</option>
                        <option value="unavailable">Unavailable</option>
                    </select>
                    <x-input-error for="status" class="mt-2" />
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('confirmingItemAdd', false)" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-danger-button class="ms-3" wire:click="saveItem()" wire:loading.attr="disabled">
                {{ __('Add') }}
            </x-danger-button>
        </x-slot>
    </x-dialog-modal>
</div>
