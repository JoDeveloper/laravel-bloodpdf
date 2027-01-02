<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F733 {
public static function run($l0, $l1) {
$l2 = 0;
$l4 = 0.0;
$l2 = 0;
$l3 = $l1 & 65535;
if ((($l3 === 65535))) { goto B4; }
$l2 = 500;
$t1 = namespace\__loadI3216U($l0 + 772);
if ((($l3 >= $t1))) { goto B4; }
$l2 = (F1305::run($l0, $l1));
$l1 = (namespace\__loadI3216U($l0 + 768));
if ((($l1 === 0))) { goto B4; }
$l0 = $l2 & 65535;
$l2 = 0;
$l4 = (F291::run(namespace\__fdiv((((float)$l0) * (1000.0)), ((float)$l1))));
if ((($l4 < (0.0)))) { goto B4; }
$l2 = (int)(($l4 > (65535.0)));
$l2 = ($l2) ? 4294967295 : (($l2) ? 65535 : ((($l4 >= (0.0))) ? (namespace\__sat_u32($l4)) : 0));
B4:
return $l2;
}
}
