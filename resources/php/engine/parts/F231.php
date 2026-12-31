<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F231 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l5 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = __loadI328U($l1 + 72);
$t1 = ($t0 !== 8);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 80);
$l6 = $t2;
$t3 = $l6 & 1;
if ($t3) { break 2; }
$t4 = __loadF64($l1 + 88);
$l7 = $t4;
F232::run(($l5 + 56) & 0xFFFFFFFF, $l6, ($l0 + 1632) & 0xFFFFFFFF, ($l0 + 2808) & 0xFFFFFFFF);
$t5 = __loadI32($l5 + 144);
F233::run(($l5 + 24) & 0xFFFFFFFF, $t5, ($l0 + 1880) & 0xFFFFFFFF);
$t6 = __loadF64($l5 + 48);
$l8 = $t6;
do {
$t7 = __loadF64($l1 + 184);
$l9 = $t7;
$t8 = ($l9 > (0.0));
if ($t8) { break 1; }
$t9 = __loadF64($l1 + 176);
$l9 = $t9;
} while (false);
$l8 = $l2 + $l8;
do {
do {
do {
do {
$t10 = __loadI328U($l1 + 59);
$l6 = $t10;
$t11 = ($l6 + 4294967295) & 0xFFFFFFFF;
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 3; } elseif ($t11 === 2) { break 3; } elseif ($t11 === 3) { break 2; } else { break 3; }
} while (false);
$t12 = __loadF64($l3);
$t13 = __loadF64($l5 + 24);
$l9 = $t12 + $t13;
break 3;
} while (false);
$t14 = __loadF64($l3);
$t15 = __loadF64($l3 + 8);
$t16 = __loadF64($l5 + 80);
$t17 = __loadF64($l5 + 40);
$l9 = (($t14 + $t15) - $t16) - $t17;
break 2;
} while (false);
$t18 = __loadF64($l5 + 24);
$t19 = __loadF64($l1 + 160);
$t20 = __loadF64($l1 + 168);
$t21 = __loadF64($l1 + 192);
$t22 = __loadF64($l1 + 200);
$t23 = __loadF64($l1 + 208);
$t24 = __loadF64($l1 + 216);
$t25 = F230::run($l6, $l1, $t19, $t20, $l9, $t21, $t22, $t23, $t24);
$t26 = __loadF64($l3 + 16);
$l9 = $t18 + ($t25 + ($t26 - $l7));
} while (false);
$t27 = __loadF64($l1 + 256);
$t28 = __loadF64($l5 + 56);
$t29 = __loadF64($l1 + 264);
$t30 = __loadF64($l5 + 64);
F171::run($l0, ($l5 + 56) & 0xFFFFFFFF, ($l8 + $t27) - $t28, ($l9 + $t29) - $t30);
$t31 = __loadI32($l4);
$l0 = $t31;
do {
$t32 = __loadI64($l4 + 8);
$l10 = $t32;
$t33 = __loadI64($l4 + 16);
$l11 = $t33;
$t34 = __ltu64($l10, $l11);
if ($t34) { break 1; }
F68::run(($l5 + 8) & 0xFFFFFFFF, $l0, $l10, $l11, 104, 1808108753);
$t35 = __loadI32($l5 + 8);
$l0 = $t35;
$t36 = __loadI64($l5 + 16);
$l11 = $t36;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l11);
__storeI32($l4, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l10 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF, 104);
__storeI64($l4 + 8, __add64($l10, 1));
$t37 = __loadF64($l1 + 152);
$l2 = $l2 + $t37;
} while (false);
$__bloodpdfEngineG0 = ($l5 + 160) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
F41::run(1017479265, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
}
}
