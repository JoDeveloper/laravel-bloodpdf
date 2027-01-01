<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F593 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l9 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = ($l1 + 5832) & 0xFFFFFFFF;
F598::run(($l9 + 8) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, ($l1 + 4992) & 0xFFFFFFFF, $l10, ($l1 + 6304) & 0xFFFFFFFF);
do {
$t0 = __loadI64($l1 + 5968);
$t1 = __loadI32($l9 + 96);
$l7 = $t1;
$t2 = __ltu64($l7, $t0);
if ($t2) { break 1; }
F48::run(1118131758, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = __loadI32($l1 + 5960);
__copy($__bloodpdfEngineM, ($l9 + 112) & 0xFFFFFFFF, ($t3 + (__mul32($l7, 96))) & 0xFFFFFFFF, 96);
$t4 = __loadF64($l8 + 24);
__storeF64($l9 + 136, $t4);
$t5 = __loadF64($l8 + 8);
__storeF64($l9 + 120, $t5);
$t6 = __loadF64($l8 + 16);
__storeF64($l9 + 128, ($l6 & 1) ? $t6 : (0.0));
$t7 = __loadF64($l8);
__storeF64($l9 + 112, ($l5 & 1) ? $t7 : (0.0));
$t8 = F144::run($l10, ($l9 + 112) & 0xFFFFFFFF);
__storeI32($l9 + 96, $t8);
__copy($__bloodpdfEngineM, $l0, ($l9 + 8) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l9 + 208) & 0xFFFFFFFF;
}
}
