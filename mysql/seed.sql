-- E-Ticaret Siparis ve Depo Yonetimi
-- Ornek veriler

-- 1. Kullanicilar
INSERT INTO Kullanicilar
(kullanici_id, ad, soyad, email, sifre)
VALUES
(1, 'Ahmet', 'Yilmaz', 'ahmet@example.com', 'ornek_sifre_1'),
(2, 'Ayse', 'Demir', 'ayse@example.com', 'ornek_sifre_2'),
(3, 'Mehmet', 'Kaya', 'mehmet@example.com', 'ornek_sifre_3');

-- 2. Kategoriler
INSERT INTO Kategoriler
(kategori_id, kategori_adi, aciklama)
VALUES
(1, 'Elektronik', 'Elektronik urunler'),
(2, 'Giyim', 'Giyim ve aksesuar urunleri'),
(3, 'Ev ve Yasam', 'Ev icin kullanilan urunler');

-- 3. Urunler
INSERT INTO Urunler
(urun_id, kategori_id, urun_adi, aciklama, fiyat, stok_miktari)
VALUES
(1, 1, 'Kablosuz Kulaklik', 'Bluetooth kulaklik', 499.90, 25),
(2, 1, 'Mouse', 'Kablosuz bilgisayar faresi', 129.90, 40),
(3, 1, 'Klavye', 'USB bilgisayar klavyesi', 899.90, 15),
(4, 2, 'Tisort', 'Pamuklu tisort', 249.90, 30),
(5, 3, 'Masa Lambasi', 'LED masa lambasi', 79.90, 20);

-- 4. Adresler
INSERT INTO Adresler
(adres_id, kullanici_id, adres_basligi, il, ilce, acik_adres)
VALUES
(1, 1, 'Ev', 'Kayseri', 'Melikgazi', 'Ornek Mahallesi No: 10'),
(2, 2, 'Ev', 'Ankara', 'Cankaya', 'Ornek Caddesi No: 20'),
(3, 3, 'Is', 'Istanbul', 'Kadikoy', 'Ornek Sokak No: 30');

-- 5. Sepetler
INSERT INTO Sepetler
(sepet_id, kullanici_id)
VALUES
(1, 1),
(2, 2),
(3, 3);

-- 6. Sepet detaylari
INSERT INTO Sepet_Detaylari
(sepet_detay_id, sepet_id, urun_id, adet)
VALUES
(1, 1, 1, 1),
(2, 1, 2, 2),
(3, 2, 4, 1),
(4, 2, 5, 2),
(5, 3, 3, 1);

-- 7. Siparisler
INSERT INTO Siparisler
(siparis_id, kullanici_id, adres_id, durum, toplam_tutar)
VALUES
(1, 1, 1, 'Hazirlaniyor', 759.70),
(2, 2, 2, 'Kargoda', 409.70);

-- 8. Siparis detaylari
INSERT INTO Siparis_Detaylari
(siparis_detay_id, siparis_id, urun_id, adet, birim_fiyat)
VALUES
(1, 1, 1, 1, 499.90),
(2, 1, 2, 2, 129.90),
(3, 2, 4, 1, 249.90),
(4, 2, 5, 2, 79.90);
