<?php

namespace Database\Seeders;

use App\Models\VideoExpression;
use App\Models\YoutubeVideo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class VideoExpressionSeeder extends Seeder
{
    /**
     * Useful Vocabulary & Practical Expressions (Kosa Kata Menarik & Frasa Praktikal)
     *
     * Percubaan buat masa ini: hanya video pertama /special
     * "Lessons from African Roads & Safari | Mufti Menk - Cape Town" (L6QE6Vp7Oa4).
     * Setelah disahkan, data ini boleh ditambah untuk semua video aktif /special & /video.
     */
    public function run(): void
    {
        // Migration lama memanggil SpecialVideoSeeder sebelum jadual ini dicipta.
        if (!Schema::hasTable('video_expressions')) {
            return;
        }

        $video = YoutubeVideo::where('youtube_video_id', 'L6QE6Vp7Oa4')->first();
        if (!$video) {
            return;
        }

        VideoExpression::where('video_id', $video->id)->delete();

        $expressions = [
            // ===== Phrasal Verbs =====
            [
                'category' => 'Phrasal Verb',
                'term' => 'start off',
                'meaning' => 'Memulakan sesuatu (ceramah, perbualan, perjalanan dan sebagainya).',
                'example' => 'I want to start off by telling you about driving in Africa.',
                'example_translation' => 'Saya ingin memulakan ceramah ini dengan berkongsi tentang pengalaman memandu di Afrika.',
            ],
            [
                'category' => 'Phrasal Verb',
                'term' => 'slow down',
                'meaning' => 'Memperlahankan kenderaan atau pergerakan; mengurangkan kelajuan.',
                'example' => 'How do you slow down?',
                'example_translation' => 'Bagaimanakah cara anda memperlahankan kenderaan?',
            ],
            [
                'category' => 'Phrasal Verb',
                'term' => 'hang on',
                'meaning' => 'Tunggu sebentar (ungkapan yang digunakan untuk meminta seseorang menunggu).',
                'example' => 'When one crosses, they tell you hang on, the others are probably going to cross as well.',
                'example_translation' => 'Apabila seekor lembu melintas, mereka berpesan supaya tunggu sebentar, kerana yang lain berkemungkinan besar akan turut melintas sama.',
            ],
            [
                'category' => 'Phrasal Verb',
                'term' => 'veer off',
                'meaning' => 'Menyimpang atau mengelak ke tepi dari laluan yang sedang dilalui.',
                'example' => 'I\'m either going to veer off the road and perhaps put lives at risk or hit a sheep or two.',
                'example_translation' => 'Sama ada saya terpaksa mengelak keluar dari laluan jalan dan mungkin membahayakan nyawa manusia, ataupun terlanggar seekor dua biri-biri.',
            ],
            [
                'category' => 'Phrasal Verb',
                'term' => 'give up on',
                'meaning' => 'Berputus asa terhadap sesuatu atau meninggalkan sesuatu sama sekali.',
                'example' => 'Don\'t give up on your prayer.',
                'example_translation' => 'Jangan sesekali meninggalkan solat anda.',
            ],
            [
                'category' => 'Phrasal Verb',
                'term' => 'turn to',
                'meaning' => 'Berpaling atau kembali kepada seseorang; di sini bermaksud kembali kepada Allah untuk memohon pertolongan.',
                'example' => 'And remember to turn to Allah with two units of prayer and cry to Allah.',
                'example_translation' => 'Dan ingatlah untuk kembali kepada Allah dengan menunaikan dua rakaat solat sunat serta menangis mengadu kepada Allah.',
            ],
            [
                'category' => 'Phrasal Verb',
                'term' => 'rise above',
                'meaning' => 'Bangkit melangkaui atau mengatasi perkara yang remeh atau tidak menyenangkan.',
                'example' => 'Rise above it.',
                'example_translation' => 'Bangkitlah melangkaui perkara-perkara remeh tersebut.',
            ],

            // ===== Idioms / Simpulan Bahasa =====
            [
                'category' => 'Idiom / Simpulan Bahasa',
                'term' => 'get to the crux of it',
                'meaning' => 'Sampai kepada intipati atau perkara pokok yang paling penting.',
                'example' => 'We want to get to the crux of it.',
                'example_translation' => 'Kita mahu terus sampai kepada intipati utama mesej ini.',
            ],
            [
                'category' => 'Idiom / Simpulan Bahasa',
                'term' => 'start from scratch',
                'meaning' => 'Bermula semula dari kosong atau dari awal.',
                'example' => 'I can start from scratch again tomorrow morning.',
                'example_translation' => 'Saya mampu memulakan semula perniagaan dari awal pagi esok.',
            ],
            [
                'category' => 'Idiom / Simpulan Bahasa',
                'term' => 'make ends meet',
                'meaning' => 'Mencukupkan keperluan hidup atau menampung perbelanjaan seharian.',
                'example' => 'I\'m struggling with a job, for example, to make ends meet I\'m struggling.',
                'example_translation' => 'Saya sedang bergelut mencari pekerjaan, contohnya, untuk mencukupkan keperluan harian saya bergelut.',
            ],
            [
                'category' => 'Idiom / Simpulan Bahasa',
                'term' => 'dilly-dallying',
                'meaning' => 'Berlengah-lengah, leka atau membuang masa tanpa tujuan.',
                'example' => 'But the scary part is there are people who are born in Islam, and sometimes they\'re dilly-dallying.',
                'example_translation' => 'Namun perkara yang merisaukan adalah wujudnya golongan yang dilahirkan sebagai Muslim, tetapi kadangkala mereka leka dan berlengah-lengah.',
            ],
            [
                'category' => 'Idiom / Simpulan Bahasa',
                'term' => 'play games',
                'meaning' => 'Berdolak-dalih atau bermain-main dalam percakapan.',
                'example' => 'Let\'s not play games.',
                'example_translation' => 'Janganlah kita berdolak-dalih.',
            ],
            [
                'category' => 'Idiom / Simpulan Bahasa',
                'term' => 'none of your business',
                'meaning' => 'Bukan urusan anda; perkara yang tidak sepatutnya anda campuri.',
                'example' => 'Don\'t become so personal with a person you\'re not so close to by asking them questions that are none of your business.',
                'example_translation' => 'Janganlah terlalu menyibuk hal peribadi orang lain yang tidak begitu rapat dengan anda dengan bertanyakan soalan-soalan yang sama sekali bukan urusan anda.',
            ],
            [
                'category' => 'Idiom / Simpulan Bahasa',
                'term' => 'get a shock of my life',
                'meaning' => 'Terkejut dengan sangat kuat; terkejut besar seumur hidup.',
                'example' => 'I got a shock of my life.',
                'example_translation' => 'Saya terkejut besar seumur hidup saya.',
            ],
            [
                'category' => 'Idiom / Simpulan Bahasa',
                'term' => 'screech to a halt',
                'meaning' => 'Berhenti secara mengejut dengan bunyi decitan brek.',
                'example' => 'Just screech to a halt.',
                'example_translation' => 'Anda terpaksa menekan brek sehingga berhenti sepenuhnya.',
            ],

            // ===== Collocations / Pasangan Kata Lazim =====
            [
                'category' => 'Collocation / Pasangan Kata Lazim',
                'term' => 'slam the brakes',
                'meaning' => 'Menekan brek secara mendadak dan kuat.',
                'example' => 'Do you slam the brakes?',
                'example_translation' => 'Adakah anda terus menekan brek kecemasan?',
            ],
            [
                'category' => 'Collocation / Pasangan Kata Lazim',
                'term' => 'lose control',
                'meaning' => 'Hilang kawalan terhadap kenderaan atau keadaan.',
                'example' => 'The minute you slam the brakes, an expert will tell you you\'re going to lose control of that vehicle.',
                'example_translation' => 'Sebaik sahaja anda menekan brek kecemasan, pakar akan memberitahu bahawa anda akan hilang kawalan ke atas kenderaan tersebut.',
            ],
            [
                'category' => 'Collocation / Pasangan Kata Lazim',
                'term' => 'bring it to a halt',
                'meaning' => 'Memberhentikan sesuatu (seperti kenderaan) sepenuhnya.',
                'example' => 'They have a reverse thrust in order to bring that aircraft to a lower speed to be able to stop it, bring it to a halt.',
                'example_translation' => 'Mereka menggunakan tujahan songsang (reverse thrust) bagi memperlahankan kelajuan kapal terbang itu supaya dapat berhenti dengan selamat.',
            ],
            [
                'category' => 'Collocation / Pasangan Kata Lazim',
                'term' => 'follow the rules',
                'meaning' => 'Mematuhi peraturan yang telah ditetapkan.',
                'example' => 'So, when you get onto the gravel, you must follow the rules.',
                'example_translation' => 'Oleh itu, apabila anda berada di jalan berbatu kerikil, anda wajib mematuhi peraturan.',
            ],
            [
                'category' => 'Collocation / Pasangan Kata Lazim',
                'term' => 'put lives at risk',
                'meaning' => 'Membahayakan nyawa seseorang.',
                'example' => 'Please don\'t tell me you\'re going to put lives at risk.',
                'example_translation' => 'Tolonglah jangan katakan bahawa anda sanggup membahayakan nyawa manusia.',
            ],
            [
                'category' => 'Collocation / Pasangan Kata Lazim',
                'term' => 'lose hope',
                'meaning' => 'Berputus asa atau hilang harapan.',
                'example' => 'How can you lose hope?',
                'example_translation' => 'Bagaimanakah anda boleh berputus asa daripada rahmat Allah?',
            ],
            [
                'category' => 'Collocation / Pasangan Kata Lazim',
                'term' => 'lose patience',
                'meaning' => 'Hilang kesabaran.',
                'example' => 'Now, you don\'t lose patience.',
                'example_translation' => 'Sekarang, janganlah anda hilang kesabaran.',
            ],
            [
                'category' => 'Collocation / Pasangan Kata Lazim',
                'term' => 'across the globe',
                'meaning' => 'Di seluruh pelosok dunia.',
                'example' => 'The economic situation has become difficult and different across the globe.',
                'example_translation' => 'Keadaan ekonomi kini semakin mencabar dan berubah di seluruh pelosok dunia.',
            ],
            [
                'category' => 'Collocation / Pasangan Kata Lazim',
                'term' => 'come to the conclusion',
                'meaning' => 'Membuat kesimpulan setelah berfikir atau meneliti.',
                'example' => 'And I\'ve come to the conclusion that one of the reasons is those people saw the darkness.',
                'example_translation' => 'Dan saya membuat kesimpulan bahawa salah satu puncanya adalah kerana saudara baru tersebut pernah merasai kepekatan kegelapan.',
            ],
            [
                'category' => 'Collocation / Pasangan Kata Lazim',
                'term' => 'good company',
                'meaning' => 'Sahabat atau persekitaran yang baik.',
                'example' => 'Have good company.',
                'example_translation' => 'Pilihlah sahabat dan persekitaran yang baik.',
            ],

            // ===== Istilah Khas / Frasa Adjektif =====
            [
                'category' => 'Istilah Khas / Frasa Adjektif',
                'term' => 'remain steadfast',
                'meaning' => 'Kekal teguh dan beristiqamah dalam menghadapi ujian.',
                'example' => 'Remain steadfast.',
                'example_translation' => 'Kekallah teguh dan beristiqamah.',
            ],
            [
                'category' => 'Istilah Khas / Frasa Adjektif',
                'term' => 'coping mechanism',
                'meaning' => 'Mekanisme daya tindak; cara seseorang melegakan perasaan atau menghadapi tekanan.',
                'example' => 'It\'s a coping mechanism.',
                'example_translation' => 'Ia adalah fitrah manusiawi untuk melegakan kesedihan.',
            ],
            [
                'category' => 'Istilah Khas / Frasa Adjektif',
                'term' => 'proud of',
                'meaning' => 'Berasa bangga terhadap seseorang atau sesuatu.',
                'example' => 'I\'m proud of you, young lad.',
                'example_translation' => 'Saya bangga dengan anda, wahai anak muda.',
            ],
            [
                'category' => 'Istilah Khas / Frasa Adjektif',
                'term' => 'blessed with',
                'meaning' => 'Dikurniakan atau diberkati dengan sesuatu (banyak sekolah, nikmat dan sebagainya).',
                'example' => 'Here in Cape Town, especially, you are blessed with a lot of schools.',
                'example_translation' => 'Di sini khususnya di Cape Town, anda diberkati dengan banyak sekolah dan madrasah.',
            ],

            // ===== Ungkapan Praktikal / Practical Expressions =====
            [
                'category' => 'Ungkapan Praktikal / Practical Expression',
                'term' => 'to be honest with you',
                'meaning' => 'Sejujurnya dengan anda; digunakan untuk menyatakan pendapat secara jujur.',
                'example' => 'To be honest with you, that\'s a whole detailed discussion.',
                'example_translation' => 'Sejujurnya dengan anda, perbahasan mengenai hal itu adalah satu topik perbincangan yang panjang dan terperinci.',
            ],
            [
                'category' => 'Ungkapan Praktikal / Practical Expression',
                'term' => 'the last thing you want to do',
                'meaning' => 'Perkara terakhir yang anda mahu lakukan; perkara yang paling patut dielakkan.',
                'example' => 'And when you\'re turning a bend, the last thing you want to do while turning is applying your brakes.',
                'example_translation' => 'Dan semasa anda membelok di selekoh, perkara terakhir yang patut anda lakukan ketika membelok ialah menekan brek.',
            ],
            [
                'category' => 'Ungkapan Praktikal / Practical Expression',
                'term' => 'it could have been worse',
                'meaning' => 'Keadaan boleh jadi lebih teruk lagi (digunakan untuk bersyukur).',
                'example' => 'It could have been worse.',
                'example_translation' => 'Keadaan ini sebenarnya boleh jadi jauh lebih buruk lagi.',
            ],
            [
                'category' => 'Ungkapan Praktikal / Practical Expression',
                'term' => 'do the drill',
                'meaning' => 'Melakukan langkah atau prosedur yang sama seperti yang telah dilatih atau diamalkan.',
                'example' => 'You have to do the drill.',
                'example_translation' => 'Anda perlu mengulangi langkah tindakan yang sama.',
            ],
            [
                'category' => 'Ungkapan Praktikal / Practical Expression',
                'term' => 'in brief',
                'meaning' => 'Secara ringkas.',
                'example' => 'I\'ve already mentioned in brief, you need to develop your connection with Allah primarily by starting with your salah.',
                'example_translation' => 'Saya telah sebutkan secara ringkas tadi, anda perlu membina tautan hubungan dengan Allah bermula terutamanya dengan mendirikan solat.',
            ],
        ];

        foreach ($expressions as $index => $item) {
            VideoExpression::create([
                'video_id' => $video->id,
                'category' => $item['category'],
                'term' => $item['term'],
                'meaning' => $item['meaning'],
                'example' => $item['example'],
                'example_translation' => $item['example_translation'],
                'order' => $index + 1,
            ]);
        }
    }
}
