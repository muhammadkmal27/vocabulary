<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo68Seeder extends Seeder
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

        // Special Bilingual Religious Video #68: Rumours, Slander & Hearsay | Mufti Menk | Ramadan 2025
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'fCWbfGNFAUE'],
            [
                'language_id'   => $english->id,
                'title'         => 'Rumours, Slander & Hearsay | Mufti Menk | Ramadan 2025',
                'thumbnail_url' => 'https://img.youtube.com/vi/fCWbfGNFAUE/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 68,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 14.0, 'end_time' => 22.999, 'target_text' => 'hey my brothers and sisters it is only', 'source_text' => 'Hai saudara-saudaraku sekalian, adalah wajar bagi saya', 'order' => 1],
            ['start_time' => 23.0, 'end_time' => 31.999, 'target_text' => 'correct for me to make mention of the disease that has spread like wildfire in society the disease of doubt and', 'source_text' => 'menyebut tentang penyakit yang telah merebak seperti api dalam masyarakat, iaitu penyakit syak dan', 'order' => 2],
            ['start_time' => 32.0, 'end_time' => 38.999, 'target_text' => 'suspicion doubt has no cure it is like a cancer that eats into the best of relationships', 'source_text' => 'prasangka. Syak tidak ada ubatnya, ia seperti kanser yang memakan hubungan yang terbaik', 'order' => 3],
            ['start_time' => 39.0, 'end_time' => 47.999, 'target_text' => 'and you destroy the best relationship just because you are doubting you\'re suspecting that doubt and suspicion has no place in the heart of the mini', 'source_text' => 'dan kamu merosakkan hubungan terbaik hanya kerana kamu ragu-ragu, kamu menyangka. Syak dan prasangka itu tiada tempat dalam hati orang beriman', 'order' => 4],
            ['start_time' => 48.0, 'end_time' => 55.999, 'target_text' => 'when it comes to the dignity of another person more so your spouse may allah safeguard us from doubting', 'source_text' => 'apabila datang kepada maruah orang lain, lebih-lebih lagi pasangan kamu. Semoga Allah melindungi kita daripada syak.', 'order' => 5],
            ['start_time' => 56.0, 'end_time' => 64.999, 'target_text' => 'people break up a beautiful relationship just because they are doubting they are suspicious so their character changes their conduct changes', 'source_text' => 'Orang memutuskan hubungan yang indah hanya kerana mereka ragu-ragu, mereka berprasangka, lalu perangai mereka berubah, tingkah laku mereka berubah,', 'order' => 6],
            ['start_time' => 65.0, 'end_time' => 73.999, 'target_text' => 'the way they speak to their spouse changes that\'s not good enough may allah protect us all that having been said let us not give', 'source_text' => 'cara mereka bercakap dengan pasangan mereka berubah. Itu tidak cukup baik. Semoga Allah melindungi kita semua. Setelah berkata demikian, janganlah kita memberi', 'order' => 7],
            ['start_time' => 74.0, 'end_time' => 81.999, 'target_text' => 'reason to our spouses to doubt us you know you\'re sitting late at night chatting with someone and sending all these hearts', 'source_text' => 'sebab kepada pasangan kita untuk meragui kita. Kamu tahu, kamu duduk lewat malam bersembang dengan seseorang dan menghantar semua emoji hati ini', 'order' => 8],
            ['start_time' => 82.0, 'end_time' => 89.999, 'target_text' => 'and these hearts that blow up and start pumping on whatsapp you know what i\'m talking about and it\'s two in the morning and then you tell your wife didn\'t you hear what the', 'source_text' => 'dan hati-hati yang meletup dan mula berdenyut di WhatsApp. Kamu tahu apa yang saya maksudkan, dan ia pukul dua pagi, kemudian kamu memberitahu isterimu, tidakkah kamu dengar apa yang', 'order' => 9],
            ['start_time' => 90.0, 'end_time' => 98.999, 'target_text' => 'sheikh said he said stop doubting but you are giving me reason to doubt you that\'s the thing you are doing something that is so', 'source_text' => 'Sheikh katakan? Dia berkata berhentilah meragui. Tetapi kamu memberiku sebab untuk meragui kamu. Itulah masalahnya, kamu melakukan sesuatu yang begitu', 'order' => 10],
            ['start_time' => 99.0, 'end_time' => 106.999, 'target_text' => 'foolish and you are using this as a password to get through your sin may allah protect us all and', 'source_text' => 'bodoh dan kamu menggunakan ini sebagai kunci untuk meneruskan dosamu. Semoga Allah melindungi kita semua dan', 'order' => 11],
            ['start_time' => 107.0, 'end_time' => 115.999, 'target_text' => 'grant us all the elevation in status i mean then there is a very interesting thing that we need to protect ourselves from', 'source_text' => 'mengurniakan kita semua peningkatan darjat. Maksud saya, kemudian ada satu perkara yang sangat menarik yang perlu kita lindungi diri kita daripadanya:', 'order' => 12],
            ['start_time' => 116.0, 'end_time' => 122.999, 'target_text' => 'when rumor is spreading be careful whom you are talking about sometimes it could just be a friend of allah subhanahu wa', 'source_text' => 'apabila khabar angin tersebar, berhati-hatilah tentang siapa yang kamu bincangkan. Kadangkala ia mungkin seorang kekasih Allah Subhanahu wa', 'order' => 13],
            ['start_time' => 123.0, 'end_time' => 129.999, 'target_text' => 'that you are spreading rumor about and as a result you may be cursed by allah subhanahu wa ta\'ala i want to make', 'source_text' => 'Ta\'ala yang kamu sebarkan khabar angin tentangnya, dan akibatnya kamu mungkin dilaknat oleh Allah Subhanahu wa Ta\'ala. Saya ingin', 'order' => 14],
            ['start_time' => 130.0, 'end_time' => 135.999, 'target_text' => 'mention of the story of that is made mentioned on in surat al-nur', 'source_text' => 'menyebut kisah yang disebut dalam Surah An-Nur,', 'order' => 15],
            ['start_time' => 136.0, 'end_time' => 142.999, 'target_text' => 'it is known as the story of the great fabrication verse number 11 of the surah', 'source_text' => 'ia dikenali sebagai kisah pembohongan besar (al-ifk), ayat ke-11 surah itu', 'order' => 16],
            ['start_time' => 143.0, 'end_time' => 150.999, 'target_text' => 'comes with a clarification of the name of the purity the chastity of this', 'source_text' => 'datang dengan penjelasan tentang kesucian dan kehormatan wanita', 'order' => 17],
            ['start_time' => 151.0, 'end_time' => 157.999, 'target_text' => 'great lady our mother is revealed in the quran and we read these verses to this', 'source_text' => 'agung ini, iaitu ibu kita, yang diwahyukan dalam Al-Quran dan kita membaca ayat-ayat ini sehingga', 'order' => 18],
            ['start_time' => 158.0, 'end_time' => 165.999, 'target_text' => 'day so what had happened is after the battle of banu must the prophet was moving with the army', 'source_text' => 'hari ini. Jadi apa yang berlaku ialah selepas Perang Bani Mustaliq, Nabi SAW bergerak bersama tentera', 'order' => 19],
            ['start_time' => 166.0, 'end_time' => 173.999, 'target_text' => 'and they had stopped at a certain place and aisha allah was in this she was in the covering on', 'source_text' => 'dan mereka berhenti di suatu tempat, dan Saidatina Aisyah RA berada dalam... dia berada dalam tutupan di', 'order' => 20],
            ['start_time' => 174.0, 'end_time' => 180.999, 'target_text' => 'top of the camel they normally would remove that and put it aside for the women not knowing who was inside so that they could perhaps relieve', 'source_text' => 'atas unta. Mereka biasanya menanggalkan tutupan itu dan meletakkannya di tepi untuk para wanita tanpa mengetahui siapa di dalamnya, supaya mereka mungkin dapat melepaskan diri', 'order' => 21],
            ['start_time' => 181.0, 'end_time' => 189.999, 'target_text' => 'themselves or they could perhaps take a little bit of a stroll etc as she was seated there she realized that her necklace was missing', 'source_text' => 'atau berjalan-jalan sedikit dan sebagainya. Semasa dia duduk di situ, dia menyedari rantai lehernya hilang,', 'order' => 22],
            ['start_time' => 190.0, 'end_time' => 196.999, 'target_text' => 'so that necklace that was missing she went to look for it and as she was looking for it the army had got up they lifted this', 'source_text' => 'maka rantai yang hilang itu dia pergi mencarinya dan semasa dia mencarinya, tentera telah bangun, mereka mengangkat', 'order' => 23],
            ['start_time' => 197.0, 'end_time' => 205.999, 'target_text' => 'they put it on the camel and they began to move not realizing that she remained behind when she found her necklace or when she', 'source_text' => 'tutupan itu, meletakkannya di atas unta dan mereka mula bergerak tanpa menyedari bahawa dia tertinggal di belakang. Apabila dia menemui rantainya atau apabila dia', 'order' => 24],
            ['start_time' => 206.0, 'end_time' => 214.999, 'target_text' => 'realized that this army had now progressed leaving her she sat put in her position until one companion came by a beautiful', 'source_text' => 'menyedari bahawa tentera ini telah bergerak jauh meninggalkan dia, dia duduk di tempatnya sehinggalah seorang sahabat datang, seorang lelaki yang mulia', 'order' => 25],
            ['start_time' => 215.0, 'end_time' => 225.999, 'target_text' => 'man he who was known for his dignity and his responsibility truthfulness and trustworthiness he was', 'source_text' => 'yang dikenali dengan maruah, tanggungjawab, kejujuran dan amanahnya. Dia adalah...', 'order' => 26],
            ['start_time' => 226.0, 'end_time' => 231.999, 'target_text' => 'as he came by he noticed this black cloth and he realized this is a female he stopped and', 'source_text' => 'Semasa dia datang, dia perhatikan kain hitam ini dan dia menyedari ini adalah seorang wanita. Dia berhenti dan', 'order' => 27],
            ['start_time' => 232.0, 'end_time' => 244.0, 'target_text' => 'he realized also that this was utmost respect he offered her a lift back to', 'source_text' => 'dia juga menyedari bahawa ini adalah penghormatan tertinggi. Dia menawarkan untuk membawanya pulang', 'order' => 28],
            ['start_time' => 247.0, 'end_time' => 253.999, 'target_text' => 'and when they saw the two of them come together although he was not on the top of the ride with her he was', 'source_text' => 'dan apabila mereka melihat kedua-duanya datang bersama, walaupun dia tidak berada di atas tunggangan bersamanya, dia', 'order' => 29],
            ['start_time' => 254.0, 'end_time' => 261.999, 'target_text' => 'actually holding the camel out of respect and walking with it they spread the rumor that these two still feel allah i don\'t even want to', 'source_text' => 'sebenarnya memegang unta itu kerana hormat dan berjalan bersamanya. Mereka menyebarkan khabar angin bahawa kedua-dua orang ini... Allah, saya tidak mahu', 'order' => 30],
            ['start_time' => 262.0, 'end_time' => 269.999, 'target_text' => 'say what they said but they accuse them of immorality and this hurts the the family of muhammad', 'source_text' => 'sebut apa yang mereka katakan, tetapi mereka menuduh mereka berdua berzina dan ini menyakiti keluarga Nabi Muhammad SAW.', 'order' => 31],
            ['start_time' => 270.0, 'end_time' => 277.999, 'target_text' => 'the father was the best to treat the earth after the', 'source_text' => 'Ayahnya adalah yang terbaik di atas muka bumi selepas para', 'order' => 32],
            ['start_time' => 278.0, 'end_time' => 287.999, 'target_text' => 'prophets of allah subhanahu wa', 'source_text' => 'nabi Allah Subhanahu wa', 'order' => 33],
            ['start_time' => 288.0, 'end_time' => 300.0, 'target_text' => 'the most truthful or the truthful the daughter of the truthful subhanallah she was', 'source_text' => 'Ta\'ala, yang paling benar atau yang benar, puteri kepada yang benar, subhanallah.', 'order' => 34],
            ['start_time' => 301.0, 'end_time' => 307.999, 'target_text' => 'did not reveal revelation clarifying this immediately and the reasons made mentioned by the ulama', 'source_text' => 'Dia... Wahyu tidak datang menjelaskan perkara ini dengan segera dan sebab-sebab yang disebut oleh para ulama', 'order' => 35],
            ['start_time' => 308.0, 'end_time' => 316.999, 'target_text' => 'that allah wanted the people to fall into the categories that they would fall into just like what would happen in our society there is a rumor', 'source_text' => 'ialah Allah mahu manusia jatuh ke dalam kategori-kategori yang mereka akan jatuh ke dalamnya, seperti yang berlaku dalam masyarakat kita. Apabila ada khabar angin', 'order' => 36],
            ['start_time' => 317.0, 'end_time' => 324.999, 'target_text' => 'before the clarification of it there are some people who don\'t believe it there are some people who believe it there are some people who believe it and', 'source_text' => 'sebelum penjelasannya, ada yang tidak mempercayainya, ada yang mempercayainya, ada yang mempercayainya dan', 'order' => 37],
            ['start_time' => 325.0, 'end_time' => 332.999, 'target_text' => 'spread it and they were those who created the rumor these are all categories of people so we need to ask ourselves which category do we fall', 'source_text' => 'menyebarkannya, dan ada yang mencipta khabar angin itu. Ini semua adalah kategori manusia, jadi kita perlu bertanya kepada diri kita, kategori manakah kita', 'order' => 38],
            ['start_time' => 333.0, 'end_time' => 345.0, 'target_text' => 'into whenever rumor is being spread so allah', 'source_text' => 'apabila khabar angin tersebar. Maka Allah...', 'order' => 39],
            ['start_time' => 366.0, 'end_time' => 367.999, 'target_text' => '[Music]', 'source_text' => '[Muzik]', 'order' => 40],
            ['start_time' => 368.0, 'end_time' => 374.999, 'target_text' => 'indeed those who had come with this fabrication those who had fabricated against', 'source_text' => 'Sesungguhnya orang-orang yang datang dengan pembohongan ini, mereka yang mereka-reka tuduhan terhadap...', 'order' => 41],
            ['start_time' => 375.0, 'end_time' => 382.999, 'target_text' => 'they are a part of you don\'t think that it was bad for you in fact it was good for you why does allah say that don\'t think it', 'source_text' => 'mereka adalah sebahagian daripada kamu. Jangan sangka ia buruk untuk kamu, sebenarnya ia baik untuk kamu. Mengapakah Allah berkata begitu? Jangan sangka ia', 'order' => 42],
            ['start_time' => 383.0, 'end_time' => 391.999, 'target_text' => 'was bad for you it was good for you well let me tell you the goodness when rumor spreads point number one you know a few days ago i heard someone', 'source_text' => 'buruk untuk kamu, ia baik untuk kamu. Baiklah, biar saya beritahu kebaikannya. Apabila khabar angin tersebar, perkara pertama: kamu tahu beberapa hari lalu saya mendengar seseorang', 'order' => 43],
            ['start_time' => 392.0, 'end_time' => 400.999, 'target_text' => 'spread the rumor about me so i told the brother who came with the tale my brother i don\'t want to know because i have so many sins i need', 'source_text' => 'menyebarkan khabar angin tentang saya, lalu saya berkata kepada saudara yang datang membawa cerita itu: Saudaraku, saya tidak mahu tahu kerana saya mempunyai begitu banyak dosa, saya perlu', 'order' => 44],
            ['start_time' => 401.0, 'end_time' => 408.999, 'target_text' => 'people like this so that they can carry my sins for me subhanallah because i learnt it in the surah that it\'s not bad for you it\'s good for you', 'source_text' => 'orang seperti ini supaya mereka dapat memikul dosa-dosa saya. Subhanallah, kerana saya belajar dalam surah itu bahawa ia bukan buruk untuk kamu, ia baik untuk kamu.', 'order' => 45],
            ['start_time' => 409.0, 'end_time' => 417.999, 'target_text' => 'you might struggle in this world for a short period of time but wallahi in the long term you have only gain because if you\'ve had sins you\'ve', 'source_text' => 'Kamu mungkin bergelut di dunia ini untuk tempoh yang singkat tetapi wallahi dalam jangka panjang kamu hanya memperoleh keuntungan kerana jika ada dosa yang telah', 'order' => 46],
            ['start_time' => 418.0, 'end_time' => 425.999, 'target_text' => 'committed by them spreading rumor about you they will carry those sins so don\'t we need people like those may allah subhanahu wa', 'source_text' => 'kamu lakukan, dengan mereka menyebarkan khabar angin tentang kamu, mereka akan memikul dosa-dosa itu. Jadi tidakkah kita memerlukan orang seperti mereka? Semoga Allah Subhanahu wa', 'order' => 47],
            ['start_time' => 426.0, 'end_time' => 433.999, 'target_text' => 'grant us let\'s not carry the burdens of others and we should realize when someone spreads a rumor about you there is goodness', 'source_text' => 'Ta\'ala mengurniakan kita. Marilah kita tidak memikul beban orang lain dan kita harus menyedari bahawa apabila seseorang menyebarkan khabar angin tentang kamu, terdapat kebaikan.', 'order' => 48],
            ['start_time' => 434.0, 'end_time' => 440.999, 'target_text' => 'secondly you get to know who is genuine and who is not they say you have so many friends they all smile at you they all greet you', 'source_text' => 'Kedua, kamu akan mengetahui siapa yang ikhlas dan siapa yang tidak. Mereka berkata kamu mempunyai begitu banyak kawan, mereka semua tersenyum kepadamu, mereka semua memberi salam kepadamu,', 'order' => 49],
            ['start_time' => 441.0, 'end_time' => 449.999, 'target_text' => 'but the genuine ones when there is a difficulty you see who defends you behind your back and who doesn\'t and this is why i say', 'source_text' => 'tetapi yang ikhlas, apabila ada kesukaran, kamu akan melihat siapa yang mempertahankan kamu di belakang kamu dan siapa yang tidak. Dan sebab itulah saya berkata', 'order' => 50],
            ['start_time' => 450.0, 'end_time' => 458.999, 'target_text' => 'if we want to improve the condition of the ummah one of the ways of doing it i\'m talking of the social community meaning the social', 'source_text' => 'jika kita mahu memperbaiki keadaan ummah, salah satu caranya — saya bercakap tentang komuniti sosial, iaitu hubungan sosial', 'order' => 51],
            ['start_time' => 459.0, 'end_time' => 467.999, 'target_text' => 'relationships that we have one of the ways of doing it is to speak good about each other behind our backs and i promise you if we do that and we', 'source_text' => 'yang kita miliki — salah satu caranya ialah bercakap yang baik tentang satu sama lain di belakang mereka. Dan saya berjanji kepada kamu, jika kita melakukan itu dan kita', 'order' => 52],
            ['start_time' => 468.0, 'end_time' => 475.999, 'target_text' => 'promise that we will only say good about one another behind our backs we cannot go wrong society will improve our relationships will improve it will', 'source_text' => 'berjanji bahawa kita hanya akan berkata yang baik tentang satu sama lain di belakang mereka, kita tidak akan tersalah. Masyarakat akan bertambah baik, hubungan kita akan bertambah baik, ia akan', 'order' => 53],
            ['start_time' => 476.0, 'end_time' => 483.999, 'target_text' => 'become worthwhile living in community and society because each one knows good about you but today we have the opposite you have', 'source_text' => 'menjadi berbaloi untuk hidup dalam komuniti dan masyarakat kerana setiap orang mengetahui kebaikan tentang kamu. Tetapi hari ini kita mempunyai sebaliknya: kamu mempunyai', 'order' => 54],
            ['start_time' => 484.0, 'end_time' => 492.999, 'target_text' => '99 of goodness everyone only speaks about the one percent of bad that may be in a person let\'s change that my beloved brothers and', 'source_text' => '99% kebaikan, semua orang hanya bercakap tentang satu peratus keburukan yang mungkin ada pada seseorang. Marilah kita ubah itu, saudara-saudaraku yang', 'order' => 55],
            ['start_time' => 493.0, 'end_time' => 500.999, 'target_text' => 'sisters so allah says it was not bad for you it was good for you and we want you to know that every single person who participated', 'source_text' => 'dikasihi. Maka Allah berfirman: Ia bukan buruk untuk kamu, ia baik untuk kamu. Dan Kami mahu kamu mengetahui bahawa setiap orang yang menyertai', 'order' => 56],
            ['start_time' => 501.0, 'end_time' => 509.999, 'target_text' => 'in this rumor spreading and in this accusation will bear that portion of the sin proportionately they will bear the sin', 'source_text' => 'penyebaran khabar angin ini dan tuduhan ini akan memikul bahagian dosa itu secara berkadar, mereka akan memikul dosa itu.', 'order' => 57],
            ['start_time' => 510.0, 'end_time' => 517.999, 'target_text' => 'and the one who created the tale the one who had actually ignited that entire', 'source_text' => 'Dan orang yang mencipta cerita itu, orang yang sebenarnya mencetuskan seluruh', 'order' => 58],
            ['start_time' => 518.0, 'end_time' => 530.0, 'target_text' => 'rumor and the entire accusation he will bear a great punishment that\'s what', 'source_text' => 'khabar angin dan seluruh tuduhan itu, dia akan memikul hukuman yang besar. Itulah', 'order' => 59],
            ['start_time' => 532.0, 'end_time' => 538.999, 'target_text' => 'thank you so much for listening to the short message i pray that it has increased you in a little bit of motivation and hope', 'source_text' => 'terima kasih banyak kerana mendengar mesej singkat ini. Saya berdoa semoga ia menambah sedikit motivasi dan harapan kepada kamu,', 'order' => 60],
            ['start_time' => 539.0, 'end_time' => 551.0, 'target_text' => 'and the same applies to all of us at', 'source_text' => 'dan perkara yang sama terpakai kepada kita semua.', 'order' => 61],
            ['start_time' => 570.0, 'end_time' => 571.0, 'target_text' => 'you', 'source_text' => 'Kamu...', 'order' => 62],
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
