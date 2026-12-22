<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo110Seeder extends Seeder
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

        // Special Bilingual Religious Video #110: Praising Your Children | Mufti Menk
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'UPgeOf7Ztjw'],
            [
                'language_id'   => $english->id,
                'title'         => 'Praising Your Children | Mufti Menk',
                'thumbnail_url' => 'https://img.youtube.com/vi/UPgeOf7Ztjw/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 110,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 9.999, 'target_text' => 'Many of us forget to praise the children as they grow older. When they do something wrong, we\'re quick to yell at them. We\'re quick to say things to them.', 'source_text' => 'Ramai di antara kita lupa untuk memuji anak-anak apabila mereka semakin membesar. Apabila mereka melakukan kesilapan, kita cepat menjerit mereka. Kita cepat berkata sesuatu kepada mereka.', 'order' => 1],
            ['start_time' => 10.0, 'end_time' => 18.999, 'target_text' => 'We\'re quick to correct them. Correcting them is a good thing, but yelling at them sometimes we belittle them, which is wrong. Belittling a child is calling', 'source_text' => 'Kita cepat membetulkan mereka. Membetulkan mereka adalah perkara yang baik, tetapi menjerit mereka kadang-kadang kita memperkecilkan mereka, yang mana itu salah. Memperkecilkan seorang kanak-kanak ialah memanggil', 'order' => 2],
            ['start_time' => 19.0, 'end_time' => 23.999, 'target_text' => 'them bad names. Uh making them feel unwanted. Making them feel useless.', 'source_text' => 'mereka dengan nama yang buruk. Membuat mereka berasa tidak diingini. Membuat mereka berasa tidak berguna.', 'order' => 3],
            ['start_time' => 24.0, 'end_time' => 32.999, 'target_text' => 'Telling them you\'re useless. Telling them you know nothing and you\'re never going to pass. Cursing them. All these are prohibited in Islam. It is', 'source_text' => 'Memberitahu mereka kamu tidak berguna. Memberitahu mereka kamu tidak tahu apa-apa dan kamu tidak akan pernah lulus. Mencaci mereka. Semua ini dilarang dalam Islam. Ia', 'order' => 4],
            ['start_time' => 33.0, 'end_time' => 38.999, 'target_text' => 'forbidden. So as the child grows older, learn to correct the child with respect', 'source_text' => 'diharamkan. Jadi apabila anak itu membesar, belajarlah membetulkan anak itu dengan penuh hormat', 'order' => 5],
            ['start_time' => 39.0, 'end_time' => 46.999, 'target_text' => 'and kindness. And then you find during the teenage years, they begin to', 'source_text' => 'dan kasih sayang. Dan kemudian anda akan dapati pada tahun-tahun remaja, mereka mula', 'order' => 6],
            ['start_time' => 47.0, 'end_time' => 53.999, 'target_text' => 'navigate through a period that\'s not easy to go through. And during this time, it\'s very important for us to be', 'source_text' => 'melayari satu tempoh yang bukan mudah dilalui. Dan dalam tempoh ini, sangat penting bagi kita untuk', 'order' => 7],
            ['start_time' => 54.0, 'end_time' => 59.999, 'target_text' => 'very close to them and to offer them good words, to offer them appreciation.', 'source_text' => 'sangat rapat dengan mereka dan memberikan mereka kata-kata yang baik, memberikan mereka penghargaan.', 'order' => 8],
            ['start_time' => 60.0, 'end_time' => 66.999, 'target_text' => 'They\'re being built and molded. The best of words that you utter to your children or the children of others during this', 'source_text' => 'Mereka sedang dibina dan dibentuk. Kata-kata terbaik yang anda ucapkan kepada anak-anak anda atau anak-anak orang lain dalam', 'order' => 9],
            ['start_time' => 67.0, 'end_time' => 74.999, 'target_text' => 'stage are those words that are filled with hope and giving them the strength', 'source_text' => 'peringkat ini ialah kata-kata yang penuh dengan harapan dan memberikan mereka kekuatan', 'order' => 10],
            ['start_time' => 75.0, 'end_time' => 81.999, 'target_text' => 'and the feeling that I can achieve and I will achieve and I\'m good enough and I am normal and I am okay rather than', 'source_text' => 'dan perasaan bahawa saya boleh mencapainya dan saya akan mencapainya dan saya cukup baik dan saya normal dan saya tidak apa-apa bukannya', 'order' => 11],
            ['start_time' => 82.0, 'end_time' => 89.999, 'target_text' => 'making them feel so negative about everything that they won\'t achieve anything at all. They already have a negative mindset. I can\'t do this. I\'m', 'source_text' => 'membuat mereka berasa begitu negatif tentang segala-galanya sehingga mereka tidak akan mencapai apa-apa. Mereka sudah pun mempunyai mentaliti negatif. Saya tidak boleh buat ini. Saya', 'order' => 12],
            ['start_time' => 90.0, 'end_time' => 97.999, 'target_text' => 'not able to do this. I\'m useless. I can\'t. That\'s what they\'ve been told all along. So to help them through these difficult days and difficult through', 'source_text' => 'tidak mampu buat ini. Saya tidak berguna. Saya tidak boleh. Itulah yang telah diberitahu kepada mereka selama ini. Jadi untuk membantu mereka melalui hari-hari yang sukar dan sukar ini', 'order' => 13],
            ['start_time' => 98.0, 'end_time' => 106.999, 'target_text' => 'this difficult phase, we should be role models to them and we should always reassure them. Some parents expect so', 'source_text' => 'fasa yang sukar ini, kita sepatutnya menjadi teladan kepada mereka dan kita sepatutnya sentiasa meyakinkan mereka. Sesetengah ibu bapa mengharapkan begitu', 'order' => 14],
            ['start_time' => 107.0, 'end_time' => 112.999, 'target_text' => 'much from their children that if they have lost a mark or two at school in the examinations, it\'s the end of the world.', 'source_text' => 'banyak daripada anak-anak mereka sehinggakan jika mereka hilang satu atau dua markah di sekolah dalam peperiksaan, ia seolah-olah kiamat.', 'order' => 15],
            ['start_time' => 113.0, 'end_time' => 119.999, 'target_text' => 'That is not acceptable. These examinations that you are belittling them about are not even connected to', 'source_text' => 'Itu tidak boleh diterima. Peperiksaan yang anda memperkecilkan mereka ini sebenarnya tidak berkaitan dengan', 'order' => 16],
            ['start_time' => 120.0, 'end_time' => 128.999, 'target_text' => 'their ultimate success in the eyes of Allah. Perhaps Allah will grant them greater successes as a result of that little failure that they went through. I', 'source_text' => 'kejayaan tertinggi mereka di sisi Allah. Mungkin Allah akan mengurniakan kejayaan yang lebih besar kepada mereka akibat kegagalan kecil yang mereka lalui itu. Saya', 'order' => 17],
            ['start_time' => 129.0, 'end_time' => 136.999, 'target_text' => 'know of people who\'ve dropped out of colleges and become some of the wealthiest people in the world. Subhan Allah. Not to say that it\'s everything', 'source_text' => 'kenal orang yang tercicir daripada kolej dan menjadi antara orang terkaya di dunia. Subhan Allah. Bukannya hendak berkata kekayaan itu segala-galanya,', 'order' => 18],
            ['start_time' => 137.0, 'end_time' => 144.999, 'target_text' => 'to be wealthy, but worldly success part of the equation looks at your wealth.', 'source_text' => 'tetapi kejayaan duniawi sebahagian daripada persamaannya melihat kepada kekayaan anda.', 'order' => 19],
            ['start_time' => 145.0, 'end_time' => 152.999, 'target_text' => 'Whereas the success in the eyes of Allah looks at your connection with him and whether you\'ve reached out to the rest of the creation of Allah subhanahu wa', 'source_text' => 'Manakala kejayaan di sisi Allah melihat kepada hubungan anda dengan-Nya dan sama ada anda menghulurkan bantuan kepada makhluk-makhluk Allah subhanahu wa', 'order' => 20],
            ['start_time' => 153.0, 'end_time' => 160.999, 'target_text' => 'ta\'ala. One thing that many people don\'t realize is our children are a door to paradise. And if we are to serve the', 'source_text' => 'ta\'ala yang lain. Satu perkara yang ramai orang tidak sedari ialah anak-anak kita adalah pintu ke syurga. Dan jika kita melayani', 'order' => 21],
            ['start_time' => 161.0, 'end_time' => 168.999, 'target_text' => 'children in a way that Allah wants us to serve them and help them grow up into fine Muslim men and women, then Allah', 'source_text' => 'anak-anak itu dengan cara yang Allah mahu kita melayani mereka dan membantu mereka membesar menjadi lelaki dan wanita Muslim yang baik, maka Allah', 'order' => 22],
            ['start_time' => 169.0, 'end_time' => 175.999, 'target_text' => 'Almighty will indeed grant us Jenna as a result of this. And if we\'re not going to take that seriously, then we haven\'t', 'source_text' => 'Yang Maha Besar akan mengurniakan syurga kepada kita hasil daripada itu. Dan jika kita tidak mengambilnya dengan serius, maka kita belum', 'order' => 23],
            ['start_time' => 176.0, 'end_time' => 188.0, 'target_text' => 'understood the gift of children. May Allah bless those who don\'t have children with children and grant goodness to all those who do have children and bless them all.', 'source_text' => 'memahami nikmat anak-anak. Semoga Allah mengurniakan anak kepada mereka yang tidak mempunyai anak dan mengurniakan kebaikan kepada semua yang mempunyai anak dan memberkati mereka semua.', 'order' => 24],
            ['start_time' => 189.0, 'end_time' => 193.0, 'target_text' => 'Muhammad.', 'source_text' => 'Muhammad.', 'order' => 25],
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
