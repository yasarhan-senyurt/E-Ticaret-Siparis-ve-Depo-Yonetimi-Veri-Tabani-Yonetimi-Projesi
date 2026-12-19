
@extends('layouts.app')

@section('title', 'Genel Bakış')
@section('heading', 'Genel Bakış')

@section('content')

<div class="page-heading">
    <h1>Yönetim Paneli</h1>
    <p>E-ticaret sipariş ve depo yönetim sistemine hoş geldiniz.</p>
</div>

<style>
    .stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e5e9ef;
        border-radius: 7px;
        padding: 22px;
    }

    .stat-card p {
        color: #7b8795;
        font-size: 13px;
        margin-bottom: 14px;
    }

    .stat-card h2 {
        font-size: 27px;
        font-weight: 600;
        color: #263445;
    }

    .section-title {
        font-size: 17px;
        margin-bottom: 18px;
    }

    .welcome-box {
        background: #fff;
        border: 1px solid #e5e9ef;
        border-radius: 7px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .welcome-box h2 {
        font-size: 18px;
        margin-bottom: 10px;
    }

    .welcome-box p {
        color: #7b8795;
        font-size: 14px;
        line-height: 1.6;
    }

    @media (max-width: 1000px) {
        .stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="welcome-box">
    <h2>Hoş Geldiniz</h2>
    <p>
        Bu panel üzerinden kullanıcıları, ürünleri, kategorileri,
        siparişleri ve depo stoklarını yönetebilirsiniz.
    </p>
</div>

<div class="stats">

    <div class="stat-card">
        <p>Toplam Kullanıcı</p>
        <h2>0</h2>
    </div>

    <div class="stat-card">
        <p>Toplam Ürün</p>
        <h2>0</h2>
    </div>

    <div class="stat-card">
        <p>Toplam Sipariş</p>
        <h2>0</h2>
    </div>

    <div class="stat-card">
        <p>Toplam Stok</p>
        <h2>0</h2>
    </div>

</div>

<div class="panel">
    <h3 class="section-title">Sistem Bilgisi</h3>
    <p style="color:#7b8795; font-size:14px;">
        Yönetim paneli başarıyla oluşturuldu.
        Veritabanı bağlantısı ve modüller geliştirme aşamasındadır.
    </p>
</div>

@endsection
