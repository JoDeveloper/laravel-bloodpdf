<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F969 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l5 = 0;
$l6 = 0;
$l7 = 1097342;
$l3 = 0;
do {
$t1 = ($l2 & 0xFFFFFFFF);
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 1; } else { break 3; }
} while (false);
$t2 = __loadI328U((($l1 & 0xFFFFFFFF)));
$l7 = $t2;
$l3 = -9151314442816847872;
break 2;
} while (false);
do {
do {
$t3 = ((23 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
F2582::run($l4, $l1, $l2);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t5;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t6;
$l6 = ((int)(($l1 === 0))) & ((int)(($l2 > -6917529027641081857)));
$l5 = ($l6) ? 0 : $t4;
do {
$t7 = ($l2 < -6917529027641081856);
if ($t7) { break 1; }
$t8 = !(($l5 ^ \PHP_INT_MIN) < (2147483648 ^ \PHP_INT_MIN));
if ($t8) { break 3; }
} while (false);
$l3 = ($l6) ? 0 : $l2;
$l7 = ($l6) ? 1097342 : (($l1 & 0xFFFFFFFF));
$l6 = ($l6) ? 0 : ((((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF));
break 3;
} while (false);
F2784::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l2, $l3);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t10;
if (($addr = $l4 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t11;
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t12;
break 2;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l7);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
