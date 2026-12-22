<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo69Seeder extends Seeder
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

        // Special Bilingual Religious Video #69: Negative Mindset | Mufti Menk | Ramadan 2025
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'rNidIGmVryg'],
            [
                'language_id'   => $english->id,
                'title'         => 'Negative Mindset | Mufti Menk | Ramadan 2025',
                'thumbnail_url' => 'https://img.youtube.com/vi/rNidIGmVryg/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 69,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 10.0, 'end_time' => 17.999, 'target_text' => 'dealing with difficulty regarding being negative all the time some people are indeed negative anything that happens', 'source_text' => 'Menangani kesukaran berkenaan sentiasa bersikap negatif. Sesetengah orang memang negatif. Apa sahaja yang berlaku,', 'order' => 1],
            ['start_time' => 18.0, 'end_time' => 24.999, 'target_text' => 'they think of the worst case scenario and they live with that type of understanding now bear in mind we are', 'source_text' => 'mereka memikirkan senario yang paling buruk dan mereka hidup dengan kefahaman seperti itu. Sekarang, ingatlah kita adalah', 'order' => 2],
            ['start_time' => 25.0, 'end_time' => 33.999, 'target_text' => 'human it\'s normal to be negative but it\'s also normal to be positive and to strike the balance try your best to', 'source_text' => 'manusia, adalah normal untuk bersikap negatif, tetapi adalah juga normal untuk bersikap positif dan mengimbanginya. Cubalah sedaya upaya untuk', 'order' => 3],
            ['start_time' => 34.0, 'end_time' => 41.999, 'target_text' => 'strike the balance don\'t look at everything in a negative light something happens that is good and you just look at the negatives you know you look at', 'source_text' => 'mengimbanginya. Jangan melihat segala-galanya dalam cahaya negatif. Sesuatu berlaku yang baik dan kamu hanya melihat perkara negatif. Kamu tahu, kamu melihat', 'order' => 4],
            ['start_time' => 42.0, 'end_time' => 50.999, 'target_text' => 'the ceiling and think what if the ceiling drops you look at a road and you say what if this just cracks open and we all go in you look at a building and you', 'source_text' => 'siling dan berfikir bagaimana jika siling runtuh. Kamu melihat jalan raya dan berkata bagaimana jika ini terbelah dan kita semua jatuh ke dalamnya. Kamu melihat sebuah bangunan dan kamu', 'order' => 5],
            ['start_time' => 51.0, 'end_time' => 58.999, 'target_text' => 'say what if the building falls you\'re flying in the aircraft and you think what if this aircraft this happens to it and that why think negative for', 'source_text' => 'berkata bagaimana jika bangunan itu roboh. Kamu menaiki pesawat dan kamu berfikir bagaimana jika pesawat ini ditimpa musibah ini dan itu. Mengapa berfikir negatif untuk', 'order' => 6],
            ['start_time' => 59.0, 'end_time' => 65.999, 'target_text' => 'everything okay we\'re human it may cross our mind but understand quickly lay your', 'source_text' => 'segala-galanya? Baiklah, kita manusia, ia mungkin terlintas dalam fikiran kita, tetapi fahamilah dengan cepat, letakkanlah', 'order' => 7],
            ['start_time' => 66.0, 'end_time' => 73.999, 'target_text' => 'trust in Allah that\'s the bonus of a Believer when you have belief in your maker and you know he put you here in', 'source_text' => 'kepercayaan kamu kepada Allah. Itulah bonus seorang mukmin apabila kamu beriman kepada Penciptamu dan kamu tahu Dia yang meletakkan kamu di sini', 'order' => 8],
            ['start_time' => 74.0, 'end_time' => 82.999, 'target_text' => 'the first place he will look after you then Subhan Allah you will definitely be able to achieve so much of', 'source_text' => 'pada mulanya, Dia akan menjagamu. Kemudian subhanallah, kamu pasti akan mampu mencapai begitu banyak', 'order' => 9],
            ['start_time' => 83.0, 'end_time' => 90.999, 'target_text' => 'positivity because what you will begin to understand is Allah\'s given me a capacity he he\'s helped me he\'s provided', 'source_text' => 'positiviti kerana apa yang akan mula kamu fahami ialah: Allah telah memberiku keupayaan, Dia telah membantuku, Dia telah memberi', 'order' => 10],
            ['start_time' => 91.0, 'end_time' => 98.999, 'target_text' => 'for me to a certain extent he\'s given me everything that I actually have and whatever he\'s given me my physical', 'source_text' => 'rezeki kepadaku sehingga suatu tahap, Dia telah memberiku segala yang aku miliki, dan apa sahaja yang Dia berikan kepadaku — keupayaan fizikalku,', 'order' => 11],
            ['start_time' => 99.0, 'end_time' => 106.999, 'target_text' => 'capacity my intellectual capacity my financial capacity and so on everything put together I will do whatever I', 'source_text' => 'keupayaan intelekku, keupayaan kewanganku dan sebagainya, semuanya digabungkan — aku akan melakukan apa sahaja yang aku', 'order' => 12],
            ['start_time' => 107.0, 'end_time' => 113.999, 'target_text' => 'believe is best to protect myself and to be able to build myself in a way that is', 'source_text' => 'percaya terbaik untuk melindungi diri sendiri dan untuk membina diri sendiri dengan cara yang', 'order' => 13],
            ['start_time' => 114.0, 'end_time' => 120.999, 'target_text' => 'pleasing to Allah and will make my life on Earth which is temporary easy', 'source_text' => 'diredai Allah dan akan menjadikan hidupku di bumi yang sementara ini mudah,', 'order' => 14],
            ['start_time' => 121.0, 'end_time' => 132.999, 'target_text' => 'and then I lay my trust in Allah work hard towards achieving that', 'source_text' => 'dan kemudian aku meletakkan kepercayaanku kepada Allah, bekerja keras ke arah mencapainya,', 'order' => 15],
            ['start_time' => 133.0, 'end_time' => 141.999, 'target_text' => 'which is beneficial for you seek the help of Allah and don\'t be lazy don\'t just give up keep trying if something', 'source_text' => 'yang bermanfaat bagimu, carilah pertolongan Allah dan jangan malas, jangan menyerah, teruskan mencuba. Jika sesuatu', 'order' => 16],
            ['start_time' => 142.0, 'end_time' => 148.999, 'target_text' => 'happens that is negative then definitely it happened we will rise to the occasion we will do whatever we can we try again', 'source_text' => 'berlaku yang negatif, maka memang ia berlaku. Kita akan bangkit menghadapinya, kita akan lakukan apa sahaja yang mampu, kita cuba lagi,', 'order' => 17],
            ['start_time' => 149.0, 'end_time' => 158.999, 'target_text' => 'we\'re not going to be lazy and we\'re not going to give up it\'s part of the plan of Allah subhanahu wa ta\'ala so don\'t look at every scenario and say you know', 'source_text' => 'kita tidak akan malas dan kita tidak akan menyerah. Ia adalah sebahagian daripada rancangan Allah Subhanahu wa Ta\'ala. Jadi jangan melihat setiap senario dan berkata, kamu tahu', 'order' => 18],
            ['start_time' => 159.0, 'end_time' => 165.999, 'target_text' => 'what what if this and what if that it\'s a type of an anxiety it can become a', 'source_text' => 'tak, bagaimana jika ini dan bagaimana jika itu. Itu adalah sejenis kebimbangan yang boleh menjadi', 'order' => 19],
            ['start_time' => 166.0, 'end_time' => 173.999, 'target_text' => 'disorder where you might even require professional help nonetheless in the dean and the religion of Allah subh', 'source_text' => 'gangguan sehingga kamu mungkin memerlukan bantuan profesional. Namun begitu, dalam deen dan agama Allah Subhanahu', 'order' => 20],
            ['start_time' => 174.0, 'end_time' => 180.999, 'target_text' => 'waala he\'s provided you with a coping mechanism and he\'s given you something amazing connect with him recite the', 'source_text' => 'wa Ta\'ala, Dia telah membekalkan kamu mekanisme daya tindak dan Dia telah memberimu sesuatu yang menakjubkan. Berhubunglah dengan-Nya, bacalah', 'order' => 21],
            ['start_time' => 181.0, 'end_time' => 188.999, 'target_text' => 'Quran look at the meanings of the verses of the Quran take a look at the stories of the prophets go through them', 'source_text' => 'Al-Quran, lihatlah makna ayat-ayat Al-Quran, lihatlah kisah-kisah para nabi, telitilah', 'order' => 22],
            ['start_time' => 189.0, 'end_time' => 195.999, 'target_text' => 'understand them see what Allah did for the people and remember challenges will always come in your life you will always', 'source_text' => 'dan fahamilah, lihatlah apa yang Allah lakukan untuk manusia, dan ingatlah cabaran akan sentiasa datang dalam hidupmu, kamu akan sentiasa', 'order' => 23],
            ['start_time' => 196.0, 'end_time' => 204.999, 'target_text' => 'have certain things that will occur but with the help of Allah you will overcome every one of them Allah', 'source_text' => 'menghadapi perkara-perkara tertentu yang akan berlaku, tetapi dengan pertolongan Allah kamu akan mengatasi setiap satunya. Allah', 'order' => 24],
            ['start_time' => 205.0, 'end_time' => 212.999, 'target_text' => 'says Allah does not hold a person or does not uh burden someone with more', 'source_text' => 'berfirman: Allah tidak membebani seseorang, tidak membebankan seseorang dengan lebih', 'order' => 25],
            ['start_time' => 213.0, 'end_time' => 220.999, 'target_text' => 'than he or she can shoulder so remember if Allah has put you through a certain challenge it\'s because he knows you will', 'source_text' => 'daripada yang mampu dipikulnya. Jadi ingatlah, jika Allah meletakkan kamu melalui cabaran tertentu, ia adalah kerana Dia tahu kamu akan', 'order' => 26],
            ['start_time' => 221.0, 'end_time' => 229.999, 'target_text' => 'cope and you can manage even if it\'s tough Allah knows he\'s going to make you strong where were we have we not been through challenges have we not been', 'source_text' => 'mampu bertahan dan kamu dapat menguruskannya walaupun ia sukar. Allah tahu Dia akan menjadikan kamu kuat. Di manakah kita? Bukankah kita telah melalui cabaran? Bukankah kita telah', 'order' => 27],
            ['start_time' => 230.0, 'end_time' => 237.999, 'target_text' => 'through so much in terms of uncertainty in terms of negativity where are we today did Allah not provide for us did', 'source_text' => 'melalui begitu banyak dari segi ketidakpastian dan negativiti? Di manakah kita hari ini? Bukankah Allah telah memberi rezeki kepada kita? Bukankah', 'order' => 28],
            ['start_time' => 238.0, 'end_time' => 246.999, 'target_text' => 'we not come out of it alhamdulillah we thank Allah Almighty if we look at others they are really struggling Way', 'source_text' => 'kita telah keluar daripadanya? Alhamdulillah, kita berterima kasih kepada Allah Yang Maha Berkuasa. Jika kita melihat orang lain, mereka benar-benar bergelut jauh', 'order' => 29],
            ['start_time' => 247.0, 'end_time' => 255.999, 'target_text' => 'Beyond us and therefore we should accept that we owe gratitude to Allah because of whatever he\'s given us in fact if we', 'source_text' => 'melampaui kita. Oleh itu kita harus menerima bahawa kita berhutang kesyukuran kepada Allah kerana apa sahaja yang telah Dia berikan kepada kita. Malah, jika kita', 'order' => 30],
            ['start_time' => 256.0, 'end_time' => 263.999, 'target_text' => 'want to fight that negativity one of the ways yes we lay our trust in Allah yes we believe yes we pray yes we read Quran', 'source_text' => 'mahu melawan negativiti itu, salah satu caranya: ya, kita meletakkan kepercayaan kita kepada Allah, ya, kita beriman, ya, kita berdoa, ya, kita membaca Al-Quran,', 'order' => 31],
            ['start_time' => 264.0, 'end_time' => 272.999, 'target_text' => 'yes we engage in what is known as the remembrance of Allah because Allah says for remember me I remember you get', 'source_text' => 'ya, kita melakukan apa yang dikenali sebagai zikir mengingati Allah, kerana Allah berfirman: Ingatlah kepada-Ku, Aku akan mengingatimu. Kenalilah Allah', 'order' => 32],
            ['start_time' => 273.0, 'end_time' => 281.999, 'target_text' => 'acquainted with Allah at times of uh ease and Allah will get acquainted with you at times of difficulty all of this', 'source_text' => 'pada waktu senang dan Allah akan mengenali kamu pada waktu susah. Semua ini', 'order' => 33],
            ['start_time' => 282.0, 'end_time' => 288.999, 'target_text' => 'is there remember Allah Almighty has favored us he will definitely grant us', 'source_text' => 'ada di sana. Ingatlah, Allah Yang Maha Berkuasa telah mengurniakan nikmat kepada kita, Dia pasti akan mengurniakan kita', 'order' => 34],
            ['start_time' => 289.0, 'end_time' => 297.999, 'target_text' => 'ease and he will help us to cope he will open the doors for us we have to have that conviction so this world is made up', 'source_text' => 'kelapangan dan Dia akan membantu kita menghadapinya, Dia akan membuka pintu-pintu untuk kita. Kita perlu mempunyai keyakinan itu. Jadi dunia ini terdiri', 'order' => 35],
            ['start_time' => 298.0, 'end_time' => 306.999, 'target_text' => 'of so many different different things different types of people different days the days that were difficult days that are filled with ease Allah carried us', 'source_text' => 'daripada begitu banyak perkara yang berbeza, jenis manusia yang berbeza, hari-hari yang berbeza. Hari-hari yang sukar, hari-hari yang penuh kelapangan. Allah membawa kita', 'order' => 36],
            ['start_time' => 307.0, 'end_time' => 315.999, 'target_text' => 'through to this day he will indeed carry us through to even better days by his will and that is the will of Allah subhanahu wa ta\'ala so for us to', 'source_text' => 'melalui sehinggalah ke hari ini. Dia pasti akan membawa kita melalui ke hari-hari yang lebih baik dengan kehendak-Nya, dan itulah kehendak Allah Subhanahu wa Ta\'ala. Jadi bagi kita', 'order' => 37],
            ['start_time' => 316.0, 'end_time' => 321.999, 'target_text' => 'constantly think about negatives is definitely a quality that needs', 'source_text' => 'untuk sentiasa memikirkan perkara negatif adalah sifat yang perlu', 'order' => 38],
            ['start_time' => 322.0, 'end_time' => 329.999, 'target_text' => 'remedying Allah Almighty wants us to thank him he says', 'source_text' => 'diubati. Allah Yang Maha Berkuasa mahu kita bersyukur kepada-Nya, Dia berfirman:', 'order' => 39],
            ['start_time' => 330.0, 'end_time' => 337.999, 'target_text' => 'if you are thankful I will grant you increase in goodness and if you are going to show in gratitude then I will', 'source_text' => 'Jika kamu bersyukur, Aku akan memberi kamu tambahan dalam kebaikan. Dan jika kamu tidak bersyukur, maka Aku', 'order' => 40],
            ['start_time' => 338.0, 'end_time' => 346.999, 'target_text' => 'definitely meaning then my punishment is severe he didn\'t say I will punish you but he says remember my punishment is severe', 'source_text' => 'bermaksud hukuman-Ku adalah berat. Dia tidak berkata Aku akan menghukummu, tetapi Dia berkata ingatlah hukuman-Ku adalah berat.', 'order' => 41],
            ['start_time' => 347.0, 'end_time' => 354.999, 'target_text' => 'well and if you are ungrateful indeed My Punishment is severe he didn\'t say I\'m going to punish you because sometimes', 'source_text' => 'Baiklah, dan jika kamu tidak bersyukur, sesungguhnya hukuman-Ku adalah berat. Dia tidak berkata Aku akan menghukummu kerana kadangkala', 'order' => 42],
            ['start_time' => 355.0, 'end_time' => 362.999, 'target_text' => 'Allah\'s Mercy dictates that he gives you some time and this is the beauty of the mercy of Allah subhanahu wa taala he', 'source_text' => 'rahmat Allah menetapkan bahawa Dia memberi kamu sedikit masa, dan inilah keindahan rahmat Allah Subhanahu wa Ta\'ala. Dia', 'order' => 43],
            ['start_time' => 363.0, 'end_time' => 369.999, 'target_text' => 'won\'t punish you immediately in most cases Allah will give you a long time to repent to turn and so on sometimes he', 'source_text' => 'tidak akan menghukummu dengan serta-merta dalam kebanyakan kes. Allah akan memberi kamu masa yang lama untuk bertaubat, untuk kembali dan sebagainya. Kadangkala Dia', 'order' => 44],
            ['start_time' => 370.0, 'end_time' => 376.999, 'target_text' => 'might choose to give the punishment earlier remember gratitude is positivity', 'source_text' => 'mungkin memilih untuk memberi hukuman lebih awal. Ingatlah, kesyukuran adalah positiviti,', 'order' => 45],
            ['start_time' => 377.0, 'end_time' => 386.999, 'target_text' => 'ingratitude is negativity and also positivity is to show gratitude and negativity is being in ungrateful so', 'source_text' => 'ketidaksyukuran adalah negativiti. Dan juga, positiviti ialah menunjukkan kesyukuran dan negativiti ialah bersikap tidak bersyukur. Jadi', 'order' => 46],
            ['start_time' => 387.0, 'end_time' => 394.999, 'target_text' => 'thank Allah if something out of human nature happens to come in your mind and you think of the worst possible scenario', 'source_text' => 'bersyukurlah kepada Allah. Jika sesuatu yang bersifat semula jadi manusia terlintas dalam fikiranmu dan kamu memikirkan senario paling buruk,', 'order' => 47],
            ['start_time' => 395.0, 'end_time' => 403.999, 'target_text' => 'thank Allah I mean you\'re a human so it it\'s bound to creep in now and again I\'m sure it happens to all of us but it depends how long you dwell on it if you', 'source_text' => 'bersyukurlah kepada Allah. Maksud saya, kamu manusia, jadi ia pasti meresap masuk sesekali. Saya pasti ia berlaku kepada kita semua, tetapi ia bergantung kepada berapa lama kamu merenunginya. Jika kamu', 'order' => 48],
            ['start_time' => 404.0, 'end_time' => 411.999, 'target_text' => 'dwell on it too long you become a burden upon those whom you live with you become a person whom who\'s difficult to', 'source_text' => 'merenunginya terlalu lama, kamu menjadi beban kepada mereka yang tinggal bersamamu, kamu menjadi seseorang yang sukar untuk', 'order' => 49],
            ['start_time' => 412.0, 'end_time' => 419.999, 'target_text' => 'interact with you become a negative force that people around you feel very low when they\'re in your company because', 'source_text' => 'berinteraksi, kamu menjadi kuasa negatif sehingga orang di sekelilingmu berasa sangat tertekan apabila berada bersamamu kerana', 'order' => 50],
            ['start_time' => 420.0, 'end_time' => 426.999, 'target_text' => 'you only think of negatives you have to push yourself to look at the positives and give people hope and have hope', 'source_text' => 'kamu hanya memikirkan perkara negatif. Kamu perlu mendorong diri kamu untuk melihat perkara positif dan memberi harapan kepada orang lain serta mempunyai harapan', 'order' => 51],
            ['start_time' => 427.0, 'end_time' => 435.999, 'target_text' => 'yourself it won\'t happen inshallah it\'s possible that a fire might happen so we have extinguishers we have fire hoses we have hydrants and everything is there', 'source_text' => 'pada diri sendiri. Ia tidak akan berlaku insya-Allah. Mungkin berlaku kebakaran, jadi kita mempunyai pemadam api, kita mempunyai hos api, kita mempunyai pili bomba dan segala-galanya ada,', 'order' => 52],
            ['start_time' => 436.0, 'end_time' => 443.999, 'target_text' => 'but inshallah it will not happen Chances Are One in a Million every time we jump on an aircraft they make an announcement', 'source_text' => 'tetapi insya-Allah ia tidak akan berlaku. Kebarangkaliannya satu dalam sejuta. Setiap kali kita menaiki pesawat, mereka membuat pengumuman', 'order' => 53],
            ['start_time' => 444.0, 'end_time' => 456.0, 'target_text' => 'and they tell you about the oxygen in case the oxygen fails they tell you in case there is emergency', 'source_text' => 'dan mereka memberitahu kamu tentang oksigen sekiranya oksigen gagal, mereka memberitahu kamu sekiranya berlaku kecemasan.', 'order' => 54],
            ['start_time' => 510.0, 'end_time' => 516.999, 'target_text' => 'by the connection we will be having with Allah Almighty and this is the mercy of Allah when we are connected with him all', 'source_text' => 'Melalui hubungan yang akan kita miliki dengan Allah Yang Maha Berkuasa, dan inilah rahmat Allah apabila kita berhubung dengan-Nya. Semua', 'order' => 55],
            ['start_time' => 517.0, 'end_time' => 524.999, 'target_text' => 'the sicknesses all the diseases all the negativity all the anxiety sadness whatever else it may be jealousy hatred', 'source_text' => 'penyakit, semua penyakit, semua negativiti, semua kebimbangan, kesedihan, apa sahaja, cemburu, kebencian,', 'order' => 56],
            ['start_time' => 525.0, 'end_time' => 533.999, 'target_text' => 'everything gets remedied because that is Allah the connection with him has a holistic growth of', 'source_text' => 'semuanya diperbaiki kerana itulah Allah. Hubungan dengan-Nya mempunyai pertumbuhan positiviti yang menyeluruh', 'order' => 57],
            ['start_time' => 534.0, 'end_time' => 541.999, 'target_text' => 'positivity that human being will always feel and appreciate you will build yourself into such a lovely person by', 'source_text' => 'yang akan sentiasa dirasai dan dihargai oleh manusia. Kamu akan membina diri kamu menjadi seorang yang begitu indah dengan', 'order' => 58],
            ['start_time' => 542.0, 'end_time' => 548.999, 'target_text' => 'the help of Allah with the connection of Allah subhanahu wa ta\'ala you begin to appreciate that connection and you start', 'source_text' => 'pertolongan Allah. Dengan hubungan dengan Allah Subhanahu wa Ta\'ala, kamu mula menghargai hubungan itu dan kamu mula', 'order' => 59],
            ['start_time' => 549.0, 'end_time' => 556.999, 'target_text' => 'enjoying your prayer and your connection with Allah subhanahu wa ta\'ala may Allah grant us all ease may he make us able to', 'source_text' => 'menikmati solat kamu dan hubungan kamu dengan Allah Subhanahu wa Ta\'ala. Semoga Allah mengurniakan kita semua kelapangan, semoga Dia menjadikan kita mampu', 'order' => 60],
            ['start_time' => 557.0, 'end_time' => 564.999, 'target_text' => 'look at things more positively than negative may he make us a force of positivity and we ask Allah to protect', 'source_text' => 'melihat perkara dengan lebih positif daripada negatif, semoga Dia menjadikan kita kuasa positiviti, dan kita memohon kepada Allah supaya melindungi', 'order' => 61],
            ['start_time' => 565.0, 'end_time' => 576.999, 'target_text' => 'us from the harms of this world and the next', 'source_text' => 'kita daripada keburukan dunia ini dan akhirat.', 'order' => 62],
            ['start_time' => 577.0, 'end_time' => 579.999, 'target_text' => '[Music]', 'source_text' => '[Muzik]', 'order' => 63],
            ['start_time' => 580.0, 'end_time' => 581.0, 'target_text' => 'Muhammad', 'source_text' => 'Muhammad', 'order' => 64],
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
