@extends('layouts.app')

@section('title', 'Tentang Kami - Portal Berita')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">Tentang Portal Berita</h1>
        
        <div class="prose prose-lg max-w-none">
            <p class="text-xl text-gray-600 mb-6">
                Portal Berita adalah platform media digital terpercaya yang menyajikan informasi terkini dan akurat dari berbagai bidang.
            </p>
            
            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">Visi Kami</h2>
            <p class="text-gray-700 mb-6">
                Menjadi portal berita digital terdepan di Indonesia yang menyajikan informasi berkualitas, akurat, dan terpercaya untuk mencerdaskan masyarakat.
            </p>
            
            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">Misi Kami</h2>
            <ul class="list-disc list-inside text-gray-700 mb-6 space-y-2">
                <li>Menyajikan berita yang akurat, berimbang, dan dapat dipertanggungjawabkan</li>
                <li>Memberikan analisis mendalam terhadap berbagai peristiwa penting</li>
                <li>Mendukung transparansi informasi publik</li>
                <li>Mengembangkan jurnalisme digital yang berkualitas</li>
            </ul>
            
            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">Tim Redaksi</h2>
            <p class="text-gray-700 mb-6">
                Tim redaksi Portal Berita terdiri dari jurnalis berpengalaman dan profesional media yang berkomitmen untuk menyajikan berita berkualitas. Kami menerapkan standar jurnalistik yang tinggi dalam setiap publikasi.
            </p>
            
            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">Kontak Redaksi</h2>
            <div class="bg-gray-50 p-6 rounded-lg">
                <p class="text-gray-700 mb-2"><strong>Email:</strong> redaksi@portalberita.com</p>
                <p class="text-gray-700 mb-2"><strong>Telepon:</strong> (021) 123-4567</p>
                <p class="text-gray-700"><strong>Alamat:</strong> Jl. Media Raya No. 123, Jakarta 12345</p>
            </div>
        </div>
    </div>
</div>
@endsection