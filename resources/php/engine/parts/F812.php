<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F812 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = ((\abs($l1)) <= (0.5));
if ($t0) { break 1; }
$t1 = ($l4 >= 32);
if ($t1) { break 1; }
$t2 = __loadI64($l2 + 264);
$t3 = __loadI32($l0 + 84);
$l6 = $t3;
$t4 = !__ltu64($l6, $t2);
if ($t4) { break 2; }
$t5 = __loadI32($l2 + 256);
$l6 = ($t5 + (__mul32($l6, 2936))) & 0xFFFFFFFF;
$t6 = __loadI328U((($l6 + 1336) & 0xFFFFFFFF));
$t7 = __loadI328U($l0 + 102);
$t8 = $t6 | $t7;
if ($t8) { break 1; }
$t9 = __loadI328U($l6 + 2852);
$t10 = (($t9 & 6) === 2);
if ($t10) { break 1; }
$t11 = __loadI328U($l6 + 2901);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = __loadF64($l0 + 16);
$l7 = $t13;
$l1 = $l1 + $l7;
$l1 = (($l1 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l1))[1]) & 9223372036854775807))) ? (0.0) : $l1) : (0.0);
__storeF64($l0 + 16, $l1);
$l1 = $l1 - $l7;
do {
$t14 = __loadI32($l0 + 92);
$l6 = $t14;
$t15 = ($l6 === 4294967295);
if ($t15) { break 1; }
$t16 = __loadI64($l3 + 8);
$l8 = $t16;
$t17 = !__ltu64($l6, $l8);
if ($t17) { break 1; }
$t18 = __loadI32($l3);
$l9 = $t18;
$l10 = ($l9 + (__mul32($l6, 672))) & 0xFFFFFFFF;
$t19 = __loadI328U($l10 + 112);
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$t21 = __loadF64($l10 + 144);
$l11 = $t21;
$t22 = __loadF64($l10 + 128);
$l12 = $t22;
$t23 = __loadF64($l10 + 120);
$l13 = $t23;
$t24 = __loadF64($l10 + 136);
$l7 = $l1 + $t24;
$l7 = (($l7 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l7))[1]) & 9223372036854775807))) ? (0.0) : $l7) : (0.0);
do {
$t25 = __loadI64($l3 + 16);
$t26 = (((int)(($t25 === 0))) === 0);
if ($t26) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 40, 0);
__storeI64($l5 + 32, $l8);
__storeI32($l5 + 24, $l9);
F255::run(($l5 + 24) & 0xFFFFFFFF, $l8, $l8, 2492784401);
$t27 = __loadI32($l5 + 24);
$l9 = $t27;
__storeI32($l3, $l9);
$t28 = __loadI64($l5 + 32);
__storeI64($l3 + 8, $t28);
$t29 = __loadI64($l5 + 40);
__storeI64($l3 + 16, $t29);
} while (false);
$l6 = ($l9 + (__mul32($l6, 672))) & 0xFFFFFFFF;
__storeF64($l6 + 144, $l11);
__storeF64($l6 + 136, $l7);
__storeF64($l6 + 128, $l12);
__storeF64($l6 + 120, $l13);
__storeI328($l6 + 112, 1);
} while (false);
$l10 = ($l4 + 1) & 0xFFFFFFFF;
$t30 = __loadI64($l0 + 40);
$l14 = $t30;
$l4 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l14 === $l8);
if ($t31) { break 2; }
$t32 = __loadI64($l0 + 40);
$l15 = $t32;
$t33 = !__ltu64($l8, $l15);
if ($t33) { break 4; }
$t34 = __loadI32($l0 + 32);
$l6 = $t34;
do {
$t35 = __loadI64($l0 + 48);
$t36 = ($t35 !== 0);
if ($t36) { break 1; }
__storeI64($l5, 0);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, $l15);
__storeI32($l5, $l6);
F353::run($l5, $l15, $l15, 2492784401);
$t37 = __loadI32($l5);
$l6 = $t37;
__storeI32($l0 + 32, $l6);
$t38 = __loadI64($l5 + 8);
__storeI64($l0 + 40, $t38);
$t39 = __loadI64($l5 + 16);
__storeI64($l0 + 48, $t39);
} while (false);
F812::run(($l6 + $l4) & 0xFFFFFFFF, $l1, $l2, $l3, $l10);
$l8 = __add64($l8, 1);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1246392200, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1246392200, 125);
throw new \RuntimeException('wasm trap: unreachable');
}
}
