<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2084 {
public static function run($l0) {
if (((((int)(($l0 <= (0.0)))) === 0))) { goto B0; }
$s0 = 0;
return $s0;
B0:
if (((((int)(($l0 >= (255.0)))) === 0))) { goto B6; }
$s0 = 255;
return $s0;
B6:
$l0 = (F291::run($l0));
return (($l0 > (255.0))) ? 255 : ((($l0 >= (0.0))) ? (namespace\__sat_u32($l0)) : 0);
}
}
