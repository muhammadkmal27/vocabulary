<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialVideo65Seeder extends Seeder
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

        // Special Bilingual Religious Video #65: Why Not Fast at Night? | Mufti Menk | Ramadan 2025
        $video = YoutubeVideo::updateOrCreate(
            ['youtube_video_id' => 'BQxogrYUxkU'],
            [
                'language_id'   => $english->id,
                'title'         => 'Why Not Fast at Night? | Mufti Menk | Ramadan 2025',
                'thumbnail_url' => 'https://img.youtube.com/vi/BQxogrYUxkU/0.jpg',
                'category'      => 'Special',
                'is_premium'    => false,
                'is_free'       => true,
                'is_active'     => false,
                'order'         => 65,
            ]
        );

        VideoSubtitle::where('video_id', $video->id)->delete();

        $subtitles = [
            ['start_time' => 0.0, 'end_time' => 7.999, 'target_text' => 'my brothers and sisters each night we are listening to Sal and we listen to the words of the Quran attentively and', 'source_text' => 'Saudara-saudaraku sekalian, setiap malam kita mendengar selawat dan kita mendengar kalimah Al-Quran dengan penuh tumpuan dan', 'order' => 1],
            ['start_time' => 8.0, 'end_time' => 16.999, 'target_text' => 'beautifully and we enjoy this night prayer the question I was asked is why isn\'t this during the day similarly', 'source_text' => 'indahnya serta kita menikmati solat malam ini. Soalan yang ditanya kepada saya ialah mengapakah ini tidak berlaku pada waktu siang? Begitu juga,', 'order' => 2],
            ['start_time' => 17.0, 'end_time' => 25.999, 'target_text' => 'someone said why isn\'t the fast at night and so many other questions that today\'s inquisitive mind may', 'source_text' => 'seseorang berkata mengapakah puasa tidak pada waktu malam? Dan begitu banyak soalan lain yang mungkin ditanya oleh', 'order' => 3],
            ['start_time' => 26.0, 'end_time' => 32.999, 'target_text' => 'ask do you know that Allah Almighty is the one who created us now we know', 'source_text' => 'minda ingin tahu hari ini. Tahukah kamu bahawa Allah Yang Maha Berkuasa adalah yang mencipta kita? Kini kita mengetahui', 'order' => 4],
            ['start_time' => 33.0, 'end_time' => 40.999, 'target_text' => 'reasoning of some of the rulings that he set but we wouldn\'t know all of it and we will never know all of it the fact', 'source_text' => 'sebab bagi sebahagian hukum yang ditetapkan-Nya, tetapi kita tidak akan mengetahui kesemuanya dan kita tidak akan pernah mengetahui kesemuanya. Hakikat', 'order' => 5],
            ['start_time' => 41.0, 'end_time' => 47.999, 'target_text' => 'that we know it comes from Allah we know that it is beneficial and we know that if this is what Allah has said there has', 'source_text' => 'bahawa kita tahu ia datang daripada Allah, kita tahu ia bermanfaat, dan kita tahu bahawa jika inilah yang Allah katakan, pasti', 'order' => 6],
            ['start_time' => 48.0, 'end_time' => 56.999, 'target_text' => 'to be tremendous benefit in what Allah Almighty has chosen so if Allah has told us that the fast needs to be from dawn', 'source_text' => 'terdapat manfaat yang luar biasa dalam apa yang dipilih oleh Allah Yang Maha Berkuasa. Jadi jika Allah memberitahu kita bahawa puasa perlu dari fajar', 'order' => 7],
            ['start_time' => 57.0, 'end_time' => 65.999, 'target_text' => 'to dusk then that\'s what it will be and he knows that the benefit will be tremendous in every way not just for our', 'source_text' => 'hingga senja, maka itulah dia, dan Dia tahu manfaatnya akan luar biasa dalam setiap cara, bukan sahaja untuk jiwa', 'order' => 8],
            ['start_time' => 66.0, 'end_time' => 74.999, 'target_text' => 'spiritual selves or our connection with Allah but even healthwise and every other way similarly the five daily', 'source_text' => 'spiritual kita atau hubungan kita dengan Allah, bahkan dari segi kesihatan dan setiap cara yang lain. Begitu juga lima waktu', 'order' => 9],
            ['start_time' => 75.0, 'end_time' => 81.999, 'target_text' => 'prayers which one is at what time and how many units all of that is chosen by Allah', 'source_text' => 'solat fardu, yang mana satu pada waktu apa dan berapa rakaat, semuanya dipilih oleh Allah', 'order' => 10],
            ['start_time' => 82.0, 'end_time' => 89.999, 'target_text' => 'perfectly in order for it to serve a holistic purpose some of the reasoning we will know and some of it we will not', 'source_text' => 'dengan sempurna demi memenuhi tujuan yang menyeluruh. Sebahagian sebabnya kita akan tahu dan sebahagiannya kita tidak akan', 'order' => 11],
            ['start_time' => 90.0, 'end_time' => 98.999, 'target_text' => 'know all of that is okay Allah has revealed it that way to ask us to dress in a specific way there has to be', 'source_text' => 'tahu. Semua itu tidak mengapa. Allah telah mewahyukannya sedemikian. Untuk mengarahkan kita berpakaian dengan cara tertentu, pasti ada', 'order' => 12],
            ['start_time' => 99.0, 'end_time' => 104.999, 'target_text' => 'reasoning behind it for whatever Allah has decreed whatever he\'s asked us to do', 'source_text' => 'sebab di sebaliknya. Apa sahaja yang ditetapkan oleh Allah, apa sahaja yang Dia meminta kita lakukan,', 'order' => 13],
            ['start_time' => 105.0, 'end_time' => 114.999, 'target_text' => 'there is always Divine wisdom whether we understand it or not there will be benefit similarly the the timings of the', 'source_text' => 'sentiasa ada hikmah Ilahi sama ada kita memahaminya atau tidak. Pasti ada manfaat. Begitu juga waktu-waktu', 'order' => 14],
            ['start_time' => 115.0, 'end_time' => 121.999, 'target_text' => 'prayer you know people say during the daytime why do we have to read soft like for', 'source_text' => 'solat. Kamu tahu, orang berkata pada waktu siang mengapakah kita perlu membaca secara perlahan seperti...', 'order' => 15],
            ['start_time' => 122.0, 'end_time' => 129.999, 'target_text' => 'and except for those like and where it is a massive congregational prayer where we read aloud the rest of them during', 'source_text' => 'kecuali solat-solat seperti... dan di mana ia adalah solat berjemaah yang besar di mana kita membaca dengan kuat; selebihnya pada', 'order' => 16],
            ['start_time' => 130.0, 'end_time' => 138.999, 'target_text' => 'the day are soft and at night we read aloud what\'s the purpose Allah knows the purpose we may know some reasoning but', 'source_text' => 'waktu siang adalah perlahan, dan pada waktu malam kita membaca dengan kuat. Apakah tujuannya? Allah tahu tujuannya. Kita mungkin tahu sebahagian sebabnya, tetapi', 'order' => 17],
            ['start_time' => 139.0, 'end_time' => 147.999, 'target_text' => 'whether we know the reasoning or not we should understand if Allah has said it it means that we will definitely benefit', 'source_text' => 'sama ada kita tahu sebabnya atau tidak, kita harus faham bahawa jika Allah telah mengatakannya, ia bermakna kita pasti akan mendapat manfaat', 'order' => 18],
            ['start_time' => 148.0, 'end_time' => 156.999, 'target_text' => 'from it look at the Monday and Thursday Sunnah fast look at the fasts of the three days during the month look at', 'source_text' => 'daripadanya. Lihatlah puasa sunat Isnin dan Khamis, lihatlah puasa tiga hari dalam sebulan, lihatlah', 'order' => 19],
            ['start_time' => 157.0, 'end_time' => 164.999, 'target_text' => 'Halal and Haram what Allah has forbidden for us to consume in terms of intoxicants in terms of meat that is', 'source_text' => 'halal dan haram, apa yang Allah haramkan untuk kita makan dari segi bahan memabukkan, dari segi daging yang', 'order' => 20],
            ['start_time' => 165.0, 'end_time' => 172.999, 'target_text' => 'harmful for us in terms of so many other things if he Allah has said that this is Haram you need to know there must be a', 'source_text' => 'memudaratkan kita, dari segi begitu banyak perkara lain. Jika Dia, Allah, telah berfirman bahawa ini haram, kamu perlu tahu pasti ada', 'order' => 21],
            ['start_time' => 173.0, 'end_time' => 179.999, 'target_text' => 'powerful reason for that we might understand some of it but the broader benefit is amazing', 'source_text' => 'sebab yang kuat untuk itu. Kita mungkin memahami sebahagiannya, tetapi manfaat yang lebih luas sungguh menakjubkan.', 'order' => 22],
            ['start_time' => 180.0, 'end_time' => 188.999, 'target_text' => 'if Allah has instructed us that you have to do this then that is exactly how it will be look at the month of Ramadan it', 'source_text' => 'Jika Allah telah mengarahkan kita supaya kamu mesti melakukan ini, maka itulah dia. Lihatlah bulan Ramadan, ia', 'order' => 23],
            ['start_time' => 189.0, 'end_time' => 198.999, 'target_text' => 'is one month not more not less Luna month which means sometimes 29 sometimes 30 amazing it\'s exactly the right amount', 'source_text' => 'adalah satu bulan, tidak lebih, tidak kurang. "Luna" bulan, yang bermaksud kadangkala 29, kadangkala 30. Menakjubkan! Ia adalah jumlah yang tepat', 'order' => 24],
            ['start_time' => 199.0, 'end_time' => 207.999, 'target_text' => 'and Allah calls it Shah Ramadan the month of Ramadan not the two months of Ramadan not the week of Ramadan or the days of Ramadan Etc Shah Ramadan the', 'source_text' => 'dan Allah menyebutnya "Shahru Ramadan", bulan Ramadan, bukan dua bulan Ramadan, bukan seminggu Ramadan, bukan beberapa hari Ramadan dan sebagainya. "Shahru Ramadan" — satu', 'order' => 25],
            ['start_time' => 208.0, 'end_time' => 216.999, 'target_text' => 'month it\'s one month mon of Ramadan and then Allah Almighty speaks about so that you can complete or so', 'source_text' => 'bulan. "Syahr" Ramadan. Kemudian Allah Yang Maha Berkuasa berbicara tentang supaya kamu melengkapkan — atau supaya', 'order' => 26],
            ['start_time' => 217.0, 'end_time' => 224.999, 'target_text' => 'that you complete the prescribed time Allah has decided this is the timing and this is when it will be it\'s the ninth', 'source_text' => 'kamu melengkapkan tempoh yang ditetapkan. Allah telah menentukan inilah masanya dan inilah bila ia berlaku. Ia adalah bulan kesembilan', 'order' => 27],
            ['start_time' => 225.0, 'end_time' => 232.999, 'target_text' => 'month of the Luna calendar that we follow not the eth not the sixth why Allah knows best and if Allah has done', 'source_text' => 'dalam kalendar qamari yang kita ikuti, bukan... bukan yang keenam. Mengapa? Allah lebih mengetahui, dan jika Allah telah melakukan', 'order' => 28],
            ['start_time' => 233.0, 'end_time' => 239.999, 'target_text' => 'that it is exactly uh correct for us and it is the best that we could ever have have had', 'source_text' => 'demikian, ia adalah tepat dan paling baik untuk kita, yang terbaik yang mungkin kita miliki.', 'order' => 29],
            ['start_time' => 240.0, 'end_time' => 247.999, 'target_text' => 'similarly the duration of the fast the exact length of the whole month it\'s not more it\'s not less the positioning of', 'source_text' => 'Begitu juga tempoh puasa, panjang tepat sepanjang bulan itu, tidak lebih, tidak kurang, kedudukan', 'order' => 30],
            ['start_time' => 248.0, 'end_time' => 254.999, 'target_text' => 'the month all of that is part of the planning of Allah you know ibraim alisam when he left his wife hajer in the', 'source_text' => 'bulan itu, semuanya adalah sebahagian daripada perancangan Allah. Kamu tahu, Nabi Ibrahim AS ketika beliau meninggalkan isterinya Hajar di', 'order' => 31],
            ['start_time' => 255.0, 'end_time' => 261.999, 'target_text' => 'desert of Makkah she asked one question did Allah instruct you to do', 'source_text' => 'padang pasir Mekah, dia bertanya satu soalan: Adakah Allah memerintahkan kamu melakukan', 'order' => 32],
            ['start_time' => 262.0, 'end_time' => 269.999, 'target_text' => 'this when he said yes that was sufficient she knew something major is going to happen in terms of goodness', 'source_text' => 'ini? Apabila beliau menjawab ya, itu sudah memadai. Dia tahu sesuatu yang besar akan berlaku dari segi kebaikan.', 'order' => 33],
            ['start_time' => 270.0, 'end_time' => 277.999, 'target_text' => 'look today we\'re in mecah every one of us comes to this place that had nothing in it at the time of hajar and is May', 'source_text' => 'Lihatlah hari ini kita berada di Mekah. Setiap seorang daripada kita datang ke tempat yang tidak mempunyai apa-apa ketika zaman Hajar, dan semoga', 'order' => 34],
            ['start_time' => 278.0, 'end_time' => 283.999, 'target_text' => 'peace and blessings be upon them so how throughout the generations Allah caused', 'source_text' => 'kesejahteraan dan keberkatan ke atas mereka. Maka bagaimana, selama turun-temurun, Allah menyebabkan', 'order' => 35],
            ['start_time' => 284.0, 'end_time' => 292.999, 'target_text' => 'it to grow and Allah caused multitude of men and women to live here to be here the hearts of the people to yearn to', 'source_text' => 'ia berkembang dan Allah menyebabkan beramai-ramai lelaki dan wanita tinggal di sini, berada di sini, hati manusia merindui untuk', 'order' => 36],
            ['start_time' => 293.0, 'end_time' => 301.999, 'target_text' => 'come to mecah and Medina Subhan Allah all this is from Allah did Allah instruct you well if he did', 'source_text' => 'datang ke Mekah dan Madinah. Subhanallah, semua ini daripada Allah. Adakah Allah memerintahkan kamu? Jika Dia melakukannya,', 'order' => 37],
            ['start_time' => 302.0, 'end_time' => 310.999, 'target_text' => 'there goes may Allah Almighty help us in life there are certain things we need to realize when Allah has instructed us in', 'source_text' => 'maka itulah dia. Semoga Allah Yang Maha Berkuasa membantu kita. Dalam hidup, ada perkara-perkara tertentu yang perlu kita sedari: apabila Allah telah mengarahkan kita', 'order' => 38],
            ['start_time' => 311.0, 'end_time' => 318.999, 'target_text' => 'a certain way just follow those instructions just follow them the fact that you know the source and you know it\'s authentic and you know it\'s coming', 'source_text' => 'dengan cara tertentu, ikutilah arahan itu, ikutilah ia. Hakikat bahawa kamu tahu sumbernya, kamu tahu ia sahih, dan kamu tahu ia datang', 'order' => 39],
            ['start_time' => 319.0, 'end_time' => 325.999, 'target_text' => 'from Allah whether you understand it or not becomes irrelevant you may know some', 'source_text' => 'daripada Allah, sama ada kamu memahaminya atau tidak, menjadi tidak relevan. Kamu mungkin tahu sebahagian', 'order' => 40],
            ['start_time' => 326.0, 'end_time' => 334.999, 'target_text' => 'of it you may understand some of it but you need to real ize the broader benefit for example the Quran why was it revealed in Arabic why not Portuguese', 'source_text' => 'daripadanya, kamu mungkin memahami sebahagian daripadanya, tetapi kamu perlu menyedari manfaat yang lebih luas. Contohnya Al-Quran, mengapakah ia diturunkan dalam bahasa Arab, mengapa bukan bahasa Portugis?', 'order' => 41],
            ['start_time' => 335.0, 'end_time' => 340.999, 'target_text' => 'why was it revealed for example uh in Makkah why not in wherever else that\'s', 'source_text' => 'Mengapa ia diturunkan, contohnya, di Mekah, mengapa bukan di tempat lain? Itu', 'order' => 42],
            ['start_time' => 341.0, 'end_time' => 348.999, 'target_text' => 'all part of the plan of Allah Allah chose Allah chooses His prophets from', 'source_text' => 'semuanya sebahagian daripada rancangan Allah. Allah memilih. Allah memilih para nabi-Nya daripada', 'order' => 43],
            ['start_time' => 349.0, 'end_time' => 356.999, 'target_text' => 'the angels from the people and Allah chooses everyone and everything Allah decides Allah\'s decision is final so there\'s nothing you\'re going to be able', 'source_text' => 'kalangan malaikat dan daripada kalangan manusia, dan Allah memilih setiap orang dan segala sesuatu. Allah yang menentukan. Keputusan Allah adalah muktamad, jadi tiada apa yang kamu akan mampu', 'order' => 44],
            ['start_time' => 357.0, 'end_time' => 364.999, 'target_text' => 'to do to change that but you need to realize benefit from it understand you\'re one from among the', 'source_text' => 'lakukan untuk mengubahnya, tetapi kamu perlu menyedari manfaat daripadanya, memahami bahawa kamu adalah satu daripada', 'order' => 45],
            ['start_time' => 365.0, 'end_time' => 372.999, 'target_text' => 'billions and trillions of creatures of Allah subhanahu wa\'ta\'ala so my brothers and sisters enjoy this month of Ramadan', 'source_text' => 'berbilion-bilion dan trilion makhluk Allah Subhanahu wa Ta\'ala. Maka saudara-saudaraku sekalian, nikmatilah bulan Ramadan ini,', 'order' => 46],
            ['start_time' => 373.0, 'end_time' => 379.999, 'target_text' => 'let\'s let\'s use it to help us discipline ourselves and inshallah we earn the pleasure of Allah subhanahu wa ta\'ala', 'source_text' => 'marilah kita menggunakannya untuk membantu kita mendisiplinkan diri kita, dan insya-Allah kita memperoleh keredaan Allah Subhanahu wa Ta\'ala.', 'order' => 47],
            ['start_time' => 380.0, 'end_time' => 387.999, 'target_text' => 'whatever he has told us not to do we don\'t want to do it because we know by doing it it\'s going to harm us whatever he\'s told us we have to do we\'re going', 'source_text' => 'Apa sahaja yang Dia memberitahu kita supaya tidak melakukan, kita tidak mahu melakukannya kerana kita tahu dengan melakukannya ia akan memudaratkan kita. Apa sahaja yang Dia memberitahu kita mesti lakukan, kita akan', 'order' => 48],
            ['start_time' => 388.0, 'end_time' => 395.999, 'target_text' => 'to try our best to fulfill it to the best of our abilities and whatever he has permitted we will realize and understand it\'s because of the goodness', 'source_text' => 'cuba sedaya upaya untuk melaksanakannya sedaya mampu kita, dan apa sahaja yang Dia benarkan, kita akan menyedari dan memahami bahawa ia adalah kerana kebaikan', 'order' => 49],
            ['start_time' => 396.0, 'end_time' => 402.999, 'target_text' => 'in it what he has made prohibited or told us not to engage in we know that that\'s because of the harm in it may', 'source_text' => 'di dalamnya. Apa sahaja yang Dia haramkan atau memberitahu kita supaya tidak melakukannya, kita tahu itu adalah kerana kemudaratan di dalamnya. Semoga', 'order' => 50],
            ['start_time' => 403.0, 'end_time' => 407.0, 'target_text' => 'Allah bless all of us and strengthen us', 'source_text' => 'Allah memberkati kita semua dan menguatkan kita.', 'order' => 51],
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
