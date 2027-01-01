<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1834 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadI64($l1 + 264);
$t1 = __loadI32($l0 + 84);
$l5 = $t1;
$t2 = !__ltu64($l5, $t0);
if ($t2) { break 1; }
$t3 = __loadI32($l1 + 256);
$l6 = $t3;
F1502::run($l4, $l0);
$l1 = 0;
do {
$t4 = __loadI328U($l0 + 102);
$t5 = ($t4 !== 11);
if ($t5) { break 1; }
$l5 = ($l6 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t6 = __loadI328U($l5 + 3041);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = __loadI328U($l0 + 103);
$t9 = $t8 & 36;
if ($t9) { break 1; }
$t10 = __loadF64($l4 + 16);
$t11 = (((int)(($t10 > (0.0)))) === 0);
if ($t11) { break 1; }
$t12 = __loadF64($l4 + 24);
$t13 = (((int)(($t12 > (0.0)))) === 0);
if ($t13) { break 1; }
$t14 = __loadI64((($l5 + 1792) & 0xFFFFFFFF));
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
$t16 = __loadI328U($l5 + 3109);
$t17 = ($t16 === 3);
if ($t17) { break 1; }
do {
$t18 = __loadI328U((($l5 + 3036) & 0xFFFFFFFF));
$l6 = $t18;
$t19 = ($l6 > 4);
if ($t19) { break 1; }
$t20 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 22;
if ($t20) { break 2; }
} while (false);
$l1 = 2294967296;
do {
$t21 = __loadI32((($l0 + 92) & 0xFFFFFFFF));
$l0 = $t21;
$t22 = ($l0 === 4294967295);
if ($t22) { break 1; }
$t23 = !__ltu64($l0, $l3);
if ($t23) { break 1; }
$t24 = __loadI32((((($l2 + (__mul32($l0, 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l1 = $t24;
} while (false);
$t25 = F1630::run($l5, $l1);
$l1 = $t25 ^ 1;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
} while (false);
F48::run(1706607253, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
