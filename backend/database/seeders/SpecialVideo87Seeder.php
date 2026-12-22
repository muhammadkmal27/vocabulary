<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo87Seeder extends Seeder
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

        // Special Bilingual Religious Video #87: How Hajj Began | Mufti Menk | AI Visualised
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'chfdisOVDP8'],
            [
                'language_id'   => $english->id,
                'title'         => 'How Hajj Began | Mufti Menk | AI Visualised',
                'thumbnail_url' => 'https://img.youtube.com/vi/chfdisOVDP8/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 87,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 6.999, 'target_text' => 'Long before the crowds, before the cities, before the roads we know today,', 'source_text' => 'Jauh sebelum orang ramai, sebelum kota-kota, sebelum jalan-jalan yang kita kenali hari ini,', 'order' => 1],
            ['start_time' => 7.0, 'end_time' => 10.999, 'target_text' => 'there was a call placed into the fabric of time.', 'source_text' => 'telah wujud satu seruan yang diletakkan ke dalam tenunan masa.', 'order' => 2],
            ['start_time' => 11.0, 'end_time' => 18.999, 'target_text' => 'A call that would not weaken. A call that would wait until it was answered.', 'source_text' => 'Seruan yang tidak akan melemah. Seruan yang akan menunggu sehingga ia dijawab.', 'order' => 3],
            ['start_time' => 19.0, 'end_time' => 27.999, 'target_text' => 'Generations passed and the world changed. People traveled, settled, built, and forgot.', 'source_text' => 'Generasi demi generasi berlalu dan dunia berubah. Manusia mengembara, menetap, membina dan melupakan.', 'order' => 4],
            ['start_time' => 28.0, 'end_time' => 35.999, 'target_text' => 'The message became blurred and what was once pure began to mix with what was', 'source_text' => 'Mesej itu menjadi kabur dan apa yang dahulunya murni mula bercampur dengan apa yang', 'order' => 5],
            ['start_time' => 36.0, 'end_time' => 43.999, 'target_text' => 'not. Yet the house remained. The Cabba stood not just as a structure but as a', 'source_text' => 'bukan. Namun rumah itu tetap berdiri. Kaabah berdiri bukan sekadar sebagai sebuah binaan tetapi sebagai', 'order' => 6],
            ['start_time' => 44.0, 'end_time' => 53.999, 'target_text' => 'symbol, a place waited to be restored to its purpose.', 'source_text' => 'simbol, tempat yang menunggu untuk dikembalikan kepada tujuan asalnya.', 'order' => 7],
            ['start_time' => 54.0, 'end_time' => 62.999, 'target_text' => 'Then came a man who would change the course of history by the will of Allah Almighty. Muhammad may peace be upon', 'source_text' => 'Kemudian datanglah seorang lelaki yang akan mengubah perjalanan sejarah dengan kehendak Allah Yang Maha Tinggi. Muhammad, semoga selawat dan salam ke atasnya.', 'order' => 8],
            ['start_time' => 63.0, 'end_time' => 70.999, 'target_text' => 'him. He walked the streets of Mecca like any other man. Known for his honesty,', 'source_text' => 'Baginda berjalan di jalanan Mekah seperti mana-mana lelaki lain. Dikenali kerana kejujurannya,', 'order' => 9],
            ['start_time' => 71.0, 'end_time' => 77.999, 'target_text' => 'known for his character, but he carried a responsibility that would soon reshape', 'source_text' => 'dikenali kerana akhlaknya, tetapi baginda memikul tanggungjawab yang tidak lama lagi akan membentuk semula', 'order' => 10],
            ['start_time' => 78.0, 'end_time' => 86.999, 'target_text' => 'the entire world. When revelation came to him, it was not just a message for his people. It was a return to something', 'source_text' => 'seluruh dunia. Apabila wahyu datang kepadanya, ia bukan sekadar mesej untuk kaumnya. Ia adalah kembalinya kepada sesuatu', 'order' => 11],
            ['start_time' => 87.0, 'end_time' => 95.999, 'target_text' => 'much older, a restoration, a correction, a calling back. He called', 'source_text' => 'yang jauh lebih lama, satu pemulihan, satu pembetulan, satu seruan untuk kembali. Baginda menyeru', 'order' => 12],
            ['start_time' => 96.0, 'end_time' => 103.999, 'target_text' => 'his people to worship Allah alone, to leave behind what had been added, changed, and', 'source_text' => 'kaumnya untuk menyembah Allah semata-mata, meninggalkan apa yang telah ditambah, diubah, dan', 'order' => 13],
            ['start_time' => 104.0, 'end_time' => 110.999, 'target_text' => 'corrupted. But change is never easy. The very place that was meant to represent', 'source_text' => 'dirusakkan. Tetapi perubahan tidak pernah mudah. Tempat yang sepatutnya melambangkan', 'order' => 14],
            ['start_time' => 111.0, 'end_time' => 115.999, 'target_text' => 'pure worship had become filled with vibrance.', 'source_text' => 'ibadah yang murni telah dipenuhi dengan hiruk-pikuk duniawi.', 'order' => 15],
            ['start_time' => 116.0, 'end_time' => 123.999, 'target_text' => 'Traditions had taken root and hearts had become attached to them. For years he', 'source_text' => 'Tradisi telah berakar umbi dan hati telah terpaut kepadanya. Selama bertahun-tahun baginda', 'order' => 16],
            ['start_time' => 124.0, 'end_time' => 130.999, 'target_text' => 'called with patience. He endured rejection, hardship and loss. Yet he', 'source_text' => 'menyeru dengan sabar. Baginda menempuh penolakan, kepayahan dan kehilangan. Namun baginda', 'order' => 17],
            ['start_time' => 131.0, 'end_time' => 139.999, 'target_text' => 'remained firm because this message was not his to shake. if it was his to deliver.', 'source_text' => 'tetap teguh kerana mesej ini bukan miliknya untuk diubah, tetapi miliknya untuk disampaikan.', 'order' => 18],
            ['start_time' => 140.0, 'end_time' => 147.999, 'target_text' => 'Then came the moment everything began to shift. Makkah was opened.', 'source_text' => 'Kemudian tibalah saat segala-galanya mula berubah. Mekah telah dibuka.', 'order' => 19],
            ['start_time' => 148.0, 'end_time' => 157.999, 'target_text' => 'Not with chaos, not with revenge, but with humility. The prophet peace be upon him entered the city and his focus was', 'source_text' => 'Bukan dengan kekacauan, bukan dengan dendam, tetapi dengan kerendahan hati. Nabi sallallahu alaihi wasallam memasuki kota itu dan tumpuannya', 'order' => 20],
            ['start_time' => 158.0, 'end_time' => 164.999, 'target_text' => 'clear. He went to the cabba. One by one, the idols were removed. The space was', 'source_text' => 'jelas. Baginda menuju ke Kaabah. Satu demi satu, berhala-berhala itu disingkirkan. Ruang itu', 'order' => 21],
            ['start_time' => 165.0, 'end_time' => 171.999, 'target_text' => 'cleared. The truth was restored. For the first time in generations, the Cabba', 'source_text' => 'dibersihkan. Kebenaran dipulihkan. Buat pertama kalinya dalam beberapa generasi, Kaabah', 'order' => 22],
            ['start_time' => 172.0, 'end_time' => 181.999, 'target_text' => 'returned to what it was always meant to be, a place of pure worship, devoted to Allah alone.', 'source_text' => 'kembali kepada tujuan asalnya, iaitu tempat ibadah yang murni, khusus untuk Allah semata-mata.', 'order' => 23],
            ['start_time' => 182.0, 'end_time' => 193.999, 'target_text' => 'But the journey was not complete. In the final year of his life, the prophet peace be upon him set out to perform the Hajj. This was not just a pilgrimage.', 'source_text' => 'Tetapi perjalanan itu belum selesai. Pada tahun terakhir hidupnya, Nabi sallallahu alaihi wasallam keluar untuk menunaikan haji. Ini bukan sekadar ziarah.', 'order' => 24],
            ['start_time' => 194.0, 'end_time' => 200.999, 'target_text' => 'This was a teaching, a living example, a final demonstration for all those who', 'source_text' => 'Ini adalah satu pengajaran, satu contoh hidup, satu demonstrasi terakhir untuk semua mereka yang', 'order' => 25],
            ['start_time' => 201.0, 'end_time' => 207.999, 'target_text' => 'would come after him. Thousands joined him. They watched him closely. They', 'source_text' => 'akan datang selepasnya. Beribu-ribu orang menyertainya. Mereka memerhatinya dengan teliti. Mereka', 'order' => 26],
            ['start_time' => 208.0, 'end_time' => 216.999, 'target_text' => 'followed every step. He entered into a haram showing that before Allah status', 'source_text' => 'mengikuti setiap langkah. Baginda memasuki ihram menunjukkan bahawa di hadapan Allah, status', 'order' => 27],
            ['start_time' => 217.0, 'end_time' => 223.999, 'target_text' => 'disappears, wealth disappears, titles disappear.', 'source_text' => 'lenyap, kekayaan lenyap, gelaran lenyap.', 'order' => 28],
            ['start_time' => 224.0, 'end_time' => 234.999, 'target_text' => 'What remains is the soul. He moved with purpose, not rushing, not delaying, teaching through action.', 'source_text' => 'Yang tinggal hanyalah jiwa. Baginda bergerak dengan penuh tujuan, tidak tergesa-gesa, tidak melengahkan, mengajar melalui perbuatan.', 'order' => 29],
            ['start_time' => 235.0, 'end_time' => 243.999, 'target_text' => 'He circled the Ka reminding them that everything in life revolves around Allah. He walked between Safa and Marwa', 'source_text' => 'Baginda mengelilingi Kaabah mengingatkan mereka bahawa segala-galanya dalam kehidupan berputar di sekitar Allah. Baginda berjalan antara Safa dan Marwah', 'order' => 30],
            ['start_time' => 244.0, 'end_time' => 253.999, 'target_text' => 'reviving a legacy that had never been forgotten only waiting to be understood again. He stood on Ara and this was the', 'source_text' => 'menghidupkan kembali warisan yang tidak pernah dilupakan, hanya menunggu untuk difahami semula. Baginda berdiri di Arafah dan inilah', 'order' => 31],
            ['start_time' => 254.0, 'end_time' => 262.999, 'target_text' => 'heart of it all. A moment where time feels different. A moment when nothing matters except your connection with', 'source_text' => 'inti daripada segala-galanya. Satu saat di mana masa terasa berbeza. Satu saat di mana tiada apa yang penting kecuali hubungan anda dengan', 'order' => 32],
            ['start_time' => 263.0, 'end_time' => 275.0, 'target_text' => 'Allah. There he addressed the people not as a king, not as a ruler, but as a messenger of Allah Almighty.', 'source_text' => 'Allah. Di situ baginda berkhutbah kepada manusia bukan sebagai raja, bukan sebagai pemerintah, tetapi sebagai utusan Allah Yang Maha Tinggi.', 'order' => 33],
            ['start_time' => 276.0, 'end_time' => 280.999, 'target_text' => 'He spoke of justice. He spoke of responsibility.', 'source_text' => 'Baginda berbicara tentang keadilan. Baginda berbicara tentang tanggungjawab.', 'order' => 34],
            ['start_time' => 281.0, 'end_time' => 287.999, 'target_text' => 'He spoke of the value of every human being. He reminded them that no race, no', 'source_text' => 'Baginda berbicara tentang nilai setiap manusia. Baginda mengingatkan mereka bahawa tiada bangsa, tiada', 'order' => 35],
            ['start_time' => 288.0, 'end_time' => 294.999, 'target_text' => 'tribe, no background holds superiority over another except through righteousness.', 'source_text' => 'suku, tiada latar belakang yang lebih unggul daripada yang lain kecuali melalui ketakwaan.', 'order' => 36],
            ['start_time' => 295.0, 'end_time' => 297.999, 'target_text' => 'It was a message that would outlive him.', 'source_text' => 'Ia adalah mesej yang akan kekal selepas ketiadaannya.', 'order' => 37],
            ['start_time' => 298.0, 'end_time' => 304.999, 'target_text' => 'A message meant for every generation to come. He completed the Hajj, showing', 'source_text' => 'Mesej yang ditujukan untuk setiap generasi yang akan datang. Baginda menyempurnakan haji, menunjukkan', 'order' => 38],
            ['start_time' => 305.0, 'end_time' => 310.999, 'target_text' => 'them every step, every action, every intention.', 'source_text' => 'kepada mereka setiap langkah, setiap perbuatan, setiap niat.', 'order' => 39],
            ['start_time' => 311.0, 'end_time' => 319.999, 'target_text' => 'not just what to do but why it matters and soon after his mission was complete.', 'source_text' => 'bukan sekadar apa yang perlu dilakukan tetapi mengapa ia penting, dan tidak lama kemudian misi baginda telah sempurna.', 'order' => 40],
            ['start_time' => 320.0, 'end_time' => 329.999, 'target_text' => 'But the journey he revived did not end. It continues. Every year the same scenes unfold.', 'source_text' => 'Tetapi perjalanan yang baginda hidupkan semula tidak berakhir. Ia berterusan. Setiap tahun pemandangan yang sama terbentang.', 'order' => 41],
            ['start_time' => 330.0, 'end_time' => 338.999, 'target_text' => 'People arrive from every corner of the world. Different languages, different backgrounds, different lives. All', 'source_text' => 'Manusia datang dari setiap pelosok dunia. Bahasa yang berbeza, latar belakang yang berbeza, kehidupan yang berbeza. Semua', 'order' => 42],
            ['start_time' => 339.0, 'end_time' => 344.999, 'target_text' => 'brought together by one purpose. They wear the same clothing, stand on the', 'source_text' => 'dihimpunkan oleh satu tujuan. Mereka memakai pakaian yang sama, berdiri di atas', 'order' => 43],
            ['start_time' => 345.0, 'end_time' => 354.999, 'target_text' => 'same earth, walk the same paths. They circle the Caba not out of habit, but out of devotion.', 'source_text' => 'bumi yang sama, melalui jalan yang sama. Mereka mengelilingi Kaabah bukan kerana kebiasaan, tetapi kerana pengabdian.', 'order' => 44],
            ['start_time' => 355.0, 'end_time' => 361.999, 'target_text' => 'They stand on Ara hoping for forgiveness, hoping for a new beginning.', 'source_text' => 'Mereka berdiri di Arafah mengharapkan keampunan, mengharapkan permulaan yang baru.', 'order' => 45],
            ['start_time' => 362.0, 'end_time' => 372.999, 'target_text' => 'They sacrifice not just an animal but a part of themselves. Their ego, their sins, their attachments.', 'source_text' => 'Mereka berkorban bukan sekadar haiwan tetapi sebahagian daripada diri mereka. Ego mereka, dosa mereka, keterikatan mereka.', 'order' => 46],
            ['start_time' => 373.0, 'end_time' => 375.999, 'target_text' => 'Hajj is not something you perform.', 'source_text' => 'Haji bukan sekadar sesuatu yang kamu lakukan.', 'order' => 47],
            ['start_time' => 376.0, 'end_time' => 382.999, 'target_text' => 'It is something that transforms you. It is where you leave behind who you were', 'source_text' => 'Ia adalah sesuatu yang mengubah dirimu. Di situlah kamu meninggalkan siapa dirimu dahulu', 'order' => 48],
            ['start_time' => 383.0, 'end_time' => 387.0, 'target_text' => 'and return as who you were meant to', 'source_text' => 'dan kembali sebagai siapa yang sepatutnya kamu jadi.', 'order' => 49],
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
