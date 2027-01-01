<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1856 {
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
$l3 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l2 + 1424);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$t2 = __loadI64($l2 + 264);
$t3 = __loadI32($l2 + 1416);
$t4 = __loadI32((($t3 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t4;
$t5 = !__ltu64($l1, $t2);
if ($t5) { break 2; }
$t6 = __loadI32($l2 + 256);
$t7 = __loadI328U((((($t6 + (__mul32($l1, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$l2 = (int)(($t7 === 20));
break 6;
} while (false);
F1857::run(($l3 + 280) & 0xFFFFFFFF, $l0, $l1, 1234072);
$t8 = __loadI328U($l3 + 280);
$t9 = $t8;
if ($t9) { break 2; }
break 3;
} while (false);
F48::run(1789992039, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = __loadI64($l3 + 304);
__storeI64($l3 + 328, $t10);
$t11 = __loadI64($l3 + 296);
__storeI64($l3 + 320, $t11);
$t12 = __loadI64($l3 + 288);
__storeI64($l3 + 312, $t12);
F65::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 312) & 0xFFFFFFFF);
$t13 = __loadI64($l3 + 96);
$l4 = $t13;
__storeI64($l3 + 216, $l4);
$t14 = __loadI64($l3 + 88);
__storeI64($l3 + 208, $t14);
$t15 = __loadI64($l3 + 80);
__storeI64($l3 + 200, $t15);
do {
$t16 = __loadI64($l3 + 328);
$t17 = ($t16 < 1);
if ($t17) { break 1; }
F64::run(($l3 + 312) & 0xFFFFFFFF);
} while (false);
F1701::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 200) & 0xFFFFFFFF);
$l2 = 0;
__storeI32($l3 + 156, 0);
$t18 = __loadI64($l3 + 72);
$l5 = $t18;
__storeI64($l3 + 168, $l5);
$t19 = __loadI64($l3 + 64);
$l6 = $t19;
__storeI64($l3 + 160, $l6);
$t20 = __loadI32($l3 + 56);
$l7 = $t20;
__storeI32($l3 + 152, $l7);
do {
$t21 = ($l4 < 1);
if ($t21) { break 1; }
F64::run(($l3 + 200) & 0xFFFFFFFF);
} while (false);
do {
$l8 = (int)(($l5 < -6917529027641081856));
$t22 = ((($l8) ? ((__shru64($l5, 56)) & 31) : $l6) !== 4);
if ($t22) { break 1; }
$t23 = __loadI32((($l8) ? (($l3 + 152) & 0xFFFFFFFF) : $l7));
$l2 = (int)(($t23 === 1701736302));
} while (false);
do {
$t24 = ($l5 < 1);
if ($t24) { break 1; }
F64::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
$t25 = $l2;
if ($t25) { break 2; }
} while (false);
F1857::run(($l3 + 224) & 0xFFFFFFFF, $l0, $l1, 1247312);
do {
$t26 = __loadI328U($l3 + 224);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$t28 = __loadI64($l3 + 248);
__storeI64($l3 + 272, $t28);
$t29 = __loadI64($l3 + 240);
__storeI64($l3 + 264, $t29);
$t30 = __loadI64($l3 + 232);
__storeI64($l3 + 256, $t30);
F1858::run(($l3 + 128) & 0xFFFFFFFF, ($l3 + 256) & 0xFFFFFFFF);
do {
$t31 = __loadI64($l3 + 272);
$t32 = ($t31 < 1);
if ($t32) { break 1; }
F64::run(($l3 + 256) & 0xFFFFFFFF);
} while (false);
$t33 = __loadI64($l3 + 144);
$l9 = $t33;
$t34 = __loadI64($l3 + 136);
$l10 = $t34;
$l5 = $l10;
$t35 = __loadI32($l3 + 128);
$l8 = $t35;
$l2 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l5 === 0);
if ($t36) { break 2; }
do {
do {
$t37 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l4 = $t37;
$t38 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l1 = (int)(($l4 < -6917529027641081856));
$t39 = ((($l1) ? ((__shru64($l4, 56)) & 31) : $t38) !== 7);
if ($t39) { break 1; }
$t40 = __loadI32($l2);
$t41 = F21::run(($l1) ? $l2 : $t40, 1050086, 7);
$t42 = $t41;
if ($t42) { break 1; }
F65::run(($l3 + 32) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t43 = __loadI64($l3 + 48);
$l6 = $t43;
__storeI64($l3 + 192, $l6);
$t44 = __loadI64($l3 + 40);
__storeI64($l3 + 184, $t44);
$t45 = __loadI64($l3 + 32);
__storeI64($l3 + 176, $t45);
F1701::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF);
__storeI32($l3 + 108, 0);
$t46 = __loadI64($l3 + 24);
$l4 = $t46;
__storeI64($l3 + 120, $l4);
$t47 = __loadI64($l3 + 16);
$l11 = $t47;
__storeI64($l3 + 112, $l11);
$t48 = __loadI32($l3 + 8);
$l0 = $t48;
__storeI32($l3 + 104, $l0);
do {
$t49 = ($l6 < 1);
if ($t49) { break 1; }
F64::run(($l3 + 176) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
$l7 = (int)(($l4 < -6917529027641081856));
$t50 = ((($l7) ? ((__shru64($l4, 56)) & 31) : $l11) !== 4);
if ($t50) { break 1; }
$t51 = __loadI32((($l7) ? (($l3 + 104) & 0xFFFFFFFF) : $l0));
$l1 = (int)(($t51 === 1701736302));
} while (false);
do {
$t52 = ($l4 < 1);
if ($t52) { break 1; }
F64::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
$t53 = $l1;
if ($t53) { break 2; }
} while (false);
$l5 = __add64($l5, -1);
$l2 = ($l2 + 48) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F326::run($l8, $l10, $l9);
break 3;
} while (false);
F326::run($l8, $l10, $l9);
} while (false);
$l2 = 0;
break 2;
} while (false);
$l2 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 336) & 0xFFFFFFFF;
return $l2;
}
}
