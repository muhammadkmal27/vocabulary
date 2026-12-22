<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo62Seeder extends Seeder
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

        // Special Bilingual Religious Video #62: The Struggles of Reverts | Mufti Menk
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => '3_TAFkmlenM'],
            [
                'language_id'   => $english->id,
                'title'         => 'The Struggles of Reverts | Mufti Menk',
                'thumbnail_url' => 'https://img.youtube.com/vi/3_TAFkmlenM/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 62,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 5.999, 'target_text' => 'My brothers and sisters, it\'s not easy to be a revert.', 'source_text' => 'Saudara-saudaraku sekalian, bukan mudah untuk menjadi seorang mualaf.', 'order' => 1],
            ['start_time' => 6.0, 'end_time' => 14.999, 'target_text' => 'The challenges faced by reverts and the difficulties they have to deal with are unique. Each one has a story to tell.', 'source_text' => 'Cabaran yang dihadapi oleh para mualaf dan kesukaran yang mereka hadapi adalah unik. Setiap seorang mempunyai cerita untuk dikongsikan.', 'order' => 2],
            ['start_time' => 15.0, 'end_time' => 23.999, 'target_text' => 'sometimes sit and listen to some of these stories in order to show you how privileged you are and in order to help', 'source_text' => 'Kadangkala duduklah dan dengarlah sebahagian cerita ini untuk menunjukkan kepada kamu betapa bertuahnya kamu, dan untuk membantu', 'order' => 3],
            ['start_time' => 24.0, 'end_time' => 30.999, 'target_text' => 'you realize how to reach out to these brothers and sisters of ours all from', 'source_text' => 'kamu menyedari bagaimana menghulurkan bantuan kepada saudara-saudara kita ini yang datang daripada', 'order' => 4],
            ['start_time' => 31.0, 'end_time' => 39.999, 'target_text' => 'different backgrounds from different families. They love their families too in most cases. They have communities.', 'source_text' => 'pelbagai latar belakang, daripada keluarga yang berbeza. Mereka juga menyayangi keluarga mereka dalam kebanyakan kes. Mereka mempunyai komuniti.', 'order' => 5],
            ['start_time' => 40.0, 'end_time' => 45.999, 'target_text' => 'It\'s not easy when you know I\'d like to say my shahada. I\'d like to be for', 'source_text' => 'Bukan mudah apabila kamu berkata, saya ingin mengucap syahadah. Saya ingin menjadi, contohnya,', 'order' => 6],
            ['start_time' => 46.0, 'end_time' => 53.999, 'target_text' => 'example a Muslim, revert to Islam. It\'s not easy. Don\'t take it for granted.', 'source_text' => 'seorang Muslim, memeluk Islam. Ia bukan mudah. Jangan menganggapnya sebagai perkara biasa.', 'order' => 7],
            ['start_time' => 54.0, 'end_time' => 60.999, 'target_text' => 'When people have done that, congratulations to you. We apologize for not being able to be there for you the', 'source_text' => 'Apabila orang telah melakukannya, tahniah buat kamu. Kami memohon maaf kerana tidak dapat hadir untuk kamu', 'order' => 8],
            ['start_time' => 61.0, 'end_time' => 67.999, 'target_text' => 'way we should be for you. There are two or three different aspects of this particular topic. One is from the revert', 'source_text' => 'sebagaimana sepatutnya kami hadir untuk kamu. Terdapat dua atau tiga aspek berbeza dalam topik ini. Pertama, daripada mualaf', 'order' => 9],
            ['start_time' => 68.0, 'end_time' => 76.999, 'target_text' => 'himself or herself. Don\'t expect people to help and assist. Lower your expectations from community and from', 'source_text' => 'itu sendiri. Jangan mengharapkan orang lain membantu dan menolong. Rendahkan jangkaan kamu terhadap komuniti dan terhadap', 'order' => 10],
            ['start_time' => 77.0, 'end_time' => 84.999, 'target_text' => 'people around you. Secondly, people may bombard you about what you need to change so quickly. Whereas they won\'t', 'source_text' => 'orang di sekeliling kamu. Kedua, orang ramai mungkin membombardir kamu tentang apa yang perlu kamu ubah dengan begitu cepat. Sedangkan mereka tidak', 'order' => 11],
            ['start_time' => 85.0, 'end_time' => 91.999, 'target_text' => 'think about where you were and how far you\'ve come. So Allah appreciates what', 'source_text' => 'memikirkan di mana kamu dahulu dan sejauh mana kamu telah datang. Maka Allah menghargai apa yang', 'order' => 12],
            ['start_time' => 92.0, 'end_time' => 99.999, 'target_text' => 'you\'ve done. You know what? block your ears from the noise that people are making. Otherwise, you will become', 'source_text' => 'telah kamu lakukan. Tahukah kamu? Tutup telinga kamu daripada bisingnya apa yang diperkatakan orang. Jika tidak, kamu akan menjadi', 'order' => 13],
            ['start_time' => 100.0, 'end_time' => 107.999, 'target_text' => 'disheartened and perhaps in their excitement to see you do the right things, they don\'t realize your', 'source_text' => 'tawar hati. Mungkin dalam keterujaan mereka melihat kamu melakukan perkara yang betul, mereka tidak menyedari', 'order' => 14],
            ['start_time' => 108.0, 'end_time' => 116.999, 'target_text' => 'scenario, your situation, who you live with, your circumstances, Allah alone knows exactly what you\'re going through.', 'source_text' => 'senario kamu, keadaan kamu, dengan siapa kamu tinggal, keadaan persekitaran kamu. Allah sahaja yang tahu benar apa yang sedang kamu lalui.', 'order' => 15],
            ['start_time' => 117.0, 'end_time' => 125.999, 'target_text' => 'So deal with this difficulty by seeking the help of Allah alone. Really, we as human beings', 'source_text' => 'Jadi tangani kesukaran ini dengan memohon pertolongan Allah sahaja. Sesungguhnya, kita sebagai manusia', 'order' => 16],
            ['start_time' => 126.0, 'end_time' => 133.999, 'target_text' => 'and we as Muslims in many instances we have failed the reverts because we go too hard on them', 'source_text' => 'dan kita sebagai Muslim dalam banyak keadaan telah gagal terhadap para mualaf kerana kita terlalu keras terhadap mereka', 'order' => 17],
            ['start_time' => 134.0, 'end_time' => 141.999, 'target_text' => 'and we tell them too many things especially in this age of social media without understanding who exactly the', 'source_text' => 'dan kita memberitahu mereka terlalu banyak perkara terutama dalam zaman media sosial ini tanpa memahami siapakah sebenarnya', 'order' => 18],
            ['start_time' => 142.0, 'end_time' => 148.999, 'target_text' => 'person is, where they came from, what about their family, their parents, their siblings, their their condition, the', 'source_text' => 'orang itu, dari mana mereka datang, bagaimana dengan keluarga mereka, ibu bapa mereka, adik-beradik mereka, keadaan mereka,', 'order' => 19],
            ['start_time' => 149.0, 'end_time' => 155.999, 'target_text' => 'situation they\'re in. They could be alone and now that they\'ve reverted, they might be even more alone. It\'s not', 'source_text' => 'situasi yang mereka hadapi. Mereka mungkin bersendirian dan sekarang setelah mereka memeluk Islam, mereka mungkin lebih bersendirian lagi. Bukan', 'order' => 20],
            ['start_time' => 156.0, 'end_time' => 163.999, 'target_text' => 'easy for a rever to go to the masid sometimes when everyone\'s going to just look and wonder. But when they wanted to', 'source_text' => 'mudah bagi seorang mualaf pergi ke masjid kadangkala apabila semua orang hanya akan memandang dan tertanya-tanya. Tetapi semasa mereka hendak', 'order' => 21],
            ['start_time' => 164.0, 'end_time' => 172.999, 'target_text' => 'say the shahada, people were quick to mashallah and so on. Don\'t have a big circle because sometimes people begin to judge.', 'source_text' => 'mengucap syahadah, orang ramai cepat berkata masya-Allah dan sebagainya. Jangan mempunyai bulatan yang besar kerana kadangkala orang mula menghakimi.', 'order' => 22],
            ['start_time' => 173.0, 'end_time' => 179.999, 'target_text' => 'They become judgmental like I said without knowing where you were and how far you\'ve come. I know practicing', 'source_text' => 'Mereka menjadi suka menghakimi seperti saya katakan, tanpa mengetahui di mana kamu dahulu dan sejauh mana kamu telah datang. Saya mengenali Muslim', 'order' => 23],
            ['start_time' => 180.0, 'end_time' => 186.999, 'target_text' => 'Muslims who\'ve hardly moved an inch in the last so many years in terms of their growth and I know people who were weak', 'source_text' => 'yang kuat beramal tetapi hampir tidak bergerak walau seinci dalam beberapa tahun kebelakangan dari segi perkembangan mereka, dan saya mengenali orang yang lemah', 'order' => 24],
            ['start_time' => 187.0, 'end_time' => 193.999, 'target_text' => 'and they\'ve moved kilometers over years and yet some of those who were practicing still belittle them but who', 'source_text' => 'tetapi telah bergerak berkilometer-k ilometer selama bertahun-tahun, namun sebahagian mereka yang kuat beramal masih merendahkan mereka. Tetapi siapa', 'order' => 25],
            ['start_time' => 194.0, 'end_time' => 200.999, 'target_text' => 'did the movement you know subhan Allah this is Allah and sometimes people go backwards may Allah protect all of us so', 'source_text' => 'yang membuat pergerakan itu? Kamu tahu, subhanallah, ini adalah Allah, dan kadangkala orang berundur ke belakang. Semoga Allah melindungi kita semua.', 'order' => 26],
            ['start_time' => 201.0, 'end_time' => 208.999, 'target_text' => 'the Ramadan and Eid sometimes when there\'s a death in the family you may have to attend depending on who it', 'source_text' => 'Jadi Ramadan dan Aidilfitri, kadangkala apabila berlaku kematian dalam keluarga, kamu mungkin perlu hadir bergantung kepada siapa orang itu.', 'order' => 27],
            ['start_time' => 209.0, 'end_time' => 215.999, 'target_text' => 'certain dos and certain don\'ts and some people will be so hard on you and they\'ll tell you you\'re not allowed to go but that\'s my mother you are allowed', 'source_text' => 'Ada beberapa perkara yang harus dan tidak harus, dan sesetengah orang akan terlalu keras terhadap kamu dan mereka akan memberitahu kamu kamu tidak dibenarkan pergi. Tetapi itu ibu saya, kamu dibenarkan', 'order' => 28],
            ['start_time' => 216.0, 'end_time' => 223.999, 'target_text' => 'to go it\'s my father I loved him so much you are allowed to go you should go and you should you know offer them a good', 'source_text' => 'pergi. Itu ayah saya, saya menyayanginya begitu dalam, kamu dibenarkan pergi, kamu patut pergi, dan kamu patut mengucapkan', 'order' => 29],
            ['start_time' => 224.0, 'end_time' => 232.999, 'target_text' => 'word of condolence and sympathy and subhan allah you may cry too it\'s normal that is a natural love the prophet sallallahu alaihi wasallam shed tears as', 'source_text' => 'kata-kata takziah dan simpati yang baik, dan subhanallah kamu mungkin menangis juga. Itu normal, itu kasih sayang semula jadi. Nabi SAW juga menitiskan air mata', 'order' => 30],
            ['start_time' => 233.0, 'end_time' => 239.999, 'target_text' => 'well at certain times and he was saddened at in certain times when his Uncle Abu Talib passed away. He was sad.', 'source_text' => 'pada masa-masa tertentu dan baginda bersedih pada masa-masa tertentu ketika bapa saudaranya Abu Talib meninggal dunia. Baginda bersedih.', 'order' => 31],
            ['start_time' => 240.0, 'end_time' => 243.999, 'target_text' => 'He was very sad. Sallallah.aii wasallam.', 'source_text' => 'Baginda sangat bersedih. Sallallahu alaihi wasallam.', 'order' => 32],
            ['start_time' => 244.0, 'end_time' => 250.999, 'target_text' => 'So some of these challenges not so easy to go through with the help of Allah. And inshallah today I\'m', 'source_text' => 'Jadi sebahagian cabaran ini bukanlah mudah untuk dilalui, dengan pertolongan Allah. Dan insya-Allah hari ini saya', 'order' => 33],
            ['start_time' => 251.0, 'end_time' => 259.999, 'target_text' => 'calling on the other side. Those who are practicing, those who are born Muslim or those who\'ve been Muslim for a while and you\'re in a circle, try and look out for', 'source_text' => 'menyeru kepada pihak yang lain. Mereka yang kuat beramal, mereka yang dilahirkan sebagai Muslim atau mereka yang telah lama menjadi Muslim dan kamu berada dalam satu kumpulan, cubalah perhatikan', 'order' => 34],
            ['start_time' => 260.0, 'end_time' => 267.999, 'target_text' => 'those who have reverted. Help them get married. Help them in to understand the dean. Don\'t go too hard on them. Make', 'source_text' => 'mereka yang telah memeluk Islam. Bantulah mereka untuk berkahwin. Bantulah mereka memahami deen. Jangan terlalu keras terhadap mereka. Permudahkanlah', 'order' => 35],
            ['start_time' => 268.0, 'end_time' => 275.999, 'target_text' => 'things easy for them. Talk to them. See their circumstances. And get help and guidance from those who know and they\'ve been dealing with reverts for a long', 'source_text' => 'urusan mereka. Bercakap dengan mereka. Lihat keadaan mereka. Dan dapatkan bantuan serta panduan daripada mereka yang berpengetahuan dan yang telah lama', 'order' => 36],
            ['start_time' => 276.0, 'end_time' => 280.0, 'target_text' => 'time. Find an organization or find a masid where they have uh a department that they deal with reverts', 'source_text' => 'berurusan dengan para mualaf. Cari sebuah organisasi atau cari sebuah masjid yang mempunyai jabatan yang menguruskan para mualaf.', 'order' => 37],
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
