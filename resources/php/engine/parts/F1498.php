<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1498 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l13 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$l14 = 0;
do {
$t0 = __loadI64($l1 + 1344);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1336);
$t3 = __loadI32((($t2 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t3;
} while (false);
do {
do {
do {
do {
do {
do {
$t4 = __loadI64($l1 + 264);
$t5 = !__ltu64($l14, $t4);
if ($t5) { break 1; }
do {
do {
$t6 = __loadI32($l1 + 256);
$l14 = ($t6 + (__mul32($l14, 2936))) & 0xFFFFFFFF;
$t7 = __loadI328U((($l14 + 1480) & 0xFFFFFFFF));
$t8 = $t7;
if ($t8) { break 1; }
$l15 = 0.0;
break 2;
} while (false);
$t9 = F934::run(($l14 + 1464) & 0xFFFFFFFF, $l5);
$l15 = $t9;
} while (false);
do {
do {
$t10 = (($l7 & 1) === 0);
if ($t10) { break 1; }
$t11 = F55::run($l8, $l15);
$t12 = F54::run($l9, $l15);
$l15 = $t11 + $t12;
break 2;
} while (false);
$l15 = ($l10 & 1) ? $l15 : (0.0);
} while (false);
$t13 = __loadI328U($l14 + 2902);
$l15 = $l6 + $l15;
$t14 = F965::run($l11, $l12, $t13, $l15);
$l9 = $t14;
$l8 = $l6 + ($l9 - $l15);
do {
$t15 = F1818::run($l1, $l2, $l3);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 1; }
$l14 = ($l0 + 24) & 0xFFFFFFFF;
F966::run(($l13 + 8) & 0xFFFFFFFF, $l11, $l12, $l4, $l5, $l9, $l9 + (0.01));
do {
$t17 = __loadF64($l13 + 16);
$t18 = __loadF64($l13 + 8);
$l15 = $t18;
$l6 = $t17 - $l15;
$t19 = (((int)(($l6 > (0.001)))) === 0);
if ($t19) { break 1; }
$t20 = (((int)(($l6 < $l5))) === 0);
if ($t20) { break 1; }
F1502::run(($l13 + 56) & 0xFFFFFFFF, $l1, $l2);
$t21 = __loadI328U($l13 + 56);
$t22 = $t21;
if ($t22) { break 1; }
__storeI64($l14 + 16, 0);
__storeI64($l14 + 8, 0);
__storeI64($l14, 0);
__storeF64($l0 + 16, $l8);
__storeF64($l0, $l6);
__storeF64($l0 + 8, $l15 - $l4);
break 7;
} while (false);
__storeI64($l14 + 16, 0);
__storeI64($l14 + 8, 0);
__storeI64($l14, 0);
__storeF64($l0 + 16, $l8);
__storeI64($l0 + 8, 0);
break 5;
} while (false);
$t23 = __loadI328U((($l14 + 1552) & 0xFFFFFFFF));
$t24 = $t23;
if ($t24) { break 2; }
F197::run(($l13 + 40) & 0xFFFFFFFF, ($l14 + 1320) & 0xFFFFFFFF, $l5);
$l15 = 0.0;
$t25 = __loadI64($l13 + 40);
$t26 = ($t25 !== 1);
if ($t26) { break 3; }
$t27 = __loadI64($l13 + 48);
$l16 = $t27;
F148::run(($l13 + 112) & 0xFFFFFFFF, $l14, $l5);
F149::run(($l13 + 80) & 0xFFFFFFFF, $l14);
$l15 = 0.0;
$t28 = __loadI328U((($l14 + 2853) & 0xFFFFFFFF));
$t29 = __loadF64($l13 + 120);
$l6 = $t29;
$t30 = __loadF64($l13 + 136);
$l17 = $t30;
$t31 = __loadF64($l13 + 88);
$l18 = $t31;
$t32 = __loadF64($l13 + 104);
$l19 = $t32;
$t33 = F151::run($t28, \unpack('e', \pack('q', $l16))[1], $l6, $l17, $l18, $l19);
$t34 = F945::run($l14, $t33, $l5, $l6, $l17, $l18, $l19);
$l6 = $l5 - (((($t34 + $l17) + $l6) + $l19) + $l18);
$l6 = (($l6 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l6))[1]) & 9223372036854775807))) ? (0.0) : $l6) : (0.0);
do {
$t35 = __loadI328U((($l14 + 1504) & 0xFFFFFFFF));
$t36 = $t35;
if ($t36) { break 1; }
$l15 = $l6 * (0.5);
break 4;
} while (false);
$t37 = F934::run(($l14 + 1488) & 0xFFFFFFFF, $l5);
$l6 = $l6 - $t37;
$t38 = ($l6 < (0.0));
if ($t38) { break 3; }
$t39 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l6))[1]) & 9223372036854775807));
if ($t39) { break 3; }
$l15 = (($l6 > (0.0))) ? $l6 : (0.0);
break 3;
} while (false);
F41::run(132072412, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = F934::run(($l14 + 1536) & 0xFFFFFFFF, $l5);
$l15 = $t40;
} while (false);
$l11 = ($l11 + 24) & 0xFFFFFFFF;
$l6 = $l9 + (0.1);
$l17 = $l4 + $l15;
$l2 = 0;
$l16 = 0;
$l20 = 0;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l11 + (__mul32((($l16 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l14;
$t41 = ($l12 === $l16);
if ($t41) { break 2; }
$l14 = ($l1 + 40) & 0xFFFFFFFF;
$l16 = __add64($l16, 1);
$t42 = __loadF64((($l1 + 4294967280) & 0xFFFFFFFF));
$l15 = $t42;
$t43 = __loadF64($l1);
$l4 = $t43;
$t44 = (((int)((($l15 + $l4) > $l6))) === 0);
if ($t44) { continue 1; }
break;
}
$l1 = ($l1 + 4294967272) & 0xFFFFFFFF;
$t45 = __loadF64($l1);
$l18 = $t45;
$t46 = __loadI328U($l1 + 32);
$l14 = $t46;
$t47 = __loadF64($l1 + 16);
$l19 = $t47;
do {
$t48 = __ltu64($l20, $l21);
if ($t48) { break 1; }
$t49 = ($l20 === -1);
if ($t49) { break 6; }
F68::run(($l13 + 24) & 0xFFFFFFFF, $l2, $l20, $l21, 40, 264144825);
$t50 = __loadI32($l13 + 24);
$l2 = $t50;
$t51 = __loadI64($l13 + 32);
$l21 = $t51;
} while (false);
$l1 = ($l2 + (__mul32((($l20 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI328($l1 + 32, $l14);
__storeF64($l1 + 24, $l4);
__storeF64($l1 + 16, $l19);
__storeF64($l1 + 8, $l15 - $l9);
__storeF64($l1, $l18 - $l17);
$l20 = __add64($l20, 1);
continue 2;
} while (false);
break;
}
__storeI64($l0 + 40, $l21);
__storeI64($l0 + 32, $l20);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l2);
__storeF64($l0 + 16, $l8);
__storeI64($l0 + 8, 0);
} while (false);
__storeF64($l0, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l13 + 144) & 0xFFFFFFFF;
return;
} while (false);
F44::run(132072412, 193);
throw new \RuntimeException('wasm trap: unreachable');
}
}
