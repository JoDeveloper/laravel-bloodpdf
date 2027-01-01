<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2400 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = __add64(((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1), -6);
$t2 = ((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
do {
$t3 = ($l6 & 0xFFFFFFFF);
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 1; } else { break 2; }
} while (false);
do {
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = (($l5 < -6917529027641081856)) ? $l3 : $t4;
$t5 = F21::run($l3, 1055786, 7);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = F21::run($l3, 1051369, 7);
$t8 = $t7;
if ($t8) { break 3; }
__copy($__bloodpdfEngineM, ($l4 + 24) & 0xFFFFFFFF, $l1, 3128);
F135::run(($l4 + 24) & 0xFFFFFFFF);
break 5;
} while (false);
F842::run(($l4 + 24) & 0xFFFFFFFF);
break 4;
} while (false);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = F21::run((($l5 < -6917529027641081856)) ? $l3 : $t9, 1050758, 6);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
} while (false);
F983::run(($l4 + 24) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
do {
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 24) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 3128);
F135::run(($l4 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
F983::run(($l4 + 24) & 0xFFFFFFFF, $l1);
} while (false);
if (($addr = $l4 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 2808, $t14);
if (($addr = $l4 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t15);
if (($addr = $l4 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t16);
if (($addr = $l4 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t17);
F994::run($l4);
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t18, $t19, $t20);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1968, $t21);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1960, $t22);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1952, $t23);
if (($addr = $l4 + 3052) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 3028, $t24);
if (($addr = $l4 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 2816, $t25);
if (($addr = $l4 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 3050, $t26);
if (($addr = $l4 + 3075) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t27;
F865::run(($l4 + 24) & 0xFFFFFFFF);
__storeI328($l0 + 3051, $l3);
$__bloodpdfEngineG0 = ($l4 + 3152) & 0xFFFFFFFF;
}
}
