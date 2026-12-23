 E-Ticaret Sipariş ve Depo Yönetimi

 Proje Hakkında

Bu projeyi Laravel ve MySQL kullanarak geliştirdim. Amacım, kullanıcıların ürünleri inceleyebildiği, sepetine ürün ekleyebildiği ve satıcıların kendi ürünlerini
yönetebildiği basit bir e-ticaret sistemi oluşturmaktı.

Projede müşteri ve satıcılar için ayrı giriş ve kayıt bölümleri bulunuyor. Sisteme girerken müşteri veya satıcı olarak devam edilebiliyor. Daha önce hesabı olmayan
kullanıcılar da ilgili bölümden yeni hesap oluşturabiliyor.

Müşteriler ürünleri görüntüleyip sepetlerine ekleyebiliyor. Satıcılar da kendi hesapları üzerinden ürün ve kategori işlemlerini yapabiliyor.

Ayrıca sisteme birden fazla satıcı eklenebilecek şekilde çalıştım. Her satıcı yalnızca kendi ürünlerini ve kategorilerini yönetebiliyor. Müşteriler ise bütün satıcıların ürünlerini görebiliyor.

 Kullanılan Teknolojiler

Projeyi geliştirirken Laravel ve PHP kullandım. Veritabanı işlemleri için MySQL tercih ettim. Uygulamanın ve veritabanının ayrı ortamlarda çalışması için Docker ve Docker Compose kullandım. Projedeki değişiklikleri takip etmek ve kodları paylaşmak için de Git ve GitHub kullandım.

 Projenin İşleyişi

Sisteme giren kullanıcı, müşteri veya satıcı olarak devam edebiliyor. Hesabı olmayan kullanıcılar müşteri veya satıcı kayıt bölümünden yeni hesap oluşturabiliyor. Kayıt olduktan sonra kendi hesaplarıyla giriş yapabiliyorlar.

Müşteriler giriş yaptıktan sonra mağazadaki ürünleri ve kategorileri görüntüleyebiliyor. Satın almak istedikleri ürünleri sepetlerine ekleyebiliyor, ürün adetlerini değiştirebiliyor veya sepetlerinden ürün çıkarabiliyor. Sepet işlemleri kullanıcıya ait olacak şekilde veritabanında tutuluyor.

Satıcılar kendi panellerinden ürün ve kategori ekleyebiliyor, mevcut ürünlerini güncelleyebiliyor veya silebiliyor. Bir satıcının eklediği ürün diğer satıcının yönetim panelinde görünmüyor. Ancak müşteriler mağazadaki bütün satıcıların ürünlerini görebiliyor.

Sipariş ve stok işlemleri için de gerekli yapıları oluşturdum. Siparişlerde ürünün miktarı ve sipariş anındaki fiyatının saklanmasını sağladım. Böylece ürünün fiyatı daha sonra değişse bile sipariş kaydındaki eski fiyat korunabiliyor.

 Veritabanı Yapısı

Projede toplam 8 SQL tablosu bulunuyor. Bu tablolar kullanıcı, ürün, kategori, sepet ve sipariş işlemlerini birbirine bağlı şekilde tutuyor.

- Kullanicilar: Sisteme kayıt olan müşterilerin ve satıcıların bilgilerini tutuyor. E-posta, şifre ve kullanıcı rolü gibi bilgiler burada bulunuyor.
  
- Kategoriler: Ürünlerin kategorilere ayrılmasını sağlıyor. Her kategori ilgili satıcıya bağlı olarak tutuluyor.

- Urunler: Ürün adı, açıklaması, fiyatı ve stok miktarı gibi bilgileri içeriyor. Ürünler hem bir kategoriye hem de ilgili satıcıya bağlı.

- Sepetler: Kullanıcıların alışveriş sepeti bilgilerini tutuyor.

- Sepet_Detaylari: Sepette hangi ürünün bulunduğunu ve kaç adet eklendiğini kaydediyor.

- Siparisler: Oluşturulan siparişlerin kullanıcı, tarih, durum ve toplam tutar gibi bilgilerini tutuyor.

- Siparis_Detaylari: Sipariş içerisindeki ürünleri, miktarlarını ve sipariş anındaki fiyatlarını saklıyor.

- Adresler: Kullanıcıların teslimat adreslerini tutmak için oluşturuldu.

  Docker Yapısı ve Proje Mimarisi

Projeyi Docker kullanarak çalışacak şekilde ayarladım. Uygulama ve veritabanı aynı ortamda değil, iki ayrı container içerisinde çalışıyor.

Laravel container'ı uygulamanın çalışmasını sağlıyor. MySQL container'ında ise projenin veritabanı bulunuyor. İki container Docker ağı üzerinden birbirine

bağlanıyor.

Container'ları birlikte başlatmak ve yönetmek için Docker Compose kullandım. Bu sayede projeyi başka bir bilgisayarda da gerekli ortam hazırlandıktan sonra

çalıştırmak mümkün oluyor.

  Projeyi Çalıştırmak İçin

Öncelikle Docker Desktop'ın açık olması gerekiyor. Proje klasöründe aşağıdaki komut çalıştırılarak container'lar başlatılabilir.

`docker compose up -d`

Daha sonra uygulamaya tarayıcıdan `http://localhost:8000` adresi üzerinden ulaşılabilir.

 Test Hesapları

Projeyi denemek için aşağıdaki hesaplar kullanılabilir.

Satıcı

E-posta: satici@gmail.com

Şifre: 12345678

Müşteri

E-posta: senyurtyasarhan247@gmail.com

Şifre: 12345678

Bu hesaplar yerine giriş ekranlarındaki kayıt bölümlerinden yeni müşteri veya satıcı hesabı da oluşturulabilir.


