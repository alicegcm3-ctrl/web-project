<x-app-layout>

    <x-container>


       <h2 class="text-lg mb-4 text-gray-500">Friends request</h2>


        @foreach ($requests as $user)
           <x-card>

            <div class="flex justify-between">
                {{ $user->name }}

                <form action="{{ route('friends.update', $user) }}" class="px-4 mb-8" method="POST">
                    @csrf
                    @method('PUT')

                    <x-submit-button>Confirm</x-submit-button>
                </form>

            </div>

            
           

        </x-card>

        @endforeach

        <h2 class="text-lg mb-4 text-gray-500">Sent request</h2>


        @foreach ($sent as $user)
           <x-card>
            
            {{ $user->name }}

           
        </x-card>

        @endforeach

        <h2 class="text-lg mb-4 text-gray-500">Friends </h2>


        @foreach ($friends as $user)
           <x-card>
            
            {{ $user->name }}

           
        </x-card>

        @endforeach

    </x-container>

</x-app-layout>
