<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F772 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l14 = 0.0;
__storeI328($l12, 0);
$t0 = __loadI32($l0 + 6848);
$l12 = $t0;
__storeI32($l9, $l12);
$t1 = __loadF64($l0 + 6784);
$l14 = $t1;
__storeF64($l10, $l14);
do {
do {
do {
$t2 = __loadI64($l0 + 6336);
$t3 = !__ltu64($l12, $t2);
if ($t3) { break 1; }
__storeI64($l13, 0);
$t4 = __loadI32($l0 + 6328);
$t5 = __loadI64((((($t4 + (__mul32($l12, 920))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
__storeI64($l11, $t5);
$t6 = __loadI64($l0 + 5256);
$t7 = __loadI32($l1 + 84);
$l12 = $t7;
$t8 = !__ltu64($l12, $t6);
if ($t8) { break 2; }
do {
do {
do {
$t9 = __loadI32($l0 + 5248);
$t10 = __loadI328U((((($t9 + (__mul32($l12, 3128))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF));
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
$t12 = __loadI64($l0 + 5968);
$t13 = __loadI32($l1 + 88);
$l12 = $t13;
$t14 = !__ltu64($l12, $t12);
if ($t14) { break 6; }
$t15 = __loadI32($l0 + 5960);
$l12 = ($t15 + (__mul32($l12, 96))) & 0xFFFFFFFF;
$t16 = __loadF64($l12 + 32);
$t17 = __loadF64($l12 + 64);
$l8 = $l5 + ($t16 + ($l14 + $t17));
break 2;
} while (false);
$t18 = (((int)(($l8 > (0.0)))) === 0);
if ($t18) { break 2; }
$t19 = (((int)(($l6 > (0.0)))) === 0);
if ($t19) { break 2; }
$t20 = (($l7 & 255) === 0);
if ($t20) { break 2; }
$l8 = $l8 + $l14;
} while (false);
__storeF64($l0 + 6784, $l8);
} while (false);
do {
$t21 = (((int)(($l6 > (0.0)))) === 0);
if ($t21) { break 1; }
F760::run($l0, $l2, $l3, $l4, $l5, 0, 0);
} while (false);
return;
} while (false);
F48::run(1552042955, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1552042955, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1552042955, 34);
throw new \RuntimeException('wasm trap: unreachable');
}
}
