<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1940 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l9 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
$t0 = $l5 & 1;
if ($t0) { break 1; }
$t1 = (($l3 & 255) === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l2 + 40);
$l10 = $t2;
$t3 = ($l10 === 0);
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 264);
$t5 = !__ltu64($l4, $t4);
if ($t5) { break 2; }
$l11 = 0.0;
do {
$t6 = __loadI32($l0 + 256);
$l5 = ($t6 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t7 = __loadI328U($l5 + 1360);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
$l11 = 0.0;
$t9 = __loadF64($l5 + 1344);
$l12 = $t9;
$t10 = ($l12 < (0.0));
if ($t10) { break 1; }
$t11 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l12))[1]) & 9223372036854775807));
if ($t11) { break 1; }
$l11 = (($l12 > (0.0))) ? $l12 : (0.0);
} while (false);
do {
$t12 = __loadI328U($l5 + 1432);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$t14 = __loadF64($l5 + 1416);
$t15 = F55::run($l11, $t14);
$l11 = $t15;
} while (false);
$t16 = __loadF64($l2 + 24);
$l13 = $t16;
$t17 = ($l11 <= ($l13 + (0.01)));
if ($t17) { break 1; }
$l4 = 0;
$l14 = 0;
F138::run(($l9 + 56) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 2620178107);
$t18 = __loadI64($l9 + 72);
$l15 = $t18;
$t19 = __loadI32($l9 + 56);
$l16 = $t19;
F138::run(($l9 + 32) & 0xFFFFFFFF, 0, 0, 0, 24, $l10, 0, 2620178107);
$t20 = __loadI32($l2 + 32);
$l17 = ($t20 + 24) & 0xFFFFFFFF;
$t21 = __loadI32($l9 + 32);
$l18 = $t21;
$t22 = __loadI64($l9 + 48);
$l19 = $t22;
$l3 = 0;
$l20 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l10 === $l14);
if ($t23) { break 2; }
$t24 = __loadF64($l17);
$l12 = $t24;
do {
$t25 = __ltu64($l14, $l15);
if ($t25) { break 1; }
F68::run(($l9 + 16) & 0xFFFFFFFF, $l16, $l14, $l15, 8, 2620178107);
$t26 = __loadI32($l9 + 16);
$l16 = $t26;
$t27 = __loadI64($l9 + 24);
$l15 = $t27;
} while (false);
__storeF64((($l16 + $l4) & 0xFFFFFFFF), $l12);
do {
do {
$t28 = __ltu64($l14, $l7);
if ($t28) { break 1; }
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
break 2;
} while (false);
$l5 = ($l6 + $l3) & 0xFFFFFFFF;
$t29 = __loadI32((($l5 + 18) & 0xFFFFFFFF));
__storeI32($l9 + 104, $t29);
$t30 = __loadI3216U((($l5 + 22) & 0xFFFFFFFF));
__storeI3216($l9 + 108, $t30);
$t31 = __loadI64($l5);
$l24 = $t31;
$t32 = __loadI328U((($l5 + 17) & 0xFFFFFFFF));
$l22 = $t32;
$t33 = __loadI328U((($l5 + 16) & 0xFFFFFFFF));
$l23 = $t33;
$t34 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l21 = $t34;
} while (false);
$l25 = (($l22 ^ 4294967295) & 1);
do {
$t35 = __ltu64($l14, $l19);
if ($t35) { break 1; }
F68::run($l9, $l18, $l14, $l19, 24, 2620178107);
$t36 = __loadI32($l9);
$l18 = $t36;
$t37 = __loadI64($l9 + 8);
$l19 = $t37;
} while (false);
$l20 = __add64($l20, $l25);
$l5 = ($l18 + $l3) & 0xFFFFFFFF;
__storeI64($l5, $l24);
__storeI328((($l5 + 17) & 0xFFFFFFFF), $l22);
__storeI328((($l5 + 16) & 0xFFFFFFFF), $l23);
__storeI64((($l5 + 8) & 0xFFFFFFFF), $l21);
$t38 = __loadI32($l9 + 104);
__storeI32((($l5 + 18) & 0xFFFFFFFF), $t38);
$t39 = __loadI3216U($l9 + 108);
__storeI3216((($l5 + 22) & 0xFFFFFFFF), $t39);
$l14 = __add64($l14, 1);
$l17 = ($l17 + 104) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t40 = $l11 - $l13;
$l11 = $l11 - ((__ltu64(1, $l20)) ? ($l8 * (__u64tof((__add64($l20, -1))))) : (0.0));
F956::run(($l9 + 80) & 0xFFFFFFFF, $l16, $l10, $l18, $l10, $t40, 1, (($l11 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l11))[1]) & 9223372036854775807))) ? (0.0) : $l11) : (0.0));
do {
$t41 = ($l19 === 0);
if ($t41) { break 1; }
F70::run($l18);
} while (false);
do {
$t42 = ($l15 === 0);
if ($t42) { break 1; }
F70::run($l16);
} while (false);
$t43 = __loadI32($l9 + 80);
$l5 = $t43;
$t44 = __loadI64($l9 + 88);
$l14 = $t44;
$t45 = F957::run($l0, $l1, $l2, (($l14 === 0)) ? 437376 : $l5, $l14, 0);
$t46 = __loadI64($l9 + 96);
$t47 = ($t46 === 0);
if ($t47) { break 1; }
F70::run($l5);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 112) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1310089053, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
