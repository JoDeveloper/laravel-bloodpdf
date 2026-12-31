<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F984 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI64($l1 + 264);
$t1 = __loadI32($l0 + 84);
$l4 = $t1;
$t2 = !__ltu64($l4, $t0);
if ($t2) { break 1; }
$l5 = 0.0;
do {
$t3 = __loadI32($l1 + 256);
$l6 = ($t3 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t4 = __loadI64((($l6 + 2248) & 0xFFFFFFFF));
$l7 = $t4;
$t5 = __loadI64((($l6 + 2240) & 0xFFFFFFFF));
$t6 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t5) !== 0);
if ($t6) { break 1; }
$t7 = __loadI328U($l6 + 2852);
$t8 = ($t7 === 3);
if ($t8) { break 1; }
$l5 = 0.0;
do {
do {
do {
$t9 = __loadI328U($l0 + 102);
$l4 = $t9;
$t10 = ($l4 + 4294967293) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } elseif ($t10 === 2) { break 2; } elseif ($t10 === 3) { break 2; } elseif ($t10 === 4) { break 3; } elseif ($t10 === 5) { break 3; } elseif ($t10 === 6) { break 3; } elseif ($t10 === 7) { break 3; } else { break 2; }
} while (false);
$t11 = __loadI32($l1 + 2808);
$t12 = __loadI64($l1 + 2816);
$l7 = $t12;
F175::run($l3, $l0, ($l1 + 1880) & 0xFFFFFFFF, (($l7 === 0)) ? 437376 : $t11, $l7);
$t13 = __loadF64($l3);
$t14 = __loadF64($l3 + 16);
$l5 = $t13 + $t14;
break 2;
} while (false);
$t15 = __loadF64($l0);
$t16 = __loadF64($l0 + 16);
$l5 = $t15 + $t16;
} while (false);
do {
$t17 = ($l2 > 127);
if ($t17) { break 1; }
$t18 = __loadI328U($l6 + 2854);
$t19 = $t18;
if ($t19) { break 1; }
do {
do {
$t20 = ($l4 === 11);
if ($t20) { break 1; }
$t21 = $l4;
if ($t21) { break 2; }
} while (false);
$l4 = ($l1 + 1632) & 0xFFFFFFFF;
$t22 = __loadI6416U($l0 + 100);
$l8 = $t22;
$t23 = __loadI6432U($l0 + 96);
$l7 = $t23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l8 === 0);
if ($t24) { break 2; }
$t25 = F990::run($l4, $l7);
$l9 = $t25;
$t26 = F176::run($l4, $l7);
$l10 = $t26;
$l8 = __add64($l8, -1);
$l7 = __add64($l7, 1);
$t27 = F55::run($l5, $l9 + $l10);
$l5 = $t27;
continue 1;
}
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t28 = __loadI64($l0 + 40);
$l7 = $t28;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l7 === 0);
if ($t29) { break 2; }
$l7 = __add64($l7, -1);
$t30 = __loadI32($l0 + 32);
$t31 = F984::run(($t30 + $l4) & 0xFFFFFFFF, $l1, $l2);
$t32 = F55::run($l5, $t31);
$l5 = $t32;
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t33 = F279::run($l6);
$t34 = (($t33 & 1) === 0);
if ($t34) { break 1; }
$t35 = __loadF64($l0 + 16);
$l10 = $t35;
$t36 = (((int)(($l10 > (0.0)))) === 0);
if ($t36) { break 1; }
F991::run($l3, $l6, $l0);
$t37 = __loadF64($l3 + 32);
$l9 = $t37;
$t38 = __loadF64($l0);
$l11 = $t38;
$t39 = __loadF64($l3);
$l12 = $t39;
$l13 = $l11 * $l12;
$t40 = __loadF64($l0 + 8);
$l14 = $t40;
$t41 = __loadF64($l3 + 16);
$l15 = $t41;
$l16 = $l14 * $l15;
$t42 = F55::run($l10 + $l11, $l5);
$l5 = $t42 * $l12;
$t43 = F55::run($l9 + ($l13 + $l16), $l9 + ($l5 + $l16));
$t44 = __loadF64($l0 + 24);
$l10 = ($l14 + $t44) * $l15;
$t45 = F55::run($l9 + ($l13 + $l10), $l9 + ($l5 + $l10));
$t46 = F55::run($t43, $t45);
$l5 = $t46;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
} while (false);
F41::run(11045740, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
