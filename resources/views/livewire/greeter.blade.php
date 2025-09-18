<div>
    <div>
        Hello, {{$name}}
    </div>

    <div class="mt-2">
        <button
            class="text-white font-medium rounded-md px-4 py-2 bg-blue-500"
            style="background-color:blue;"
            wire:click="changeName('Syed')"
        >
            Greet
        </button>
    </div>

</div>
