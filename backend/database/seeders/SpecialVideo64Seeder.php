<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo64Seeder extends Seeder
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

        // Special Bilingual Religious Video #64: Connecting Hearts With Allah | Mufti Menk | Dhul Hijjah Reflections
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'u0ea-KdSEGc'],
            [
                'language_id'   => $english->id,
                'title'         => 'Connecting Hearts With Allah | Mufti Menk | Dhul Hijjah Reflections',
                'thumbnail_url' => 'https://img.youtube.com/vi/u0ea-KdSEGc/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 64,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 2.0, 'end_time' => 5.999, 'target_text' => 'My brothers and sisters, the heart is the most important organ of the body.', 'source_text' => 'Saudara-saudaraku sekalian, hati adalah organ yang paling penting dalam badan.', 'order' => 1],
            ['start_time' => 6.0, 'end_time' => 15.999, 'target_text' => 'The prophet Muhammad sallallahu alaihi wasallam says if it is pure and good, the whole', 'source_text' => 'Nabi Muhammad SAW bersabda, jika ia suci dan baik, seluruh', 'order' => 2],
            ['start_time' => 16.0, 'end_time' => 22.999, 'target_text' => 'body is pure and good. And if it is not pure and good, if it is diseased and bad, the whole body is diseased and bad.', 'source_text' => 'badan menjadi suci dan baik. Dan jika ia tidak suci dan baik, jika ia berpenyakit dan buruk, seluruh badan menjadi berpenyakit dan buruk.', 'order' => 3],
            ['start_time' => 23.0, 'end_time' => 30.999, 'target_text' => 'So if you take a look at the heart, it has the need to be calm, the need to be', 'source_text' => 'Jadi jika kamu melihat hati, ia mempunyai keperluan untuk tenang, keperluan untuk', 'order' => 4],
            ['start_time' => 31.0, 'end_time' => 37.999, 'target_text' => 'nourished. It has the need really to be within a lot of comfort. The only way', 'source_text' => 'disuburkan. Ia mempunyai keperluan untuk benar-benar berada dalam banyak keselesaan. Satu-satunya cara', 'order' => 5],
            ['start_time' => 38.0, 'end_time' => 42.999, 'target_text' => 'you can achieve it is by connecting it to its maker. There\'s no other way.', 'source_text' => 'kamu boleh mencapainya ialah dengan menghubungkannya kepada Penciptanya. Tiada cara lain.', 'order' => 6],
            ['start_time' => 43.0, 'end_time' => 51.999, 'target_text' => 'Allah says indeed those who believe achieve.', 'source_text' => 'Allah berfirman: Sesungguhnya orang-orang yang beriman mencapai ketenangan.', 'order' => 7],
            ['start_time' => 52.0, 'end_time' => 57.999, 'target_text' => 'Those who believe achieve the calmness of the heart, the comfort of the heart by the remembrance of Allah, Allah who', 'source_text' => 'Orang-orang yang beriman mencapai ketenangan hati dan keselesaan hati dengan mengingati Allah, Allah yang', 'order' => 8],
            ['start_time' => 58.0, 'end_time' => 65.999, 'target_text' => 'made it. For you will not achieve or uh it is only by the remembrance of Allah that the heart will achieve its', 'source_text' => 'menciptakannya. Kerana kamu tidak akan mencapai — hanya dengan mengingati Allah hati akan mencapai', 'order' => 9],
            ['start_time' => 66.0, 'end_time' => 72.999, 'target_text' => 'contentment, its fullness, its goodness, its calmness. So when you connect it to', 'source_text' => 'kepuasannya, kelengkapannya, kebaikannya, ketenangannya. Jadi apabila kamu menghubungkannya dengan', 'order' => 10],
            ['start_time' => 73.0, 'end_time' => 80.999, 'target_text' => 'Allah, it will always become better. It will heal. Connecting it to anything besides Allah will break it. it will', 'source_text' => 'Allah, ia akan sentiasa menjadi lebih baik. Ia akan sembuh. Menghubungkannya dengan apa sahaja selain Allah akan merosakkannya. Ia akan', 'order' => 11],
            ['start_time' => 81.0, 'end_time' => 90.999, 'target_text' => 'cause lots of damage and negativity. So this heart as you navigate through life you will notice different aspects of living and as a human it will fluctuate.', 'source_text' => 'menyebabkan banyak kerosakan dan kejahatan. Jadi hati ini, semasa kamu mengharungi kehidupan, kamu akan perhatikan pelbagai aspek kehidupan, dan sebagai manusia ia akan berubah-ubah.', 'order' => 12],
            ['start_time' => 91.0, 'end_time' => 100.999, 'target_text' => 'A day you feel more connected with Allah a day you might feel less connected with Allah perhaps due to materialism due to jealousy, envy, due to people harassing', 'source_text' => 'Suatu hari kamu rasa lebih dekat dengan Allah, suatu hari kamu mungkin rasa kurang dekat dengan Allah, mungkin kerana materialisme, kerana cemburu, hasad, kerana orang mengganggu', 'order' => 13],
            ['start_time' => 101.0, 'end_time' => 108.999, 'target_text' => 'you, attacking you. This happens. It will happen. The only way you are going to achieve comfort and understand the holistic picture is by connecting with', 'source_text' => 'kamu, menyerang kamu. Ini berlaku. Ia akan berlaku. Satu-satunya cara kamu akan mencapai keselesaan dan memahami gambaran menyeluruh ialah dengan berhubung dengan', 'order' => 14],
            ['start_time' => 109.0, 'end_time' => 116.999, 'target_text' => 'Allah. So remember no matter what happens in your life go back to Allah connect it to Allah what should you doar', 'source_text' => 'Allah. Jadi ingatlah, tidak kira apa yang berlaku dalam hidup kamu, kembalilah kepada Allah, hubungkan hati kamu dengan Allah. Apa yang patut kamu lakukan? Zikir,', 'order' => 15],
            ['start_time' => 117.0, 'end_time' => 123.999, 'target_text' => 'the remembrance of Allah subhanan allah alhamdulillah allah abbar repeating words of remembrance of Allah subhanahu', 'source_text' => 'mengingati Allah, subhanallah, alhamdulillah, Allahu Akbar, mengulang-ulang kalimah zikir Allah Subhanahu', 'order' => 16],
            ['start_time' => 124.0, 'end_time' => 130.999, 'target_text' => 'wa ta\'ala is key so when you keep repeating these words you will always achieve lots of comfort these are words', 'source_text' => 'wa Ta\'ala adalah kunci. Jadi apabila kamu terus mengulangi kalimah ini, kamu akan sentiasa memperoleh banyak keselesaan. Ini adalah kalimah-kalimah', 'order' => 17],
            ['start_time' => 131.0, 'end_time' => 138.999, 'target_text' => 'of remembrance it\'s good to know the meanings of these words but it\'s also important that with the meaning you understand that the', 'source_text' => 'zikir. Eloklah mengetahui makna kalimah-kalimah ini, tetapi ia juga penting bahawa bersama makna itu kamu memahami bahawa', 'order' => 18],
            ['start_time' => 139.0, 'end_time' => 147.999, 'target_text' => 'repetition is part of worshiping Allah subhanahu wa ta\'ala. For example, after every prayer, you say subhan Allah 33 times,', 'source_text' => 'pengulangan adalah sebahagian daripada beribadah kepada Allah Subhanahu wa Ta\'ala. Contohnya, selepas setiap solat, kamu mengucapkan subhanallah 33 kali,', 'order' => 19],
            ['start_time' => 148.0, 'end_time' => 160.0, 'target_text' => 'alhamdulillah 33 times, 33 times. And then the statement of praise of Allah and his', 'source_text' => 'alhamdulillah 33 kali, dan 33 kali. Dan kemudian kalimah pujian kepada Allah dan', 'order' => 20],
            ['start_time' => 161.0, 'end_time' => 167.999, 'target_text' => 'oneness. You say that once to make it 100 in total. These are uh words known', 'source_text' => 'keesaan-Nya. Kamu mengucapkannya sekali untuk menjadikannya 100 secara keseluruhan. Ini adalah kalimah-kalimah yang dikenali', 'order' => 21],
            ['start_time' => 168.0, 'end_time' => 174.999, 'target_text' => 'as orkar the remembrance of Allah subhanahu wa ta\'ala. Similarly, when you read the Quran, try and look into its', 'source_text' => 'sebagai zikir, iaitu mengingati Allah Subhanahu wa Ta\'ala. Begitu juga, apabila kamu membaca Al-Quran, cubalah meneliti', 'order' => 22],
            ['start_time' => 175.0, 'end_time' => 183.999, 'target_text' => 'meaning. Read the meaning, understand it, put it into practice, teach it to others. The circle is closed. And what happens? You achieve comfort and', 'source_text' => 'maknanya. Bacalah maknanya, fahamilah, amalkan, dan ajarkan kepada orang lain. Bulatannya tertutup. Dan apa yang berlaku? Kamu memperoleh keselesaan dan', 'order' => 23],
            ['start_time' => 184.0, 'end_time' => 192.999, 'target_text' => 'goodness. The heart is healed. The heart is connected to the right things because the heart has a capacity. When you connect that heart to the wrong things,', 'source_text' => 'kebaikan. Hati menjadi sembuh. Hati dihubungkan dengan perkara yang betul kerana hati mempunyai kapasiti. Apabila kamu menghubungkan hati itu dengan perkara yang salah,', 'order' => 24],
            ['start_time' => 193.0, 'end_time' => 197.999, 'target_text' => 'the capacity becomes depleted and you won\'t have space for the right things.', 'source_text' => 'kapasitinya menjadi habis dan kamu tidak mempunyai ruang untuk perkara yang betul.', 'order' => 25],
            ['start_time' => 198.0, 'end_time' => 203.999, 'target_text' => 'That\'s why it\'s like a seessaw. The more you have of this, the less you have of the other. And the more you have of this, the less you have of the other.', 'source_text' => 'Sebab itulah ia seperti buaian (jungkat-jungkit). Semakin banyak kamu ada yang ini, semakin sedikit yang itu. Dan semakin banyak kamu ada yang ini, semakin sedikit yang itu.', 'order' => 26],
            ['start_time' => 204.0, 'end_time' => 211.999, 'target_text' => 'You need to make sure you fill the heart with that which is pleasing to Allah subhanahu wa ta\'ala. When you repent and seek forgiveness, you\'re healing the', 'source_text' => 'Kamu perlu memastikan kamu mengisi hati dengan apa yang diredai oleh Allah Subhanahu wa Ta\'ala. Apabila kamu bertaubat dan memohon keampunan, kamu sedang menyembuhkan', 'order' => 27],
            ['start_time' => 212.0, 'end_time' => 220.999, 'target_text' => 'heart. It\'s like a gash that you have uh allowed yourself to be injured by when you engage in a sin. In order to heal', 'source_text' => 'hati. Ia seperti luka yang kamu biarkan diri kamu cedera apabila kamu melakukan dosa. Untuk menyembuhkan', 'order' => 28],
            ['start_time' => 221.0, 'end_time' => 228.999, 'target_text' => 'that, you got to repent. Oh Allah, forgive me. I was wrong. I did it when I was uh ignorant. I did it out of human', 'source_text' => 'itu, kamu perlu bertaubat. Ya Allah, ampunilah aku. Aku bersalah. Aku melakukannya ketika aku jahil. Aku melakukannya kerana sifat', 'order' => 29],
            ['start_time' => 229.0, 'end_time' => 234.999, 'target_text' => 'nature, mistake, error, whatever it may have been. Oh Allah, forgive me. Help me. Make me strong. I\'m human. Look at', 'source_text' => 'manusia, kesilapan, kekhilafan, apa sahaja. Ya Allah, ampunilah aku. Bantulah aku. Kuatkanlah aku. Aku manusia. Lihatlah', 'order' => 30],
            ['start_time' => 235.0, 'end_time' => 242.999, 'target_text' => 'Adam. when he did something wrong like I spoke about the gash on the heart itself the healing', 'source_text' => 'Nabi Adam. Apabila beliau melakukan kesilapan — seperti yang saya katakan tentang luka di hati itu sendiri — penyembuhan', 'order' => 31],
            ['start_time' => 243.0, 'end_time' => 251.999, 'target_text' => 'came oh our lord we have wronged ourselves so you recognize who you are and who your lord is you cannot make it without your lord so turn back to Allah', 'source_text' => 'datang dengan: Wahai Tuhan kami, kami telah menzalimi diri kami sendiri. Jadi kenalilah siapa kamu dan siapa Tuhanmu. Kamu tidak mampu melakukannya tanpa Tuhanmu, maka kembalilah kepada Allah.', 'order' => 32],
            ['start_time' => 252.0, 'end_time' => 252.2, 'target_text' => 'oh oh oh oh oh oh oh oh oh oh oh oh oh oh oh oh oh oh oh oh oh oh oh oh oh oh', 'source_text' => 'Oh, oh, oh...', 'order' => 33],
            ['start_time' => 252.0, 'end_time' => 259.999, 'target_text' => 'oh oh oh oh oh oh oh oh oh oh oh oh oh oh oh our lord we\'ve wronged ourselves if you don\'t forgive us if you don\'t have mercy on us we are going to be the losers you don\'t lose Allah never loses', 'source_text' => 'Oh, oh, oh... Wahai Tuhan kami, kami telah menzalimi diri kami sendiri. Jika Engkau tidak mengampuni kami dan tidak memberi rahmat kepada kami, kami pasti menjadi orang-orang yang rugi. Kamu tidak rugi, Allah tidak pernah rugi.', 'order' => 34],
            ['start_time' => 260.0, 'end_time' => 266.999, 'target_text' => 'so clean your heart learn to uh help it grow, engage in repentance, make peace', 'source_text' => 'Jadi sucikan hati kamu, belajarlah membantunya berkembang, lakukan taubat, berdamailah', 'order' => 35],
            ['start_time' => 267.0, 'end_time' => 272.999, 'target_text' => 'with other people as well. Try to forgive and try to um not hurt others.', 'source_text' => 'dengan orang lain juga. Cubalah memaafkan dan cubalah tidak menyakiti orang lain.', 'order' => 36],
            ['start_time' => 273.0, 'end_time' => 278.999, 'target_text' => 'Seek forgiveness from those whom you might have hurt. It\'s something that will really help you liberate yourself.', 'source_text' => 'Mohonlah keampunan daripada mereka yang mungkin pernah kamu sakiti. Ia adalah sesuatu yang akan sangat membantu kamu membebaskan diri kamu.', 'order' => 37],
            ['start_time' => 279.0, 'end_time' => 286.999, 'target_text' => 'When we hold too much and when we hold grudges against this one and that one and we\'re envious and we have jealousy and we haven\'t cleansed the heart of all', 'source_text' => 'Apabila kita menyimpan terlalu banyak dan kita menyimpan dendam terhadap si polan dan si polan, dan kita iri hati dan cemburu serta kita tidak menyucikan hati daripada segala', 'order' => 38],
            ['start_time' => 287.0, 'end_time' => 294.999, 'target_text' => 'these qualities, we actually hurt ourselves and nobody else. So therefore I invite you to come closer to Allah', 'source_text' => 'sifat ini, kita sebenarnya menyakiti diri kita sendiri dan bukan orang lain. Maka sebab itu saya menyeru kamu supaya mendekat kepada Allah', 'order' => 39],
            ['start_time' => 295.0, 'end_time' => 301.999, 'target_text' => 'subhanahu wa ta\'ala by letting go of as much as you can let go of and by remembering Allah obeying the', 'source_text' => 'Subhanahu wa Ta\'ala dengan melepaskan sebanyak yang kamu mampu lepaskan dan dengan mengingati Allah, mematuhi', 'order' => 40],
            ['start_time' => 302.0, 'end_time' => 309.999, 'target_text' => 'instructions of Allah there is no instruction of Allah that he has made obligatory and compulsory except that it is beneficial for you your heart and', 'source_text' => 'Arahan-arahan Allah. Tiada satu pun arahan Allah yang Dia wajibkan dan fardukan melainkan ia bermanfaat untuk kamu, untuk hati kamu, dan', 'order' => 41],
            ['start_time' => 310.0, 'end_time' => 317.999, 'target_text' => 'your entire existence and there is nothing that Allah has made prohibited except that it is harmful for you and it', 'source_text' => 'seluruh kewujudan kamu. Dan tiada sesuatu yang Allah haramkan melainkan ia memudaratkan kamu dan ia', 'order' => 42],
            ['start_time' => 318.0, 'end_time' => 325.999, 'target_text' => 'will hurt you and it is not good for your connection. with him for your living in this world as well as your hereafter. So when you stay away from', 'source_text' => 'akan menyakitimu dan ia tidak baik untuk hubunganmu dengan-Nya, untuk kehidupanmu di dunia ini dan juga akhiratmu. Jadi apabila kamu menjauhi', 'order' => 43],
            ['start_time' => 326.0, 'end_time' => 333.999, 'target_text' => 'prohibitions and engage in what you\'re supposed to be engaging in and you do as much good as you can in the middle, Allah almighty will open your doors.', 'source_text' => 'perkara-perkara yang diharamkan dan melakukan apa yang sepatutnya kamu lakukan serta kamu berbuat sebanyak mungkin kebaikan di antaranya, Allah Yang Maha Berkuasa akan membuka pintu-pintu untukmu.', 'order' => 44],
            ['start_time' => 334.0, 'end_time' => 342.999, 'target_text' => 'Your heart becomes pure and this is why Allah says on the day of judgment everyone', 'source_text' => 'Hati kamu menjadi suci, dan sebab itulah Allah berfirman bahawa pada Hari Kiamat setiap orang', 'order' => 45],
            ['start_time' => 343.0, 'end_time' => 348.999, 'target_text' => 'will be in turbulence in turmoil worried except those who have the sound heart.', 'source_text' => 'akan berada dalam kegelisahan dan kebimbangan melainkan mereka yang mempunyai hati yang sejahtera.', 'order' => 46],
            ['start_time' => 349.0, 'end_time' => 356.999, 'target_text' => 'What is the sound heart? Exactly what we\'re speaking about. It\'s a work in progress from the time you\'re little all', 'source_text' => 'Apakah hati yang sejahtera? Tepat apa yang kita bincangkan. Ia adalah usaha berterusan sejak kamu kecil', 'order' => 47],
            ['start_time' => 357.0, 'end_time' => 364.999, 'target_text' => 'the way to your death when you will meet Allah subhanahu wa ta\'ala. Work on the heart. May Allah Almighty grant us', 'source_text' => 'sehinggalah kematian kamu apabila kamu akan bertemu Allah Subhanahu wa Ta\'ala. Kerjakanlah hati. Semoga Allah Yang Maha Berkuasa mengurniakan kita', 'order' => 48],
            ['start_time' => 365.0, 'end_time' => 374.999, 'target_text' => 'beautiful journeys of the heart so that ultimately we return to him in his favor while he is pleased with us. Amen.', 'source_text' => 'perjalanan hati yang indah supaya akhirnya kita kembali kepada-Nya dengan kurnia-Nya sambil Dia berpuas hati dengan kita. Aamiin.', 'order' => 49],
            ['start_time' => 375.0, 'end_time' => 379.0, 'target_text' => '[Music]', 'source_text' => '[Muzik]', 'order' => 50],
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
