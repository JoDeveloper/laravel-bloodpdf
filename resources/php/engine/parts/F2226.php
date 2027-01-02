<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2226 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l2 = 1.0;
if ((($l0 == (1.0)))) { goto B3; }
if ((($l1 == (0.0)))) { goto B3; }
if ((($l0 != (0.0)))) { goto B8; }
$s0 = (($l1 > (0.0))) ? (0.0) : (INF);
return $s0;
B8:
$l2 = namespace\__ftrunc($l1);
if ((($l2 != $l1))) { goto B14; }
if (((((int)(((\abs($l1)) <= (1024.0)))) === 0))) { goto B14; }
$l3 = namespace\__sat_u64(((($l1 < (0.0))) ? (-$l2) : $l2));
$l2 = 1.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B22; }
$l2 = ((($l3 & 1) === 0)) ? $l2 : ($l2 * $l0);
$l3 = (($l3 >> 1) & 9223372036854775807);
$l0 = $l0 * $l0;
continue 1;
}
B22:
$s0 = (($l1 < (0.0))) ? (namespace\__fdiv((1.0), $l2)) : $l2;
return $s0;
B14:
$l2 = NAN;
if (((((int)(($l0 > (0.0)))) === 0))) { goto B3; }
$t7 = F2232::run($l0);
$l2 = (F2233::run($l1 * $t7));
B3:
return $l2;
}
}
