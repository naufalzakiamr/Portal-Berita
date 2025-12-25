@extends('layouts.app')

@section('title', 'Login Diperlukan - Portal Berita')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-white to-purple-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <!-- Header -->
        <div class="text-center">
            <div class="mx-auto h-24 w-24 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-full flex items-center justify-center shadow-xl">
                <svg class="h-12 w-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h2 class="mt-6 text-3xl font-black text-gray-900">
                Login Diperlukan
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Anda perlu masuk untuk mengakses Portal Berita
            </p>
        </div>

        <!-- Content -->
        <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 p-8">
            <div class="text-center space-y-6">
                <!-- Icon -->
                <div class="mx-auto h-16 w-16 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center">
                    <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>

                <!-- Message -->
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Akses Terbatas</h3>
                    <p class="text-gray-600 mb-6">
                        Untuk mengakses berita dan fitur lengkap Portal Berita, silakan masuk ke akun Anda terlebih dahulu.
                    </p>
                </div>

                <!-- Benefits -->
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-4 mb-6">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Dengan masuk, Anda dapat:</h4>
                    <ul class="text-xs text-gray-600 space-y-2 text-left">
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Membaca semua artikel dan berita terkini
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Memberikan komentar dan berinteraksi
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Menyimpan artikel favorit
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Mendapat notifikasi berita penting
                        </li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-4">
                    <a href="{{ route('login') }}" 
                       class="w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transform hover:-translate-y-0.5 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        Masuk ke Akun
                    </a>

                    <div class="text-center">
                        <span class="text-sm text-gray-500">Belum punya akun?</span>
                        <a href="{{ route('register') }}" 
                           class="ml-1 text-sm font-medium text-blue-600 hover:text-blue-500 transition-colors duration-200">
                            Daftar sekarang
                        </a>
                    </div>
                </div>

                <!-- Demo Credentials -->
                <div class="mt-6 p-4 bg-gradient-to-r from-green-50 to-blue-50 rounded-xl border border-green-200">
                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Demo Akun:</h4>
                    <div class="text-xs text-gray-600 space-y-1">
                        <p><strong>Admin:</strong> adminnusapress@gmail.com / nusapressadmin</p>
                        <p><strong>User:</strong> user@demo.com / password123</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center">
            <p class="text-sm text-gray-500">
                Portal Berita - Sumber informasi terpercaya dan terkini
            </p>
        </div>
    </div>
</div>
@endsection