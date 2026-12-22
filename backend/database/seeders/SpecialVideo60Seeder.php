<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo60Seeder extends Seeder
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

        // Special Bilingual Religious Video #60: Employer-Employee Relationship | Mufti Menk
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'Jb3TurcsmsA'],
            [
                'language_id'   => $english->id,
                'title'         => 'Employer-Employee Relationship | Mufti Menk',
                'thumbnail_url' => 'https://img.youtube.com/vi/Jb3TurcsmsA/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 60,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 7.999, 'target_text' => 'It\'s not easy dealing with the difficulty of the employer employee relationship because if I\'m an employer', 'source_text' => 'Bukan mudah menangani kesukaran hubungan majikan dan pekerja, kerana jika saya seorang majikan', 'order' => 1],
            ['start_time' => 8.0, 'end_time' => 16.999, 'target_text' => 'while I need to make sure I\'m disciplined and I want my work done I also need to be kind and generous and to', 'source_text' => 'saya perlu memastikan saya berdisiplin dan saya mahu kerja saya siap, saya juga perlu berbaik hati dan pemurah, dan untuk', 'order' => 2],
            ['start_time' => 17.0, 'end_time' => 23.999, 'target_text' => 'strike the balance between the two is not easy. When I get too friendly they might not work properly they might take', 'source_text' => 'mengimbangi antara keduanya bukanlah mudah. Apabila saya terlalu mesra, mereka mungkin tidak bekerja dengan betul, mereka mungkin mengambil', 'order' => 3],
            ['start_time' => 24.0, 'end_time' => 30.999, 'target_text' => 'advantage of it and if I\'m very hard and harsh they might not like it. So to strike the balance, you need to have the', 'source_text' => 'kesempatan. Dan jika saya terlalu keras dan kasar, mereka mungkin tidak menyukainya. Jadi untuk menyeimbangkannya, anda perlu mempunyai', 'order' => 4],
            ['start_time' => 31.0, 'end_time' => 37.999, 'target_text' => 'correct teaching. Allah Almighty teaches us through the blessed lips of Nabi Muhammad sallallahu alaihi wasallam', 'source_text' => 'ajaran yang betul. Allah Yang Maha Berkuasa mengajar kita melalui lisan Nabi Muhammad SAW yang mulia', 'order' => 5],
            ['start_time' => 38.0, 'end_time' => 44.999, 'target_text' => 'never to burden those who work for us with something they cannot do. I mean if I tell someone can you pick up these', 'source_text' => 'supaya tidak sekali-kali membebankan mereka yang bekerja untuk kita dengan sesuatu yang mereka tidak mampu lakukan. Maksud saya, jika saya berkata kepada seseorang, bolehkah kamu angkat batu-batu', 'order' => 6],
            ['start_time' => 45.0, 'end_time' => 52.999, 'target_text' => 'rocks from here and take them there. I need to ask myself is this person capable of doing it or do they need help? They need help. I should help them', 'source_text' => 'di sini dan bawa ke sana. Saya perlu bertanya pada diri sendiri, adakah orang ini mampu melakukannya atau dia perlukan bantuan? Dia perlukan bantuan. Saya patut membantunya', 'order' => 7],
            ['start_time' => 53.0, 'end_time' => 60.999, 'target_text' => 'or I should get them another person to help. Sometimes a job is for two people to do and you\'ve just employed one.', 'source_text' => 'atau saya patut dapatkan orang lain untuk membantunya. Kadangkala sesuatu kerja itu untuk dua orang dan anda hanya mengambil seorang.', 'order' => 8],
            ['start_time' => 61.0, 'end_time' => 67.999, 'target_text' => 'Learn to pay. When you pay someone, Allah will bless your business because his sustenance is written through your', 'source_text' => 'Belajarlah membayar. Apabila kamu membayar seseorang, Allah akan memberkati perniagaan kamu kerana rezekinya telah ditulis melalui', 'order' => 9],
            ['start_time' => 68.0, 'end_time' => 76.999, 'target_text' => 'business. Look at it that way. Learn to say words of appreciation. Many of us with those who work for us, we always', 'source_text' => 'perniagaan kamu. Lihatlah dari sudut itu. Belajarlah mengucapkan kata-kata penghargaan. Ramai antara kita terhadap mereka yang bekerja untuk kita, kita selalu', 'order' => 10],
            ['start_time' => 77.0, 'end_time' => 83.999, 'target_text' => 'quick to reprimand them when they haven\'t done things properly. But but when they\'ve excelled and they\'ve done', 'source_text' => 'cepat menegur mereka apabila mereka tidak melakukan sesuatu dengan betul. Tetapi apabila mereka cemerlang dan melakukan', 'order' => 11],
            ['start_time' => 84.0, 'end_time' => 91.999, 'target_text' => 'things good, we are very very misily with our good words and compliments. Learn to compliment them. Well done.', 'source_text' => 'sesuatu dengan baik, kita sangat-sangat kedekut dengan kata-kata baik dan pujian. Belajarlah memuji mereka. Syabas.', 'order' => 12],
            ['start_time' => 92.0, 'end_time' => 97.999, 'target_text' => 'Very good. I see. I really see how you did this and I\'m very impressed. Thank you so much. Also, we need to make sure', 'source_text' => 'Bagus sekali. Saya nampak. Saya benar-benar nampak bagaimana kamu melakukannya dan saya sangat kagum. Terima kasih banyak. Kita juga perlu memastikan', 'order' => 13],
            ['start_time' => 98.0, 'end_time' => 104.999, 'target_text' => 'that when a person is unwell, we give them the rest that is required. If Allah', 'source_text' => 'bahawa apabila seseorang sakit, kita memberi mereka rehat yang diperlukan. Jika Allah', 'order' => 14],
            ['start_time' => 105.0, 'end_time' => 111.999, 'target_text' => 'gives you a break when you\'re unwell from fasting and at times from your other obligations, Allah gives you a', 'source_text' => 'memberi kamu kelonggaran ketika kamu sakit daripada berpuasa dan kadangkala daripada kewajipan lain, Allah memberi kamu', 'order' => 15],
            ['start_time' => 112.0, 'end_time' => 120.999, 'target_text' => 'bonus where you don\'t have to stand for prayer. You can sit down, you can lie down and so on. These are pillars of Islam that Allah discounts for those who', 'source_text' => 'bonus di mana kamu tidak perlu berdiri untuk solat. Kamu boleh duduk, boleh baring dan sebagainya. Ini adalah rukun Islam yang Allah beri keringanan kepada mereka yang', 'order' => 16],
            ['start_time' => 121.0, 'end_time' => 128.999, 'target_text' => 'are unwell. And you as an employer do not want to give a break to those who are unwell. Who are you? You\'re not even', 'source_text' => 'sakit. Dan kamu sebagai majikan tidak mahu memberi kelonggaran kepada mereka yang sakit. Siapa kamu? Kamu bukan pun', 'order' => 17],
            ['start_time' => 129.0, 'end_time' => 136.999, 'target_text' => 'the Lord of the worlds. If the Lord of the worlds can discount that which is a pillar of faith because of health', 'source_text' => 'Tuhan semesta alam. Jika Tuhan semesta alam boleh memberi keringanan terhadap apa yang merupakan rukun iman kerana sebab', 'order' => 18],
            ['start_time' => 137.0, 'end_time' => 145.999, 'target_text' => 'reasons, then surely we can also look into uh helping those whom we have employed when they are unwell. This is', 'source_text' => 'kesihatan, maka sudah tentu kita juga boleh melihat untuk membantu mereka yang kita ambil bekerja ketika mereka sakit. Inilah', 'order' => 19],
            ['start_time' => 146.0, 'end_time' => 154.999, 'target_text' => 'how we will deal with the difficulties and this is how we will avoid a lot of it and solve a lot of it. Speak respectfully. Sometimes', 'source_text' => 'cara kita akan menangani kesukaran dan inilah cara kita mengelakkan banyak daripadanya serta menyelesaikan banyak daripadanya. Bercakaplah dengan hormat. Kadangkala', 'order' => 20],
            ['start_time' => 155.0, 'end_time' => 163.999, 'target_text' => 'we have children who come to our businesses or those who work in our houses interact with our children and our children are so rough with them.', 'source_text' => 'kita mempunyai anak-anak yang datang ke perniagaan kita atau mereka yang bekerja di rumah kita berinteraksi dengan anak-anak kita dan anak-anak kita sangat kasar terhadap mereka.', 'order' => 21],
            ['start_time' => 164.0, 'end_time' => 170.999, 'target_text' => 'They treat them like slaves. That is dangerous. You need to stop that. You need to watch it. Sometimes it happens', 'source_text' => 'Mereka melayan mereka seperti hamba. Itu berbahaya. Kamu perlu menghentikannya. Kamu perlu mengawasinya. Kadangkala ia berlaku', 'order' => 22],
            ['start_time' => 171.0, 'end_time' => 179.999, 'target_text' => 'behind your back. You need to understand, put a stop to that. Teach your children from a young age to speak with utmost respect to those who are', 'source_text' => 'di belakang kamu. Kamu perlu faham, hentikan itu. Ajarlah anak-anak kamu sejak kecil untuk bercakap dengan penuh hormat kepada mereka yang', 'order' => 23],
            ['start_time' => 180.0, 'end_time' => 187.999, 'target_text' => 'employed by you or by them because a day might come when your children could be employed by the children of those whom', 'source_text' => 'diambil bekerja oleh kamu atau oleh mereka, kerana mungkin akan tiba satu hari anak-anak kamu diambil bekerja oleh anak-anak mereka yang', 'order' => 24],
            ['start_time' => 188.0, 'end_time' => 194.999, 'target_text' => 'you employed. It can happen. It has happened. And if that day comes, who knows what type of a recompense they', 'source_text' => 'kamu ambil bekerja. Ia boleh berlaku. Ia pernah berlaku. Dan jika hari itu tiba, siapa tahu apakah jenis balasan yang', 'order' => 25],
            ['start_time' => 195.0, 'end_time' => 201.999, 'target_text' => 'will give. May Allah Almighty make it easy for us to navigate through the difficulties of the employer employee', 'source_text' => 'akan mereka berikan. Semoga Allah Yang Maha Berkuasa memudahkan kita mengharungi kesukaran hubungan majikan dan', 'order' => 26],
            ['start_time' => 202.0, 'end_time' => 209.999, 'target_text' => 'relationships. And subhan Allah, we ask Allah to make us the best of employers and to make us the best of employees.', 'source_text' => 'pekerja. Dan subhanallah, kita memohon kepada Allah supaya menjadikan kita sebaik-baik majikan dan menjadikan kita sebaik-baik pekerja.', 'order' => 27],
            ['start_time' => 210.0, 'end_time' => 214.0, 'target_text' => 'Amen.', 'source_text' => 'Aamiin.', 'order' => 28],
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
