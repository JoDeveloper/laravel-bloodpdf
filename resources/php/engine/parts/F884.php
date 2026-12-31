<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F884 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 2944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadI64($l0 + 3728);
$t1 = __loadI32($l1 + 84);
$l5 = $t1;
$t2 = !__ltu64($l5, $t0);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 3720);
$l6 = ($t3 + (__mul32($l5, 2936))) & 0xFFFFFFFF;
$t4 = __loadI328U($l6 + 2896);
$l7 = $t4;
$t5 = F883::run($l2, $l7);
$l2 = $t5;
$t6 = __loadI328U($l6 + 2897);
$l6 = $t6;
$t7 = F883::run($l3, $l6);
$l3 = $t7 & 255;
do {
do {
$l2 = $l2 & 255;
$t8 = ($l2 !== $l7);
if ($t8) { break 1; }
$t9 = ($l3 === ($l6 & 255));
if ($t9) { break 2; }
} while (false);
$l0 = ($l0 + 3464) & 0xFFFFFFFF;
F365::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l5);
__storeI328($l4 + 2905, $l3);
__storeI328($l4 + 2904, $l2);
$t10 = F168::run($l0, ($l4 + 8) & 0xFFFFFFFF);
__storeI32($l1 + 84, $t10);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 2944) & 0xFFFFFFFF;
return;
} while (false);
F41::run(537781272, 5);
throw new \RuntimeException('wasm trap: unreachable');
}
}
