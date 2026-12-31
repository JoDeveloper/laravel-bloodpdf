<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F843 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 4440);
$l4 = $t0;
$t1 = __loadI32($l1 + 88);
$l5 = $t1;
$t2 = !__ltu64($l5, $l4);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 3728);
$t4 = __loadI32($l1 + 84);
$l6 = $t4;
$t5 = !__ltu64($l6, $t3);
if ($t5) { break 2; }
$t6 = __loadI32($l0 + 4432);
$l7 = $t6;
$l5 = ($l7 + (__mul32($l5, 96))) & 0xFFFFFFFF;
$t7 = __loadF64($l5 + 48);
$t8 = __loadF64($l5 + 80);
$l8 = $t7 + $t8;
$t9 = __loadF64($l5 + 32);
$t10 = __loadF64($l5 + 64);
$l9 = $t9 + $t10;
$t11 = __loadF64($l1 + 8);
$l10 = $t11;
$l11 = $l9 + $l10;
$t12 = __loadI32($l0 + 3720);
$l12 = ($t12 + (__mul32($l6, 2936))) & 0xFFFFFFFF;
$t13 = __loadI328U($l12 + 2874);
$l6 = $t13;
do {
$t14 = __loadI64($l1 + 40);
$l13 = $t14;
$t15 = ($l13 === 0);
if ($t15) { break 1; }
$t16 = __loadI32($l1 + 32);
$l5 = $t16;
do {
$t17 = (($l6 & 255) === 1);
if ($t17) { break 1; }
$t18 = __loadI32($l5 + 88);
$l6 = $t18;
$t19 = !__ltu64($l6, $l4);
if ($t19) { break 5; }
$t20 = __loadF64($l5 + 8);
$t21 = __loadF64((($l7 + (__mul32($l6, 96))) & 0xFFFFFFFF));
$l14 = ($t20 - $t21) - $l11;
$t22 = (((int)(($l14 > (0.01)))) === 0);
if ($t22) { break 1; }
do {
$t23 = __loadI64($l1 + 48);
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 88, 0);
__storeI64($l3 + 80, $l13);
__storeI32($l3 + 72, $l5);
F353::run(($l3 + 72) & 0xFFFFFFFF, $l13, $l13, 3358143105);
$t25 = __loadI32($l3 + 72);
$l5 = $t25;
__storeI32($l1 + 32, $l5);
$t26 = __loadI64($l3 + 80);
__storeI64($l1 + 40, $t26);
$t27 = __loadI64($l3 + 88);
__storeI64($l1 + 48, $t27);
} while (false);
$l2 = ($l0 + 4728) & 0xFFFFFFFF;
$l6 = ($l0 + 4056) & 0xFFFFFFFF;
$l14 = -$l14;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l13 === 0);
if ($t28) { break 2; }
F360::run($l5, 0.0, $l14, $l6, $l2);
$l13 = __add64($l13, -1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t29 = __loadI6416U($l1 + 100);
$l13 = $t29;
$t30 = __loadI6432U($l1 + 96);
$l4 = $t30;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l13 === 0);
if ($t31) { break 2; }
F362::run($l6, $l4, 0.0, $l14);
$l13 = __add64($l13, -1);
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
$t32 = __loadI32($l0 + 4432);
$l7 = $t32;
$t33 = __loadI64($l0 + 4440);
$l4 = $t33;
$t34 = __loadI64($l1 + 40);
$l13 = $t34;
$t35 = __loadI32($l1 + 32);
$l5 = $t35;
} while (false);
$l5 = ($l5 + 88) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l13 === 0);
if ($t36) { break 2; }
$t37 = __loadI32($l5);
$l6 = $t37;
$t38 = !__ltu64($l6, $l4);
if ($t38) { break 7; }
$l0 = ($l5 + 4294967232) & 0xFFFFFFFF;
$l2 = ($l5 + 4294967216) & 0xFFFFFFFF;
$l13 = __add64($l13, -1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$t39 = __loadF64((($l7 + (__mul32($l6, 96))) & 0xFFFFFFFF) + 16);
$l14 = $t39;
$t40 = __loadF64($l2);
$t41 = __loadF64($l0);
$t42 = F55::run($l11, ((($l14 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l14))[1]) & 9223372036854775807))) ? (0.0) : $l14) : (0.0)) + ($t40 + $t41));
$l11 = $t42;
continue 1;
}
} while (false);
$t43 = __loadF64($l1 + 24);
$t44 = F54::run($t43, $l8 + ($l11 - $l10));
__storeF64($l1 + 24, $t44);
break 7;
} while (false);
$t45 = __loadI6416U($l1 + 100);
$l13 = $t45;
$t46 = ($l13 === 0);
if ($t46) { break 5; }
$l5 = ($l0 + 4056) & 0xFFFFFFFF;
$t47 = __loadI6432U($l1 + 96);
$l4 = $t47;
F844::run(($l3 + 40) & 0xFFFFFFFF, $l5, $l4);
$t48 = __loadI3216U($l3 + 70);
F845::run(($l3 + 20) & 0xFFFFFFFF, $l5, $t48);
$t49 = __loadF32($l3 + 20);
$l15 = $t49;
$t50 = __loadI3216U($l3 + 28);
$l0 = $t50;
$t51 = F159::run($l2, $l0, $l12);
$l10 = $t51;
do {
$t52 = (($l6 & 255) === 1);
if ($t52) { break 1; }
$l6 = 0;
$l16 = $l15;
$t53 = F235::run($l2, $l0, $l16);
$l14 = $t53;
$t54 = F236::run($l2, $l0, $l16);
$l16 = $t54;
do {
$t55 = ($l0 < 14);
if ($t55) { break 1; }
$t56 = __loadI64($l2 + 32);
$l6 = (int)(__ltu64(((($l0 + 4294967282) & 0xFFFFFFFF)), $t56));
} while (false);
F229::run($l3, $l6, $l10, $l14, $l16);
$t57 = __loadF64($l3 + 40);
$t58 = __loadF64($l3);
$l14 = $t57 - (($l11 + $l14) + $t58);
$t59 = (((int)(($l14 > (0.01)))) === 0);
if ($t59) { break 1; }
$l14 = -$l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = ($l13 === 0);
if ($t60) { break 2; }
F362::run($l5, $l4, 0.0, $l14);
$l13 = __add64($l13, -1);
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
$t61 = __loadF64($l1 + 24);
$t62 = F54::run($t61, $l8 + ($l9 + $l10));
__storeF64($l1 + 24, $t62);
break 6;
} while (false);
F41::run(1679071552, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1679071552, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1679071552, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1679071552, 121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t63 = __loadF64($l1 + 24);
$t64 = F54::run($t63, $l9 + $l8);
__storeF64($l1 + 24, $t64);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
