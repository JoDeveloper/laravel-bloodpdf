<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F8 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
__storeI32($l0, $l1 | 2);
$l2 = ($l1 + $l0) & 0xFFFFFFFF;
__storeI32((($l2 + 4294967292) & 0xFFFFFFFF), $l1);
do {
$t0 = __loadI32(0 + 1292740);
$t1 = ($l2 !== $t0);
if ($t1) { break 1; }
__storeI32(0 + 1292744, $l0);
__storeI32($l0 + 4, 0);
return;
} while (false);
$t2 = F5::run($l1);
$l3 = $t2;
$l4 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
if (($addr = $l4 + 1292748) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
__storeI32($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI32($l4 + 1292748, $l0);
do {
do {
$t4 = ($l1 === 0);
if ($t4) { break 1; }
__storeI32($l1 + 4, $l0);
break 2;
} while (false);
$t5 = __loadI32(0 + 1294448);
$l0 = $l3 >> (4 & 31);
__storeI32(0 + 1294448, $t5 | ((1 << ($l0 & 31)) & 0xFFFFFFFF));
$l0 = ($l0 << (2 & 31)) & 0xFFFFFFFF;
if (($addr = $l0 + 1294348) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 1294348, $t6 | ((1 << (($l3 & 15) & 31)) & 0xFFFFFFFF));
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2, $t7 & 4294967293);
}
}
