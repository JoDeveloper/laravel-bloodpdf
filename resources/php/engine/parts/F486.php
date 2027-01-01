<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F486 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = 0;
do {
$t0 = __loadI64($l0 + 152);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 224);
$t3 = __loadI32($l0 + 144);
$t4 = __loadI3216U((((($t3 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l1 = $t4;
$t5 = !__ltu64($l1, $t2);
if ($t5) { break 1; }
$t6 = __loadI32($l0 + 216);
$l0 = ($t6 + (__mul32($l1, 24))) & 0xFFFFFFFF;
$t7 = __loadI64($l0 + 16);
$l4 = $t7;
$t8 = __loadI64($l0 + 8);
$l1 = (int)(($l4 < -6917529027641081856));
$l5 = ($l1) ? ((__shru64($l4, 56)) & 31) : $t8;
$t9 = __loadI64($l2 + 16);
$l4 = $t9;
$t10 = __loadI64($l2 + 8);
$l6 = (int)(($l4 < -6917529027641081856));
$t11 = ($l5 !== (($l6) ? ((__shru64($l4, 56)) & 31) : $t10));
if ($t11) { break 1; }
do {
$t12 = ($l5 === 0);
if ($t12) { break 1; }
$t13 = __loadI32($l0);
$t14 = __loadI32($l2);
$t15 = F21::run(($l1) ? $l0 : $t13, ($l6) ? $l2 : $t14, ($l5 & 0xFFFFFFFF));
$t16 = $t15;
if ($t16) { break 2; }
} while (false);
$l3 = 1;
} while (false);
return $l3;
}
}
