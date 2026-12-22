<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo70Seeder extends Seeder
{
    public function run(): void
    {
        $english = Language::where('code', 'en')->first();
        if (!$english) {
            $english = Language::create([
                'code'      => 'en',
                'name'      => 'English',
                'flag'      => '🇬🇧',
                'is_active' => true,
            ]);
        }

        // Special Bilingual Religious Video #70: We're in Pain | Mufti Menk
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => '5OwWxywYKwA'],
            [
                'language_id'   => $english->id,
                'title'         => 'We\'re in Pain | Mufti Menk',
                'thumbnail_url' => 'https://img.youtube.com/vi/5OwWxywYKwA/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 70,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 7.999, 'target_text' => 'My beloved brothers and sisters, firstly this is a Friday. It\'s the most important day of the', 'source_text' => 'Saudara-saudaraku yang dikasihi, pertama sekali ini adalah hari Jumaat. Ia adalah hari yang paling penting dalam', 'order' => 1],
            ['start_time' => 8.0, 'end_time' => 14.999, 'target_text' => 'week. The only prayer that has been given so much of importance in the', 'source_text' => 'seminggu. Satu-satunya solat yang diberikan begitu banyak kepentingan dalam', 'order' => 2],
            ['start_time' => 15.0, 'end_time' => 24.999, 'target_text' => 'Quran is this prayer that we\'re about to engage in. In fact, the only day mentioned in the Quran is the Friday.', 'source_text' => 'Al-Quran ialah solat yang akan kita tunaikan ini. Malah, satu-satunya hari yang disebut dalam Al-Quran ialah hari Jumaat.', 'order' => 3],
            ['start_time' => 25.0, 'end_time' => 33.999, 'target_text' => 'The verse I read just now. Oh you who believe, when the caller calls to prayer on a Friday, then hasten towards the', 'source_text' => 'Ayat yang saya baca tadi: Wahai orang-orang yang beriman, apabila penyeru menyeru untuk solat pada hari Jumaat, maka bersegeralah kepada', 'order' => 4],
            ['start_time' => 34.0, 'end_time' => 40.999, 'target_text' => 'reminder and leave your buying and selling your', 'source_text' => 'peringatan dan tinggalkanlah jual beli kamu,', 'order' => 5],
            ['start_time' => 41.0, 'end_time' => 48.999, 'target_text' => 'trade. And Allah Almighty wants us to come into the masid and to listen to', 'source_text' => 'perniagaan kamu. Dan Allah Yang Maha Berkuasa mahu kita masuk ke masjid dan mendengar', 'order' => 6],
            ['start_time' => 49.0, 'end_time' => 54.999, 'target_text' => 'something of relevance, something of importance, something that will', 'source_text' => 'sesuatu yang relevan, sesuatu yang penting, sesuatu yang akan', 'order' => 7],
            ['start_time' => 55.0, 'end_time' => 62.999, 'target_text' => 'rejuvenate us, reconnect us with reality with Allah subhanahu wa ta\'ala and make us', 'source_text' => 'menyegarkan kita, menghubungkan kita kembali dengan realiti, dengan Allah Subhanahu wa Ta\'ala, dan menjadikan kita', 'order' => 8],
            ['start_time' => 63.0, 'end_time' => 71.999, 'target_text' => 'feel the compassion towards one another as an ummah and at the same time reflect over our own conditions and improve', 'source_text' => 'merasai belas kasihan terhadap satu sama lain sebagai ummah, dan pada masa yang sama merenungkan keadaan diri kita serta memperbaiki', 'order' => 9],
            ['start_time' => 72.0, 'end_time' => 79.999, 'target_text' => 'ourselves. Today I need to improve myself in a big way. And every one of us needs exactly the same. We can never', 'source_text' => 'diri kita. Hari ini saya perlu memperbaiki diri saya secara besar-besaran. Dan setiap seorang daripada kita memerlukan perkara yang sama. Kita tidak boleh', 'order' => 10],
            ['start_time' => 80.0, 'end_time' => 88.999, 'target_text' => 'arrive at a situation where we think that\'s it. We\'re okay. No matter who you are, no matter what you\'ve achieved,', 'source_text' => 'sampai ke suatu keadaan di mana kita menyangka sudah cukup, kita sudah okay. Tidak kira siapa kamu, tidak kira apa yang telah kamu capai,', 'order' => 11],
            ['start_time' => 89.0, 'end_time' => 97.999, 'target_text' => 'Allah subhanahu wa ta\'ala has given importance to this reminder to the degree that we\'re not allowed to talk to each other once the imam comes out.', 'source_text' => 'Allah Subhanahu wa Ta\'ala telah memberi kepentingan kepada peringatan ini sehingga kita tidak dibenarkan bercakap sesama sendiri sebaik sahaja imam keluar.', 'order' => 12],
            ['start_time' => 98.0, 'end_time' => 104.999, 'target_text' => 'We\'re not allowed to fiddle with anything that we have when the imam comes out. Some of the scholars actually', 'source_text' => 'Kita tidak dibenarkan mengusik apa sahaja yang ada pada kita apabila imam keluar. Sebahagian ulama sebenarnya', 'order' => 13],
            ['start_time' => 105.0, 'end_time' => 114.999, 'target_text' => 'say that the is in place of the two units of prayer that would have otherwise been prayed in salah. In the', 'source_text' => 'berkata bahawa khutbah itu menggantikan dua rakaat solat yang sepatutnya ditunaikan dalam solat Zuhur. Dalam', 'order' => 14],
            ['start_time' => 115.0, 'end_time' => 125.999, 'target_text' => 'dor or the midday prayer, you know there are four units in Jum. There are two units. Some of the scholars say the other two units the is in place of them.', 'source_text' => 'solat Zuhur atau tengah hari, kamu tahu ada empat rakaat; dalam Jumaat ada dua rakaat. Sebahagian ulama berkata dua rakaat yang lain, khutbah menggantikannya.', 'order' => 15],
            ['start_time' => 126.0, 'end_time' => 136.999, 'target_text' => 'And if that is the case, it would be very important for us to remain silent and to listen carefully to what has been said and what is being said.', 'source_text' => 'Dan jika begitu keadaannya, amat penting bagi kita untuk kekal diam dan mendengar dengan teliti apa yang telah dikatakan dan apa yang sedang dikatakan.', 'order' => 16],
            ['start_time' => 137.0, 'end_time' => 149.0, 'target_text' => 'In fact, there is one narration before I proceed where the prophet sallallahu alaihi wasallam', 'source_text' => 'Malah, ada satu riwayat sebelum saya meneruskan, di mana Nabi SAW', 'order' => 17],
            ['start_time' => 153.0, 'end_time' => 160.999, 'target_text' => 'says. When it is a Friday, the angels are at the doors of the massid writing down who came first, who came second,', 'source_text' => 'bersabda: Apabila hari Jumaat, para malaikat berada di pintu-pintu masjid mencatat siapa yang datang dahulu, siapa yang datang kedua,', 'order' => 18],
            ['start_time' => 161.0, 'end_time' => 169.999, 'target_text' => 'who came third like a competition. But when the imam comes up, they close the book and they actually come to listen to', 'source_text' => 'siapa yang datang ketiga seperti satu pertandingan. Tetapi apabila imam naik, mereka menutup kitab dan mereka sebenarnya datang untuk mendengar', 'order' => 19],
            ['start_time' => 170.0, 'end_time' => 177.999, 'target_text' => 'what is being said. From that we would learn that it\'s important to arrive early to give it preference. It\'s a very', 'source_text' => 'apa yang disampaikan. Daripada itu kita belajar bahawa penting untuk datang awal, memberinya keutamaan. Ia adalah satu', 'order' => 20],
            ['start_time' => 178.0, 'end_time' => 185.999, 'target_text' => 'very important prayer. Nonetheless, today I would like to speak about caring for the ummah. You and I know that there', 'source_text' => 'solat yang sangat penting. Namun begitu, hari ini saya ingin berbicara tentang mengambil berat terhadap ummah. Kamu dan saya tahu bahawa terdapat', 'order' => 21],
            ['start_time' => 186.0, 'end_time' => 194.999, 'target_text' => 'are so many crises that face the ummah and so many people across the globe are struggling. Those we may never know about. Those we may know about but we', 'source_text' => 'begitu banyak krisis yang dihadapi ummah dan begitu ramai orang di seluruh dunia sedang bergelut. Ada yang mungkin tidak pernah kita ketahui. Ada yang mungkin kita ketahui tetapi kita', 'order' => 22],
            ['start_time' => 195.0, 'end_time' => 203.999, 'target_text' => 'will never know the extent of their suffering. Look at what\'s happening in Gaza right now. We know they are struggling but wall we do not know the', 'source_text' => 'tidak akan pernah mengetahui sejauh mana penderitaan mereka. Lihatlah apa yang berlaku di Gaza sekarang. Kita tahu mereka sedang bergelut tetapi wallahi kita tidak tahu', 'order' => 23],
            ['start_time' => 204.0, 'end_time' => 212.999, 'target_text' => 'extent of their suffering. It is way beyond our imagination. May Allah almighty grant them victory and ease.', 'source_text' => 'sejauh mana penderitaan mereka. Ia jauh melampaui imaginasi kita. Semoga Allah Yang Maha Berkuasa mengurniakan kemenangan dan kelapangan kepada mereka.', 'order' => 24],
            ['start_time' => 213.0, 'end_time' => 219.999, 'target_text' => 'Amen. For us as we lead our lives we should remember the prophet sallallahu alaihi wasallam says the believers are', 'source_text' => 'Aamiin. Bagi kita semasa menjalani hidup, kita harus ingat bahawa Nabi SAW bersabda bahawa orang-orang beriman adalah', 'order' => 25],
            ['start_time' => 220.0, 'end_time' => 228.999, 'target_text' => 'like one body. If any part of the body is in pain, the entire body not only feels the pain but struggles with', 'source_text' => 'seperti satu tubuh. Jika mana-mana bahagian tubuh merasa sakit, seluruh tubuh bukan sahaja merasai kesakitan itu tetapi juga bergelut dengan', 'order' => 26],
            ['start_time' => 229.0, 'end_time' => 237.999, 'target_text' => 'insomnia and pain. If my baby finger is in pain, I cannot sleep. I need', 'source_text' => 'insomnia dan kesakitan. Jika jari kelingking saya sakit, saya tidak boleh tidur. Saya perlu', 'order' => 27],
            ['start_time' => 238.0, 'end_time' => 246.999, 'target_text' => 'medication as a whole, not just the finger. So you and I should realize the um the example of it is that of one', 'source_text' => 'ubat secara keseluruhan, bukan sekadar jari itu. Jadi kamu dan saya harus menyedari bahawa ummah ini umpamanya satu', 'order' => 28],
            ['start_time' => 247.0, 'end_time' => 253.999, 'target_text' => 'body. No matter who you are, you are my brother, you are my sister. I care for you. I love you. I will stand by you to', 'source_text' => 'tubuh. Tidak kira siapa kamu, kamu adalah saudaraku, kamu adalah saudariku. Saya mengambil berat tentang kamu. Saya mencintai kamu. Saya akan berdiri bersamamu', 'order' => 29],
            ['start_time' => 254.0, 'end_time' => 260.999, 'target_text' => 'the best of my ability. And therefore, no matter what we\'re doing throughout the day, think of those who are', 'source_text' => 'sedaya mampu. Oleh itu, tidak kira apa yang kita lakukan sepanjang hari, fikirkanlah mereka yang sedang', 'order' => 30],
            ['start_time' => 261.0, 'end_time' => 268.999, 'target_text' => 'struggling. And every time you have a point of ease, think of those who don\'t have that point of ease. Let me give you a few', 'source_text' => 'bergelut. Dan setiap kali kamu berada dalam keadaan senang, fikirkanlah mereka yang tidak mempunyai kesenangan itu. Biar saya berikan beberapa', 'order' => 31],
            ['start_time' => 269.0, 'end_time' => 281.0, 'target_text' => 'examples. Today, we are seated here peaceful. Our brothers in Gaza have no peace. How do they make their jum? We', 'source_text' => 'contoh. Hari ini, kita duduk di sini dengan aman. Saudara-saudara kita di Gaza tidak mempunyai kedamaian. Bagaimana mereka menunaikan Jumaat?', 'order' => 32],
            ['start_time' => 284.0, 'end_time' => 291.999, 'target_text' => 'in an airond conditioned facility listening to the and I ask you to grant ease to my brothers and sisters who', 'source_text' => 'Kita berada dalam bangunan berhawa dingin mendengar khutbah, dan saya meminta kamu mendoakan kelapangan untuk saudara-saudaraku yang', 'order' => 33],
            ['start_time' => 292.0, 'end_time' => 304.0, 'target_text' => 'don\'t have peace. They don\'t have a facility. They don\'t have air conditioning. They don\'t have any form of guarantee that they\'re going to', 'source_text' => 'tidak mempunyai kedamaian. Mereka tidak mempunyai kemudahan. Mereka tidak mempunyai penghawa dingin. Mereka tidak mempunyai sebarang jaminan bahawa mereka akan...', 'order' => 34],
            ['start_time' => 307.0, 'end_time' => 317.999, 'target_text' => 'absolutely different. They are being persecuted to the degree that bombardment that is not only sporadic but in an illegal fashion is going on.', 'source_text' => 'sama sekali berbeza. Mereka dianiaya sehingga pengeboman yang bukan sahaja sporadis tetapi dilakukan secara haram sedang berlaku.', 'order' => 35],
            ['start_time' => 318.0, 'end_time' => 325.999, 'target_text' => 'And yet we are seated here. We thank Allah for what we have and we pray for them and we reach out to them in', 'source_text' => 'Namun kita duduk di sini. Kita bersyukur kepada Allah atas apa yang kita miliki, kita mendoakan mereka dan kita menghulurkan bantuan kepada mereka dengan', 'order' => 36],
            ['start_time' => 326.0, 'end_time' => 332.999, 'target_text' => 'whatever way we can given the capacity that Allah almighty has given you and I.', 'source_text' => 'apa cara yang mampu mengikut keupayaan yang Allah Yang Maha Berkuasa kurniakan kepada kamu dan saya.', 'order' => 37],
            ['start_time' => 333.0, 'end_time' => 338.999, 'target_text' => 'When we eat our food, let\'s praise Allah to start with. We start with bismillah.', 'source_text' => 'Apabila kita makan makanan kita, marilah kita memuji Allah terlebih dahulu. Kita mulakan dengan Bismillah.', 'order' => 38],
            ['start_time' => 339.0, 'end_time' => 347.999, 'target_text' => 'Look at your plate. Do not take more than you can consume. Thank Allah for those who have not seen a meal for only', 'source_text' => 'Lihatlah pinggan kamu. Jangan ambil lebih daripada yang mampu kamu makan. Bersyukurlah kepada Allah untuk mereka yang tidak melihat makanan selama hanya', 'order' => 39],
            ['start_time' => 348.0, 'end_time' => 354.999, 'target_text' => 'Allah knows how long. Our brothers and sisters in Gaza, our brothers and sisters elsewhere, those we may not', 'source_text' => 'Allah yang tahu berapa lama. Saudara-saudara kita di Gaza, saudara-saudara kita di tempat lain, mereka yang mungkin tidak kita', 'order' => 40],
            ['start_time' => 355.0, 'end_time' => 361.999, 'target_text' => 'know. We ask Allah to feed them and to clothe them. We ask Allah to be there for them, to grant them peace, to grant', 'source_text' => 'kenali. Kita memohon kepada Allah supaya memberi mereka makan dan pakaian. Kita memohon kepada Allah supaya hadir untuk mereka, memberi mereka kedamaian, memberi', 'order' => 41],
            ['start_time' => 362.0, 'end_time' => 369.999, 'target_text' => 'them goodness. For indeed, that\'s the minimum we could do is to feel that we are part of this ummah that is bleeding', 'source_text' => 'mereka kebaikan. Kerana sesungguhnya, sekurang-kurangnya yang mampu kita lakukan ialah merasai bahawa kita adalah sebahagian daripada ummah ini yang sedang berdarah', 'order' => 42],
            ['start_time' => 370.0, 'end_time' => 376.999, 'target_text' => 'at the moment. My beloved brothers and sisters, the way we\'ve clothed ourselves, the way', 'source_text' => 'pada saat ini. Saudara-saudaraku yang dikasihi, cara kita berpakaian, cara', 'order' => 43],
            ['start_time' => 377.0, 'end_time' => 384.999, 'target_text' => 'we\'ve bathed, the way we\'ve relieved ourselves, they do not have that facility, the dignity with which we', 'source_text' => 'kita mandi, cara kita melepaskan hajat, mereka tidak mempunyai kemudahan itu, maruah dalam cara kita', 'order' => 44],
            ['start_time' => 385.0, 'end_time' => 392.999, 'target_text' => 'relieve ourselves. They don\'t have that the little that we know about what\'s going on. They don\'t even have proper', 'source_text' => 'melepaskan hajat. Mereka tidak mempunyai... sedikit yang kita tahu tentang apa yang berlaku. Mereka tidak mempunyai pakaian yang', 'order' => 45],
            ['start_time' => 393.0, 'end_time' => 400.999, 'target_text' => 'clothing. They don\'t have a proper place to sleep. They don\'t have a proper place for breastfeeding their children', 'source_text' => 'sempat. Mereka tidak mempunyai tempat tidur yang layak. Mereka tidak mempunyai tempat yang layak untuk menyusukan anak-anak mereka', 'order' => 46],
            ['start_time' => 401.0, 'end_time' => 407.999, 'target_text' => 'if at all they had any breast milk. May Allah subhanahu wa ta\'ala forgive our weakness. May Allah forgive our', 'source_text' => 'jika ada pun susu ibu. Semoga Allah Subhanahu wa Ta\'ala mengampunkan kelemahan kita. Semoga Allah mengampunkan', 'order' => 47],
            ['start_time' => 408.0, 'end_time' => 415.999, 'target_text' => 'helplessness. May Allah Almighty forgive us for the fact that we could not stand up', 'source_text' => 'ketidakupayaan kita. Semoga Allah Yang Maha Berkuasa mengampunkan kita kerana tidak mampu berdiri', 'order' => 48],
            ['start_time' => 416.0, 'end_time' => 424.999, 'target_text' => 'and stop the aggression. But inshallah, I want you to promise. I want you to promise that', 'source_text' => 'dan menghentikan pencerobohan itu. Tetapi insya-Allah, saya mahu kamu berjanji. Saya mahu kamu berjanji bahawa', 'order' => 49],
            ['start_time' => 425.0, 'end_time' => 432.999, 'target_text' => 'everything you do throughout your day, throughout your night, you remember our brothers and sisters in Gaza. When', 'source_text' => 'segala yang kamu lakukan sepanjang hari dan malam kamu, kamu ingat saudara-saudara kita di Gaza. Apabila', 'order' => 50],
            ['start_time' => 433.0, 'end_time' => 441.999, 'target_text' => 'you\'re reclining in the evening, they don\'t have a bedding. They don\'t have the mattress. You have the sheets, you have the blankets you have and on top of', 'source_text' => 'kamu bersandar pada waktu petang, mereka tidak mempunyai tilam. Mereka tidak mempunyai katil. Kamu mempunyai cadar, kamu mempunyai selimut, dan di atas', 'order' => 51],
            ['start_time' => 442.0, 'end_time' => 449.999, 'target_text' => 'that they cannot really sleep. They would be going for days on end without any sleep whatsoever and here we are', 'source_text' => 'itu mereka tidak dapat tidur dengan lena. Mereka akan berhari-hari tanpa tidur langsung, dan di sini kita', 'order' => 52],
            ['start_time' => 450.0, 'end_time' => 457.999, 'target_text' => 'complaining. May Allah almighty bless every one of us and may Allah grant them ease. These are some examples of how we', 'source_text' => 'mengeluh. Semoga Allah Yang Maha Berkuasa memberkati setiap seorang daripada kita dan semoga Allah mengurniakan mereka kelapangan. Inilah sebahagian contoh bagaimana kita', 'order' => 53],
            ['start_time' => 458.0, 'end_time' => 464.999, 'target_text' => 'can bring the the the whole situation of gaza into our lives in every aspect of', 'source_text' => 'boleh membawa keseluruhan keadaan Gaza ke dalam kehidupan kita dalam setiap aspek', 'order' => 54],
            ['start_time' => 465.0, 'end_time' => 471.999, 'target_text' => 'our living. We are breathing air that is not contaminated. The type of air they', 'source_text' => 'kehidupan kita. Kita menghirup udara yang tidak tercemar. Udara yang mereka', 'order' => 55],
            ['start_time' => 472.0, 'end_time' => 479.999, 'target_text' => 'breathe, air that is contaminated. Bodies that lie around.', 'source_text' => 'hirup, udara yang tercemar. Mayat-mayat yang bergelimpangan.', 'order' => 56],
            ['start_time' => 480.0, 'end_time' => 487.999, 'target_text' => 'Bodies in the rubble. Some they\'ve managed to take out, some they haven\'t. They have contamination from', 'source_text' => 'Mayat-mayat dalam runtuhan. Ada yang telah mereka keluarkan, ada yang belum. Mereka mempunyai pencemaran daripada', 'order' => 57],
            ['start_time' => 488.0, 'end_time' => 494.999, 'target_text' => 'the weapons being used, the bombing that\'s going on, the type of illegal weapons being', 'source_text' => 'senjata yang digunakan, pengeboman yang berlaku, jenis senjata haram yang', 'order' => 58],
            ['start_time' => 495.0, 'end_time' => 500.999, 'target_text' => 'used, the white phosphorus and so on. When we think of this, the minimum', 'source_text' => 'digunakan, fosforus putih dan sebagainya. Apabila kita memikirkan perkara ini, sekurang-kurangnya', 'order' => 59],
            ['start_time' => 501.0, 'end_time' => 507.999, 'target_text' => 'is to thank Allah for what we have and to continue to pray for them and to reach out to them. Like I said, each', 'source_text' => 'ialah bersyukur kepada Allah atas apa yang kita miliki, terus mendoakan mereka dan menghulurkan bantuan kepada mereka. Seperti yang saya katakan, setiap', 'order' => 60],
            ['start_time' => 508.0, 'end_time' => 514.999, 'target_text' => 'person has a different capacity and a different level. We trust you as an ummah to do whatever is in your capacity', 'source_text' => 'orang mempunyai keupayaan dan tahap yang berbeza. Kami percaya kepada kamu sebagai ummah untuk melakukan apa sahaja yang mampu mengikut keupayaan kamu', 'order' => 61],
            ['start_time' => 515.0, 'end_time' => 522.999, 'target_text' => 'to reach out to them. That is why the prophet Muhammad sallallah.aii wasallam has given so much of importance to the', 'source_text' => 'untuk menghulurkan bantuan kepada mereka. Sebab itulah Nabi Muhammad SAW telah memberi begitu banyak kepentingan kepada', 'order' => 62],
            ['start_time' => 523.0, 'end_time' => 531.999, 'target_text' => 'ummah as a whole. Today we can go into the ocean. We can go into the sea. We can go out for a walk. They cannot do', 'source_text' => 'ummah secara keseluruhan. Hari ini kita boleh pergi ke lautan. Kita boleh pergi ke laut. Kita boleh keluar berjalan-jalan. Mereka tidak mampu', 'order' => 63],
            ['start_time' => 532.0, 'end_time' => 540.999, 'target_text' => 'that at all. May Allah almighty grant ease to all those who are struggling and suffering. May Allah Almighty forgive', 'source_text' => 'melakukannya sama sekali. Semoga Allah Yang Maha Berkuasa mengurniakan kelapangan kepada semua yang sedang bergelut dan menderita. Semoga Allah Yang Maha Berkuasa mengampunkan', 'order' => 64],
            ['start_time' => 541.0, 'end_time' => 545.0, 'target_text' => 'our shortcomings. We seek the forgiveness of Allah. Subhanahu wa ta\'ala.', 'source_text' => 'segala kekurangan kita. Kita memohon keampunan Allah. Subhanahu wa Ta\'ala.', 'order' => 65],
        ];

        $now = now();
        $chunks = array_chunk($subtitles, 100);
        foreach ($chunks as $chunk) {
            $insertData = [];
            foreach ($chunk as $item) {
                $insertData[] = [
                    'id'          => (string) Str::uuid(),
                    'video_id'    => $video->id,
                    'start_time'  => $item['start_time'],
                    'end_time'    => $item['end_time'],
                    'target_text' => $item['target_text'],
                    'source_text' => $item['source_text'],
                    'order'       => $item['order'],
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
            }
            DB::table('video_subtitles')->insert($insertData);
        }
    }
}
