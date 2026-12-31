<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1196 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
$t0 = __loadI64($l2 + 16);
$l5 = $t0;
$t1 = __loadI64($l2 + 8);
$t2 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
do {
do {
do {
$l6 = ($l1 + 2056) & 0xFFFFFFFF;
$t3 = F492::run($l6, $l2);
$l5 = $t3;
$t4 = (($l5 & 255) !== 1);
if ($t4) { break 1; }
$l7 = ((__shru64($l5, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
F1321::run(($l3 + 48) & 0xFFFFFFFF, $l1, $l2, 0);
$t5 = __loadI328U($l3 + 48);
$t6 = ($t5 === 0);
if ($t6) { break 2; }
do {
do {
do {
$t7 = __loadI328U($l3 + 56);
$t8 = $t7;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 2; } else { break 1; }
} while (false);
F714::run(($l3 + 56) & 0xFFFFFFFF);
break 4;
} while (false);
$l4 = 1;
__storeI328($l0 + 8, 1);
$t9 = __loadI64($l3 + 64);
__storeI64($l0 + 16, $t9);
$t10 = __loadI64($l3 + 72);
__storeI64($l0 + 24, $t10);
$t11 = __loadI64($l3 + 80);
__storeI64($l0 + 32, $t11);
break 4;
} while (false);
$t12 = __loadI32($l3 + 136);
$l7 = $t12;
$t13 = __loadI64($l2 + 16);
$l5 = $t13;
__storeI64($l3 + 40, $l5);
$t14 = __loadI64($l2 + 8);
__storeI64($l3 + 32, $t14);
$t15 = __loadI64($l2);
__storeI64($l3 + 24, $t15);
do {
do {
$t16 = ($l5 > 0);
if ($t16) { break 1; }
$t17 = ($l5 !== -5764607523034234880);
if ($t17) { break 2; }
} while (false);
F179::run(($l3 + 24) & 0xFFFFFFFF);
$t18 = __loadI64($l3 + 40);
$l5 = $t18;
} while (false);
$t19 = __loadI32($l3 + 24);
$t20 = __loadI32($l3 + 28);
$t21 = __loadI64($l3 + 32);
F403::run($l6, $t19, $t20, $t21, $l5, $l7);
$t22 = __loadI32($l1 + 2856);
$l2 = $t22;
do {
$t23 = __loadI64($l1 + 2864);
$l5 = $t23;
$t24 = __loadI64($l1 + 2872);
$l8 = $t24;
$t25 = __ltu64($l5, $l8);
if ($t25) { break 1; }
F180::run(($l3 + 8) & 0xFFFFFFFF, $l2, $l5, $l8, 96, 1324492287);
$t26 = __loadI32($l3 + 8);
$l2 = $t26;
$t27 = __loadI64($l3 + 16);
$l8 = $t27;
__storeI64($l1 + 2856, 0);
__storeI64($l1 + 2872, $l8);
__storeI32($l1 + 2856, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l5 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l2, ($l3 + 64) & 0xFFFFFFFF, 72);
__storeI32($l2 + 72, $l7);
__storeI64($l1 + 2864, __add64($l5, 1));
$t28 = __loadI64($l3 + 140);
__storeI64($l2 + 76, $t28);
$t29 = __loadI64($l3 + 148);
__storeI64($l2 + 84, $t29);
$t30 = __loadI32($l3 + 156);
__storeI32($l2 + 92, $t30);
} while (false);
do {
$l8 = $l7;
$l5 = __add64($l8, -1);
$t31 = __ltu64($l8, $l5);
if ($t31) { break 1; }
$t32 = __loadI64($l1 + 2864);
$t33 = !__ltu64($l5, $t32);
if ($t33) { break 3; }
__storeI32($l0 + 32, $l7);
__storeI328($l0 + 8, 0);
$t34 = __loadI32($l1 + 2856);
$l2 = ($t34 + (__mul32((($l5 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF;
$t35 = __loadI32($l2 + 80);
__storeF64($l0 + 24, (float)$t35);
$t36 = __loadI32($l2 + 76);
__storeF64($l0 + 16, (float)$t36);
$l4 = 1;
break 3;
} while (false);
F38::run(662246143, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 160) & 0xFFFFFFFF;
}
}
