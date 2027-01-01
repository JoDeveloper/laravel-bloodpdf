<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F402 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = ($l3 === 4294967295);
if ($t1) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = !(($l3 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t4 + ((($l3 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = __loadI32((($l3 + 676) & 0xFFFFFFFF));
$l4 = $t5;
$t6 = ($l4 === 4294967295);
if ($t6) { break 1; }
__storeI32($l0 + 3224, $l4);
$t7 = __loadI32((($l3 + 680) & 0xFFFFFFFF));
__storeI32($l0 + 3228, $t7);
break 2;
} while (false);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
$t10 = !(($l3 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t11 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t12 = __loadI328U((($l4 + 3027) & 0xFFFFFFFF));
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = __loadI32((($l4 + 3024) & 0xFFFFFFFF));
__storeI32($l0 + 3248, $t14);
$l0 = ($l0 + 1304) & 0xFFFFFFFF;
F497::run(($l2 + 8) & 0xFFFFFFFF, $l0, $l3);
__storeI32($l2 + 3032, 0);
$t15 = F139::run($l0, ($l2 + 8) & 0xFFFFFFFF);
__storeI32($l1 + 84, $t15);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 3136) & 0xFFFFFFFF;
}
}
