<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2601 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 40, -8070450532247928832);
__storeI64($l5 + 32, $l2);
$l6 = ($l1 & 0xFFFFFFFF);
__storeI32($l5 + 24, $l6);
$l7 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
__storeI32($l5 + 28, $l7);
do {
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t0;
$t1 = ($l1 === (PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = (($l1 | $t2) !== 0);
if ($t3) { break 2; }
} while (false);
__storeI64($l0 + 16, -8070450532247928832);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, $l7);
__storeI32($l0, $l6);
break 2;
} while (false);
F469::run($l0, ($l5 + 24) & 0xFFFFFFFF, 16, 1668674289);
} while (false);
do {
$t4 = !(($l4 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
__storeI64($l5 + 16, -8646911284551352320);
__storeI64($l5 + 8, 0);
$l6 = ($l3 & 0xFFFFFFFF);
__storeI32($l5, $l6);
$l7 = (((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF);
__storeI32($l5 + 4, $l7);
do {
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t5;
$t6 = ($l1 === (PHP_INT_MIN));
if ($t6) { break 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = (($l1 | $t7) !== 0);
if ($t8) { break 2; }
} while (false);
__storeI64($l0 + 16, -8646911284551352320);
__storeI64($l0 + 8, 0);
__storeI32($l0 + 4, $l7);
__storeI32($l0, $l6);
break 2;
} while (false);
F469::run($l0, $l5, 8, 1668674289);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(834337144, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
