<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2628 {
public static function run($l0) {
$l0 = __mul64(((__shru64((__mul64($l0, 2561)), 8)) & 71777214294589695), 6553601);
return __add64((__mul64(((__shru64($l0, 16)) & 65535), 10000)), (__shru64($l0, 48)));
}
}
