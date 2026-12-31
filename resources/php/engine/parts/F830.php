<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F830 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$t0 = __loadI64($l3 + 16);
$l5 = $t0;
$t1 = __loadI64($l3 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? ((__shru64($l5, 56)) & 31) : $t1;
$l8 = ($l7 & 0xFFFFFFFF);
$t2 = __loadI32($l3);
$l9 = ($l6) ? $l3 : $t2;
$l10 = ($l0 + 8) & 0xFFFFFFFF;
$t3 = __loadI64($l1 + 56);
$l5 = $t3;
$l11 = 0;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l5 === 0);
if ($t4) { break 2; }
do {
do {
$t5 = __loadI32($l1 + 48);
$l6 = ($t5 + $l3) & 0xFFFFFFFF;
$t6 = __loadI64((($l6 + 128) & 0xFFFFFFFF));
$t7 = ($t6 !== $l2);
if ($t7) { break 1; }
$t8 = __loadI64((($l6 + 136) & 0xFFFFFFFF));
$t9 = ($t8 !== $l7);
if ($t9) { break 1; }
$t10 = __loadI328U((($l6 + 96) & 0xFFFFFFFF));
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$t12 = __loadI64((($l6 + 120) & 0xFFFFFFFF));
$l12 = $t12;
$t13 = __loadI64((($l6 + 112) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
$t14 = ((($l13) ? ((__shru64($l12, 56)) & 31) : $t13) !== $l7);
if ($t14) { break 1; }
$t15 = ($l7 === 0);
if ($t15) { break 2; }
$l14 = ($l6 + 104) & 0xFFFFFFFF;
$t16 = __loadI32($l14);
$t17 = F20::run(($l13) ? $l14 : $t16, $l9, $l8);
$t18 = ($t17 === 0);
if ($t18) { break 2; }
} while (false);
$l5 = __add64($l5, -1);
$l3 = ($l3 + 152) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F837::run($l10, $l6, $l4);
$l11 = 1;
} while (false);
__storeI328($l0, $l11);
}
}
