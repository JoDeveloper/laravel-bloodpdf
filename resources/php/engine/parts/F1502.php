<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1502 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1874::run(($l3 + 168) & 0xFFFFFFFF, $l1, $l2);
$l4 = 0;
do {
$t0 = __loadI328U($l3 + 168);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadF64($l3 + 184);
$l5 = $t2;
$t3 = __loadF64($l3 + 176);
$l6 = $t3;
$l7 = ($l1 + 1360) & 0xFFFFFFFF;
F544::run(($l3 + 64) & 0xFFFFFFFF, $l7, $l2);
$l8 = 0.0;
$l2 = 0;
$t4 = __loadI64($l3 + 64);
$l9 = $t4;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = (($l9 & 255) !== 1);
if ($t5) { break 3; }
$t6 = ($l2 > 63);
if ($t6) { break 3; }
do {
$l9 = __shru64($l9, 32);
$t7 = __loadI64($l1 + 1512);
$t8 = !__ltu64($l9, $t7);
if ($t8) { break 1; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
do {
$t9 = __loadI32($l1 + 1504);
$l4 = ($l9 & 0xFFFFFFFF);
$t10 = __loadI328U((($t9 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 26);
$t11 = ($t10 === 1);
if ($t11) { break 1; }
F544::run(($l3 + 48) & 0xFFFFFFFF, $l7, $l4);
$t12 = __loadI64($l3 + 48);
$l9 = $t12;
continue 3;
} while (false);
F189::run(($l3 + 24) & 0xFFFFFFFF, $l7, $l4);
$t13 = __loadI64($l3 + 40);
$l10 = $t13;
__storeI64($l3 + 160, $l10);
$t14 = __loadI64($l3 + 32);
$l11 = $t14;
__storeI64($l3 + 152, $l11);
$t15 = __loadI32($l3 + 28);
__storeI32($l3 + 148, $t15);
$t16 = __loadI32($l3 + 24);
$l12 = $t16;
__storeI32($l3 + 144, $l12);
do {
$l13 = (int)(($l10 < -6917529027641081856));
$l14 = (int)(((($l13) ? ((__shru64($l10, 56)) & 31) : $l11) !== 4));
$t17 = $l14;
if ($t17) { break 1; }
$t18 = __loadI32((($l13) ? (($l3 + 144) & 0xFFFFFFFF) : $l12));
$t19 = ($t18 !== 1819112552);
if ($t19) { break 1; }
$t20 = ($l10 < 1);
if ($t20) { break 5; }
F61::run(($l3 + 144) & 0xFFFFFFFF);
break 5;
} while (false);
$l15 = 0;
do {
$t21 = __loadI64($l1 + 1344);
$t22 = !__ltu64($l9, $t21);
if ($t22) { break 1; }
$t23 = __loadI32($l1 + 1336);
$t24 = __loadI32((($t23 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t24;
} while (false);
$t25 = __loadI64($l1 + 264);
$t26 = !__ltu64($l15, $t25);
if ($t26) { break 3; }
do {
$t27 = __loadI32($l1 + 256);
$l15 = ($t27 + (__mul32($l15, 2936))) & 0xFFFFFFFF;
$t28 = __loadI328U((($l15 + 1336) & 0xFFFFFFFF));
$t29 = ($t28 === 0);
if ($t29) { break 1; }
$l4 = 0;
$t30 = ($l10 < 1);
if ($t30) { break 6; }
F61::run(($l3 + 144) & 0xFFFFFFFF);
break 6;
} while (false);
F149::run(($l3 + 112) & 0xFFFFFFFF, $l15);
F148::run(($l3 + 80) & 0xFFFFFFFF, $l15, $l6);
$l16 = 0.0;
$l17 = 0.0;
do {
$t31 = __loadI328U((($l15 + 1552) & 0xFFFFFFFF));
$t32 = ($t31 === 0);
if ($t32) { break 1; }
$t33 = F934::run(($l15 + 1536) & 0xFFFFFFFF, $l6);
$l17 = $t33;
} while (false);
do {
$t34 = __loadI328U((($l15 + 1504) & 0xFFFFFFFF));
$t35 = ($t34 === 0);
if ($t35) { break 1; }
$t36 = F934::run(($l15 + 1488) & 0xFFFFFFFF, $l6);
$l16 = $t36;
} while (false);
$t37 = __loadF64($l3 + 136);
$t38 = __loadF64($l3 + 120);
$t39 = __loadF64($l3 + 104);
$t40 = __loadF64($l3 + 88);
$l8 = ((($l8 + $t37) + $t38) + $t39) + $t40;
$l15 = 0;
do {
$t41 = $l14;
if ($t41) { break 1; }
$t42 = __loadI32((($l13) ? (($l3 + 144) & 0xFFFFFFFF) : $l12));
$l15 = (int)(($t42 === 2036625250));
} while (false);
$l8 = $l17 + $l8;
do {
$t43 = ($l10 < 1);
if ($t43) { break 1; }
F61::run(($l3 + 144) & 0xFFFFFFFF);
} while (false);
$l8 = $l16 + $l8;
$t44 = $l15;
if ($t44) { break 4; }
F544::run(($l3 + 8) & 0xFFFFFFFF, $l7, $l4);
$t45 = __loadI64($l3 + 8);
$l9 = $t45;
continue 2;
} while (false);
break;
}
F41::run(2046134473, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2046134473, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = 1.0;
do {
$l6 = $l6 - $l8;
$t46 = ($l6 < (1.0));
if ($t46) { break 1; }
$l9 = \unpack('q', \pack('e', $l6))[1];
$t47 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t47) { break 1; }
$l16 = (($l6 > (1.0))) ? $l6 : (\unpack('e', \pack('q', ($l9 & 4607182418800017408)))[1]);
} while (false);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l16);
$l4 = 1;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 192) & 0xFFFFFFFF;
}
}
