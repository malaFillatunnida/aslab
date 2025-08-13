@extends('layouts.front')
@section('content')

<!-- banner part start -->
<section class="banner_part">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-xl-6">
                <div class="banner_text">
                    <div class="banner_text_iner">
                        <h5>Tempatnya Asisten Lab Jaringan</h5>
                        <h1>Belajar & Berkarya Bersama Kami</h1>
                        <p>
                            Website resmi Asisten Lab Jaringan. Temukan informasi seputar profil asisten,
                            workshop, artikel, dan kegiatan terbaru di laboratorium jaringan.
                        </p>
                        <a href="{{ route('kelas') }}" class="btn_1">Lihat Workshop</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- banner part end -->

<!-- feature_part start -->
<section class="feature_part">
    <div class="container">
        <div class="row">
            <div class="col-sm-6 col-xl-3 align-self-center">
                <div class="single_feature_text">
                    <h2>Kegiatan <br> Utama</h2>
                    <p>Beberapa kegiatan yang rutin kami adakan di Lab Jaringan</p>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="single_feature">
                    <div class="single_feature_part">
                        <span class="single_feature_icon"><i class="ti-layers"></i></span>
                        <h4>Workshop</h4>
                        <p>Pelatihan seputar jaringan komputer dan teknologi pendukungnya.</p>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="single_feature">
                    <div class="single_feature_part">
                        <span class="single_feature_icon"><i class="ti-new-window"></i></span>
                        <h4>Praktikum Jaringan</h4>
                        <p>Praktikum interaktif untuk membekali mahasiswa dengan keterampilan jaringan siap pakai.</p>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="single_feature">
                    <div class="single_feature_part single_feature_part_2">
                        <span class="single_service_icon style_icon"><i class="ti-light-bulb"></i></span>
                        <h4>Publikasi Artikel</h4>
                        <p>Berbagai tulisan, tutorial, dan informasi terbaru tentang dunia jaringan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- feature_part end -->

<!-- learning part start -->
<section class="learning_part">
    <div class="container">
        <div class="row align-items-sm-center align-items-lg-stretch">
            <div class="col-md-7 col-lg-7">
            <div class="learning_img" style="text-align:center;">
                <img src="{{ asset('frontemplate') }}/img/learning_img.png" 
                    alt="" 
                    style="max-width:70%; height:auto; display:inline-block;">
            </div>
            </div>
            <div class="col-md-5 col-lg-5">
                <div class="learning_member_text">
                    <h5>Tentang Kami</h5>
                    <h2>Asisten Lab Jaringan</h2>
                    @php
                        $setting = \App\Setting::first();
                        $aboutContent = $setting ? $setting->about : '<p>Kami adalah tim Asisten Laboratorium Jaringan yang bertugas mendukung kegiatan praktikum, mengadakan workshop, dan menyebarkan pengetahuan di bidang jaringan komputer.</p>';
                    @endphp
                    {!! $aboutContent !!}
                </div>
            </div>
        </div>
    </div>
</section>
<!-- learning part end -->

<!-- Workshop / Event part start -->
<section class="special_cource padding_top">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5">
                <div class="section_tittle text-center">
                    <h2>Workshop & Kegiatan Terbaru</h2>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach ($kelas as $item)
                <div class="col-sm-6 col-lg-4 mb-2">
                    <a href="{{ route('kelas.detail', Crypt::encrypt($item->id)) }}">
                        <div class="single_special_cource">
                            <img src="{{ asset('storage/' . $item->thumbnail) }}" class="special_img" alt="{{ $item->name_kelas }}">
                            <div class="special_cource_text">
                                <div class="d-flex justify-content-between">
                                    <div class="btn_4">
                                        @if ($item->type_kelas == 0)
                                            Gratis
                                        @elseif($item->type_kelas == 1)
                                            Terbatas
                                        @elseif($item->type_kelas == 2)
                                            Premium
                                        @endif
                                    </div>
                                    <a href="{{ route('kelas.detail', Crypt::encrypt($item->id)) }}" class="btn btn-secondary">Detail</a>
                                </div>
                                <a href="{{ route('kelas.detail', Crypt::encrypt($item->id)) }}">
                                    <h3>{{ $item->name_kelas }}</h3>
                                </a>
                                <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {!! $item->description_kelas !!}
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Workshop / Event part end -->

@endsection
