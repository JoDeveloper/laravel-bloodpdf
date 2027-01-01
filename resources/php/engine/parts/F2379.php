<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2379 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F831::run($l4, $l1);
$t0 = __loadI64($l4 + 16);
$l5 = $t0;
__storeI64($l4 + 40, $l5);
$t1 = __loadI64($l4 + 8);
$l6 = $t1;
__storeI64($l4 + 32, $l6);
$t2 = __loadI32($l4 + 4);
__storeI32($l4 + 28, $t2);
$t3 = __loadI32($l4);
$l7 = $t3;
__storeI32($l4 + 24, $l7);
$l8 = 0;
do {
do {
$l6 = __add64(((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6), -3);
$t4 = __ltu64(3, $l6);
if ($t4) { break 1; }
$l9 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
$t5 = ($l6 & 0xFFFFFFFF);
if ($t5 === 0) { break 3; } elseif ($t5 === 1) { break 1; } elseif ($t5 === 2) { break 2; } elseif ($t5 === 3) { break 4; } else { break 3; }
} while (false);
$t6 = (($l2 & 1) === 0);
if ($t6) { break 4; }
$t7 = __loadI32(((($l5 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l7));
$t8 = ($t7 !== 1952867692);
if ($t8) { break 4; }
do {
$t9 = ($l5 < 1);
if ($t9) { break 1; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
__storeI64($l9, 0);
__storeI328($l0 + 24, 2);
__storeI64($l9 + 8, 0);
__storeI328($l0, 1);
break 5;
} while (false);
$t10 = F21::run((($l5 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l7, 1051657, 5);
$l7 = $t10;
$t11 = (($l2 & 1) === 0);
if ($t11) { break 3; }
$t12 = $l7;
if ($t12) { break 3; }
do {
$t13 = ($l5 < 1);
if ($t13) { break 1; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 4636737291354636288);
__storeI64($l0 + 8, 0);
__storeI328($l0 + 24, 2);
__storeI328($l0, 1);
break 4;
} while (false);
$t14 = F21::run((($l5 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l7, 1054172, 3);
$l7 = $t14;
$t15 = $l2 & 1;
if ($t15) { break 2; }
$t16 = $l7;
if ($t16) { break 2; }
do {
$t17 = ($l5 < 1);
if ($t17) { break 1; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
__storeI64($l9, 0);
__storeI328($l0 + 24, 2);
__storeI64($l9 + 8, 0);
__storeI328($l0, 1);
break 3;
} while (false);
$l8 = (($l5 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l7;
$t18 = F21::run($l8, 1055137, 6);
$l7 = $t18;
do {
$t19 = $l2 & 1;
if ($t19) { break 1; }
$t20 = $l7;
if ($t20) { break 1; }
do {
$t21 = ($l5 < 1);
if ($t21) { break 1; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 4636737291354636288);
__storeI64($l0 + 8, 0);
__storeI328($l0 + 24, 2);
__storeI328($l0, 1);
break 3;
} while (false);
$t22 = F21::run($l8, 1053570, 6);
$l8 = (int)(($t22 === 0));
} while (false);
do {
$t23 = ($l5 < 1);
if ($t23) { break 1; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
do {
$t24 = ($l8 === 0);
if ($t24) { break 1; }
__storeI64($l0 + 16, 4632233691727265792);
__storeI64($l0 + 8, 0);
__storeI328($l0 + 24, 2);
__storeI328($l0, 1);
break 2;
} while (false);
$t25 = __loadF64($l3);
$t26 = __loadF64($l3 + 8);
$t27 = __loadF64($l3 + 16);
$t28 = __loadF64($l3 + 24);
F1007::run($l0, $l1, $t25, $t26, $t27, $t28);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
