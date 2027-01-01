<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2229 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
$t0 = __loadI64((($l1 + 152) & 0xFFFFFFFF));
$l3 = $t0;
$t1 = (((int)(($l3 === 0))) === 0);
if ($t1) { break 1; }
__storeI328($l0, 0);
return;
} while (false);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1160::run($l0, $t2, $l3, $l2);
}
}
