<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1600 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 == (0.0));
if ($t1) { break 1; }
$t2 = __loadI64((($l1 + 136) & 0xFFFFFFFF));
$l5 = $t2;
$t3 = __loadI64((($l1 + 128) & 0xFFFFFFFF));
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t3;
$t4 = ($l6 === 0);
if ($t4) { break 1; }
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 <= (0.0));
if ($t6) { break 1; }
__storeI64($l3 + 40, 0);
__storeI64($l3 + 32, 0);
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, $l6);
$l1 = ($l1 + 120) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3, (($l5 < -6917529027641081856)) ? $l1 : $t7);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = F719::run($l3);
$l1 = $t8;
$t9 = ($l1 === 1114112);
if ($t9) { break 2; }
$t10 = F74::run(($l3 + 24) & 0xFFFFFFFF, 1, 1444216445);
__storeI328($t10, (int)(($l1 === 32)));
continue 1;
}
} while (false);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t11);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
__storeI64($l4 + 8, $l5);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t13);
__storeI328($l0, (int)(($l5 === $l2)));
break 2;
} while (false);
__storeI64($l4, 0);
__storeI328($l0, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4 + 16, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
