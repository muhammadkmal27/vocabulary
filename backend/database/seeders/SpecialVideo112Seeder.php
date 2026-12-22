<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo112Seeder extends Seeder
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

        // Special Bilingual Religious Video #112: Loss Of Wealth & Life | Mufti Menk | Ramadan 2025
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'Yk5u4FGWJpY'],
            [
                'language_id'   => $english->id,
                'title'         => 'Loss Of Wealth & Life | Mufti Menk | Ramadan 2025',
                'thumbnail_url' => 'https://img.youtube.com/vi/Yk5u4FGWJpY/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 112,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 9.0, 'end_time' => 15.999, 'target_text' => 'one of the things that Allah Almighty has definitely told us he\'s going to test us with is the loss of certain', 'source_text' => 'Antara perkara yang telah Allah Yang Maha Besar nyatakan dengan jelas bahawa Dia akan menguji kita dengannya ialah kehilangan beberapa', 'order' => 1],
            ['start_time' => 16.0, 'end_time' => 25.999, 'target_text' => 'things in one of the episodes we read the verse of Surah Bak where Allah Almighty says indeed we will test all of', 'source_text' => 'perkara. Dalam salah satu episod kita telah membaca ayat Surah Al-Baqarah di mana Allah Yang Maha Besar berfirman sesungguhnya Kami akan menguji', 'order' => 2],
            ['start_time' => 26.0, 'end_time' => 33.999, 'target_text' => 'you with some of and then there is a list of things the first thing he mentions is which is fear then he says', 'source_text' => 'kamu semua dengan sebahagian... dan kemudian terdapat satu senarai perkara. Perkara pertama yang Dia sebut ialah ketakutan, kemudian Dia berkata', 'order' => 3],
            ['start_time' => 34.0, 'end_time' => 36.999, 'target_text' => 'which is hunger then he', 'source_text' => 'iaitu kelaparan, kemudian Dia', 'order' => 4],
            ['start_time' => 37.0, 'end_time' => 37.999, 'target_text' => '[Music]', 'source_text' => '[muzik]', 'order' => 5],
            ['start_time' => 38.0, 'end_time' => 45.999, 'target_text' => 'says loss of wealth and life loss of wealth of your own wealth obviously we', 'source_text' => 'berkata kehilangan harta dan nyawa, kehilangan harta iaitu harta anda sendiri sudah tentu kita', 'order' => 6],
            ['start_time' => 46.0, 'end_time' => 52.999, 'target_text' => 'will test you with days when you suffer a loss well lives lives of those around', 'source_text' => 'akan menguji kamu dengan hari-hari di mana kamu mengalami kerugian, juga nyawa orang-orang di sekeliling', 'order' => 7],
            ['start_time' => 53.0, 'end_time' => 62.999, 'target_text' => 'you Those whom you love those whom you are connected with lots of produ', 'source_text' => 'kamu, mereka yang kamu sayangi, mereka yang mempunyai hubungan dengan kamu.', 'order' => 8],
            ['start_time' => 63.0, 'end_time' => 70.999, 'target_text' => 'use so Allah Almighty informs us that there will be a time when you lose things and we will test you with that', 'source_text' => 'Jadi Allah Yang Maha Besar memberitahu kita bahawa akan ada suatu masa di mana anda kehilangan sesuatu dan kita akan menguji kamu dengan', 'order' => 9],
            ['start_time' => 71.0, 'end_time' => 79.999, 'target_text' => 'loss many times we\'re not prepared to lose things and we never thought about it I\'ve said again in a previous episode', 'source_text' => 'kehilangan itu. Banyak kali kita tidak bersedia untuk kehilangan sesuatu dan kita tidak pernah memikirkannya. Saya telah berkata dalam episod sebelumnya', 'order' => 10],
            ['start_time' => 80.0, 'end_time' => 88.999, 'target_text' => 'that it\'s not normal to become obsessed with the idea of I may lose this I may lose that I may this might lose this', 'source_text' => 'bahawa adalah tidak normal untuk menjadi terobsesi dengan idea "saya mungkin kehilangan ini, saya mungkin kehilangan itu, ini mungkin', 'order' => 11],
            ['start_time' => 89.0, 'end_time' => 96.999, 'target_text' => 'might go wrong that might go wrong we\'ve spoken about all of that difficulty and how to deal with it so we prepare for', 'source_text' => 'hilang, itu mungkin berlaku". Kita telah bercakap tentang semua kepayahan itu dan bagaimana menanganinya, jadi kita bersedia untuk', 'order' => 12],
            ['start_time' => 97.0, 'end_time' => 102.999, 'target_text' => 'the day by connecting with Allah Allah will not let us down however if you\'ve', 'source_text' => 'hari itu dengan berhubung dengan Allah. Allah tidak akan mengecewakan kita. Namun jika anda telah', 'order' => 13],
            ['start_time' => 103.0, 'end_time' => 110.999, 'target_text' => 'lost something the good news is if you bear patience and you take it in your', 'source_text' => 'kehilangan sesuatu, berita baiknya ialah jika anda bersabar dan anda menghadapinya', 'order' => 14],
            ['start_time' => 111.0, 'end_time' => 117.999, 'target_text' => 'stride and you say in with conviction indeed we all belong', 'source_text' => 'dengan tenang dan anda berkata dengan penuh keyakinan, sesungguhnya kita semua milik', 'order' => 15],
            ['start_time' => 118.0, 'end_time' => 125.999, 'target_text' => 'to Allah and we will all return to', 'source_text' => 'Allah dan kita semua akan kembali kepada', 'order' => 16],
            ['start_time' => 126.0, 'end_time' => 133.999, 'target_text' => 'Allah oh Allah grant me help in this problem of mine this loss of mine oh', 'source_text' => 'Allah, ya Allah berilah aku pertolongan dalam masalahku ini, kehilanganku ini, ya', 'order' => 17],
            ['start_time' => 134.0, 'end_time' => 140.999, 'target_text' => 'Allah uh comfort me grant me goodness as a result of this loss that I\'ve suffered', 'source_text' => 'Allah hiburlah aku, kurniakanlah aku kebaikan sebagai hasil daripada kehilangan yang aku alami ini,', 'order' => 18],
            ['start_time' => 141.0, 'end_time' => 149.999, 'target_text' => 'oh Allah uh give me a reward because of what you\'ve taken away from me grant me better than what you took away from me', 'source_text' => 'ya Allah berilah aku pahala kerana apa yang telah Engkau ambil dariku dan kurniakanlah aku yang lebih baik daripada apa yang telah Engkau ambil dariku.', 'order' => 19],
            ['start_time' => 150.0, 'end_time' => 157.999, 'target_text' => 'do you know what Allah Almighty will indeed Grant you better than what he took away from you go out there and see', 'source_text' => 'Tahukah anda bahawa Allah Yang Maha Besar sesungguhnya akan mengurniakan kepada anda yang lebih baik daripada apa yang telah Dia ambil daripada anda. Pergilah keluar dan lihatlah', 'order' => 20],
            ['start_time' => 158.0, 'end_time' => 165.999, 'target_text' => 'those who have lost things in their lives and taken it in their stride turned to Allah not given up and kept', 'source_text' => 'mereka yang telah kehilangan sesuatu dalam hidup mereka dan menghadapinya dengan tenang, kembali kepada Allah, tidak berputus asa dan terus', 'order' => 21],
            ['start_time' => 166.0, 'end_time' => 173.999, 'target_text' => 'going so if you\'re going to give up and you\'re going to just close shop and you\'re going to just you know get into a', 'source_text' => 'melangkah. Jadi jika anda akan berputus asa dan anda akan menutup kedai dan anda akan... anda tahu, masuk ke dalam', 'order' => 22],
            ['start_time' => 174.0, 'end_time' => 182.999, 'target_text' => 'shell and not talk anymore because you lost once be it the life of a loved one be it loss in business be it loss in', 'source_text' => 'tempurung dan tidak bercakap lagi kerana anda kehilangan sekali, sama ada nyawa orang tersayang, kerugian dalam perniagaan, kerugian dalam', 'order' => 23],
            ['start_time' => 183.0, 'end_time' => 189.999, 'target_text' => 'your health if you want to be a person who closes everything you\'ll be closed', 'source_text' => 'kesihatan anda, jika anda mahu menjadi orang yang menutup segala-galanya, anda akan tertutup', 'order' => 24],
            ['start_time' => 190.0, 'end_time' => 196.999, 'target_text' => 'you will suffer the consequences of that and you don\'t understand the plan of Allah in the Quran and the Sunnah what', 'source_text' => 'dan anda akan menanggung akibatnya. Dan anda tidak memahami rancangan Allah dalam Al-Quran dan Sunnah. Apa yang', 'order' => 25],
            ['start_time' => 197.0, 'end_time' => 204.999, 'target_text' => 'he says he says that he will test you so good news give good news to those who bear sa', 'source_text' => 'Dia katakan, Dia berfirman Dia akan menguji kamu, maka berita baiklah, sampaikan berita baik kepada mereka yang bersabar.', 'order' => 26],
            ['start_time' => 205.0, 'end_time' => 211.999, 'target_text' => 'what is the sa the sa is that I don\'t question my maker I bear what it', 'source_text' => 'Apakah sabar itu? Sabar itu ialah saya tidak mempersoalkan Pencipta saya, saya menanggung apa', 'order' => 27],
            ['start_time' => 212.0, 'end_time' => 219.999, 'target_text' => 'was by connecting to Allah relating to Allah understanding that it could have been worse and understanding that a day', 'source_text' => 'yang berlaku dengan berhubung dengan Allah, memahami bahawa ia boleh menjadi lebih buruk dan memahami bahawa suatu hari', 'order' => 28],
            ['start_time' => 220.0, 'end_time' => 226.999, 'target_text' => 'will come when I will see the compensation of the fact that I bore this loss with s with patience I will', 'source_text' => 'akan datang di mana saya akan melihat ganjaran daripada hakikat bahawa saya menanggung kehilangan ini dengan kesabaran. Saya akan', 'order' => 29],
            ['start_time' => 227.0, 'end_time' => 234.999, 'target_text' => 'see the compensation of it you lost a loved one you\'re going to be reunited with them very soon very soon that\'s a', 'source_text' => 'melihat ganjarannya. Anda kehilangan seseorang yang tersayang, anda akan bertemu semula dengannya tidak lama lagi, tidak lama lagi. Itulah', 'order' => 30],
            ['start_time' => 235.0, 'end_time' => 241.999, 'target_text' => 'comfort that\'s a consolation I\'m a Believer as a Believer I know if I\'ve lost someone I\'m going to be reunited', 'source_text' => 'hiburan, itulah pelipur lara. Saya seorang mukmin. Sebagai seorang mukmin saya tahu jika saya kehilangan seseorang, saya akan bertemu semula', 'order' => 31],
            ['start_time' => 242.0, 'end_time' => 251.999, 'target_text' => 'with them by the help of Allah in a short span of time so as much as it\'s so painful it\'s not easy I may never be', 'source_text' => 'dengannya dengan pertolongan Allah dalam tempoh yang singkat. Jadi walau betapa sakitnya, ia tidak mudah, saya mungkin tidak akan', 'order' => 32],
            ['start_time' => 252.0, 'end_time' => 260.999, 'target_text' => 'able to understand the loss of a person who\'s lost a child or a spouse they were close to or a parent if I haven\'t been', 'source_text' => 'mampu memahami kehilangan seseorang yang kehilangan anak atau pasangan yang rapat dengannya atau ibu bapa, jika saya belum', 'order' => 33],
            ['start_time' => 261.0, 'end_time' => 267.999, 'target_text' => 'through it myself so if you have lost a loved one people may never understand your feeling but Allah knows and Allah', 'source_text' => 'melaluinya sendiri. Jadi jika anda telah kehilangan orang tersayang, orang mungkin tidak akan memahami perasaan anda, tetapi Allah tahu dan Allah', 'order' => 34],
            ['start_time' => 268.0, 'end_time' => 276.999, 'target_text' => 'Almighty put you in that condition he wants you to Bear patience he wants you to turn to him to praise him to have hope he wants you to look forward to the', 'source_text' => 'Yang Maha Besar meletakkan anda dalam keadaan itu, Dia mahu anda bersabar, Dia mahu anda kembali kepada-Nya, memuji-Nya, mempunyai harapan, Dia mahu anda menantikan', 'order' => 35],
            ['start_time' => 277.0, 'end_time' => 284.999, 'target_text' => 'day you\'re going to be reunited with that loved one he wants you to continue your life he doesn\'t want you to pause and stop it there you must keep going', 'source_text' => 'hari di mana anda akan bertemu semula dengan orang tersayang itu. Dia mahu anda meneruskan hidup anda, Dia tidak mahu anda berhenti dan menghentikannya di situ, anda mesti terus melangkah.', 'order' => 36],
            ['start_time' => 285.0, 'end_time' => 293.999, 'target_text' => 'that\'s the secret so a period of mourning yes indeed we are sad and every time we think of it there will be a little Hollow within us and that\'s', 'source_text' => 'Itulah rahsianya. Jadi tempoh berkabung ya, sesungguhnya kita bersedih dan setiap kali kita memikirkannya akan ada sedikit kekosongan dalam diri kita dan itu', 'order' => 37],
            ['start_time' => 294.0, 'end_time' => 300.999, 'target_text' => 'because we are human but what will help fill that Hollow is the connection with Allah the reassurances that the', 'source_text' => 'kerana kita manusia. Tetapi yang akan membantu mengisi kekosongan itu ialah hubungan dengan Allah, jaminan-jaminan yang telah', 'order' => 38],
            ['start_time' => 301.0, 'end_time' => 308.999, 'target_text' => 'almighty\'s given us the one who gave us this person in the first place the same applies to your business everything burned down go and ask those who have', 'source_text' => 'dikurniakan oleh Yang Maha Besar kepada kita, Dia yang memberikan kita orang ini pada mulanya. Perkara yang sama berlaku kepada perniagaan anda, semuanya terbakar, pergilah', 'order' => 39],
            ['start_time' => 309.0, 'end_time' => 317.999, 'target_text' => 'had their businesses burnt down if they got up picked up the pieces worked very hard again with lots of hope they made', 'source_text' => 'tanya mereka yang perniagaan mereka terbakar, sama ada mereka bangkit, mengutip kepingan, bekerja keras semula dengan penuh harapan, mereka memperoleh', 'order' => 40],
            ['start_time' => 318.0, 'end_time' => 326.999, 'target_text' => 'more than double or at times 10 times more than what they ever had before and that\'s almost all cases that', 'source_text' => 'lebih daripada dua kali ganda atau kadang-kadang 10 kali ganda lebih daripada apa yang pernah mereka miliki sebelum ini. Dan itu hampir dalam semua kes yang', 'order' => 41],
            ['start_time' => 327.0, 'end_time' => 334.999, 'target_text' => 'I\'ve asked and come across over time I\'ve always seen that but the condition is that you need to get up you', 'source_text' => 'saya tanya dan saya temui sepanjang masa, saya sentiasa melihatnya. Tetapi syaratnya ialah anda perlu bangkit,', 'order' => 42],
            ['start_time' => 335.0, 'end_time' => 342.999, 'target_text' => 'look at the positives thank Allah for the fact that it could have been worse and it wasn\'t as bad as it could have been keep going and don\'t give up if you', 'source_text' => 'lihatlah perkara positif, bersyukurlah kepada Allah kerana ia boleh menjadi lebih buruk dan ia tidak seburuk yang mungkin, teruskan dan jangan berputus asa. Jika anda', 'order' => 43],
            ['start_time' => 343.0, 'end_time' => 350.999, 'target_text' => 'give up you\'ve given up Allah doesn\'t give up but if you haven\'t given up you go with the help of Allah all the way to the', 'source_text' => 'berputus asa, anda telah berputus asa. Allah tidak berputus asa, tetapi jika anda tidak berputus asa, anda akan bersama pertolongan Allah sepanjang jalan', 'order' => 44],
            ['start_time' => 351.0, 'end_time' => 357.999, 'target_text' => 'end so whatever you\'ve lost it\'s normal it\'s human you\'re not the first person', 'source_text' => 'sampai ke akhir. Jadi apa sahaja yang anda hilang, ia adalah normal, ia adalah manusia, anda bukanlah orang pertama', 'order' => 45],
            ['start_time' => 358.0, 'end_time' => 364.999, 'target_text' => 'it\'s happened to and you will not be the last person it\'s going to happen to Allah promises it in the Quran it has', 'source_text' => 'yang mengalaminya dan anda bukanlah orang terakhir yang akan mengalaminya. Allah menjanjikannya dalam Al-Quran, ia telah', 'order' => 46],
            ['start_time' => 365.0, 'end_time' => 374.999, 'target_text' => 'happened it will happen and it shall happen to everyone at some point a little bit of a difference where the fluctuation of the exact loss but look', 'source_text' => 'berlaku, ia akan berlaku dan ia akan berlaku kepada setiap orang pada suatu ketika, dengan sedikit perbezaan pada turun naik kehilangan yang tepat. Tetapi lihatlah', 'order' => 47],
            ['start_time' => 375.0, 'end_time' => 381.999, 'target_text' => 'in some families they haven\'t yet lost those close to them it has to come it\'s going to start somewhere you\'re going to', 'source_text' => 'di sesetengah keluarga, mereka belum lagi kehilangan orang terdekat mereka, ia mesti datang, ia akan bermula di suatu tempat, anda akan', 'order' => 48],
            ['start_time' => 382.0, 'end_time' => 390.999, 'target_text' => 'lose a parent or whoever it\'s okay when that day comes Allah will give us the strength to proceed as difficult as as', 'source_text' => 'kehilangan ibu bapa atau sesiapa sahaja, tidak mengapa, apabila hari itu tiba Allah akan memberikan kita kekuatan untuk meneruskan, walau sesukar dan', 'order' => 49],
            ['start_time' => 391.0, 'end_time' => 399.999, 'target_text' => 'tough as it may be Allah will help us to proceed and progress and that is the help of Allah subhanahu wa ta\'ala he', 'source_text' => 'seberat mana pun, Allah akan membantu kita meneruskan dan maju dan itulah pertolongan Allah subhanahu wa ta\'ala, Dia', 'order' => 50],
            ['start_time' => 400.0, 'end_time' => 406.999, 'target_text' => 'alone can help us the words I\'m saying are words of encouragement based on Allah subhanahu', 'source_text' => 'sahajalah yang boleh membantu kita. Kata-kata yang saya ucapkan adalah kata-kata semangat berdasarkan Allah subhanahu', 'order' => 51],
            ['start_time' => 407.0, 'end_time' => 411.999, 'target_text' => 'wa ta\'ala and his rasool his messenger may peace be upon Him s.', 'source_text' => 'wa ta\'ala dan Rasul-Nya, pesuruh-Nya, semoga kesejahteraan ke atasnya sallallahu alaihi wasallam. Apabila sesuatu berjalan tidak kena,', 'order' => 52],
            ['start_time' => 412.0, 'end_time' => 419.999, 'target_text' => 'wasam when things go wrong always understand in the eyes of Allah subhanahu wa ta\'ala', 'source_text' => 'sentiasa fahamilah bahawa di sisi Allah subhanahu wa ta\'ala', 'order' => 53],
            ['start_time' => 420.0, 'end_time' => 427.999, 'target_text' => 'Allah knows that this is a situation that came in your life to gain closeness to him don\'t let th that distance you', 'source_text' => 'Allah tahu bahawa ini adalah satu keadaan yang datang dalam hidup anda untuk mendekatkan diri kepada-Nya. Jangan biarkan ia menjauhkan anda', 'order' => 54],
            ['start_time' => 428.0, 'end_time' => 436.999, 'target_text' => 'from Allah the minute you close yourself and you don\'t want to talk you\'re for you it\'s so overwhelming that I can\'t', 'source_text' => 'daripada Allah. Sebaik sahaja anda menutup diri dan tidak mahu bercakap, bagi anda ia begitu membebankan sehingga saya tidak boleh', 'order' => 55],
            ['start_time' => 437.0, 'end_time' => 444.999, 'target_text' => 'believe this it\'s not true it can\'t be okay initially as a human it might hit you in that way but quickly come out of', 'source_text' => 'percaya ini, ini tidak benar, ini tidak mungkin. Tidak mengapa, pada mulanya sebagai manusia ia mungkin memukul anda seperti itu, tetapi cepat-cepatlah keluar daripadanya', 'order' => 56],
            ['start_time' => 445.0, 'end_time' => 453.999, 'target_text' => 'it and realize that you know what it is it\'s okay Allah is great I\'ll struggle but with the help of Allah it\'s going to be fine I\'m going to cope I\'m going to', 'source_text' => 'dan sedarlah bahawa tahukah anda? Ia tidak mengapa, Allah Maha Besar, saya akan bergelut tetapi dengan pertolongan Allah ia akan menjadi baik, saya akan mampu menanganinya, saya akan', 'order' => 57],
            ['start_time' => 454.0, 'end_time' => 461.999, 'target_text' => 'manage and let me keep going in my life let me do something meaningful for this deceased person like praying for them', 'source_text' => 'mengurusinya dan biarlah saya terus melangkah dalam hidup saya, biarlah saya melakukan sesuatu yang bermakna untuk orang yang telah meninggal dunia ini seperti mendoakannya,', 'order' => 58],
            ['start_time' => 462.0, 'end_time' => 469.999, 'target_text' => 'like perhaps a charity on their behalf like a well maybe like for example maybe a little Masjid or whatever if I can but', 'source_text' => 'seperti mungkin sedekah bagi pihaknya, seperti sebuah perigi, mungkin sebagai contoh sebuah masjid kecil atau apa sahaja jika saya mampu, tetapi', 'order' => 59],
            ['start_time' => 470.0, 'end_time' => 477.999, 'target_text' => 'the best thing is just to offer Dua oh Allah forgive him or her have mercy on him or her and Grant him or her Jenna', 'source_text' => 'yang terbaik ialah sekadar memberikan doa, ya Allah ampunilah dia, rahmatilah dia dan kurniakanlah dia syurga', 'order' => 60],
            ['start_time' => 478.0, 'end_time' => 485.999, 'target_text' => 'Paradise Allah that\'s the Dua very powerful keep repeating that and that\'s a great gift', 'source_text' => 'Allah, itulah doa yang sangat berkuasa, terus ulangi ia dan itulah hadiah yang besar', 'order' => 61],
            ['start_time' => 486.0, 'end_time' => 495.999, 'target_text' => 'you will give the one who\'s passed away but if it is something then again don\'t worry you may', 'source_text' => 'yang akan anda berikan kepada orang yang telah meninggal dunia. Tetapi jika ia adalah sesuatu yang lain, maka jangan risau lagi, anda mungkin', 'order' => 62],
            ['start_time' => 496.0, 'end_time' => 502.999, 'target_text' => 'go through tough days but with the help of Allah you\'ll come out of that you will come out of it give it some time', 'source_text' => 'melalui hari-hari yang sukar tetapi dengan pertolongan Allah anda akan keluar daripadanya, anda akan keluar daripadanya, berikan ia sedikit masa', 'order' => 63],
            ['start_time' => 503.0, 'end_time' => 511.999, 'target_text' => 'but work hard like I said and I\'m repeating this if you give up you have closed the door Allah does not close the', 'source_text' => 'tetapi bekerja keraslah seperti yang saya katakan dan saya mengulangi ini, jika anda berputus asa anda telah menutup pintu, Allah tidak menutup', 'order' => 64],
            ['start_time' => 512.0, 'end_time' => 518.999, 'target_text' => 'door you keep working keep going it might not be this Avenue but there is an Open Door there you keep going and Allah', 'source_text' => 'pintu. Anda terus bekerja, terus melangkah, mungkin ia bukan melalui laluan ini tetapi ada Pintu Terbuka di sana, anda terus melangkah dan Allah', 'order' => 65],
            ['start_time' => 519.0, 'end_time' => 525.999, 'target_text' => 'has opened your path to something that is amazing if your negativity or loss', 'source_text' => 'telah membuka jalan anda kepada sesuatu yang menakjubkan. Jika kenyataan negatif atau kehilangan anda', 'order' => 66],
            ['start_time' => 526.0, 'end_time' => 533.999, 'target_text' => 'brings you closer to Allah it was not a punishment it was a', 'source_text' => 'mendekatkan anda kepada Allah, ia bukan hukuman, ia adalah', 'order' => 67],
            ['start_time' => 534.0, 'end_time' => 541.999, 'target_text' => 'blessing and if your negativity or should I say if your positivity and and growth distances you from Allah that\'s', 'source_text' => 'keberkatan. Dan jika kenyataan negatif anda atau patutkah saya katakan jika sikap positif dan pertumbuhan anda menjauhkan anda daripada Allah, itu', 'order' => 68],
            ['start_time' => 542.0, 'end_time' => 550.999, 'target_text' => 'not a gift that could just be a punishment who knows Allah says it in the Quran that are times when we want to punish people we give them things so', 'source_text' => 'bukan nikmat, ia mungkin sekadar hukuman, siapa tahu. Allah menyebutnya dalam Al-Quran bahawa ada kalanya kita mahu menghukum manusia, kita memberi mereka sesuatu supaya', 'order' => 69],
            ['start_time' => 551.0, 'end_time' => 558.999, 'target_text' => 'that they forget us that\'s what the Quran says and when Allah wants to bring you closer to him at times he takes things away from you so that you come closer to', 'source_text' => 'mereka melupakan kita, itulah yang dikatakan Al-Quran. Dan apabila Allah mahu mendekatkan anda kepada-Nya, kadang-kadang Dia mengambil sesuatu daripada anda supaya anda datang lebih dekat', 'order' => 70],
            ['start_time' => 559.0, 'end_time' => 566.999, 'target_text' => 'him let there never be a time where you\'ve had both those losses you lost someone you lost your health your wealth', 'source_text' => 'kepadanya. Jangan sekali-kali ada suatu masa di mana anda mengalami kedua-dua kehilangan itu, anda kehilangan seseorang, anda kehilangan kesihatan anda, kekayaan anda', 'order' => 71],
            ['start_time' => 567.0, 'end_time' => 573.999, 'target_text' => 'your your loved one and on top of that you lost your connection with Allah that\'s the biggest loss may Allah protect us from that type of a loss may', 'source_text' => 'orang tersayang anda dan di atas itu anda kehilangan hubungan anda dengan Allah, itulah kehilangan yang paling besar. Semoga Allah melindungi kita daripada kehilangan seperti itu, semoga', 'order' => 72],
            ['start_time' => 574.0, 'end_time' => 586.0, 'target_text' => 'Allah help us all in our difficulties and and may Allah subhah waala make it easy for us', 'source_text' => 'Allah membantu kita semua dalam kesukaran kita dan semoga Allah memudahkan urusan kita.', 'order' => 73],
            ['start_time' => 591.0, 'end_time' => 592.999, 'target_text' => '[Music]', 'source_text' => '[muzik]', 'order' => 74],
            ['start_time' => 593.0, 'end_time' => 595.0, 'target_text' => 'all', 'source_text' => 'semua', 'order' => 75],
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
