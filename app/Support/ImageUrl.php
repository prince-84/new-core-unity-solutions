<?php
namespace App\Support;
/**
 * Resolves CMS image value to working URL wherever file actually is.
 * Zip me images nahi hoti; user backup se images public/ me kahin bhi
 * (root, images/, kisi subfolder) restore kare to basename se auto mil jati hai.
 * Case, spaces/underscore/hyphen aur extension farq bhi handle hota hai.
 */
class ImageUrl
{
    protected static ?array $index = null;
    public static function normalize(mixed $value): ?string
    {
        if ($value === null || $value === '') return null;
        if (is_string($value)) {
            $v = trim($value);
            if ($v === '' || $v === '[object Object]') return null;
            if (str_starts_with($v,'{') || str_starts_with($v,'[')) {
                $d = json_decode($v,true);
                if (is_array($d)) return static::normalize($d);
            }
            return $v;
        }
        if (is_object($value)) $value = (array)$value;
        if (is_array($value)) {
            foreach (['path','name','url','image','icon','logo','photo','file','value'] as $k) {
                if (isset($value[$k])) { $r=static::normalize($value[$k]); if($r) return $r; }
            }
            foreach ($value as $v) { $r=static::normalize($v); if($r) return $r; }
        }
        return null;
    }
    public static function normalizeArray(array $data): array
    {
        foreach ($data as $k=>$v) {
            if (is_array($v)) { $data[$k]=static::normalizeArray($v); continue; }
            if (is_object($v) && preg_match('/image|icon|logo|photo|bg|avatar|thumbnail/i',(string)$k)) $data[$k]=static::normalize($v);
        }
        foreach ($data as $k=>$v) {
            if (is_array($v) && preg_match('/(^|_)(image|icon|logo|photo|bg_image|avatar|thumbnail)$/i',(string)$k)) $data[$k]=static::normalize($v);
        }
        return $data;
    }
    public static function resolve(mixed $path, ?string $default=null): string
    {
        $path = static::normalize($path);
        foreach ([$path,$default] as $c) { $u=static::urlIfExists($c); if($u!==null) return $u; }
        $fallback = $path ?: $default;
        if (!$fallback) return '';
        if (preg_match('#^(https?:)?//#',$fallback) || str_starts_with($fallback,'/')) return $fallback;
        // Expected jagah public root hai: stored path me folder ho tab bhi
        // sirf filename ka URL do, taake file root me aate hi chal jaye.
        return asset(basename(str_replace('\\','/',$fallback)));
    }
    public static function exists(?string $path): bool { return static::urlIfExists($path)!==null; }
    protected static function key(string $name): string
    {
        return preg_replace('/[^a-z0-9]+/','',strtolower($name));
    }
    protected static function index(): array
    {
        if (static::$index !== null) return static::$index;
        $found=[];
        $roots=[[public_path(),0],[storage_path('app/public'),1]];
        foreach ($roots as [$root,$prio]) {
            if (!is_dir($root)) continue;
            $it=new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root,\FilesystemIterator::SKIP_DOTS));
            foreach ($it as $file) {
                if (!$file->isFile()) continue;
                $ext=strtolower($file->getExtension());
                if (!in_array($ext,['png','jpg','jpeg','gif','webp','svg','ico','avif'],true)) continue;
                $rel=str_replace('\\','/',substr($file->getPathname(),strlen($root)+1));
                if (str_starts_with($rel,'vendor/')) continue;
                $depth=substr_count($rel,'/');
                $url=$prio===0?asset($rel):url('cms-media/'.$rel);
                // rawurlencode segments (spaces wale naam)
                $url=preg_replace_callback('#(?<=/)[^/]+#',fn($m)=>rawurlencode(rawurldecode($m[0])),$url);
                $score=$prio*100+$depth;
                foreach ([static::key($file->getFilename()), 'stem:'.static::key(pathinfo($file->getFilename(),PATHINFO_FILENAME))] as $k) {
                    if (!isset($found[$k]) || $score<$found[$k][0]) $found[$k]=[$score,$url];
                }
            }
        }
        return static::$index=$found;
    }
    protected static function urlIfExists(?string $path): ?string
    {
        if (!$path || !is_string($path)) return null;
        $path=trim($path); if($path==='') return null;
        if (preg_match('#^(https?:)?//#',$path)) return $path;
        $clean=ltrim(str_replace('\\','/',$path),'/');
        $clean=preg_replace('#^(public|storage)/#','',$clean);
        if (is_file(public_path($clean))) return asset($clean);
        if (is_file(storage_path('app/public/'.$clean))) return url('cms-media/'.$clean);
        $base=basename($clean);
        $idx=static::index();
        $k=static::key($base);
        if (isset($idx[$k])) return $idx[$k][1];
        $stem='stem:'.static::key(pathinfo($base,PATHINFO_FILENAME));
        if (isset($idx[$stem])) return $idx[$stem][1];
        return null;
    }
}
