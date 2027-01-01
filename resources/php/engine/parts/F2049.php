<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2049 {
public static function run($l0) {
if (((((int)(($l0 <= (0.0)))) === 0))) { goto B0; }
$s0 = 0;
return $s0;
B0:
if (((((int)(($l0 >= (255.0)))) === 0))) { goto B6; }
$s0 = 255;
return $s0;
B6:
$l0 = (F1251::run($l0));
return (($l0 != $l0)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l0, (0.0))), (255.0)))));
}
}
