<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo99Seeder extends Seeder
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

        // Special Bilingual Religious Video #99: No Second Chances | Mufti Menk | Ramadan 2025
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'RhR8HtUbotw'],
            [
                'language_id'   => $english->id,
                'title'         => 'No Second Chances | Mufti Menk | Ramadan 2025',
                'thumbnail_url' => 'https://img.youtube.com/vi/RhR8HtUbotw/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 99,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 8.999, 'target_text' => 'my brothers and sisters would you give yourself another chance say for example you did something wrong you might have', 'source_text' => 'Saudara-saudara sekalian, adakah kamu akan memberi diri kamu peluang sekali lagi? Katakan contohnya kamu telah melakukan sesuatu yang salah, kamu mungkin telah', 'order' => 1],
            ['start_time' => 9.0, 'end_time' => 17.999, 'target_text' => 'fallen into a bad habit you might have committed a sin you might have tried out some drugs may Allah protect all of us you might have done something really', 'source_text' => 'terjatuh ke dalam tabiat buruk, kamu mungkin telah melakukan dosa, kamu mungkin telah mencuba dadah, semoga Allah melindungi kita semua, kamu mungkin telah melakukan sesuatu yang benar-benar', 'order' => 2],
            ['start_time' => 18.0, 'end_time' => 24.999, 'target_text' => 'that you\'re not proud of Fallen really badly would you give yourself another chance the answer is yes I would give', 'source_text' => 'tidak kamu banggakan, jatuh teruk. Adakah kamu akan memberi diri kamu peluang sekali lagi? Jawapannya ya, saya akan memberi', 'order' => 3],
            ['start_time' => 25.0, 'end_time' => 33.999, 'target_text' => 'myself a million chances and I would always promise Allah that I\'m going to come back I\'m going to be stronger I\'m going to come back I\'m not going to do', 'source_text' => 'diri saya sejuta peluang dan saya akan sentiasa berjanji kepada Allah bahawa saya akan kembali, saya akan menjadi lebih kuat, saya akan kembali, saya tidak akan melakukan', 'order' => 4],
            ['start_time' => 34.0, 'end_time' => 41.999, 'target_text' => 'the wrong things I\'m going to try and do the right thing and so on why is it that we never ever give others another chance', 'source_text' => 'perkara yang salah, saya akan cuba melakukan perkara yang benar dan sebagainya. Mengapa kita tidak pernah memberi orang lain peluang sekali lagi?', 'order' => 5],
            ['start_time' => 42.0, 'end_time' => 49.999, 'target_text' => 'look the prophet Muhammad peace be upon Him worked on people he worked on the companions he worked on those who were', 'source_text' => 'Lihatlah, Nabi Muhammad sallallahu alaihi wasallam bekerja mendekati manusia. Baginda bekerja mendekati para sahabat, baginda bekerja mendekati mereka yang', 'order' => 6],
            ['start_time' => 50.0, 'end_time' => 58.999, 'target_text' => 'the furthest away from worshiping Allah alone he worked on those who hated his guts who swore him who really mocked at', 'source_text' => 'paling jauh daripada menyembah Allah semata-mata. Baginda bekerja mendekati mereka yang sangat membencinya, yang mencaci baginda, yang benar-benar mempersendakan', 'order' => 7],
            ['start_time' => 59.0, 'end_time' => 66.999, 'target_text' => 'him who did so many nasty things he worked on those who went to war with him he actually worked very hard he prayed', 'source_text' => 'baginda, yang melakukan begitu banyak perkara keji. Baginda bekerja mendekati mereka yang memerangi baginda. Baginda benar-benar berusaha bersungguh-sungguh, baginda berdoa', 'order' => 8],
            ['start_time' => 67.0, 'end_time' => 74.999, 'target_text' => 'for them he kept trying with them and he won he won in most cases and if this was', 'source_text' => 'untuk mereka, baginda terus mencuba bersama mereka dan baginda berjaya. Baginda berjaya dalam kebanyakan kes. Dan jika ini adalah', 'order' => 9],
            ['start_time' => 75.0, 'end_time' => 81.999, 'target_text' => 'a miracle something that we are taught when you see someone who\'s dropped when you see someone who\'s done something', 'source_text' => 'satu mukjizat, sesuatu yang diajarkan kepada kita, apabila kamu melihat seseorang yang telah jatuh, apabila kamu melihat seseorang yang telah melakukan sesuatu', 'order' => 10],
            ['start_time' => 82.0, 'end_time' => 88.999, 'target_text' => 'nasty it is not the end of that person\'s life that is so unfair number one you', 'source_text' => 'yang keji, itu bukanlah penghujung hidup orang itu. Itu sangat tidak adil. Pertama, kamu', 'order' => 11],
            ['start_time' => 89.0, 'end_time' => 97.999, 'target_text' => 'don\'t even know what exactly might have happened in their life social media is false social media does not give you the', 'source_text' => 'tidak tahu apa sebenarnya yang mungkin telah berlaku dalam hidup mereka. Media sosial itu palsu, media sosial tidak memberikan', 'order' => 12],
            ['start_time' => 98.0, 'end_time' => 104.999, 'target_text' => 'right picture in most of the cases a very small bit of it would probably be true', 'source_text' => 'gambaran yang betul, dalam kebanyakan kes hanya sebahagian kecil daripadanya mungkin benar.', 'order' => 13],
            ['start_time' => 105.0, 'end_time' => 112.999, 'target_text' => 'for us we need to realize are you prepared as a father to work on your children in many cases people would say', 'source_text' => 'Bagi kita, kita perlu menyedari, adakah kamu bersedia sebagai seorang bapa untuk mendidik anak-anak kamu? Dalam banyak kes orang akan berkata,', 'order' => 14],
            ['start_time' => 113.0, 'end_time' => 119.999, 'target_text' => 'yes I am I would would you not love for your child who has faulted and gone wrong to come back to the path the', 'source_text' => 'ya saya bersedia. Tidakkah kamu ingin anak kamu yang telah tersilap dan tersasar kembali ke jalan yang benar?', 'order' => 15],
            ['start_time' => 120.0, 'end_time' => 127.999, 'target_text' => 'answer is yes you would well why don\'t you use the same with the people of the world why don\'t you think when you see', 'source_text' => 'Jawapannya ya, kamu mahu. Jadi mengapa kamu tidak menggunakan pendekatan yang sama terhadap manusia di dunia? Mengapa kamu tidak berfikir apabila kamu melihat', 'order' => 16],
            ['start_time' => 128.0, 'end_time' => 136.999, 'target_text' => 'someone far away let me work on this person let me address them let me bring them closer why is it that we don\'t even want others', 'source_text' => 'seseorang yang jauh, biarlah saya mendekati orang ini, biarlah saya menegurnya, biarlah saya mendekatkannya? Mengapa kita tidak mahu orang lain', 'order' => 17],
            ['start_time' => 137.0, 'end_time' => 143.999, 'target_text' => 'to work on people if you have a criminal for example is it that because they were criminal ones in their lives they will', 'source_text' => 'mendekati manusia? Jika kamu mempunyai seorang penjenayah contohnya, adakah kerana mereka pernah melakukan jenayah dalam hidup mereka, mereka akan', 'order' => 18],
            ['start_time' => 144.0, 'end_time' => 150.999, 'target_text' => 'remain that way right to the end that\'s not fair we have something known as Correctional Services in many countries', 'source_text' => 'kekal begitu sampai ke akhir? Itu tidak adil. Kita mempunyai sesuatu yang dikenali sebagai Perkhidmatan Pemulihan di banyak negara,', 'order' => 19],
            ['start_time' => 151.0, 'end_time' => 159.999, 'target_text' => 'that\'s what they call the prisons and that\'s what they call the the jails and so on Correctional Services because the idea is to correct them and reintroduce', 'source_text' => 'itulah yang mereka panggil penjara, itulah yang mereka panggil lokap dan sebagainya, Perkhidmatan Pemulihan, kerana ideanya adalah untuk membaiki mereka dan memperkenalkan semula', 'order' => 20],
            ['start_time' => 160.0, 'end_time' => 168.999, 'target_text' => 'them in society this person has a right to live they have a right to be corrected and to have another chance and another one perhaps obviously depending', 'source_text' => 'mereka ke dalam masyarakat. Orang ini mempunyai hak untuk hidup, mereka mempunyai hak untuk dibaiki dan mendapat peluang sekali lagi, dan mungkin satu lagi, sudah tentu bergantung', 'order' => 21],
            ['start_time' => 169.0, 'end_time' => 178.999, 'target_text' => 'on the magnitude of what has happened that\'s a statement because if it\'s a murder or something else perhaps they are stricter rules but in our case there', 'source_text' => 'kepada besarnya kesalahan yang berlaku, itu satu perkara, kerana jika ia pembunuhan atau lain-lain mungkin terdapat peraturan yang lebih ketat. Tetapi dalam kes kita, terdapat', 'order' => 22],
            ['start_time' => 179.0, 'end_time' => 186.999, 'target_text' => 'is one major flaw we need to work on and that is we simply do not give anyone another chance that\'s it it\'s the end', 'source_text' => 'satu kelemahan besar yang perlu kita perbaiki, iaitu kita langsung tidak memberi sesiapa peluang sekali lagi. Itu sahaja, sudah tamat.', 'order' => 23],
            ['start_time' => 187.0, 'end_time' => 195.999, 'target_text' => 'they bad because of one thing we did not under understand that they did crazy that\'s crazy this cancel culture', 'source_text' => 'Mereka dianggap buruk kerana satu perkara, kita tidak memahami bahawa mereka telah tersilap, itu gila, budaya pembatalan ini', 'order' => 24],
            ['start_time' => 196.0, 'end_time' => 202.999, 'target_text' => 'is something that has ruined the lives of relatively good people in many instances where there are people who', 'source_text' => 'adalah sesuatu yang telah merosakkan kehidupan orang-orang yang agak baik dalam banyak keadaan, di mana terdapat orang yang', 'order' => 25],
            ['start_time' => 203.0, 'end_time' => 210.999, 'target_text' => 'might have faulted their boys and girls who grew up and they might not have been so conscious of what they were doing at some point in their lives are you going', 'source_text' => 'mungkin telah tersilap, anak-anak lelaki dan perempuan mereka yang membesar dan mungkin tidak begitu sedar tentang apa yang mereka lakukan pada suatu ketika dalam hidup mereka. Adakah kamu akan', 'order' => 26],
            ['start_time' => 211.0, 'end_time' => 218.999, 'target_text' => 'to work on them we are the leaders we are the people who care for society we are the people who want to see those who\'ve fallen so hard back up', 'source_text' => 'mendekati mereka? Kita adalah pemimpin, kita adalah orang yang mengambil berat tentang masyarakat, kita adalah orang yang mahu melihat mereka yang telah jatuh teruk bangkit semula.', 'order' => 27],
            ['start_time' => 219.0, 'end_time' => 225.999, 'target_text' => 'subhanallah there are very few of these but I swear if the prophet Muhammad peace be upon him was in our midst those', 'source_text' => 'Subhanallah, sangat sedikit orang seperti ini, tetapi saya bersumpah jika Nabi Muhammad sallallahu alaihi wasallam berada dalam kalangan kita,', 'order' => 28],
            ['start_time' => 226.0, 'end_time' => 233.999, 'target_text' => 'are the people he would work on harder than anyone else much more than all the others because he has already proven this', 'source_text' => 'merekalah orang yang akan baginda dekati lebih bersungguh-sungguh daripada sesiapa pun, jauh lebih daripada orang lain, kerana baginda telah pun membuktikannya.', 'order' => 29],
            ['start_time' => 234.0, 'end_time' => 240.999, 'target_text' => 'so we ask Allah Almighty to help us to guide us give people a chance try and help them it does not mean because this', 'source_text' => 'Maka kita memohon kepada Allah Yang Maha Tinggi untuk membantu dan membimbing kita, berilah orang lain peluang, cubalah membantu mereka. Ia bukan bermakna kerana', 'order' => 30],
            ['start_time' => 241.0, 'end_time' => 249.999, 'target_text' => 'person in your imagination has done something wrong and you don\'t even know that that\'s it it\'s over I won\'t talk to them I don\'t want to have anything to do', 'source_text' => 'orang ini dalam bayangan kamu telah melakukan sesuatu yang salah dan kamu tidak tahu, itu sahaja, sudah tamat, saya tidak akan bercakap dengannya, saya tidak mahu ada kaitan', 'order' => 31],
            ['start_time' => 250.0, 'end_time' => 258.999, 'target_text' => 'with them I won\'t have anything to do with anyone who has anything to do with them and the list goes on it\'s crazy imagine if they had to do that to you', 'source_text' => 'dengannya, saya tidak mahu ada kaitan dengan sesiapa yang ada kaitan dengannya, dan senarainya berterusan. Itu gila. Bayangkan jika mereka berbuat demikian kepada kamu,', 'order' => 32],
            ['start_time' => 259.0, 'end_time' => 266.999, 'target_text' => 'you would be canceled too with your own rules if you had to apply them nobody would talk to you either people would rule you out and that\'s it you lead a', 'source_text' => 'kamu juga akan dibatalkan dengan peraturan kamu sendiri. Jika mereka menerapkannya kepada kamu, tiada siapa yang akan bercakap dengan kamu, orang akan menyingkirkan kamu, itu sahaja, kamu akan menjalani', 'order' => 33],
            ['start_time' => 267.0, 'end_time' => 275.999, 'target_text' => 'depressed lonely life give people a break at least apply them to them the same rules you\'d apply for yourself your children and your family members at the', 'source_text' => 'kehidupan yang murung dan sunyi. Berilah orang lain kelegaan, sekurang-kurangnya terapkan peraturan yang sama seperti yang kamu terapkan untuk diri sendiri, anak-anak dan ahli keluarga kamu. Pada', 'order' => 34],
            ['start_time' => 276.0, 'end_time' => 284.999, 'target_text' => 'end of the day they\'re all part of our families may Allah grant us an understanding it\'s the month of Ramadan I thought perhaps I would definitely try', 'source_text' => 'akhirnya, mereka semua adalah sebahagian daripada keluarga kita. Semoga Allah mengurniakan kita kefahaman. Ini bulan Ramadan, saya fikir mungkin saya wajar', 'order' => 35],
            ['start_time' => 285.0, 'end_time' => 291.999, 'target_text' => 'to to mention something because I\'ve seen so much happening in the world where people are crazy and the craziness', 'source_text' => 'menyebut sesuatu kerana saya melihat begitu banyak perkara berlaku di dunia di mana manusia menjadi gila, dan kegilaan itu', 'order' => 36],
            ['start_time' => 292.0, 'end_time' => 298.999, 'target_text' => 'is not from the people who\'ve done the wrong things that was already wrong but it\'s from decent people who don\'t know how to look at those who\'ve made', 'source_text' => 'bukan daripada orang-orang yang melakukan perkara salah, itu sudah pasti salah, tetapi daripada orang-orang baik yang tidak tahu bagaimana melihat mereka yang telah melakukan', 'order' => 37],
            ['start_time' => 299.0, 'end_time' => 306.999, 'target_text' => 'mistakes and how to empower them we don\'t even have the patience or the ability or the or the or the care that', 'source_text' => 'kesilapan dan bagaimana memperkasa mereka. Kita tidak mempunyai kesabaran, kemampuan, ataupun kepedulian yang', 'order' => 38],
            ['start_time' => 307.0, 'end_time' => 315.999, 'target_text' => 'we\'re supposed to be having within us to bother about rectifying people and building them you\'re a true leader the day that you', 'source_text' => 'sepatutnya ada dalam diri kita untuk mengambil peduli tentang membaiki manusia dan membina mereka. Kamu adalah pemimpin sejati pada hari kamu', 'order' => 39],
            ['start_time' => 316.0, 'end_time' => 324.999, 'target_text' => 'have built people who were broken or who lost the path and they came back and they developed their hope and they actually became much better people', 'source_text' => 'telah membina manusia yang patah atau yang tersesat dari jalan, lalu mereka kembali, mereka menumbuhkan harapan dan mereka benar-benar menjadi manusia yang jauh lebih baik.', 'order' => 40],
            ['start_time' => 325.0, 'end_time' => 332.999, 'target_text' => 'that\'s what leadership is all about that\'s what true Scholars or true Muslims are all about may Allah Almighty', 'source_text' => 'Itulah makna kepimpinan sebenar, itulah makna ulama sejati atau muslim sejati. Semoga Allah Yang Maha Tinggi', 'order' => 41],
            ['start_time' => 333.0, 'end_time' => 341.999, 'target_text' => 'bless all of us you know I want to end off with one statement I\'ve seen of late some people', 'source_text' => 'memberkati kita semua. Saya mahu menamatkan dengan satu kenyataan. Kebelakangan ini saya melihat sesetengah orang', 'order' => 42],
            ['start_time' => 342.0, 'end_time' => 349.999, 'target_text' => 'claim to be knowledgeable and so on and their job their business is to go and dig in the lives of others no matter who', 'source_text' => 'mendakwa diri mereka berpengetahuan dan sebagainya, dan tugas mereka, kerja mereka adalah menggali kehidupan orang lain tidak kira siapa', 'order' => 43],
            ['start_time' => 350.0, 'end_time' => 356.999, 'target_text' => 'they are find something that happened in 1950 1960 find something that happened in the year 2000 or even 2010 or even', 'source_text' => 'mereka, mencari sesuatu yang berlaku pada tahun 1950, 1960, mencari sesuatu yang berlaku pada tahun 2000 atau bahkan 2010 atau bahkan', 'order' => 44],
            ['start_time' => 357.0, 'end_time' => 364.999, 'target_text' => 'whatever five ten years back and and bring it up and try and tarnish the image of others who are no longer the', 'source_text' => 'lima sepuluh tahun lalu, kemudian membangkitkannya dan cuba mencemarkan imej orang lain yang tidak lagi seperti', 'order' => 45],
            ['start_time' => 365.0, 'end_time' => 372.999, 'target_text' => 'people you think they are what Islam is that what Muslim is that what faith do you have which Lord do you belong to and', 'source_text' => 'yang kamu sangka. Apakah itu Islam? Apakah itu Muslim? Apakah iman yang kamu miliki? Kepada Tuhan manakah kamu termasuk, dan', 'order' => 46],
            ['start_time' => 373.0, 'end_time' => 377.0, 'target_text' => 'which prophet do you follow may Allah bless you all', 'source_text' => 'nabi manakah yang kamu ikuti? Semoga Allah memberkati kita semua.', 'order' => 47],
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
