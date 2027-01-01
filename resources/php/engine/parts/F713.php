<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F713 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$l1 = $l1 & 255;
$t0 = ($l1 < 14);
if ($t0) { break 1; }
F48::run(1759065916, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI3216($l0 + 18, 0);
__storeI3216($l0 + 12, 1000);
__storeI32($l0 + 34, 3342236);
$l1 = (($l1 * 22) & 0xFFFFFFFF);
$t1 = __loadI32((($l1 + 1218092) & 0xFFFFFFFF));
__storeI32($l0 + 20, $t1);
$t2 = __loadI32((($l1 + 1218088) & 0xFFFFFFFF));
__storeI32($l0 + 14, $t2);
$t3 = __loadI64((($l1 + 1218098) & 0xFFFFFFFF));
__storeI64($l0 + 24, $t3);
$t4 = __loadI3216U((($l1 + 1218108) & 0xFFFFFFFF));
__storeI3216($l0 + 32, $t4);
$t5 = __loadI3216S((($l1 + 1218106) & 0xFFFFFFFF));
__storeI32($l0 + 8, $t5);
$t6 = __loadI3216S((($l1 + 1218096) & 0xFFFFFFFF));
__storeF64($l0, ((float)($t6 >= 0x80000000 ? $t6 - 0x100000000 : $t6)) * (0.5));
}
}
