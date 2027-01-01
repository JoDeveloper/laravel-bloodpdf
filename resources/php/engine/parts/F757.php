<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F757 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadI64($l0 + 4376);
$t1 = __loadI32($l1 + 84);
$l5 = $t1;
$t2 = !__ltu64($l5, $t0);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 4368);
$l6 = ($t3 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t4 = __loadI328U($l6 + 3082);
$l7 = $t4;
$t5 = F756::run($l2, $l7);
$l2 = $t5;
$t6 = __loadI328U($l6 + 3083);
$l6 = $t6;
$t7 = F756::run($l3, $l6);
$l3 = $t7 & 255;
do {
do {
$l2 = $l2 & 255;
$t8 = ($l2 !== $l7);
if ($t8) { break 1; }
$t9 = ($l3 === ($l6 & 255));
if ($t9) { break 2; }
} while (false);
$l0 = ($l0 + 4112) & 0xFFFFFFFF;
F500::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l5);
__storeI328($l4 + 3091, $l3);
__storeI328($l4 + 3090, $l2);
$t10 = F139::run($l0, ($l4 + 8) & 0xFFFFFFFF);
__storeI32($l1 + 84, $t10);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 3136) & 0xFFFFFFFF;
return;
} while (false);
F48::run(537781272, 5);
throw new \RuntimeException('wasm trap: unreachable');
}
}
