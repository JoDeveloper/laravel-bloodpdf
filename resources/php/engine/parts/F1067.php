<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1067 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = __loadI328U($l2 + 3);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 4376);
$t3 = __loadI32($l1 + 84);
$l6 = $t3;
$t4 = !__ltu64($l6, $t2);
if ($t4) { break 2; }
$t5 = __loadI32($l0 + 4368);
$t6 = __loadI328U((((($t5 + (__mul32($l6, 3128))) & 0xFFFFFFFF) + 3027) & 0xFFFFFFFF));
$t7 = $t6;
if ($t7) { break 1; }
do {
do {
$t8 = __loadI32($l3);
$t9 = ($l6 !== $t8);
if ($t9) { break 1; }
$t10 = __loadI32($l4);
$l0 = $t10;
break 2;
} while (false);
$l0 = ($l0 + 4112) & 0xFFFFFFFF;
F500::run(($l5 + 8) & 0xFFFFFFFF, $l0, $l6);
$t11 = __loadI32($l2);
__storeI32($l5 + 3032, $t11);
$t12 = F139::run($l0, ($l5 + 8) & 0xFFFFFFFF);
$l0 = $t12;
__storeI32($l4, $l0);
__storeI32($l3, $l6);
} while (false);
__storeI32($l1 + 84, $l0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 3136) & 0xFFFFFFFF;
return;
} while (false);
F48::run(824746089, 5);
throw new \RuntimeException('wasm trap: unreachable');
}
}
