<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1119 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 1;
do {
$t0 = F1179::run($l0, $l1);
$t1 = $t0 & 1;
if ($t1) { break 1; }
do {
$t2 = __loadI64($l0 + 16);
$l3 = $t2;
$t3 = __loadI64($l0 + 8);
$l4 = __add64(((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t3), -3);
$t4 = __ltu64(1, $l4);
if ($t4) { break 1; }
do {
do {
$t5 = ($l4 & 0xFFFFFFFF);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } else { break 1; }
} while (false);
$t6 = __loadI32($l0);
$t7 = F21::run((($l3 < -6917529027641081856)) ? $l0 : $t6, 1056982, 3);
$t8 = $t7;
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = __loadI32($l0);
$t10 = __loadI32(((($l3 < -6917529027641081856)) ? $l0 : $t9));
$t11 = ($t10 === 1752457581);
if ($t11) { break 2; }
} while (false);
$t12 = F1182::run($l0);
$l2 = $t12;
} while (false);
return $l2;
}
}
