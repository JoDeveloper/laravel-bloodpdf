<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F574 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
$t0 = __loadI64((($l1 + 3032) & 0xFFFFFFFF));
$t1 = (((int)(($t0 === 0))) === 0);
if ($t1) { break 1; }
__storeI328($l0 + 24, 0);
break 2;
} while (false);
do {
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
F785::run($l0, $l1, ($l2 + 8) & 0xFFFFFFFF, $l3, $l4, $l5);
return;
} while (false);
__storeI328($l0 + 24, 0);
} while (false);
__storeI64($l0 + 16, $l5);
__storeF64($l0 + 8, $l4);
__storeF64($l0, $l3);
}
}
