<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo63Seeder extends Seeder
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

        // Special Bilingual Religious Video #63: Health is a Gift | Mufti Menk
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'h0gEdRfGom4'],
            [
                'language_id'   => $english->id,
                'title'         => 'Health is a Gift | Mufti Menk',
                'thumbnail_url' => 'https://img.youtube.com/vi/h0gEdRfGom4/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 63,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 2.0, 'end_time' => 10.999, 'target_text' => 'Welcome to this episode of dealing with difficulty. Health is a gift from Allah subhanahu wa ta\'ala. He\'s definitely made some of us healthier than others.', 'source_text' => 'Selamat datang ke episod menangani kesukaran ini. Kesihatan adalah kurnia daripada Allah Subhanahu wa Ta\'ala. Dia telah menjadikan sebahagian antara kita lebih sihat daripada yang lain.', 'order' => 1],
            ['start_time' => 11.0, 'end_time' => 17.999, 'target_text' => 'Some have struggles from the point of birth. May Allah grant them goodness and may Allah make it easy for them and', 'source_text' => 'Sebahagiannya bergelut sejak dari lahir. Semoga Allah mengurniakan kebaikan kepada mereka dan semoga Allah memudahkan urusan mereka serta', 'order' => 2],
            ['start_time' => 18.0, 'end_time' => 25.999, 'target_text' => 'their parents. My brothers and sisters, we take health for granted. And this is why one of the things that the prophet', 'source_text' => 'ibu bapa mereka. Saudara-saudaraku sekalian, kita menganggap kesihatan sebagai perkara biasa. Dan sebab itulah salah satu perkara yang diberitahu oleh Nabi', 'order' => 3],
            ['start_time' => 26.0, 'end_time' => 38.0, 'target_text' => 'Muhammad sallallahu alaihi wasallam has told us about is the two gifts that people take for granted. He says', 'source_text' => 'Muhammad SAW kepada kita ialah tentang dua nikmat yang dianggap remeh oleh orang ramai. Baginda bersabda,', 'order' => 4],
            ['start_time' => 39.0, 'end_time' => 45.999, 'target_text' => 'there are two gifts of Allah subhanahu wa ta\'ala that many people are deceived regarding. Many people take for granted.', 'source_text' => 'ada dua nikmat daripada Allah Subhanahu wa Ta\'ala yang ramai orang tertipu mengenainya. Ramai orang menganggapnya biasa.', 'order' => 5],
            ['start_time' => 46.0, 'end_time' => 52.999, 'target_text' => 'What are they? Good health and your spare time. People are lazy. They don\'t use their spare time in a productive way', 'source_text' => 'Apakah itu? Kesihatan yang baik dan masa lapang kamu. Orang ramai malas. Mereka tidak menggunakan masa lapang mereka secara produktif', 'order' => 6],
            ['start_time' => 53.0, 'end_time' => 61.999, 'target_text' => 'and then when it\'s not there they need the time to do something productive but they no longer have it. Similarly with health when we have health and we don\'t', 'source_text' => 'dan kemudian apabila ia tiada, mereka memerlukan masa untuk melakukan sesuatu yang produktif tetapi mereka tidak lagi memilikinya. Begitu juga dengan kesihatan. Apabila kita sihat dan kita tidak', 'order' => 7],
            ['start_time' => 62.0, 'end_time' => 68.999, 'target_text' => 'do what we\'re supposed to be doing beginning with our fulfillment of the obligations unto us like prayer and', 'source_text' => 'melakukan apa yang sepatutnya kita lakukan, bermula dengan menunaikan kewajipan kita seperti solat dan', 'order' => 8],
            ['start_time' => 69.0, 'end_time' => 76.999, 'target_text' => 'fasting and so on. Then a day comes when the health is no longer and we realize the importance of those things we were', 'source_text' => 'puasa dan sebagainya. Maka tiba satu hari apabila kesihatan tidak lagi ada dan kita menyedari kepentingan perkara-perkara yang kita', 'order' => 9],
            ['start_time' => 77.0, 'end_time' => 82.999, 'target_text' => 'supposed to do starting with our obligations but going on to that which may not be an obligation but something', 'source_text' => 'sepatutnya lakukan, bermula dengan kewajipan kita, kemudian berlanjutan kepada perkara yang mungkin bukan kewajipan tetapi sesuatu', 'order' => 10],
            ['start_time' => 83.0, 'end_time' => 91.999, 'target_text' => 'beneficial. So this is why when a person goes through sickness what we need to realize is Allah rewards you for every', 'source_text' => 'yang bermanfaat. Jadi inilah sebabnya apabila seseorang melalui sakit, apa yang perlu kita sedari ialah Allah membalas kamu bagi setiap', 'order' => 11],
            ['start_time' => 92.0, 'end_time' => 100.999, 'target_text' => 'moment of sabur that you bear. Allah will reward you for every moment of patience that you bore. Each moment that', 'source_text' => 'saat kesabaran yang kamu tanggung. Allah akan membalas kamu bagi setiap saat kesabaran yang kamu tanggung. Setiap saat', 'order' => 12],
            ['start_time' => 101.0, 'end_time' => 113.0, 'target_text' => 'you did not curse or swear and you just took it in your stride, you prayed to Allah Almighty, pray for cure, but you', 'source_text' => 'kamu tidak mencaci atau memaki dan kamu hanya menerimanya dengan tenang, kamu berdoa kepada Allah Yang Maha Berkuasa, memohon penyembuhan, tetapi kamu...', 'order' => 13],
            ['start_time' => 115.0, 'end_time' => 123.999, 'target_text' => 'It is said that a person who\'s terminally ill, the patience that they bear will be enough to get them into Jenna by the will of Allah subhanahu wa', 'source_text' => 'Dikatakan bahawa seseorang yang sakit terminal, kesabaran yang mereka tanggung akan cukup untuk memasukkan mereka ke dalam Jannah dengan kehendak Allah Subhanahu wa', 'order' => 14],
            ['start_time' => 124.0, 'end_time' => 130.999, 'target_text' => 'ta\'ala. Because if they see or when they see the reward of their patience on the day of judgment and the surrendering to', 'source_text' => 'Ta\'ala. Kerana jika mereka melihat atau apabila mereka melihat ganjaran kesabaran mereka pada Hari Kiamat dan penyerahan diri kepada', 'order' => 15],
            ['start_time' => 131.0, 'end_time' => 139.999, 'target_text' => 'the decree of Allah for them, they will they will have they will hope that they were sick or ill for a longer time so', 'source_text' => 'ketetapan Allah bagi mereka, mereka akan... mereka akan berharap agar mereka sakit untuk tempoh yang lebih lama', 'order' => 16],
            ['start_time' => 140.0, 'end_time' => 147.999, 'target_text' => 'that they could have had a bigger reward because the reward is multiplied. Your health is an ama meaning it\'s a trust', 'source_text' => 'supaya mereka dapat memperoleh ganjaran yang lebih besar kerana ganjaran itu digandakan. Kesihatan kamu adalah amanah, iaitu satu kepercayaan', 'order' => 17],
            ['start_time' => 148.0, 'end_time' => 155.999, 'target_text' => 'entrusted to you by Allah. you have a cough, you have a flu, you have something light, you may want to try out home remedies, but do something about', 'source_text' => 'yang diamanahkan kepada kamu oleh Allah. Kamu batuk, kamu selesema, kamu ada sesuatu yang ringan, kamu mungkin mahu mencuba ubat-ubatan rumah, tetapi lakukanlah sesuatu untuk', 'order' => 18],
            ['start_time' => 156.0, 'end_time' => 164.999, 'target_text' => 'it. Similarly, before that, don\'t do something that\'s going to mess your health. I went out on a cold night without a little jacket and I thought I', 'source_text' => 'mengatasinya. Begitu juga, sebelum itu, jangan lakukan sesuatu yang akan merosakkan kesihatan kamu. Saya keluar pada malam yang sejuk tanpa jaket nipis dan saya fikir saya', 'order' => 19],
            ['start_time' => 165.0, 'end_time' => 172.999, 'target_text' => 'was very brave. I came back very ill and sick. We went to swim in the cold water in the middle of winter and we didn\'t have jackets and we didn\'t you know that', 'source_text' => 'sangat berani. Saya pulang dalam keadaan sakit teruk. Kami pergi berenang dalam air sejuk di pertengahan musim sejuk dan kami tiada jaket dan kamu tidak... kamu tahu bahawa', 'order' => 20],
            ['start_time' => 173.0, 'end_time' => 178.999, 'target_text' => 'what you did caused the problem. So in that case, Allah holds you accountable.', 'source_text' => 'apa yang kamu lakukan telah menyebabkan masalah itu. Jadi dalam keadaan itu, Allah meminta pertanggungjawaban daripada kamu.', 'order' => 21],
            ['start_time' => 179.0, 'end_time' => 186.999, 'target_text' => 'Allah holds you accountable. He expects you to take heed. Put on your little jackets if it\'s cold and use your common', 'source_text' => 'Allah meminta pertanggungjawaban daripada kamu. Dia mengharapkan kamu mengambil perhatian. Pakailah jaket nipis kamu jika sejuk dan gunakanlah akal yang waras', 'order' => 22],
            ['start_time' => 187.0, 'end_time' => 197.999, 'target_text' => 'sense in order to save yourself from throwing yourself into destruction with your own hands.', 'source_text' => 'untuk menyelamatkan diri kamu daripada menghumbankan diri kamu ke dalam kebinasaan dengan tangan kamu sendiri.', 'order' => 23],
            ['start_time' => 198.0, 'end_time' => 204.999, 'target_text' => 'Don\'t throw yourselves with your own hands into destruction. That\'s Allah\'s instruction. But if you do happen to', 'source_text' => 'Jangan humbankan diri kamu dengan tangan kamu sendiri ke dalam kebinasaan. Itulah perintah Allah. Tetapi jika kamu kebetulan', 'order' => 24],
            ['start_time' => 205.0, 'end_time' => 212.999, 'target_text' => 'then get ill and sick, make sure you do something about it. Be it something as simple as maybe just a nasal a nasal', 'source_text' => 'kemudian jatuh sakit, pastikan kamu melakukan sesuatu untuk mengatasinya. Sama ada perkara semudah titisan hidung atau', 'order' => 25],
            ['start_time' => 213.0, 'end_time' => 220.999, 'target_text' => 'drip or something like a headache, try to do something about it and Allah will reward you. Because every time you try', 'source_text' => 'sesuatu seperti sakit kepala, cubalah lakukan sesuatu untuk mengatasinya dan Allah akan membalas kamu. Kerana setiap kali kamu mencuba', 'order' => 26],
            ['start_time' => 221.0, 'end_time' => 227.999, 'target_text' => 'and heal yourself with something you and the intention is for me to look after', 'source_text' => 'dan menyembuhkan diri kamu dengan sesuatu, dan niatnya ialah untuk saya menjaga', 'order' => 27],
            ['start_time' => 228.0, 'end_time' => 234.999, 'target_text' => 'this trust known as the body that I have been entrusted with Allah will reward you and then if it is something more', 'source_text' => 'amanah yang dikenali sebagai tubuh badan yang telah diamanahkan kepada saya oleh Allah, Allah akan membalas kamu. Dan kemudian jika ia adalah sesuatu yang lebih', 'order' => 28],
            ['start_time' => 235.0, 'end_time' => 241.999, 'target_text' => 'serious you would need to visit the doctor. Visiting the doctor is not defying the decree of Allah but rather', 'source_text' => 'serius, kamu perlu berjumpa doktor. Berjumpa doktor bukanlah menentang ketetapan Allah, sebaliknya', 'order' => 29],
            ['start_time' => 242.0, 'end_time' => 248.999, 'target_text' => 'it\'s part of the plan of Allah. Allah did something to you that required that you went to seek help from a person who', 'source_text' => 'ia adalah sebahagian daripada rancangan Allah. Allah menurunkan sesuatu ke atas kamu yang memerlukan kamu mencari pertolongan daripada seseorang yang', 'order' => 30],
            ['start_time' => 249.0, 'end_time' => 256.999, 'target_text' => 'is a professional in that particular field. So you came out and you sought the help of a doctor. He told you we', 'source_text' => 'merupakan profesional dalam bidang itu. Jadi kamu keluar dan kamu memohon pertolongan doktor. Dia memberitahu kamu kami', 'order' => 31],
            ['start_time' => 257.0, 'end_time' => 262.999, 'target_text' => 'need to operate on you. May Allah make it easy. Take it in your stride. You might want to go for a second opinion.', 'source_text' => 'perlu menjalankan pembedahan ke atas kamu. Semoga Allah memudahkan. Terimalah dengan tenang. Kamu mungkin mahu mendapatkan pendapat kedua.', 'order' => 32],
            ['start_time' => 263.0, 'end_time' => 271.999, 'target_text' => 'You might want to see if there is alternative remedies and if not you will need to make a decision to go for that procedure. Ask Allah\'s help and Allah', 'source_text' => 'Kamu mungkin mahu melihat sama ada terdapat ubat alternatif dan jika tidak, kamu perlu membuat keputusan untuk menjalani prosedur itu. Mohonlah pertolongan Allah dan Allah', 'order' => 33],
            ['start_time' => 272.0, 'end_time' => 278.999, 'target_text' => 'Almighty will open your doors. So learn to pray for others. Learn to visit others. Inquire about others. Feel the', 'source_text' => 'Yang Maha Berkuasa akan membuka pintu-pintu untuk kamu. Jadi belajarlah berdoa untuk orang lain. Belajarlah melawat orang lain. Tanyakan khabar orang lain. Rasakan', 'order' => 34],
            ['start_time' => 279.0, 'end_time' => 285.999, 'target_text' => 'pain when someone else is unwell. And reach out to them in whatever way you can. Contribute towards the costs of', 'source_text' => 'penderitaan apabila orang lain sakit. Dan hulurkan bantuan kepada mereka dengan apa cara yang mampu. Sumbanglah ke arah', 'order' => 35],
            ['start_time' => 286.0, 'end_time' => 293.999, 'target_text' => 'medical expenses for others who cannot afford it to your ability. Whatever you can do,', 'source_text' => 'kos perubatan bagi orang lain yang tidak mampu mengikut kemampuan kamu. Apa sahaja yang mampu kamu lakukan,', 'order' => 36],
            ['start_time' => 294.0, 'end_time' => 300.999, 'target_text' => 'let\'s get it done. Inshallah. You you hear that someone else is struggling to pay a bill. You can help with a dollar,', 'source_text' => 'mari kita lakukan. Insya-Allah. Kamu dengar seseorang lain bergelut membayar bil. Kamu boleh membantu dengan satu dolar,', 'order' => 37],
            ['start_time' => 301.0, 'end_time' => 309.999, 'target_text' => '$5 help. and Allah Almighty will bless you with good health. Similarly, don\'t take the gifts of Allah and the favors of Allah for granted. Ponder over the', 'source_text' => 'lima dolar, tolonglah. Dan Allah Yang Maha Berkuasa akan memberkati kamu dengan kesihatan yang baik. Begitu juga, jangan mengambil kurnia dan nikmat Allah', 'order' => 38],
            ['start_time' => 310.0, 'end_time' => 313.999, 'target_text' => 'favors of Allah and utilize them inshallah in the best possible way.', 'source_text' => 'sebagai perkara biasa. Renungkanlah nikmat-nikmat Allah dan manfaatkannya insya-Allah dengan cara yang terbaik.', 'order' => 39],
            ['start_time' => 314.0, 'end_time' => 320.999, 'target_text' => 'Allah will grant you the best of this world and the next. May Allah grant cure to all those who are sick and ill and help us deal with the difficulty of', 'source_text' => 'Allah akan mengurniakan kepada kamu yang terbaik di dunia dan akhirat. Semoga Allah mengurniakan penyembuhan kepada semua yang sakit dan tidak sihat, serta membantu kita menangani kesukaran', 'order' => 40],
            ['start_time' => 321.0, 'end_time' => 329.999, 'target_text' => 'sickness. And may Allah Almighty reward all those taking care of those who are ill and sick. Amen.', 'source_text' => 'penyakit. Dan semoga Allah Yang Maha Berkuasa membalas semua yang menjaga mereka yang sakit. Aamiin.', 'order' => 41],
            ['start_time' => 330.0, 'end_time' => 334.0, 'target_text' => 'Muhammad.', 'source_text' => 'Muhammad.', 'order' => 42],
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
