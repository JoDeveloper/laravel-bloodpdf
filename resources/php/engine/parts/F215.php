<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F215 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F235::run(($l3 + 24) & 0xFFFFFFFF, $l0);
do {
do {
if (($addr = $l3 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 72, $t2);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 64, $t3);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 56, $t4);
do {
do {
do {
$l4 = ($l3 + 32) & 0xFFFFFFFF;
$t5 = F887::run($l4, 1246584);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
do {
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
$l6 = (($l5 >> 56) & 255);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
$l8 = (int)(($l5 < -6917529027641081856));
$t9 = !__ltu64(1, (($l8) ? ($l6 & 30) : $l7));
if ($t9) { break 1; }
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($l8) ? (($l3 + 56) & 0xFFFFFFFF) : $t10;
$l5 = __add64((($l8) ? ($l6 & 31) : $l7), -1);
$t11 = __loadI328S((($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t12 = (($t11 >= 0x80000000 ? $t11 - 0x100000000 : $t11) <= __s32(4294967231));
if ($t12) { break 3; }
__storeI64($l3 + 16, -5764607523034234880);
__storeI64($l3 + 8, $l5);
__storeI32($l3 + 4, 0);
__storeI32($l3, $l0);
$t13 = F2360::run($l3, 0.0);
$l2 = $t13;
do {
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 < 1);
if ($t15) { break 1; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
} while (false);
$l2 = __fdiv(($l1 * $l2), (100.0));
break 6;
} while (false);
$t16 = ($l5 < 1);
if ($t16) { break 4; }
break 3;
} while (false);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 >= 1);
if ($t18) { break 2; }
break 3;
} while (false);
F52::run(1014174663, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run($l4);
} while (false);
$t19 = F195::run($l0, $l2);
$l2 = $t19;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return $l2;
}
}
