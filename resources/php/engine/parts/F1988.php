<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1988 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 + 4294967295) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 1; } elseif ($t1 === 5) { break 1; } else { break 4; }
} while (false);
$t2 = __loadI64($l1 + 24);
$l3 = $t2;
$t3 = __loadI64($l1 + 16);
$l4 = __add64(((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t3), -4);
$t4 = __ltu64(1, $l4);
if ($t4) { break 4; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
do {
do {
do {
$t5 = ($l4 & 0xFFFFFFFF);
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 1; } else { break 2; }
} while (false);
$t6 = __loadI32($l1);
$t7 = F21::run((($l3 < -6917529027641081856)) ? $l1 : $t6, 1053074, 5);
$t8 = ($t7 === 0);
if ($t8) { break 2; }
break 6;
} while (false);
$t9 = __loadI32($l1);
$t10 = __loadI32(((($l3 < -6917529027641081856)) ? $l1 : $t9));
$t11 = ($t10 !== 1701273968);
if ($t11) { break 5; }
} while (false);
$t12 = __loadI64($l1 + 16);
$l3 = $t12;
__storeI64($l2 + 24, $l3);
$t13 = __loadI64($l1 + 8);
__storeI64($l2 + 16, $t13);
$t14 = __loadI64($l1);
__storeI64($l2 + 8, $t14);
do {
$t15 = ($l3 > 0);
if ($t15) { break 1; }
$t16 = ($l3 !== -5764607523034234880);
if ($t16) { break 6; }
} while (false);
F73::run(($l2 + 8) & 0xFFFFFFFF);
$t17 = __loadI64($l2 + 24);
$l3 = $t17;
break 5;
} while (false);
__storeI64($l2 + 16, 4);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 1058878);
$l3 = 0;
break 4;
} while (false);
__storeI64($l2 + 16, 5);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 1053074);
$l3 = 0;
break 3;
} while (false);
$l3 = 0;
__storeI64($l2 + 12, 0);
__storeI32($l2 + 8, 1097374);
__storeI64($l2 + 20, 0);
__storeI32($l2 + 28, 0);
break 2;
} while (false);
$l3 = 0;
__storeI64($l2 + 12, 0);
__storeI32($l2 + 8, 1097374);
__storeI64($l2 + 20, 0);
__storeI32($l2 + 28, 0);
} while (false);
__storeI64($l0 + 16, $l3);
$t18 = __loadI64($l2 + 16);
__storeI64($l0 + 8, $t18);
$t19 = __loadI64($l2 + 8);
__storeI64($l0, $t19);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
