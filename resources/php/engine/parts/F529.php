<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F529 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l3 < 32);
if ($t0) { break 1; }
$l5 = -1.0E+18;
$l6 = 1.0E+18;
break 2;
} while (false);
do {
$t1 = __loadI328U($l1 + 102);
$l7 = $t1;
$t2 = ($l7 !== 3);
if ($t2) { break 1; }
$t3 = __loadI32($l2 + 3080);
$t4 = __loadI64($l2 + 3088);
$l8 = $t4;
F413::run(($l4 + 16) & 0xFFFFFFFF, $l1, ($l2 + 2000) & 0xFFFFFFFF, (($l8 === 0)) ? 1298368 : $t3, $l8);
$t5 = __loadF64($l4 + 16);
$l6 = $t5;
$t6 = __loadF64($l4 + 32);
$l5 = $l6 + $t6;
break 2;
} while (false);
do {
do {
$t7 = __loadI64($l2 + 2136);
$t8 = __loadI32($l1 + 88);
$l9 = $t8;
$t9 = !__ltu64($l9, $t7);
if ($t9) { break 1; }
$l6 = 1.0E+18;
$l5 = -1.0E+18;
do {
$t10 = ($l3 === 0);
if ($t10) { break 1; }
$t11 = __loadI32($l2 + 2128);
$l10 = $t11;
do {
do {
$t12 = ($l7 > 13);
if ($t12) { break 1; }
$t13 = ((1 << ($l7 & 31)) & 0xFFFFFFFF) & 12352;
if ($t13) { break 2; }
} while (false);
$l7 = ($l10 + (__mul32($l9, 96))) & 0xFFFFFFFF;
$t14 = __loadF64((($l7 + 64) & 0xFFFFFFFF));
$t15 = __loadF64((($l7 + 72) & 0xFFFFFFFF));
$t16 = __loadF64((($l7 + 80) & 0xFFFFFFFF));
$t17 = __loadF64((($l7 + 88) & 0xFFFFFFFF));
$t18 = (((($t14 + $t15) + $t16) + $t17) > (0.0));
if ($t18) { break 1; }
$t19 = __loadI64($l2 + 264);
$t20 = __loadI32($l1 + 84);
$l7 = $t20;
$t21 = !__ltu64($l7, $t19);
if ($t21) { break 4; }
$t22 = __loadI32($l2 + 256);
$t23 = F496::run(($t22 + (__mul32($l7, 3128))) & 0xFFFFFFFF);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 2; }
} while (false);
$t25 = __loadF64($l1);
$l6 = $t25;
$t26 = __loadF64($l1 + 16);
$l5 = $l6 + $t26;
} while (false);
do {
$t27 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l8 = $t27;
$t28 = ($l8 !== 0);
if ($t28) { break 1; }
$l7 = ($l2 + 1752) & 0xFFFFFFFF;
$t29 = __loadI6416U($l1 + 100);
$l11 = $t29;
$t30 = __loadI6432U($l1 + 96);
$l12 = $t30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l11 === 0);
if ($t31) { break 2; }
$t32 = F519::run($l7, $l12);
$t33 = F157::run($l6, $t32);
$l6 = $t33;
$t34 = F519::run($l7, $l12);
$l13 = $t34;
$t35 = F131::run($l7, $l12);
$l14 = $t35;
$l11 = __add64($l11, -1);
$l12 = __add64($l12, 1);
$t36 = F152::run($l5, $l13 + $l14);
$l5 = $t36;
continue 1;
}
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = ($l8 === 0);
if ($t37) { break 4; }
$t38 = __loadI32($l1 + 32);
F529::run($l4, ($t38 + $l7) & 0xFFFFFFFF, $l2, $l3);
$l8 = __add64($l8, -1);
$l7 = ($l7 + 104) & 0xFFFFFFFF;
$t39 = __loadF64($l4);
$t40 = F157::run($l6, $t39);
$l6 = $t40;
$t41 = __loadF64($l4 + 8);
$t42 = F152::run($l5, $t41);
$l5 = $t42;
continue 1;
}
} while (false);
F48::run(780492486, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(780492486, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l0, $l6);
__storeF64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
