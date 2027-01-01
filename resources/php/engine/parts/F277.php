<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F277 {
public static function run($l0, $l1) {
$l2 = 0;
$l4 = 0.0;
$l2 = 0;
$l3 = $l1 & 65535;
if ((($l3 === 65535))) { goto B4; }
$l2 = 500;
$t1 = namespace\__loadI3216U($l0 + 772);
if ((($l3 >= $t1))) { goto B4; }
$l2 = (F1307::run($l0, $l1));
$l1 = (namespace\__loadI3216U($l0 + 768));
if ((($l1 === 0))) { goto B4; }
$l0 = $l2 & 65535;
$l2 = 0;
$l4 = (F1251::run(namespace\__fdiv((((float)$l0) * (1000.0)), ((float)$l1))));
if ((($l4 < (0.0)))) { goto B4; }
$l2 = (($l4 > (65535.0))) ? 4294967295 : ((($l4 != $l4)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l4, (0.0))), (65535.0))))));
B4:
return $l2;
}
}
