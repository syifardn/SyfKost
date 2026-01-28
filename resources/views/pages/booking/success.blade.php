@extends('layouts.app')

@section('content')
    <div id="Background" class="absolute top-0 w-full h-[430px] rounded-b-[75px] bg-[linear-gradient(180deg,#F2F9E6_0%,#D2EDE4_100%)]"></div>
    <div class="relative flex flex-col gap-7.5 my-15 px-5">
        <h1 class="font-bold text-[30px] leading-11 text-center">Booking Successful<br>Congratulations!</h1>
        <div id="Header" class="relative flex items-center justify-between gap-2">
            <div class="flex flex-col w-full rounded-[30px] border border-[#F1F2F6] p-4 gap-4 bg-white">
                <div class="flex gap-4">
                    <div class="flex w-30 h-33 shrink-0 rounded-[30px] bg-[#D9D9D9] overflow-hidden">
                        <img src="{{ url('storage/private/' . $transaction->boardingHouse->thumbnail) }}" class="w-full h-full object-cover" alt="icon">
                    </div>
                    <div class="flex flex-col gap-3 w-full">
                        <p class="font-semibold text-lg leading-[27px] line-clamp-2 min-h-[54px]">
                            {{ $transaction->boardingHouse->name }}
                        </p>
                        <hr class="border-[#F1F2F6]">
                        <div class="flex items-center gap-1.5">
                            <img src="{{ asset('assets/images/icons/location.svg') }}" class="w-5 h-5 flex shrink-0" alt="icon">
                            <p class="text-sm text-ngekos-grey">Kota {{ $transaction->boardingHouse->city->name }}</p>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <img src="{{ asset('assets/images/icons/profile-2user.svg') }}" class="w-5 h-5 flex shrink-0" alt="icon">
                            <p class="text-sm text-ngekos-grey">In {{ $transaction->boardingHouse->category->name }}</p>
                        </div>
                    </div>
                </div>
                <hr class="border-[#F1F2F6]">
                <div class="flex gap-4">
                    <div class="flex w-30 h-34.5 shrink-0 rounded-[30px] bg-[#D9D9D9] overflow-hidden">
                        <img src="{{ url('storage/private/' . ($transaction->room->roomImages->first()->image ?? '')) }}" class="w-full h-full object-cover" alt="icon">
                    </div>
                    <div class="flex flex-col gap-3 w-full">
                        <p class="font-semibold text-lg leading-[27px]">{{ $transaction->room->name }}</p>
                        <hr class="border-[#F1F2F6]">
                        <div class="flex items-center gap-1.5">
                            <img src="{{ asset('assets/images/icons/profile-2user.svg') }}" class="w-5 h-5 flex shrink-0" alt="icon">
                            <p class="text-sm text-ngekos-grey">{{ $transaction->room->capacity }} People</p>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <img src="{{ asset('assets/images/icons/3dcube.svg') }}" class="w-5 h-5 flex shrink-0" alt="icon">
                            <p class="text-sm text-ngekos-grey">{{ $transaction->room->square_feet }} sqft flat</p>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <img src="{{ asset('assets/images/icons/calendar.svg') }}" class="w-5 h-5 flex shrink-0" alt="icon">
                            <p class="text-sm text-ngekos-grey">
                                 {{ \Carbon\Carbon::parse($transaction['start_date'])->isoFormat('D MMMM Y') }} - {{ \Carbon\Carbon::parse($transaction['start_date'])->addMonths((int)$transaction['duration'])->isoFormat('D MMMM Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-col gap-4.5">
            <p class="font-semibold">Your Booking ID</p>
            <div class="flex items-center rounded-full p-[14px_20px] gap-3 bg-[#F5F6F8]">
            <img src="{{ asset('assets/images/icons/note-favorite-green.svg') }}" class="w-5 h-5 flex shrink-0" alt="icon">
                <p class="font-semibold">{{ $transaction->code }}</p>
            </div>
        </div>
        <div class="flex flex-col gap-3.5">
            <a href="{{ route('home') }}" class="w-full rounded-full p-[14px_20px] text-center font-bold text-white bg-ngekos-orange">Explore Other Kos</a>
            <a href="{{ route('check-booking') }}" class="w-full rounded-full p-[14px_20px] text-center font-bold text-white bg-ngekos-black">View My Booking</a>
        </div>
    </div>
@endsection