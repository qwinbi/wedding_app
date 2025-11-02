@extends('layouts.guest')

@section('title', 'About Us')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-50 to-rose-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-rose-800 mb-4">About Our Wedding Services</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Discover the story behind our passion for creating unforgettable wedding experiences
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="prose prose-lg max-w-none">
                <h2 class="text-2xl font-semibold text-rose-700 mb-4">Our Mission</h2>
                <p class="text-gray-700 mb-6">
                    Tujuan website ini adalah menampilkan portfolio fotografi dan layanan wedding planning, 
                    memudahkan calon klien untuk melihat paket, memesan layanan, serta mengirim bukti pembayaran.
                </p>
                
                <h2 class="text-2xl font-semibold text-rose-700 mb-4">About the Developer</h2>
                <div class="bg-rose-50 rounded-lg p-6 border-l-4 border-rose-500">
                    <p class="text-gray-800 font-medium">
                        Dibuat oleh: <span class="text-rose-700">Syarifatul Azkiya Alganjari</span>
                    </p>
                    <p class="text-gray-600 mt-2">
                        NIM: 241011701321
                    </p>
                </div>

                <h2 class="text-2xl font-semibold text-rose-700 mt-8 mb-4">Our Services</h2>
                <div class="grid md:grid-cols-2 gap-6 mt-6">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-rose-100 rounded-full flex items-center justify-center">
                            <span class="text-rose-600">📸</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Wedding Photography</h3>
                            <p class="text-gray-600 text-sm mt-1">Capture your special moments with professional photography</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-rose-100 rounded-full flex items-center justify-center">
                            <span class="text-rose-600">🎨</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Wedding Planning</h3>
                            <p class="text-gray-600 text-sm mt-1">Complete wedding planning services from concept to execution</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-rose-100 rounded-full flex items-center justify-center">
                            <span class="text-rose-600">💒</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Venue Decoration</h3>
                            <p class="text-gray-600 text-sm mt-1">Transform your venue into a dream wedding space</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-rose-100 rounded-full flex items-center justify-center">
                            <span class="text-rose-600">👰</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Bridal Packages</h3>
                            <p class="text-gray-600 text-sm mt-1">Complete bridal preparation and styling services</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('guest.dashboard') }}" 
               class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-rose-600 hover:bg-rose-700 transition duration-200">
                ← Back to Home
            </a>
        </div>
    </div>
</div>
@endsection