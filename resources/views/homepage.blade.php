<x-layout>



    <div class="container vh-100">   
        {{-- <div class="row">
            <div class="col-12 col md-8 d-flex justify-content-center align-items-center">
                <h1 class="fw-bold">HOMEPAGE</h1>
            </div>
        </div> --}}

        <div class="row justify-content-center align-items-center">
            <div class="col-12 ">
                <x-flash-messages/>
            </div>
            <livewire:article-index/>
        </div>





    </div>


</x-layout>
