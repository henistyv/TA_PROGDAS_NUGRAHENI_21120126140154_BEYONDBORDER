<?php
session_start();

$galeri = [
    ['nama' => 'Lombok',                   'negara' => 'Indonesia',   'benua' => 'Asia',    'kategori' => 'Pemandangan Alam', 'emoji' => '🗿', 'warna' => 'g8', 'gambar' => 'lombok.jpg',     'deskripsi' => 'Candi Buddha bersejarah dari abad ke-9'],

    ['nama' => 'Paris',                              'negara' => 'Prancis',     'benua' => 'Eropa',   'kategori' => 'Tempat Bersejarah', 'emoji' => '🗼', 'warna' => 'g1', 'gambar' => 'paris.jpg',         'deskripsi' => 'Kota cahaya dan romansa'],
    ['nama' => 'Mont Saint-Michel',                  'negara' => 'Prancis',     'benua' => 'Eropa',   'kategori' => 'Tempat Bersejarah', 'emoji' => '⛪', 'warna' => 'g1', 'gambar' => 'mont.jpg',          'deskripsi' => 'Keajaiban Pulau Biara Prancis'],
    ['nama' => 'Château de Chambord',                'negara' => 'Prancis',     'benua' => 'Eropa',   'kategori' => 'Tempat Bersejarah', 'emoji' => '🏰', 'warna' => 'g8', 'gambar' => 'chateu.jpg',        'deskripsi' => 'Istana Renaisans Megah di Lembah Loire'],
    ['nama' => 'Roma',                               'negara' => 'Italy',       'benua' => 'Eropa',   'kategori' => 'Tempat Bersejarah', 'emoji' => '🏛️', 'warna' => 'g5', 'gambar' => 'roma.jpg',          'deskripsi' => 'Sejarah di setiap sudut'],
    ['nama' => 'Villa dEste',                        'negara' => 'Italy',       'benua' => 'Eropa',   'kategori' => 'Tempat Bersejarah', 'emoji' => '🏔️', 'warna' => 'g8', 'gambar' => 'este.jpg',          'deskripsi' => 'Sejarah lereng gunung pada abad-16 di Tivoli'],
    ['nama' => 'Stonehenge',                         'negara' => 'England',     'benua' => 'Eropa',   'kategori' => 'Tempat Bersejarah', 'emoji' => '🏔️', 'warna' => 'g8', 'gambar' => 'ston.jpg',          'deskripsi' => 'Batu megalitikum prasejarah di Salisbury'],
    ['nama' => 'Westminster Abbey',                  'negara' => 'England',     'benua' => 'Eropa',   'kategori' => 'Tempat Bersejarah', 'emoji' => '🏔️', 'warna' => 'g8', 'gambar' => 'abbey.jpg',         'deskripsi' => 'Gereja Penobatan Raja dan Ratu Inggris'],
    ['nama' => 'Köln Kathedral',                     'negara' => 'Germany',     'benua' => 'Eropa',   'kategori' => 'Tempat Bersejarah', 'emoji' => '🏔️', 'warna' => 'g8', 'gambar' => 'cathedral.jpg',     'deskripsi' => 'Mahakarya Gothic di Jantung Köln.'],
    ['nama' => 'Neuschwanstein Castle',              'negara' => 'Germany',     'benua' => 'Eropa',   'kategori' => 'Tempat Bersejarah', 'emoji' => '🏔️', 'warna' => 'g8', 'gambar' => 'cast.jpg',          'deskripsi' => 'Kastil abad-19 Raja Ludwig II'],
    ['nama' => 'Didgori Battle Memorial',            'negara' => 'Georgia',     'benua' => 'Eropa',   'kategori' => 'Tempat Bersejarah', 'emoji' => '🗿', 'warna' => 'g8', 'gambar' => 'georgia.jpg',       'deskripsi' => 'Monumen bersejarah di puncak Gunung Didgori'],
    ['nama' => 'Basílica de la Sagrada Familia',     'negara' => 'Spain',       'benua' => 'Eropa',   'kategori' => 'Tempat Bersejarah', 'emoji' => '🗿', 'warna' => 'g8', 'gambar' => 'sagrada.jpg',       'deskripsi' => 'Sagrada Família: Mahakarya Arsitektur Gaudí'],
    ['nama' => 'Mezquita de Córdoba',                'negara' => 'Spain',       'benua' => 'Eropa',   'kategori' => 'Tempat Bersejarah', 'emoji' => '🗿', 'warna' => 'g8', 'gambar' => 'mosq.jpg',          'deskripsi' => 'Ruang Ibadah Bergaya Moor'],
    ['nama' => 'Borobudur Temple',                   'negara' => 'Indonesia',   'benua' => 'Asia',    'kategori' => 'Tempat Bersejarah', 'emoji' => '🗿', 'warna' => 'g8', 'gambar' => 'borobudur.jpg',     'deskripsi' => 'Candi Buddha bersejarah dari abad ke-9'],
    ['nama' => 'Prambanan Temple',                   'negara' => 'Indonesia',   'benua' => 'Asia',    'kategori' => 'Tempat Bersejarah', 'emoji' => '🗿', 'warna' => 'g8', 'gambar' => 'prambanan.jpg',     'deskripsi' => 'Pesona Kisah Ramayana di Batu Candi'],
    ['nama' => 'Angkor Watt',                        'negara' => 'Cambodia',    'benua' => 'Asia',    'kategori' => 'Tempat Bersejarah', 'emoji' => '🗿', 'warna' => 'g8', 'gambar' => 'angkor.jpg',        'deskripsi' => 'Sejarah Kekaisaran Khmer'],
    ['nama' => 'Wat Arun',                           'negara' => 'Thailand',    'benua' => 'Asia',    'kategori' => 'Tempat Bersejarah', 'emoji' => '🗿', 'warna' => 'g8', 'gambar' => 'arun.jpg',          'deskripsi' => 'Menara utama (prang) tinggi berhias keramik'],
    ['nama' => 'Kyoto',                              'negara' => 'Jepang',      'benua' => 'Asia',    'kategori' => 'Tempat Bersejarah', 'emoji' => '🏯', 'warna' => 'g2', 'gambar' => 'kyoto.jpg',         'deskripsi' => 'Tradisi bertemu teknologi'],
    ['nama' => 'Sensō-ji ',                          'negara' => 'Jepang',      'benua' => 'Asia',    'kategori' => 'Tempat Bersejarah', 'emoji' => '🏯', 'warna' => 'g2', 'gambar' => 'senso.jpg',         'deskripsi' => 'Kuil Shinto abad ke-16'],
    ['nama' => 'Gyeongbokgung Palace',               'negara' => 'Korea',       'benua' => 'Asia',    'kategori' => 'Tempat Bersejarah', 'emoji' => '🏯', 'warna' => 'g2', 'gambar' => 'gyeong.jpg',        'deskripsi' => 'istana Dinasti Joseon abad ke-14'],
    ['nama' => 'Taj Mahal',                          'negara' => 'India',       'benua' => 'Asia',    'kategori' => 'Tempat Bersejarah', 'emoji' => '🗿', 'warna' => 'g8', 'gambar' => 'taj.jpg',           'deskripsi' => 'Mausoleum marmer putih bergaya Mughal dari abad ke-17'],
    ['nama' => 'Hawa Mahal Rd',                      'negara' => 'India',       'benua' => 'Asia',    'kategori' => 'Tempat Bersejarah', 'emoji' => '🗿', 'warna' => 'g8', 'gambar' => 'hawa.jpg',          'deskripsi' => 'Fasad dinding dan deretan jendela berpola kisi (jharokha)'],
    ['nama' => 'Machu Pichu',                        'negara' => 'Peru',        'benua' => 'Amerika', 'kategori' => 'Tempat Bersejarah', 'emoji' => '🗽', 'warna' => 'g4', 'gambar' => 'machu.jpg',         'deskripsi' => 'Reruntuhan kota bersejarah suku Inca abad ke-15'],
    ['nama' => 'Chichén Itzá',                       'negara' => 'Mexico',      'benua' => 'Amerika', 'kategori' => 'Tempat Bersejarah', 'emoji' => '🗽', 'warna' => 'g4', 'gambar' => 'cicen.jpg',         'deskripsi' => 'Arkeologi kota Maya dan piramida berundak ikonik.'],
    ['nama' => 'Castillo San Felipe del Morro',      'negara' => 'Puerto Rico', 'benua' => 'Amerika', 'kategori' => 'Tempat Bersejarah', 'emoji' => '🗽', 'warna' => 'g4', 'gambar' => 'san.jpg',           'deskripsi' => 'Benteng pesisir Spanyol abad ke-16'],
    ['nama' => 'Old Quebec',                         'negara' => 'Canada',      'benua' => 'Amerika', 'kategori' => 'Tempat Bersejarah', 'emoji' => '🗽', 'warna' => 'g4', 'gambar' => 'que.jpg',           'deskripsi' => 'Kota tua bersejarah dengan arsitektur klasik'],
    ['nama' => 'Centro Histórico de Cartagena',      'negara' => 'Colombia',    'benua' => 'Amerika', 'kategori' => 'Tempat Bersejarah', 'emoji' => '🗽', 'warna' => 'g4', 'gambar' => 'his.jpg',           'deskripsi' => 'Atmosfer pesisir Karibia yang hidup.'],
    
    
    ['nama' => 'Chique Terre',                       'negara' => 'Italy',       'benua' => 'Eropa',   'kategori' => 'Pemandangan Alam',  'emoji' => '🏔️', 'warna' => 'g8', 'gambar' => 'terre.jpg',         'deskripsi' => 'Desa Warna Warni di Laut Liguria'],
    ['nama' => 'Como Lake',                          'negara' => 'Italy',       'benua' => 'Eropa',   'kategori' => 'Pemandangan Alam',  'emoji' => '🏞️', 'warna' => 'g8', 'gambar' => 'como.jpg',          'deskripsi' => 'Permata Tenang di Kaki Alpen'],
    ['nama' => 'Algarve Coastline',                  'negara' => 'Portugal',    'benua' => 'Eropa',   'kategori' => 'Pemandangan Alam',  'emoji' => '🏞️', 'warna' => 'g8', 'gambar' => 'algavfre.jpg',      'deskripsi' => 'Algarve: Tebing Kapur & Laut Toska'],
    ['nama' => 'Lake Bohij',                         'negara' => 'Slovenia',    'benua' => 'Eropa',   'kategori' => 'Pemandangan Alam',  'emoji' => '🏞️', 'warna' => 'g8', 'gambar' => 'bohij.jpg',         'deskripsi' => 'Air Toska di Kaki Pegunungan'],
    ['nama' => 'Cappadocia',                         'negara' => 'Turkey',      'benua' => 'Eropa',   'kategori' => 'Pemandangan Alam',  'emoji' => '🏞️', 'warna' => 'g8', 'gambar' => 'capadocia.jpg',     'deskripsi' => 'Negeri Batu di Langit Anatolia'],
    ['nama' => 'Trnovačko Lake & Durmitor',          'negara' => 'Montenegro',  'benua' => 'Eropa',   'kategori' => 'Pemandangan Alam',  'emoji' => '🏞️', 'warna' => 'g8', 'gambar' => 'durmitor.jpg',      'deskripsi' => 'Durmitor: Hutan Pinus & Batu'],
    ['nama' => 'Kinderdijk',                         'negara' => 'Netherland',  'benua' => 'Eropa',   'kategori' => 'Pemandangan Alam',  'emoji' => '🏞️', 'warna' => 'g8', 'gambar' => 'kinderdijk.jpg',    'deskripsi' => 'Senja di Kanal Kinderdijk'],
    ['nama' => 'Landmannalaugar',                    'negara' => 'Iceland',     'benua' => 'Eropa',   'kategori' => 'Pemandangan Alam',  'emoji' => '🏞️', 'warna' => 'g8', 'gambar' => 'landmalaugar.jpg',  'deskripsi' => 'Panorama Bukit Warna'],
    ['nama' => 'Lofoten Lake',                       'negara' => 'Norwegia',    'benua' => 'Eropa',   'kategori' => 'Pemandangan Alam',  'emoji' => '🏞️', 'warna' => 'g8', 'gambar' => 'lofoten.jpg',       'deskripsi' => 'Puncak gunung batu'],
    ['nama' => 'Plateau de Valensole',               'negara' => 'France',      'benua' => 'Eropa',   'kategori' => 'Pemandangan Alam',  'emoji' => '🏞️', 'warna' => 'g8', 'gambar' => 'plateu.jpg',        'deskripsi' => 'Senja Ungu di Valensole'],
    ['nama' => 'Hallstat',                           'negara' => 'Austria',     'benua' => 'Eropa',   'kategori' => 'Pemandangan Alam',  'emoji' => '🏞️', 'warna' => 'g8', 'gambar' => 'hallstat.jpg',      'deskripsi' => 'Bangunan di Lereng curam tepi danau'],
    ['nama' => 'Pamukkale Travertine Terraces',      'negara' => 'Turkey',      'benua' => 'Eropa',   'kategori' => 'Pemandangan Alam',  'emoji' => '🏞️', 'warna' => 'g8', 'gambar' => 'pamukkale.jpg',     'deskripsi' => 'Pamukkale: Kapur & Air Toska'],
    ['nama' => 'Bali',                               'negara' => 'Indonesia',   'benua' => 'Asia',    'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'bali.jpg',          'deskripsi' => 'Pantai, sawah, dan budaya'],
    ['nama' => 'Zhangjiajie National Forest Park,',  'negara' => 'China',       'benua' => 'Asia',    'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'china.jpg',         'deskripsi' => 'Pilar Kabut Zhangjiajie'],
    ['nama' => 'Raja Ampat (Wayag Islands)',         'negara' => 'Indonesia',   'benua' => 'Asia',    'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'papua.jpg',         'deskripsi' => 'Laguna Wayag Raja Ampat'],
    ['nama' => 'Mount Fuji',                         'negara' => 'Japan',       'benua' => 'Asia',    'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'fuji.jpg',          'deskripsi' => 'Pantulan Fuji di Kawaguchi'],
    ['nama' => 'Wadi Rum Desert',                    'negara' => 'Yordania',    'benua' => 'Asia',    'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'jordan.jpg',        'deskripsi' => 'Pasir Merah Wadi Rum'],
    ['nama' => 'Mount Bromo',                        'negara' => 'Indonesia',   'benua' => 'Asia',    'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'bromo.jpg',         'deskripsi' => 'Fajar di Kaldera Tengger'],
    ['nama' => 'Ngarai Charyn',                      'negara' => 'Kazakhstan',  'benua' => 'Asia',    'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'charyn.jpg',        'deskripsi' => 'Batupasir berwarna merah-jingga'],
    ['nama' => 'Kawah Ijen',                         'negara' => 'Indonesia',   'benua' => 'Asia',    'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'ijen.jpg',          'deskripsi' => 'Danau kawah asam berwarna biru kehijauan'],
    ['nama' => 'Jeju Island',                        'negara' => 'Korea',       'benua' => 'Asia',    'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'jeju.jpg',          'deskripsi' => 'Kerucut tufa vulkanik berkawah cekung'],
    ['nama' => 'Khyber Pakhtunkhwa',                 'negara' => 'Pakistan',    'benua' => 'Asia',    'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'khyber.jpg',        'deskripsi' => 'Lembah pegunungan yang subur'],
    ['nama' => 'Socotra Island',                     'negara' => 'Yaman',       'benua' => 'Asia',    'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'socotra.jpg',       'deskripsi' => 'Pohon berkanopi payung rapat (Dracaena cinnabari)'],
    ['nama' => 'Vinicunca',                          'negara' => 'Peru',        'benua' => 'Amerika', 'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'vinicuca.jpg',      'deskripsi' => 'Pegunungan Andes pada ketinggian lebih dari 5.000 meter'],
    ['nama' => 'Huacachina oasis',                   'negara' => 'Peru',        'benua' => 'Amerika', 'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'oasis.jpg',         'deskripsi' => 'Laguna alami berbingkai pohon palem'],
    ['nama' => 'Antelope Canyon',                    'negara' => 'Amerika',     'benua' => 'Amerika', 'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'antelope.jpg',      'deskripsi' => 'Ngarai celah sempit berbatu pasir merah-jingga'],
    ['nama' => 'Niagara Waterfall',                  'negara' => 'Canada',      'benua' => 'Amerika', 'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'niagara.jpg',       'deskripsi' => 'Aliran sungai besar dengan tebing air terjun yang ikonik.'],
    ['nama' => 'Amazon Rainforest',                  'negara' => 'Amerika',     'benua' => 'Amerika', 'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'amazon.jpg',        'deskripsi' => 'Jaringan sungai berkelok yang membelah hutan hujan tropis terluas di dunia'],
    ['nama' => 'Salar de Uyuni',                     'negara' => 'Bolivia',     'benua' => 'Amerika', 'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'bolivia.jpg',       'deskripsi' => 'Dataran garam terluas di dunia pada ketinggian 3.656 meter'],
    ['nama' => 'Moraine lake',                       'negara' => 'Canada',      'benua' => 'Amerika', 'kategori' => 'Pemandangan Alam',  'emoji' => '🏝️', 'warna' => 'g3', 'gambar' => 'canada.jpg',        'deskripsi' => 'Danau glasial berair biru-hijau pekat di Lembah Valley of the Ten Peaks'],
    ['nama' => 'Lone Willow of Wānaka',              'negara' => 'New Zealand', 'benua' => 'Oseania', 'kategori' => 'Pemandangan Alam',  'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'wanaka.jpg',        'deskripsi' => 'Pohon willow di Danau Wānaka dengan latar pegunungan Alpen Selatan.'],
    ['nama' => 'Lupin Shores of Tekapo',             'negara' => 'New Zealand', 'benua' => 'Oseania', 'kategori' => 'Pemandangan Alam',  'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'tekapo.jpg',        'deskripsi' => 'Danau glasial berair biru pirus susu di Cekungan Mackenzie'],
    ['nama' => 'Uluru Ayers Rock',                   'negara' => 'Australia',   'benua' => 'Oseania', 'kategori' => 'Pemandangan Alam',  'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'uluru.jpg',         'deskripsi' => 'Formasi batupasir tunggal raksasa setinggi 348 meter'],
    ['nama' => 'Silica Sands of Whitehaven',         'negara' => 'Australia',   'benua' => 'Oseania', 'kategori' => 'Pemandangan Alam',  'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'white.jpg',         'deskripsi' => 'Kepulauan Whitsunday dengan pasir silika putih murni'],
    ['nama' => 'Hutt Lagoon Pink Lake',              'negara' => 'Australia',   'benua' => 'Oseania', 'kategori' => 'Pemandangan Alam',  'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'hutt.jpg',          'deskripsi' => 'Laguna garam pesisir di dekat Port Gregory'],
    ['nama' => 'Bora Bora',                          'negara' => 'Polinesia',   'benua' => 'Oseania', 'kategori' => 'Pemandangan Alam',  'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'bora.jpg',          'deskripsi' => 'Sisa puncak gunung berapi purba berbatu basal curam'],
    
    
    ['nama' => 'Rotterdam',                          'negara' => 'Netherlands', 'benua' => 'Eropa',   'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'rotterdam.jpg',     'deskripsi' => 'Kota pelabuhan'],
    ['nama' => 'Frankfurt am Main',                  'negara' => 'Germany',     'benua' => 'Eropa',   'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'frankfurt.jpg',     'deskripsi' => 'Pusat keuangan utama Jerman'], 
    ['nama' => 'La Défense',                         'negara' => 'Prancis',     'benua' => 'Eropa',   'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'la.jpg',            'deskripsi' => 'Kawasan bisnis modern terbesar di Eropa'],
    ['nama' => 'Canary Wharf',                       'negara' => 'England',     'benua' => 'Eropa',   'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'canary.jpg',        'deskripsi' => 'Distrik keuangan modern di kawasan Docklands London'],
    ['nama' => 'Donau City',                         'negara' => 'Austria',     'benua' => 'Eropa',   'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'donau.jpg',         'deskripsi' => 'Kawasan perkantoran dan hunian kontemporer di tepi utara Sungai Donau'],
    ['nama' => 'Cuatro Torres Business Area',        'negara' => 'Spain',       'benua' => 'Eropa',   'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'madrid.jpg',        'deskripsi' => 'Gedung pencakar langit tertinggi di Spanyol'],
    ['nama' => 'Marina Bay',                         'negara' => 'Singapore',   'benua' => 'Asia',    'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'singapura.jpg',     'deskripsi' => 'Cakrawala Teluk Singapura'],
    ['nama' => 'Victoria Harbour',                   'negara' => 'Hongkong',    'benua' => 'Asia',    'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'hongkong.jpg',      'deskripsi' => 'Menara Pelabuhan Hong Kong'],
    ['nama' => 'Dubai Marina',                       'negara' => 'UEA',         'benua' => 'Asia',    'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'dubai.jpg',         'deskripsi' => 'Menara Pesisir Dubai Marina'],
    ['nama' => 'Kuala Lumpur City Centre',           'negara' => 'Malaysia',    'benua' => 'Asia',    'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'malaysia.jpg',      'deskripsi' => 'Menara Kembar Kuala Lumpur'],
    ['nama' => 'Distrik Xinyi',                      'negara' => 'Taiwan',      'benua' => 'Asia',    'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'taipei.jpg',        'deskripsi' => 'Puncak Modern Distrik Xinyi'],
    ['nama' => 'Midtown & Lower Manhattan',          'negara' => 'Amerika',     'benua' => 'Amerika', 'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'manhattan.jpg',     'deskripsi' => 'Pencakar langit di muara Sungai Hudson'],
    ['nama' => 'Toronto skyline cn tower',           'negara' => 'Canada',      'benua' => 'Amerika', 'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'toronto.jpg',       'deskripsi' => 'Menara Pesisir Toronto'],
    ['nama' => 'Chicago river bridge',               'negara' => 'Amerika',     'benua' => 'Amerika', 'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'chicago.jpg',       'deskripsi' => 'Ngarai Sungai Chicago'],
    ['nama' => 'Paseo de la Reforma',                'negara' => 'Meksiko',     'benua' => 'Amerika', 'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'paseo.jpg',         'deskripsi' => 'Jantung ibu kota Meksiko'],
    ['nama' => 'Avenida Paulista, São Paulo',        'negara' => 'Brazil',      'benua' => 'Amerika', 'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'brazil.jpg',        'deskripsi' => 'Jalan Finansial São Paulo'],
    ['nama' => 'Costanera Center & Las Condes',      'negara' => 'Chile',       'benua' => 'Amerika', 'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'cile.jpg',          'deskripsi' => 'Cakrawala Andes Santiago'],
    ['nama' => 'Harbor Skyline of Sydney',           'negara' => 'Australia',   'benua' => 'Oseania', 'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'sydney.jpg',        'deskripsi' => 'Cakrawala Pelabuhan Sydney'],
    ['nama' => 'Waterfront Spire of Auckland',       'negara' => 'New Zealand', 'benua' => 'Oseania', 'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'auckland.jpg',      'deskripsi' => 'Puncak Pesisir Auckland'],
    ['nama' => 'River Bend Skyline of Brisbane',     'negara' => 'Australia',   'benua' => 'Oseania', 'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'brisbane.jpg',      'deskripsi' => 'Gugusan menara kaca modern'],
    ['nama' => 'Glass Waterfront of Barangaroo',     'negara' => 'Australia',   'benua' => 'Oseania', 'kategori' => 'Kota Modern',       'emoji' => '🦘', 'warna' => 'g8', 'gambar' => 'barangaroo.jpg',    'deskripsi' => 'Tepi Air Kaca Barangaroo'],
       
];

// FILTER BENUA + KATEGORI
$daftarBenua    = array_values(array_unique(array_column($galeri, 'benua')));
$daftarKategori = array_values(array_unique(array_column($galeri, 'kategori')));

$pilihBenua    = $_GET['benua'] ?? 'Semua';
$pilihKategori = $_GET['kategori'] ?? 'Semua';

if (!in_array($pilihBenua, $daftarBenua, true))       $pilihBenua = 'Semua';
if (!in_array($pilihKategori, $daftarKategori, true)) $pilihKategori = 'Semua';

$tampil = array_filter($galeri, function ($g) use ($pilihBenua, $pilihKategori) {
    return ($pilihBenua === 'Semua'    || $g['benua'] === $pilihBenua)
        && ($pilihKategori === 'Semua' || $g['kategori'] === $pilihKategori);
});

function linkFilter($benua, $kategori) {
    $q = [];
    if ($benua !== 'Semua')    $q['benua'] = $benua;
    if ($kategori !== 'Semua') $q['kategori'] = $kategori;
    return 'galeri.php' . ($q ? '?' . http_build_query($q) : '');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Galeri - Beyond Borders</title>
    <link rel="stylesheet" href="galeri.css?v=<?= time() ?>">
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="index.php" class="brand">🌍 <span>Beyond Borders</span></a>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="galeri.php" class="aktif">Galeri</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="perjalanan.php">Perjalanan</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- JUDUL -->
    <section class="judul">
        <h1>Galeri <em>Dunia</em></h1>
        <p>Koleksi destinasi dari berbagai benua</p>
    </section>

    <!-- FILTER BENUA -->
    <div class="filter">
        <a href="<?= linkFilter('Semua', $pilihKategori) ?>" class="<?= $pilihBenua === 'Semua' ? 'on' : '' ?>">Semua</a>
        <?php foreach ($daftarBenua as $b): ?>
            <a href="<?= linkFilter($b, $pilihKategori) ?>"
               class="<?= $pilihBenua === $b ? 'on' : '' ?>"><?= htmlspecialchars($b) ?></a>
        <?php endforeach; ?>
    </div>

    <!-- FILTER KATEGORI -->
    <div class="filter">
        <a href="<?= linkFilter($pilihBenua, 'Semua') ?>" class="<?= $pilihKategori === 'Semua' ? 'on' : '' ?>">Semua</a>
        <?php foreach ($daftarKategori as $k): ?>
            <a href="<?= linkFilter($pilihBenua, $k) ?>"
               class="<?= $pilihKategori === $k ? 'on' : '' ?>"><?= htmlspecialchars($k) ?></a>
        <?php endforeach; ?>
    </div>

    <!-- KARTU GALERI -->
    <main class="grid">
        <?php foreach ($tampil as $g): ?>
            <?php $adaFoto = file_exists(__DIR__ . '/images/' . $g['gambar']); ?>
            <article class="kartu <?= $g['warna'] ?>">

                <?php if ($adaFoto): ?>
                    <img src="images/<?= htmlspecialchars($g['gambar']) ?>"
                         alt="<?= htmlspecialchars($g['nama']) ?>">
                <?php else: ?>
                    <span class="emoji"><?= $g['emoji'] ?></span>
                <?php endif; ?>

                <div class="info">
                    <span class="benua"><?= htmlspecialchars($g['benua']) ?> · <?= htmlspecialchars($g['kategori']) ?></span>
                    <h3><?= htmlspecialchars($g['nama']) ?>, <?= htmlspecialchars($g['negara']) ?></h3>
                    <p><?= htmlspecialchars($g['deskripsi']) ?></p>
                </div>

            </article>
        <?php endforeach; ?>
    </main>

    <footer class="footer">
        &copy; <?= date('Y') ?> Beyond Borders. All rights reserved.
    </footer>

</body>
</html>