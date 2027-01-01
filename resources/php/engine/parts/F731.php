<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F731 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
do {
do {
do {
do {
$t0 = __loadI64($l2 + 136);
$l4 = $t0;
$t1 = __loadI32($l0 + 88);
$l5 = $t1;
$t2 = !__ltu64($l5, $l4);
if ($t2) { break 1; }
$l6 = 0.0;
do {
do {
$t3 = __loadI328U($l0 + 102);
$t4 = $t3;
if ($t4) { break 1; }
$t5 = __loadI64($l1 + 264);
$l7 = $t5;
$t6 = __loadI32($l0 + 84);
$l8 = $t6;
$t7 = !__ltu64($l8, $l7);
if ($t7) { break 4; }
$t8 = __loadI32($l2 + 128);
$l9 = $t8;
$l5 = ($l9 + (__mul32($l5, 96))) & 0xFFFFFFFF;
$t9 = __loadF64($l5 + 80);
$l10 = $t9;
$t10 = __loadF64($l5 + 48);
$l11 = $t10;
$t11 = __loadI32($l1 + 256);
$l12 = $t11;
$t12 = F566::run(($l12 + (__mul32($l8, 3128))) & 0xFFFFFFFF);
$t13 = $t12 & 1;
if ($t13) { break 1; }
$t14 = ($l3 > 255);
if ($t14) { break 1; }
$t15 = (($l11 + $l10) > (0.0));
if ($t15) { break 1; }
$t16 = __loadI64($l0 + 40);
$l13 = $t16;
$l14 = 0;
$l15 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ((__mul32((($l15 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = $l15;
$t17 = ($l13 === $l17);
if ($t17) { break 2; }
$t18 = __loadI32($l0 + 32);
$t19 = __loadI32((($t18 + $l5) & 0xFFFFFFFF));
$l8 = $t19;
$t20 = !__ltu64($l8, $l7);
if ($t20) { break 8; }
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$l15 = __add64($l17, 1);
$t21 = F730::run($l8, $l1);
$t22 = $t21 & 1;
if ($t22) { continue 1; }
break;
}
$t23 = __loadI328U((((($l12 + (__mul32($l8, 3128))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF));
$l5 = $t23;
$l16 = ($l5) ? $l16 : $l17;
$l14 = ($l5) ? $l14 : 1;
continue 2;
} while (false);
break;
}
$l6 = 0.0;
$t24 = (($l14 & 255) === 0);
if ($t24) { break 1; }
$t25 = !__ltu64($l16, $l13);
if ($t25) { break 2; }
$t26 = __loadI32($l0 + 32);
$l5 = ($t26 + (__mul32((($l16 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t27 = __loadI328U($l5 + 102);
$t28 = ($t27 === 3);
if ($t28) { break 1; }
$t29 = __loadI32($l5 + 88);
$l8 = $t29;
$t30 = !__ltu64($l8, $l4);
if ($t30) { break 6; }
$t31 = __loadF64($l0 + 8);
$t32 = __loadF64($l0 + 24);
$t33 = __loadF64($l5 + 8);
$t34 = __loadF64($l5 + 24);
$t35 = __loadF64((((($l9 + (__mul32($l8, 96))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$t36 = F157::run((($t31 + $t32) - $t33) - $t34, $t35);
$t37 = F152::run(0.0, $t36);
$t38 = F731::run($l5, $l1, $l2, ($l3 + 1) & 0xFFFFFFFF);
$l6 = $t37 + $t38;
} while (false);
$s0 = $l6;
return $s0;
} while (false);
F48::run(1493719027, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1493719027, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1493719027, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1493719027, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1493719027, 113);
throw new \RuntimeException('wasm trap: unreachable');
}
}
