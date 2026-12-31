<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F790 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l5 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = __loadI64($l0 + 136);
$t1 = __ltu64($l1, $t0);
if ($t1) { break 1; }
F41::run(1118131758, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = __loadI32($l0 + 128);
__copy($__bloodpdfEngineM, $l5, ($t2 + (__mul32($l1, 96))) & 0xFFFFFFFF, 96);
$t3 = __loadF64($l2 + 24);
__storeF64($l5 + 24, $t3);
$t4 = __loadF64($l2 + 8);
__storeF64($l5 + 8, $t4);
$t5 = __loadF64($l2 + 16);
__storeF64($l5 + 16, ($l4 & 1) ? $t5 : (0.0));
$t6 = __loadF64($l2);
__storeF64($l5, ($l3 & 1) ? $t6 : (0.0));
$t7 = F252::run($l0, $l5);
$l2 = $t7;
$__bloodpdfEngineG0 = ($l5 + 96) & 0xFFFFFFFF;
return $l2;
}
}
