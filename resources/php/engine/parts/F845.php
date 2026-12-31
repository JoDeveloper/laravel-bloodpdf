<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F845 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI64($l1 + 200);
$t1 = !__ltu64(($l2 & 65535), $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 192);
$l2 = ($t2 + (__mul32(($l2 & 65535), 20))) & 0xFFFFFFFF;
$t3 = __loadI64($l2);
__storeI64($l0, $t3);
$t4 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t4);
$t5 = __loadI32($l2 + 16);
__storeI32($l0 + 16, $t5);
return;
} while (false);
__storeI328($l0 + 18, 0);
__storeI32($l0 + 14, 4278190080);
__storeI32($l0, 1094713344);
__storeI64($l0 + 4, 0);
__storeI3216($l0 + 12, 0);
}
}
