<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F700 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 32) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l2 + 48);
$l3 = $t0;
__storeI64($l2 + 96, $l3);
$t1 = __loadI64($l2 + 40);
__storeI64($l2 + 88, $t1);
$t2 = __loadI64($l2 + 32);
__storeI64($l2 + 80, $t2);
F60::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 80) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 24);
$l4 = $t3;
__storeI64($l2 + 120, $l4);
$t4 = __loadI64($l2 + 16);
__storeI64($l2 + 112, $t4);
$t5 = __loadI64($l2 + 8);
__storeI64($l2 + 104, $t5);
do {
$t6 = ($l3 < 1);
if ($t6) { break 1; }
F61::run(($l2 + 80) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 28);
__storeI32($l2 + 60, 0);
__storeI32($l2 + 56, 284833);
do {
do {
do {
do {
do {
do {
$t7 = F58::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
$t8 = $t7;
if ($t8 === 0) { break 2; } elseif ($t8 === 1) { break 3; } elseif ($t8 === 2) { break 4; } elseif ($t8 === 3) { break 5; } else { break 1; }
} while (false);
$t9 = F1085::run(($l2 + 104) & 0xFFFFFFFF);
$l3 = $t9;
do {
$t10 = ($l4 < 1);
if ($t10) { break 1; }
F61::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
$t11 = (($l3 & 255) !== 1);
if ($t11) { break 5; }
$l1 = 100;
$l0 = ((__shru64($l3, 32)) & 0xFFFFFFFF);
$t12 = (__s32($l0) < __s32(100));
if ($t12) { break 5; }
$l1 = (__ltu64(3869765533695, $l3)) ? 900 : $l0;
break 5;
} while (false);
$l1 = 400;
$t13 = ($l4 < 1);
if ($t13) { break 4; }
F61::run(($l2 + 104) & 0xFFFFFFFF);
break 4;
} while (false);
$l1 = 700;
$t14 = ($l4 < 1);
if ($t14) { break 3; }
F61::run(($l2 + 104) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t15 = ($l4 < 1);
if ($t15) { break 1; }
F61::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
$l1 = $l1 & 65535;
$l1 = (($l1 < 400)) ? 400 : ((($l1 < 700)) ? 700 : 900);
break 2;
} while (false);
do {
$t16 = ($l4 < 1);
if ($t16) { break 1; }
F61::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
$l1 = $l1 & 65535;
$l1 = (($l1 > 700)) ? 700 : ((($l1 > 400)) ? 400 : 100);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
return $l1;
}
}
