<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo72Seeder extends Seeder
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

        // Special Bilingual Religious Video #72: Haters and Jealousy | Mufti Menk | Ramadan 2025
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'Zi5gxoLPzoI'],
            [
                'language_id'   => $english->id,
                'title'         => 'Haters and Jealousy | Mufti Menk | Ramadan 2025',
                'thumbnail_url' => 'https://img.youtube.com/vi/Zi5gxoLPzoI/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 72,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 10.0, 'end_time' => 17.999, 'target_text' => 'dealing with the difficulty of haters and jealousy is not easy nowadays we\'re living in an age of social media and', 'source_text' => 'Menangani kesukaran berkenaan pembenci dan kecemburuan bukan mudah pada hari ini. Kita hidup dalam zaman media sosial dan', 'order' => 1],
            ['start_time' => 18.0, 'end_time' => 24.999, 'target_text' => 'Technology where haters make their hate Apparent at times hiding behind', 'source_text' => 'teknologi di mana pembenci menunjukkan kebencian mereka secara terbuka, kadangkala bersembunyi di sebalik', 'order' => 2],
            ['start_time' => 25.0, 'end_time' => 32.999, 'target_text' => 'anonymity and sometimes causing problems for us by saying things things and doing things that are derogatory belittling', 'source_text' => 'anonim dan kadangkala menyebabkan masalah kepada kita dengan mengatakan perkara-perkara dan melakukan perkara-perkara yang menghina, merendahkan,', 'order' => 3],
            ['start_time' => 33.0, 'end_time' => 40.999, 'target_text' => 'sometimes that cause damage to us so remember one thing I want to speak on both sides of the coin if you\'re a', 'source_text' => 'kadangkala yang mendatangkan kemudaratan kepada kita. Jadi ingatlah satu perkara: saya ingin bercakap tentang kedua-dua belah pihak. Jika kamu seorang', 'order' => 4],
            ['start_time' => 41.0, 'end_time' => 48.999, 'target_text' => 'person who has hatred in your heart or you\'re jealous of people you need to remember it ruins your chances of entry', 'source_text' => 'yang mempunyai kebencian dalam hati atau kamu cemburu terhadap orang lain, kamu perlu ingat ia merosakkan peluang kamu untuk masuk', 'order' => 5],
            ['start_time' => 49.0, 'end_time' => 57.999, 'target_text' => 'into Paradise in a proper way and it also ruins your good deeds if you have any the Hadith', 'source_text' => 'ke syurga dengan cara yang sepatutnya dan ia juga merosakkan amalan baik kamu jika ada. Hadis', 'order' => 6],
            ['start_time' => 58.0, 'end_time' => 65.999, 'target_text' => 'says that jealousy eats away the good deeds in the same way that fire would eat a', 'source_text' => 'menyebut bahawa kecemburuan memakan amalan baik seperti api memakan', 'order' => 7],
            ['start_time' => 66.0, 'end_time' => 73.999, 'target_text' => 'dry log so we need to remember if we want to save ourselves don\'t be jealous of others don\'t be jealous of others', 'source_text' => 'kayu kering. Jadi kita perlu ingat, jika kita mahu menyelamatkan diri, jangan cemburu terhadap orang lain, jangan cemburu terhadap orang lain.', 'order' => 8],
            ['start_time' => 74.0, 'end_time' => 81.999, 'target_text' => 'Allah has provided Allah gave them whatever you\'re jealous of be it their position be it their knowledge be it', 'source_text' => 'Allah telah memberi mereka apa yang kamu cemburui, sama ada kedudukan mereka, ilmu mereka,', 'order' => 9],
            ['start_time' => 82.0, 'end_time' => 89.999, 'target_text' => 'their wealth or their looks or whatever else it may be their intellect Allah has given them all of this it\'s not them and', 'source_text' => 'kekayaan mereka, rupa mereka atau apa sahaja, akal mereka. Allah telah memberi mereka semua itu, bukan mereka dan', 'order' => 10],
            ['start_time' => 90.0, 'end_time' => 98.999, 'target_text' => 'it\'s not someone else it\'s your lord the one who made you is the one who decides who is going to get what so if Allah has given them you are jealous of something', 'source_text' => 'bukan orang lain, tetapi Tuhanmu, yang menciptakanmu, yang menentukan siapa yang akan mendapat apa. Jadi jika Allah telah memberi mereka sesuatu yang kamu cemburui,', 'order' => 11],
            ['start_time' => 99.0, 'end_time' => 107.999, 'target_text' => 'that the Lord has chosen in a nutshell you\'re becoming a person who has a problem with Allah that\'s why Allah says', 'source_text' => 'itu adalah pilihan Tuhan. Secara ringkasnya, kamu menjadi orang yang mempunyai masalah dengan Allah. Sebab itulah Allah berfirman', 'order' => 12],
            ['start_time' => 108.0, 'end_time' => 116.999, 'target_text' => 'it will eat away your good deeds so on this side of the coin if you\'re a person who is jealous or who has hatred then remember to deal with it to remedy your', 'source_text' => 'ia akan memakan amalan baik kamu. Jadi pada bahagian ini, jika kamu seorang yang cemburu atau mempunyai kebencian, ingatlah untuk menanganinya, untuk mengubati', 'order' => 13],
            ['start_time' => 117.0, 'end_time' => 124.999, 'target_text' => 'heart because it\'s difficult dealing with haters but it\'s even more difficult when you are a hater and you don\'t even', 'source_text' => 'hati kamu kerana sukar menangani pembenci, tetapi lebih sukar lagi apabila kamu seorang pembenci dan kamu tidak sedar pun', 'order' => 14],
            ['start_time' => 125.0, 'end_time' => 131.999, 'target_text' => 'realize the damage of it so learn to spread peace to spread goodness if you disagree with someone do so in a', 'source_text' => 'akan kerosakannya. Jadi belajarlah menyebarkan kedamaian dan kebaikan. Jika kamu tidak bersetuju dengan seseorang, lakukanlah dengan', 'order' => 15],
            ['start_time' => 132.0, 'end_time' => 139.999, 'target_text' => 'beautiful manner because you\'re a human you\'ve been blessed with the brain and a capacity a capacity to be able to teach', 'source_text' => 'cara yang indah kerana kamu manusia, kamu telah dikurniakan akal dan keupayaan untuk mengajar', 'order' => 16],
            ['start_time' => 140.0, 'end_time' => 148.999, 'target_text' => 'and to be able to discuss and even present positive arguments if you think that a certain issue requires for you to', 'source_text' => 'dan berbincang serta membentangkan hujah yang positif. Jika kamu fikir sesuatu isu memerlukan kamu untuk', 'order' => 17],
            ['start_time' => 149.0, 'end_time' => 155.999, 'target_text' => 'raise your voice you may do so but do so in a dignified manner always it shouldn\'t be condescending and it', 'source_text' => 'meninggikan suara, kamu boleh melakukannya, tetapi lakukanlah dengan cara yang beradab sentiasa. Ia tidak sepatutnya merendahkan dan ia', 'order' => 18],
            ['start_time' => 156.0, 'end_time' => 165.999, 'target_text' => 'shouldn\'t be filled with hate when you spew that hate especially against your brothers and sisters it really it shows', 'source_text' => 'tidak sepatutnya penuh dengan kebencian. Apabila kamu meluahkan kebencian itu, terutamanya terhadap saudara-saudara kamu, ia sebenarnya menunjukkan', 'order' => 19],
            ['start_time' => 166.0, 'end_time' => 172.999, 'target_text' => 'who you are and what your own level is more than what it shows about the other person now we speak of the other side of', 'source_text' => 'siapa diri kamu dan tahap diri kamu lebih daripada apa yang ditunjukkan tentang orang lain. Sekarang kita bercakap tentang bahagian', 'order' => 20],
            ['start_time' => 173.0, 'end_time' => 179.999, 'target_text' => 'the coin if you are a victim of haters you need to ask yourself where are they', 'source_text' => 'lain. Jika kamu adalah mangsa kepada pembenci, kamu perlu bertanya kepada diri sendiri di manakah mereka', 'order' => 21],
            ['start_time' => 180.0, 'end_time' => 187.999, 'target_text' => 'attacking me or how is it affecting me many times they would be attacking on social media in today\'s day and age', 'source_text' => 'menyerang saya atau bagaimana ia memberi kesan kepada saya. Kerap kali mereka menyerang di media sosial pada hari dan zaman ini,', 'order' => 22],
            ['start_time' => 188.0, 'end_time' => 196.999, 'target_text' => 'sometimes around the workplace sometimes at home sometimes in the neighborhood sometimes at school or college sometimes maybe on public transport or in the', 'source_text' => 'kadangkala di tempat kerja, kadangkala di rumah, kadangkala di kejiranan, kadangkala di sekolah atau kolej, kadangkala mungkin di pengangkutan awam atau di', 'order' => 23],
            ['start_time' => 197.0, 'end_time' => 205.999, 'target_text' => 'public they show you their hate you need to realize firstly we protect ourselves read your your verses of protection', 'source_text' => 'khalayak ramai. Mereka menunjukkan kebencian mereka. Kamu perlu sedar, pertama, kita melindungi diri kita. Bacalah ayat-ayat perlindungan kamu', 'order' => 24],
            ['start_time' => 206.0, 'end_time' => 214.999, 'target_text' => 'every day the last two suras of the Quran have in them powerful words an example is', 'source_text' => 'setiap hari. Dua surah terakhir Al-Quran mengandungi kalimah-kalimah yang kuat. Contohnya', 'order' => 25],
            ['start_time' => 215.0, 'end_time' => 223.999, 'target_text' => 'in oh Allah protect me from the evil of the hater or the the jealous person when he is jealous and jealousy and hatred', 'source_text' => '"Ya Allah, lindungilah aku daripada kejahatan pembenci atau orang yang cemburu apabila dia cemburu", dan kecemburuan serta kebencian', 'order' => 26],
            ['start_time' => 224.0, 'end_time' => 232.999, 'target_text' => 'are quite connected because a person who\'s jealous of you wouldn\'t really like you and similarly a person who hates you could end up becoming jealous', 'source_text' => 'amat berkaitan kerana orang yang cemburu terhadap kamu tidak akan benar-benar menyukai kamu, dan begitu juga orang yang membenci kamu boleh akhirnya menjadi cemburu', 'order' => 27],
            ['start_time' => 233.0, 'end_time' => 239.999, 'target_text' => 'of what you have so although they\'re not exactly the same thing they are somehow intertwined and interconnected', 'source_text' => 'terhadap apa yang kamu miliki. Jadi walaupun ia bukan perkara yang sama tepat, ia ada kalanya saling berkaitan dan berhubung.', 'order' => 28],
            ['start_time' => 240.0, 'end_time' => 248.999, 'target_text' => 'my brothers and sisters reading these suras and some of the supplications that the prophet Muhammad peace be upon him has taught us on a daily basis will', 'source_text' => 'Saudara-saudaraku sekalian, membaca surah-surah ini dan sebahagian doa yang diajarkan oleh Nabi Muhammad SAW kepada kita setiap hari akan', 'order' => 29],
            ['start_time' => 249.0, 'end_time' => 256.999, 'target_text' => 'protect you from the evil effects of the hater we may not be able to stop the hater or stop the jealous person that\'s', 'source_text' => 'melindungi kamu daripada kesan jahat pembenci. Kita mungkin tidak mampu menghentikan pembenci atau menghentikan orang yang cemburu, sebab itulah', 'order' => 30],
            ['start_time' => 257.0, 'end_time' => 262.999, 'target_text' => 'why the Quran says from the evil of the jealous person', 'source_text' => 'Al-Quran menyebut "daripada kejahatan orang yang cemburu', 'order' => 31],
            ['start_time' => 263.0, 'end_time' => 270.999, 'target_text' => 'when he is jealous so we need to read that and be convinced that they cannot harm you they will never be able to', 'source_text' => 'apabila dia cemburu". Jadi kita perlu membacanya dan yakin bahawa mereka tidak dapat memudaratkan kamu, mereka tidak akan pernah mampu', 'order' => 32],
            ['start_time' => 271.0, 'end_time' => 277.999, 'target_text' => 'affect you negatively don\'t let it bother you make you scared don\'t let it make you suffer anxiety you need to', 'source_text' => 'mempengaruhi kamu secara negatif. Jangan biarkan ia mengganggu kamu atau menakutkan kamu, jangan biarkan ia membuatkan kamu mengalami kebimbangan. Kamu perlu', 'order' => 33],
            ['start_time' => 278.0, 'end_time' => 284.999, 'target_text' => 'learn to understand we on Earth on Earth there are all sorts of people there are good people there are bad people perhaps', 'source_text' => 'belajar memahami bahawa di bumi ini terdapat pelbagai jenis manusia: ada orang baik, ada orang jahat. Mungkin', 'order' => 34],
            ['start_time' => 285.0, 'end_time' => 293.999, 'target_text' => 'the majority may be good people but unfortunately even good people can have a straight or two or a quality or two', 'source_text' => 'majoritinya adalah orang baik, tetapi malangnya orang baik pun boleh mempunyai satu atau dua sifat atau kualiti', 'order' => 35],
            ['start_time' => 294.0, 'end_time' => 301.999, 'target_text' => 'that is not good so it\'s normal to have a good person and one or two things about them may not be that good but predominantly they\'re lovely people', 'source_text' => 'yang tidak baik. Jadi adalah normal bagi seseorang yang baik mempunyai satu atau dua perkara yang mungkin tidak begitu baik, tetapi sebahagian besarnya mereka adalah orang yang menyenangkan.', 'order' => 36],
            ['start_time' => 302.0, 'end_time' => 308.999, 'target_text' => 'mallah I have weaknesses and so do you it doesn\'t make me a bad person I need to work on these weaknesses and keep', 'source_text' => 'Masya-Allah, saya mempunyai kelemahan dan kamu juga. Itu tidak menjadikan saya orang jahat. Saya perlu memperbaiki kelemahan ini dan terus', 'order' => 37],
            ['start_time' => 309.0, 'end_time' => 315.999, 'target_text' => 'trying but I should try not to affect others because I fear the day I\'m going to go back to Allah subhanahu wa ta\'ala', 'source_text' => 'mencuba, tetapi saya patut cuba untuk tidak menjejaskan orang lain kerana saya takut akan hari saya kembali kepada Allah Subhanahu wa Ta\'ala.', 'order' => 38],
            ['start_time' => 316.0, 'end_time' => 324.999, 'target_text' => 'haters will not be able to harm you in fact Allah will cause your success as a direct result of their hatred if you', 'source_text' => 'Pembenci tidak akan mampu memudaratkan kamu. Malah, Allah akan menyebabkan kejayaan kamu sebagai hasil langsung daripada kebencian mereka jika kamu', 'order' => 39],
            ['start_time' => 325.0, 'end_time' => 331.999, 'target_text' => 'bear patience in Surah yusu the brothers became jealous of Their Own brother they began to hate him they planned his', 'source_text' => 'bersabar. Dalam Surah Yusuf, saudara-saudara Nabi Yusuf menjadi cemburu terhadap saudara mereka sendiri, mereka mula membencinya dan mereka merancang', 'order' => 40],
            ['start_time' => 332.0, 'end_time' => 339.999, 'target_text' => 'downfall as a result of that jealousy that hatred uh they planned his downfall they did something to him but Allah', 'source_text' => 'kejatuhannya. Akibat kecemburuan dan kebencian itu, mereka merancang kejatuhannya, mereka melakukan sesuatu terhadapnya, tetapi Allah', 'order' => 41],
            ['start_time' => 340.0, 'end_time' => 348.999, 'target_text' => 'subhanahu wa ta\'ala had a plan such that the same thing they did was going to result in him longterm being elevated', 'source_text' => 'Subhanahu wa Ta\'ala mempunyai rancangan sehingga perkara yang sama yang mereka lakukan akan menyebabkan dia akhirnya diangkat', 'order' => 42],
            ['start_time' => 349.0, 'end_time' => 355.999, 'target_text' => 'way above them this is why if someone speaks about you online look at who they are sometimes they are not worth', 'source_text' => 'jauh di atas mereka. Sebab itulah jika seseorang bercakap tentang kamu di internet, lihatlah siapa mereka. Kadangkala mereka tidak layak', 'order' => 43],
            ['start_time' => 356.0, 'end_time' => 363.999, 'target_text' => 'responding to many people use a path of of becoming Famous by attacking those online who might have a little bit of', 'source_text' => 'untuk dijawab. Ramai orang menggunakan jalan untuk menjadi terkenal dengan menyerang mereka yang di internet yang mungkin mempunyai sedikit', 'order' => 44],
            ['start_time' => 364.0, 'end_time' => 371.999, 'target_text' => 'popularity as you grow up the ladder of your wealth your Fame perhaps your successes one after the other in this', 'source_text' => 'kepopularan. Apabila kamu mendaki tangga kekayaan, kemasyhuran, mungkin kejayaan kamu satu demi satu dalam', 'order' => 45],
            ['start_time' => 372.0, 'end_time' => 379.999, 'target_text' => 'world you have to face people who are jealous if you haven\'t had someone who\'s jealous of you you\'ve got nothing in', 'source_text' => 'dunia ini, kamu perlu berhadapan dengan orang yang cemburu. Jika kamu belum pernah mempunyai seseorang yang cemburu terhadap kamu, kamu tidak mempunyai apa-apa.', 'order' => 46],
            ['start_time' => 380.0, 'end_time' => 387.999, 'target_text' => 'fact there is a couplet in the Arabic language that says the worst person is the one who spends a day without anyone being jealous of him or her because he\'s', 'source_text' => 'Malah, ada satu bait dalam bahasa Arab yang berkata: Orang yang paling buruk adalah orang yang menghabiskan sehari tanpa sesiapa mencemburuinya kerana dia', 'order' => 47],
            ['start_time' => 388.0, 'end_time' => 396.999, 'target_text' => 'got nothing so the minute you have something expect it the haters are there and Subhan Allah it\'s not easy to', 'source_text' => 'tidak mempunyai apa-apa. Jadi sebaik sahaja kamu mempunyai sesuatu, nantikanlah ia, pembenci pasti ada. Dan subhanallah, bukan mudah untuk', 'order' => 48],
            ['start_time' => 397.0, 'end_time' => 403.999, 'target_text' => 'distinguish at times between a hater and the one who sincerely wants to advise you and correct you but there are a few', 'source_text' => 'membezakan kadangkala antara pembenci dan orang yang ikhlas mahu menasihati dan membetulkan kamu, tetapi ada beberapa', 'order' => 49],
            ['start_time' => 404.0, 'end_time' => 411.999, 'target_text' => 'red flags you look for if someone has swiped at you in public remember that\'s a red flag perhaps they are haters and', 'source_text' => 'tanda bahaya yang boleh kamu perhatikan. Jika seseorang menyerang kamu di khalayak ramai, ingatlah itu satu tanda bahaya, mungkin mereka pembenci dan', 'order' => 50],
            ['start_time' => 412.0, 'end_time' => 419.999, 'target_text' => 'they don\'t mean well if someone meant well like if we mean well for someone we would then go to them in a dignified', 'source_text' => 'mereka tidak berniat baik. Jika seseorang berniat baik — seperti jika kita berniat baik terhadap seseorang — kita akan pergi kepadanya dengan cara', 'order' => 51],
            ['start_time' => 420.0, 'end_time' => 426.999, 'target_text' => 'manner in privacy and let them know how we feel if it is a matter that we feel is important for people to know we would', 'source_text' => 'yang beradab dan secara tertutup serta memberitahunya bagaimana perasaan kita. Jika ia perkara yang kita rasa penting untuk orang lain ketahui, kita akan', 'order' => 52],
            ['start_time' => 427.0, 'end_time' => 435.999, 'target_text' => 'give them a chance we would actually try hard with them and we may want to highlight to the people to protect General people from the harm of the', 'source_text' => 'memberinya peluang, kita akan benar-benar berusaha bersamanya dan kita mungkin mahu menyatakan kepada orang ramai untuk melindungi masyarakat umum daripada keburukan', 'order' => 53],
            ['start_time' => 436.0, 'end_time' => 443.999, 'target_text' => 'particular thing that may be done however if it is something between them and Allah then don\'t go out exposing', 'source_text' => 'perkara tertentu yang mungkin dilakukan. Namun jika ia sesuatu antara dia dan Allah, maka jangan keluar mendedahkannya', 'order' => 54],
            ['start_time' => 444.0, 'end_time' => 451.999, 'target_text' => 'them and belittling them because that\'s not a good thing if someone has done it to you remember Allah is your lord', 'source_text' => 'dan merendahkannya kerana itu bukan perkara yang baik. Jika seseorang telah melakukannya kepada kamu, ingatlah Allah adalah Tuhanmu,', 'order' => 55],
            ['start_time' => 452.0, 'end_time' => 464.0, 'target_text' => 'they\'re not your lord you need to connect with Allah a lot of prayer look the prophet sallallah alaihi wasallam was', 'source_text' => 'mereka bukan Tuhanmu. Kamu perlu berhubung dengan Allah, banyak berdoa. Lihatlah, Nabi SAW', 'order' => 56],
            ['start_time' => 465.0, 'end_time' => 472.999, 'target_text' => 'told and indeed we know that your chest is being tightened by what they\'re saying which means it\'s affecting you', 'source_text' => 'diberitahu: Sesungguhnya Kami mengetahui bahawa dadamu menjadi sempit oleh apa yang mereka katakan, yang bermaksud ia memberi kesan kepada kamu.', 'order' => 57],
            ['start_time' => 473.0, 'end_time' => 481.999, 'target_text' => 'you know the tightening of the chest could mean so many things uh it\'s definitely a sadness in another verse Allah', 'source_text' => 'Kamu tahu, kesempitan dada boleh bermakna banyak perkara, ia pasti satu kesedihan. Dalam ayat lain Allah', 'order' => 58],
            ['start_time' => 482.0, 'end_time' => 490.999, 'target_text' => 'says indeed we know whatever they\'re saying is making you sad but Allah', 'source_text' => 'berfirman: Sesungguhnya Kami mengetahui apa sahaja yang mereka katakan itu membuatkan kamu bersedih, tetapi Allah', 'order' => 59],
            ['start_time' => 491.0, 'end_time' => 497.999, 'target_text' => 'says declare the praise of your lord when you declare the praise of your Lord It\'s A coping mechanism you hear someone', 'source_text' => 'berfirman: Maka bertasbihlah dengan memuji Tuhanmu. Apabila kamu mengucapkan pujian kepada Tuhanmu, ia adalah mekanisme daya tindak. Kamu mendengar seseorang', 'order' => 60],
            ['start_time' => 498.0, 'end_time' => 505.999, 'target_text' => 'do something really nasty against you you say Subhan Allah alhamdulillah or you could say Subhan', 'source_text' => 'melakukan sesuatu yang sangat keji terhadap kamu, kamu ucapkan Subhanallah, alhamdulillah, atau kamu boleh ucapkan', 'order' => 61],
            ['start_time' => 506.0, 'end_time' => 514.999, 'target_text' => 'allhamdulillah powerful supplication declaring the', 'source_text' => 'Subhanallah walhamdulillah, doa yang kuat yang menyatakan', 'order' => 62],
            ['start_time' => 515.0, 'end_time' => 522.999, 'target_text' => 'praise of Allah and declaring the glory of Allah and declaring that he is the one who has all the might and the power', 'source_text' => 'pujian kepada Allah dan menyatakan kebesaran Allah serta menyatakan bahawa Dialah yang mempunyai segala kekuatan dan kekuasaan.', 'order' => 63],
            ['start_time' => 523.0, 'end_time' => 530.999, 'target_text' => 'nobody can harm you besides Allah there are so many other supplications that you need to learn regarding this type of', 'source_text' => 'Tiada siapa yang dapat memudaratkan kamu selain Allah. Terdapat begitu banyak doa lain yang perlu kamu pelajari berkenaan jenis', 'order' => 64],
            ['start_time' => 531.0, 'end_time' => 538.999, 'target_text' => 'hate and the type of jealousy that people may have how to protect yourself from it so Allah Almighty says whatever', 'source_text' => 'kebencian ini dan jenis kecemburuan yang mungkin dimiliki orang lain, bagaimana melindungi diri kamu daripadanya. Jadi Allah Yang Maha Berkuasa berfirman: Apa sahaja', 'order' => 65],
            ['start_time' => 539.0, 'end_time' => 545.999, 'target_text' => 'they\'ve said don\'t worry declare the praise of your lord', 'source_text' => 'yang mereka katakan, jangan risau, bertasbihlah dengan memuji Tuhanmu', 'order' => 66],
            ['start_time' => 546.0, 'end_time' => 552.999, 'target_text' => 'and be from among the prostrates pray pray more be in prostration prolong your', 'source_text' => 'dan jadilah daripada orang-orang yang bersujud. Berdoalah, berdoalah lebih banyak, bermaksudlah dalam sujud, panjangkanlah', 'order' => 67],
            ['start_time' => 553.0, 'end_time' => 561.999, 'target_text' => 'prostration and you will find comfort in it and worship Allah right to the end until the day of your death connect with', 'source_text' => 'sujud kamu dan kamu akan menemui ketenangan di dalamnya, dan beribadahlah kepada Allah hingga ke akhir hayat sehingga hari kematian kamu. Berhubunglah dengan', 'order' => 68],
            ['start_time' => 562.0, 'end_time' => 569.999, 'target_text' => 'Allah it should be such a solid connection that no matter what people say or do it will have this smallest', 'source_text' => 'Allah dengan hubungan yang begitu kukuh sehingga tidak kira apa yang orang katakan atau lakukan, ia akan mempunyai kesan yang paling kecil', 'order' => 69],
            ['start_time' => 570.0, 'end_time' => 581.999, 'target_text' => 'impact upon you if any at all may Allah Almighty protect all of us and grant us', 'source_text' => 'ke atas kamu, jika ada pun. Semoga Allah Yang Maha Berkuasa melindungi kita semua dan mengurniakan kita', 'order' => 70],
            ['start_time' => 582.0, 'end_time' => 583.0, 'target_text' => 'ease', 'source_text' => 'kelapangan.', 'order' => 71],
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
