<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo100Seeder extends Seeder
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

        // Special Bilingual Religious Video #100: Accidentally Ate in Ramadan? | Mufti Menk | Ramadan 2025
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'dzbF1D84YSk'],
            [
                'language_id'   => $english->id,
                'title'         => 'Accidentally Ate in Ramadan? | Mufti Menk | Ramadan 2025',
                'thumbnail_url' => 'https://img.youtube.com/vi/dzbF1D84YSk/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 100,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 12.0, 'target_text' => 'This audio is brought to you by Muslim Central. Please consider donating to help cover our running cost and future projects by visiting www.muslim central.com/donate.', 'source_text' => 'Audio ini dibawakan kepada anda oleh Muslim Central. Sila pertimbangkan untuk menderma bagi membantu menampung kos operasi dan projek-projek akan datang kami dengan melayari www.muslimcentral.com/donate.', 'order' => 1],
            ['start_time' => 13.0, 'end_time' => 22.999, 'target_text' => 'My brothers and sisters, the month of mercy, something amazing about it is that Allah Almighty is not only merciful', 'source_text' => 'Saudara-saudara sekalian, bulan rahmat, sesuatu yang menakjubkan tentangnya ialah Allah Yang Maha Tinggi bukan sahaja berbelas kasihan', 'order' => 2],
            ['start_time' => 23.0, 'end_time' => 30.999, 'target_text' => 'with regards to forgiveness and your supplications and the fasting being so awesome and the prayers and so on, but', 'source_text' => 'dari segi keampunan, doa-doa kamu, kehebatan puasa dan solat serta sebagainya, tetapi', 'order' => 3],
            ['start_time' => 31.0, 'end_time' => 37.999, 'target_text' => 'rather his mercy extends to the mistakes that you and I may make while we are', 'source_text' => 'rahmat-Nya bahkan meliputi kesilapan-kesilapan yang mungkin dilakukan oleh kamu dan saya ketika kita', 'order' => 4],
            ['start_time' => 38.0, 'end_time' => 49.999, 'target_text' => 'going through the paces in the month of Ramadan. For example,', 'source_text' => 'menjalani ibadah-ibadah dalam bulan Ramadan. Contohnya,', 'order' => 5],
            ['start_time' => 50.0, 'end_time' => 56.999, 'target_text' => 'The prophet peace be upon him speaks about a person who\'s eaten during Ramadan during daytime out of', 'source_text' => 'Nabi sallallahu alaihi wasallam menyebut tentang seseorang yang makan pada bulan Ramadan di siang hari kerana', 'order' => 6],
            ['start_time' => 57.0, 'end_time' => 65.999, 'target_text' => 'forgetfulness. You live on your own or even if you don\'t uh at some point you forgot that you were fasting. You put water to your mouth. You drank a sip.', 'source_text' => 'lupa. Kamu tinggal sendirian atau walaupun tidak, pada suatu ketika kamu lupa bahawa kamu sedang berpuasa. Kamu memasukkan air ke mulut kamu. Kamu minum seteguk.', 'order' => 7],
            ['start_time' => 66.0, 'end_time' => 75.999, 'target_text' => 'You had a bit of food. You might have sat and had a whole meal. And then you realize, hey, hang on. I\'m supposed to be fasting. It happens. It has happened.', 'source_text' => 'Kamu makan sedikit makanan. Mungkin kamu duduk dan makan sehidangan penuh. Kemudian kamu tersedar, eh, tunggu. Saya sepatutnya berpuasa. Ia memang berlaku. Ia pernah berlaku.', 'order' => 8],
            ['start_time' => 76.0, 'end_time' => 83.999, 'target_text' => 'It will always happen. These are mistakes. Listen to the wording of the mercy of Allah. This month of mercy and', 'source_text' => 'Ia akan sentiasa berlaku. Ini adalah kesilapan. Dengarlah pemilihan kata-kata tentang rahmat Allah. Bulan rahmat ini dan', 'order' => 9],
            ['start_time' => 84.0, 'end_time' => 90.999, 'target_text' => 'this is the beauty of the fast and the forgiveness of Allah. So, you know those sometimes with OCD, obviously, it\'s a', 'source_text' => 'inilah keindahan puasa dan keampunan Allah. Jadi anda tahu kadang-kadang mereka yang mengalami OCD, sudah tentu ia adalah', 'order' => 10],
            ['start_time' => 91.0, 'end_time' => 97.999, 'target_text' => 'problem. May Allah grant cure to all of us. But sometimes some of these narrations are so helpful that they', 'source_text' => 'masalah. Semoga Allah menyembuhkan kita semua. Tetapi kadang-kadang sebahagian riwayat ini begitu membantu sehingga ia', 'order' => 11],
            ['start_time' => 98.0, 'end_time' => 106.999, 'target_text' => 'bring a smile to the face. Listen to what the prophet sallallahu alaihi wasallam says whoever forgets while he he or she is fasting', 'source_text' => 'membuatkan kita tersenyum. Dengarlah apa yang Nabi sallallahu alaihi wasallam sabdakan: sesiapa yang lupa ketika dia berpuasa,', 'order' => 12],
            ['start_time' => 107.0, 'end_time' => 113.999, 'target_text' => 'right? Whoever forgets while they\'re fasting. So they ate the person he ate', 'source_text' => 'betul? Sesiapa yang lupa ketika mereka berpuasa. Jadi mereka makan, orang itu makan', 'order' => 13],
            ['start_time' => 114.0, 'end_time' => 122.999, 'target_text' => 'or he drank referring to she or a group or whoever else it may be a group meaning sometimes there could be a chance the chances are diminished the', 'source_text' => 'atau minum, merujuk kepada dia perempuan atau sekumpulan orang atau sesiapa sahaja, mungkin sekumpulan, maksudnya kadang-kadang ada kemungkinan, peluang itu semakin kecil', 'order' => 14],
            ['start_time' => 123.0, 'end_time' => 135.0, 'target_text' => 'minute there is more than one person they are smaller but there is a possibility. So if the person eats or drinks, they should complete the fast.', 'source_text' => 'apabila ada lebih daripada seorang, ia lebih kecil, tetapi masih ada kemungkinan. Jadi jika seseorang makan atau minum, mereka hendaklah menyempurnakan puasa.', 'order' => 15],
            ['start_time' => 138.0, 'end_time' => 146.999, 'target_text' => 'They should not consider it broken. They should not consider it null and void because listen to what the end says.', 'source_text' => 'Mereka tidak sepatutnya menganggap puasa itu batal. Mereka tidak sepatutnya menganggapnya terbatal dan tidak sah kerana dengarlah apa yang disebut di akhir hadis.', 'order' => 16],
            ['start_time' => 147.0, 'end_time' => 155.999, 'target_text' => 'Amazing. Amazing. Obviously, it\'s forgetfulness. You forgot completely slip of the mind. You ate, you drank. Be it a little', 'source_text' => 'Menakjubkan. Menakjubkan. Sudah tentu, ia adalah kelupaan. Kamu terlupa sepenuhnya, terlepas dari fikiran. Kamu makan, kamu minum. Sama ada sedikit', 'order' => 17],
            ['start_time' => 156.0, 'end_time' => 163.999, 'target_text' => 'or a lot, a full meal or just a sip. The hadith', 'source_text' => 'atau banyak, sehidangan penuh atau hanya seteguk. Hadis itu', 'order' => 18],
            ['start_time' => 164.0, 'end_time' => 172.999, 'target_text' => 'says because indeed Allah is the one who fed him or quenched his thirst. Allah', 'source_text' => 'menyatakan kerana sesungguhnya Allah-lah yang memberi dia makan atau menghilangkan dahaganya. Allah', 'order' => 19],
            ['start_time' => 173.0, 'end_time' => 180.999, 'target_text' => 'was the one who decided I want to provide this person with some sustenance. I\'m going to make them forget and they\'re going to have meals', 'source_text' => 'yang telah memutuskan, Aku mahu memberi orang ini sedikit rezeki. Aku akan membuatkan dia lupa dan dia akan makan', 'order' => 20],
            ['start_time' => 181.0, 'end_time' => 187.999, 'target_text' => 'and then they\'re going to remember once they\'re done that hey I was fasting now subhan Allah that\'s the', 'source_text' => 'dan kemudian dia akan teringat setelah selesai bahawa eh, saya tadi sedang berpuasa. Subhan Allah, itulah', 'order' => 21],
            ['start_time' => 188.0, 'end_time' => 195.999, 'target_text' => 'mercy of Allah there cannot be something greater than the mercy of Allah it is something worth pondering', 'source_text' => 'rahmat Allah, tiada sesuatu yang lebih besar daripada rahmat Allah. Ia adalah sesuatu yang wajar direnungkan.', 'order' => 22],
            ['start_time' => 196.0, 'end_time' => 207.999, 'target_text' => 'over that\'s why I always say any act of worship as man we are taught to do our best but human error will happen you will make mistakes I will make mistakes.', 'source_text' => 'Itulah sebabnya saya selalu berkata dalam apa-apa amal ibadah, sebagai manusia kita diajar untuk melakukan yang terbaik, tetapi kesilapan manusia akan berlaku, kamu akan tersilap, saya akan tersilap.', 'order' => 23],
            ['start_time' => 208.0, 'end_time' => 214.999, 'target_text' => 'Those little blunders are always forgiven and excused by Allah. You\'ve made wudoo and you did it to the best of', 'source_text' => 'Kesilapan-kesilapan kecil itu sentiasa diampuni dan dimaafkan oleh Allah. Kamu telah berwuduk dan kamu melakukannya sedaya', 'order' => 24],
            ['start_time' => 215.0, 'end_time' => 222.999, 'target_text' => 'your ability. Move on. Don\'t start thinking did air, did this wash, did that wash, did because sometimes it can become a sickness. You can become', 'source_text' => 'mampu. Teruskan. Jangan mula berfikir, adakah angin ini membatalkan wuduk, adakah ini tercuci, adakah itu tercuci, kerana kadang-kadang ia boleh menjadi satu penyakit. Kamu boleh menjadi', 'order' => 25],
            ['start_time' => 223.0, 'end_time' => 231.999, 'target_text' => 'obsessed with that. You know what? You did your best. Move on. A little bit here and there is always forgiven by Allah subhanahu wa ta\'ala. If it is out', 'source_text' => 'terlalu taksub dengannya. Kamu tahu apa? Kamu telah melakukan yang terbaik. Teruskan. Sedikit kesilapan di sana sini sentiasa diampuni oleh Allah subhanahu wa ta\'ala. Jika ia di luar', 'order' => 26],
            ['start_time' => 232.0, 'end_time' => 239.999, 'target_text' => 'of human nature, I\'m a human being. I cannot know certain things because I don\'t have eyes behind my head and', 'source_text' => 'fitrah manusia, saya seorang manusia. Saya tidak boleh mengetahui perkara tertentu kerana saya tidak mempunyai mata di belakang kepala saya, dan', 'order' => 27],
            ['start_time' => 240.0, 'end_time' => 247.999, 'target_text' => 'sometimes my memory might fail me. A few other things might happen to me as a human being. I might think something is done and it\'s not really actually done.', 'source_text' => 'kadang-kadang ingatan saya mungkin mengecewakan saya. Beberapa perkara lain mungkin berlaku kepada saya sebagai manusia. Saya mungkin menyangka sesuatu telah dilakukan sedangkan sebenarnya ia belum dilakukan.', 'order' => 28],
            ['start_time' => 248.0, 'end_time' => 256.999, 'target_text' => 'You know what? Allah almighty knows best. That\'s what it is. So there are things like this where Allah has just let it be and said, you know what, don\'t', 'source_text' => 'Kamu tahu apa? Allah Yang Maha Tinggi lebih mengetahui. Itulah hakikatnya. Jadi ada perkara seperti ini di mana Allah membiarkannya dan berfirman, kamu tahu apa, jangan', 'order' => 29],
            ['start_time' => 257.0, 'end_time' => 261.999, 'target_text' => 'worry. You are fasting. You are not supposed to eat from morning to evening.', 'source_text' => 'risau. Kamu sedang berpuasa. Kamu tidak sepatutnya makan dari pagi hingga petang.', 'order' => 30],
            ['start_time' => 262.0, 'end_time' => 268.999, 'target_text' => 'You ate. You had a full meal. You You didn\'t remember. You forgot about it. We', 'source_text' => 'Kamu telah makan. Kamu makan sehidangan penuh. Kamu tidak ingat. Kamu telah melupakannya. Kami', 'order' => 31],
            ['start_time' => 269.0, 'end_time' => 275.999, 'target_text' => 'still will consider that entire fast valid. Subhan Allah. Look at the prayer.', 'source_text' => 'tetap akan menganggap keseluruhan puasa itu sah. Subhan Allah. Lihatlah solat.', 'order' => 32],
            ['start_time' => 276.0, 'end_time' => 286.999, 'target_text' => 'You\'re supposed to wash yourself with water when you want to cleanse. If there is no water, you\'re allowed to use dust.', 'source_text' => 'Kamu sepatutnya membersihkan diri dengan air apabila kamu mahu bersuci. Jika tiada air, kamu dibenarkan menggunakan debu.', 'order' => 33],
            ['start_time' => 287.0, 'end_time' => 294.999, 'target_text' => 'Dust. Imagine. in order to arrive at a level of purity. It\'s called I can use the dirt and the dust on on certain', 'source_text' => 'Debu. Bayangkan. Untuk mencapai tahap kesucian. Ia dipanggil... saya boleh menggunakan tanah dan debu pada permukaan-permukaan tertentu,', 'order' => 34],
            ['start_time' => 295.0, 'end_time' => 302.999, 'target_text' => 'surfaces, right? In order to cleanse and I know for a fact that I\'m not cleaned with water. In fact, I know you know', 'source_text' => 'betul? Untuk bersuci sedangkan saya tahu pasti bahawa saya tidak bersih dengan air. Sebenarnya, saya tahu, anda tahu', 'order' => 35],
            ['start_time' => 303.0, 'end_time' => 309.999, 'target_text' => 'what that teaches us a lot. It\'s the mercy of Allah. Another point of the mercy of Allah, like we\'ve said in the', 'source_text' => 'betapa banyaknya ia mengajar kita. Itulah rahmat Allah. Satu lagi perkara tentang rahmat Allah, seperti yang telah kita sebut sebelum', 'order' => 36],
            ['start_time' => 310.0, 'end_time' => 315.999, 'target_text' => 'past, you\'re unwell, you\'re allowed to you\'re allowed to fast on another day.', 'source_text' => 'ini, jika kamu sakit, kamu dibenarkan untuk berpuasa pada hari yang lain.', 'order' => 37],
            ['start_time' => 316.0, 'end_time' => 323.999, 'target_text' => 'And don\'t even feel bad about it. It\'s a discount from Allah. You are unwell, you can fast on another day. You have the choice. If you are able to fast it, fast', 'source_text' => 'Dan jangan sekali-kali berasa bersalah tentangnya. Ia adalah kelonggaran daripada Allah. Kamu sakit, kamu boleh berpuasa pada hari yang lain. Kamu mempunyai pilihan. Jika kamu mampu berpuasa, berpuasalah', 'order' => 38],
            ['start_time' => 324.0, 'end_time' => 331.999, 'target_text' => 'it. If you feel I am able but it\'s going to bother me, affect my fast, affect my health, sorry, because I am unwell. So,', 'source_text' => 'padanya. Jika kamu rasa saya mampu tetapi ia akan mengganggu saya, menjejaskan puasa saya, menjejaskan kesihatan saya, tidak mengapa, kerana saya sakit. Jadi,', 'order' => 39],
            ['start_time' => 332.0, 'end_time' => 339.999, 'target_text' => 'for as long as you\'re unwell, you can fast on another day. When you\'re traveling, the same rule applies. You can fast on another day. It\'s fine. Even', 'source_text' => 'selama mana kamu sakit, kamu boleh berpuasa pada hari yang lain. Peraturan yang sama terpakai apabila kamu bermusafir. Kamu boleh berpuasa pada hari yang lain. Tidak mengapa. Walaupun', 'order' => 40],
            ['start_time' => 340.0, 'end_time' => 344.0, 'target_text' => 'if you\'ve missed a few fasts, you know, subhan Allah. Thank Allah for his mercy. Beautiful month of Ramadan.', 'source_text' => 'jika kamu telah terlepas beberapa puasa, anda tahu, subhan Allah. Berterima kasihlah kepada Allah atas rahmat-Nya. Bulan Ramadan yang indah.', 'order' => 41],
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
