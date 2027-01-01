<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F227 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
F189::run($l4, $l0, 1097352, 0, 0, 0);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
__storeI64($l4 + 40, $l6);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
__storeI64($l4 + 32, $l7);
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 28, $t2);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
__storeI32($l4 + 24, $l8);
do {
do {
$l7 = __add64(((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l7), -3);
$t4 = ((3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
do {
do {
do {
do {
do {
do {
$t5 = ($l7 & 0xFFFFFFFF);
if ($t5 === 0) { break 6; } elseif ($t5 === 1) { break 5; } elseif ($t5 === 2) { break 2; } elseif ($t5 === 3) { break 1; } else { break 6; }
} while (false);
do {
$l8 = (($l6 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l8;
$t6 = F21::run($l8, 1053570, 6);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = F21::run($l8, 1058519, 6);
$t9 = $t8;
if ($t9) { break 3; }
} while (false);
do {
$t10 = ($l6 < 1);
if ($t10) { break 1; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
$l2 = ($l1 - $l2) * (0.5);
break 7;
} while (false);
$t11 = F21::run((($l6 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l8, 1051657, 5);
$t12 = ($t11 === 0);
if ($t12) { break 2; }
break 5;
} while (false);
$t13 = F21::run($l8, 1055137, 6);
$t14 = $t13;
if ($t14) { break 4; }
} while (false);
do {
$t15 = ($l6 < 1);
if ($t15) { break 1; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
$l2 = ($l1 - $l2) + (-6.0);
break 4;
} while (false);
$t16 = __loadI32(((($l6 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l8));
$t17 = ($t16 !== 1952867692);
if ($t17) { break 2; }
$l2 = 6.0;
$t18 = ($l6 < 1);
if ($t18) { break 3; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
break 3;
} while (false);
$t19 = F21::run((($l6 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l8, 1054172, 3);
$l5 = (int)(($t19 === 0));
} while (false);
do {
$t20 = ($l6 < 1);
if ($t20) { break 1; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
$l2 = 6.0;
$t21 = $l5;
if ($t21) { break 1; }
$t22 = F215::run($l0, $l1, $l3);
$l2 = $t22;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l2;
}
}
