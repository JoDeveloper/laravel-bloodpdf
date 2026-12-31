<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1098 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = __loadI64($l2 + 264);
$t1 = __loadI32($l0 + 84);
$l6 = $t1;
$t2 = !__ltu64($l6, $t0);
if ($t2) { break 1; }
$l7 = 0;
do {
$t3 = ($l4 > 127);
if ($t3) { break 1; }
$t4 = __loadI32($l2 + 256);
$l6 = ($t4 + (__mul32($l6, 2936))) & 0xFFFFFFFF;
$t5 = F279::run($l6);
$t6 = $t5 & 1;
if ($t6) { break 1; }
$t7 = __loadI64((($l6 + 1664) & 0xFFFFFFFF));
$t8 = ($t7 !== 0);
if ($t8) { break 1; }
$t9 = __loadF64($l6 + 2584);
$t10 = ($t9 > (0.0));
if ($t10) { break 1; }
do {
$t11 = __loadF64($l0);
$l8 = $t11;
$t12 = __loadF64($l1);
$l9 = $t12;
$t13 = __loadF64($l1 + 16);
$l10 = $l9 + $t13;
$t14 = (((int)(($l8 < $l10))) === 0);
if ($t14) { break 1; }
$t15 = __loadF64($l0 + 16);
$t16 = (((int)((($l8 + $t15) > $l9))) === 0);
if ($t16) { break 1; }
$t17 = __loadF64($l0 + 8);
$l8 = $t17;
$t18 = __loadF64($l1 + 8);
$l11 = $t18;
$t19 = __loadF64($l1 + 24);
$t20 = (((int)(($l8 < ($l11 + $t19)))) === 0);
if ($t20) { break 1; }
$t21 = __loadF64($l0 + 24);
$t22 = (($l8 + $t21) > $l11);
if ($t22) { break 2; }
} while (false);
$l6 = ($l2 + 1632) & 0xFFFFFFFF;
$t23 = __loadF64($l1 + 8);
$l12 = $t23;
$t24 = __loadF64($l1 + 24);
$l13 = $l12 + $t24;
$t25 = __loadI6416U($l0 + 100);
$l14 = $t25;
$l15 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l14 === $l15);
if ($t26) { break 2; }
$t27 = __loadI6432U($l0 + 96);
F844::run(($l5 + 32) & 0xFFFFFFFF, $l6, __add64($l15, $t27));
$t28 = __loadI3216U($l5 + 62);
$l16 = $t28;
F845::run(($l5 + 12) & 0xFFFFFFFF, $l6, $l16);
$t29 = __loadF32($l5 + 12);
$l17 = $t29;
F845::run(($l5 + 12) & 0xFFFFFFFF, $l6, $l16);
$t30 = __loadI3216U($l5 + 20);
$l16 = $t30;
$l11 = $l17;
$t31 = F235::run($l3, $l16, $l11);
$l8 = $t31;
do {
$t32 = __loadF64($l5 + 32);
$l18 = $t32;
$t33 = (((int)((($l18 - $l8) < $l13))) === 0);
if ($t33) { break 1; }
$t34 = F236::run($l3, $l16, $l11);
$t35 = (((int)((($l18 - $t34) > $l12))) === 0);
if ($t35) { break 1; }
$t36 = __loadF32($l5 + 40);
$l8 = $t36;
$t37 = (((int)((($l8 - $l11) < $l10))) === 0);
if ($t37) { break 1; }
$t38 = __loadF32($l5 + 44);
$t39 = ((($l8 + $t38) + $l11) > $l9);
if ($t39) { break 4; }
} while (false);
$l15 = __add64($l15, 1);
continue 1;
}
} while (false);
$l16 = ($l4 + 1) & 0xFFFFFFFF;
$t40 = __loadI64($l0 + 40);
$l15 = __add64($t40, 1);
$l6 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l15 = __add64($l15, -1);
$t41 = (((int)(($l15 === 0))) === 0);
if ($t41) { break 1; }
$l7 = 1;
break 3;
} while (false);
$t42 = __loadI32($l0 + 32);
$l6 = ($l6 + 104) & 0xFFFFFFFF;
$t43 = F1098::run(($t42 + $l6) & 0xFFFFFFFF, $l1, $l2, $l3, $l16);
$t44 = $t43 & 1;
if ($t44) { continue 1; }
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F41::run(680515104, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
