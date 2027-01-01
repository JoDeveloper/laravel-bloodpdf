<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2555 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 0;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, 1866);
__storeI32($l1 + 8, 1069757);
__storeI32($l1 + 12, 0);
do {
do {
$t0 = F63::run(($l1 + 8) & 0xFFFFFFFF, $l0);
$l0 = $t0;
$t1 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < __s32(0));
if ($t1) { break 1; }
$t2 = ($l0 >= 322);
if ($t2) { break 2; }
$t3 = __loadI6416U((((($l0 << (1 & 31)) & 0xFFFFFFFF) + 1248576) & 0xFFFFFFFF));
$l2 = ($t3 << (32 & 63)) | 1;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
F48::run(174685116, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
