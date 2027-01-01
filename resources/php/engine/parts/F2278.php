<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2278 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI32(0 + 1298376);
$l4 = $t0;
$t1 = __loadI64(0 + 1296784);
$l5 = $t1;
F57::run(($l3 + 40) & 0xFFFFFFFF, (int)(($l4 === 0)), $l5);
$t2 = __loadI64(0 + 1298144);
$l6 = $t2;
__storeI64($l3 + 32, $l6);
do {
$t3 = ($l6 === 0);
if ($t3) { break 1; }
__storeI64(0 + 1298144, 0);
} while (false);
do {
do {
$t4 = (__s32($l2) < __s32(0));
if ($t4) { break 1; }
$l6 = $l2;
$t5 = !__ltu64((__add64($l1, $l6)), 4294967296);
if ($t5) { break 1; }
do {
$t6 = $l1;
if ($t6) { break 1; }
$t7 = $l2;
if ($t7) { break 3; }
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 448) & 0xFFFFFFFF, 0, 56);
F176::run(($l3 + 504) & 0xFFFFFFFF, $l0);
$l2 = 4294967295;
do {
$t8 = __loadI328U($l3 + 504);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l2 = ($l3 + 512) & 0xFFFFFFFF;
do {
$t10 = __loadI64($l3 + 808);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$t12 = __loadI32($l3 + 792);
F85::run($t12);
} while (false);
$l7 = ($l3 + 416) & 0xFFFFFFFF;
F641::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l6);
$t13 = __loadI64($l3 + 24);
$l6 = $t13;
$t14 = __loadI64($l3 + 16);
$l8 = $t14;
$t15 = __loadI32($l3 + 12);
$l9 = $t15;
$t16 = __loadI32($l3 + 8);
$l10 = $t16;
__copy($__bloodpdfEngineM, ($l3 + 136) & 0xFFFFFFFF, $l2, 280);
F2204::run(($l3 + 920) & 0xFFFFFFFF);
$l1 = 0;
__fill($__bloodpdfEngineM, ($l3 + 824) & 0xFFFFFFFF, 0, 80);
__storeI64($l3 + 912, 4194304);
__storeI64($l3 + 904, 32);
F2207::run(($l3 + 448) & 0xFFFFFFFF, $l10, $l9, $l8, $l6, ($l3 + 136) & 0xFFFFFFFF, ($l3 + 920) & 0xFFFFFFFF, ($l3 + 824) & 0xFFFFFFFF);
F339::run(($l3 + 824) & 0xFFFFFFFF);
F2218::run(($l3 + 920) & 0xFFFFFFFF);
$t17 = __loadI64($l3 + 488);
$l8 = $t17;
$t18 = __loadI64($l3 + 480);
$l11 = $t18;
$l6 = $l11;
$t19 = __loadI32($l3 + 472);
$l9 = $t19;
$l2 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l6 === 0);
if ($t20) { break 2; }
do {
do {
$t21 = F66::run($l2, 1232936);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 1; }
$l1 = $l1 | 1;
break 2;
} while (false);
do {
$t23 = F66::run($l2, 1232432);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 1; }
$l1 = $l1 | 2;
break 2;
} while (false);
do {
do {
$t25 = F66::run($l2, 1232528);
$t26 = $t25 & 1;
if ($t26) { break 1; }
$t27 = F66::run($l2, 1232912);
$t28 = (($t27 & 1) === 0);
if ($t28) { break 2; }
} while (false);
$l1 = $l1 | 4;
break 2;
} while (false);
$t29 = F66::run($l2, 1232696);
$l1 = ($t29 & 1) ? ($l1 | 4) : $l1;
} while (false);
$l6 = __add64($l6, -1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l9, $l11, $l8);
$t30 = __loadI32($l3 + 456);
$l2 = $t30;
F2210::run(($l3 + 136) & 0xFFFFFFFF);
$t31 = __loadI64($l3 + 464);
__storeI64($l7 + 16, $t31);
$t32 = __loadI64($l3 + 456);
__storeI64($l7 + 8, $t32);
$t33 = __loadI64($l3 + 448);
__storeI64($l7, $t33);
__storeI32($l3 + 440, $l1);
F181::run($l0, ($l3 + 136) & 0xFFFFFFFF);
} while (false);
do {
$t34 = __loadI32(0 + 1298376);
$t35 = ($t34 === 0);
if ($t35) { break 1; }
do {
do {
$t36 = __loadI32(0 + 1296776);
$t37 = $t36;
if ($t37) { break 1; }
__storeI64(0 + 1296784, $l5);
break 2;
} while (false);
F55::run($l5);
} while (false);
$t38 = $l4;
if ($t38) { break 1; }
F56::run();
} while (false);
F58::run(($l3 + 40) & 0xFFFFFFFF);
do {
$t39 = __loadI64(0 + 1298144);
$t40 = __loadI64($l3 + 32);
$l6 = $t40;
$t41 = ($t39 === $l6);
if ($t41) { break 1; }
__storeI64(0 + 1298144, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 1024) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
F51::run(700306636, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(700306636, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
}
}
