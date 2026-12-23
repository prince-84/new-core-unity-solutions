<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
/** Stored image paths (hero/logos/x.png waghera) ko asal filename par lao,
 *  taake public/ me kahin bhi restore ki hui image UI+CMS par auto aye. Idempotent. */
return new class extends Migration {
    public function up(): void {
        $known = ['al-jazeera.png','zaaya.png','gulf_logo.png','khaleej_logo.png','arabian_logo.png',
        'earth_globe.png','Core Unity Logo-05.svg','webnbrand_logo.png','digital_image.png','growth_bg.png',
        'digi_logo.png','laptop_chart.png','bg_image.png','clip_1_group.png','clip_2_group.png','clip_3_group.png',
        'clip_4_group.png','clip_5_group.png','clip_6_group.png','dpworld_image.png','sd-4.png','sd-3.png','white_bg.png',
        'grid_bg.png','World.png','red_logoimage.png','calendar_image.png','file_image.png','blog_image.png',
        'managingpart_image.png','babar_image.png','logo.png','logo2.png','whatsapp_logo.png','phone_logo.png','bg-footer.png'];
        $byKey=[]; foreach($known as $f) $byKey[preg_replace('/[^a-z0-9]+/','',strtolower($f))]=$f;
        $fix=function($v) use ($byKey){
            if(!is_string($v)||trim($v)==='') return $v;
            $base=basename(str_replace('\\','/',$v));
            $k=preg_replace('/[^a-z0-9]+/','',strtolower($base));
            return $byKey[$k] ?? $v; // sirf known UI images; user uploads nahi badaltin
        };
        $scalars=['hero_sections'=>['button_icon','globe_image'],'services_sections'=>['card_1_icon','card_1_image','card_2_bg_image','card_3_icon','card_3_image'],
        'core_strengths_sections'=>['bg_image','collage_image_1','collage_image_2','collage_image_3','collage_image_4','collage_image_5','collage_image_6'],
        'our_clients_sections'=>['bg_image','globe_image'],'client_reviews_sections'=>['bg_image'],'blog_sections'=>['date_icon','category_icon'],
        'team_sections'=>['badge_logo'],'testimonial_sections'=>['author_image','light_bg_image'],
        'footer_sections'=>['logo','navbar_logo','whatsapp_icon','phone_icon','watermark_image']];
        foreach($scalars as $t=>$cols){ if(!Schema::hasTable($t)) continue;
            foreach(DB::table($t)->get() as $row){ $u=[];
                foreach($cols as $c){ if(Schema::hasColumn($t,$c)){ $n=$fix($row->$c??null); if($n!==($row->$c??null)) $u[$c]=$n; } }
                if($u) DB::table($t)->where('id',$row->id)->update($u); } }
        // Press logos: title se exact asal filename agar image khaali/galti wali hai
        if(Schema::hasTable('hero_sections')&&Schema::hasColumn('hero_sections','media_logos')){
            $def=['al jazeera'=>'al-jazeera.png','zaaya'=>'zaaya.png','gulf news'=>'gulf_logo.png','khaleej times'=>'khaleej_logo.png','arabian business'=>'arabian_logo.png'];
            foreach(DB::table('hero_sections')->get() as $row){
                $items=json_decode($row->media_logos??'',true);
                if(!is_array($items)||$items===[]) continue;
                foreach($items as &$it){ if(!is_array($it)) continue;
                    $t=strtolower(trim((string)($it['title']??'')));
                    $img=$fix($it['image']??null);
                    // known logo ka naam hai lekin image usi ki nahi/khaali hai to asal filename
                    if(isset($def[$t]) && (empty($img) || !in_array($img,$known,true))) $img=$def[$t];
                    $it['image']=$img; }
                DB::table('hero_sections')->where('id',$row->id)->update(['media_logos'=>json_encode(array_values($items))]);
            }
        }
    }
    public function down(): void {}
};
