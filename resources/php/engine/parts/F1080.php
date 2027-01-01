<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1080 {
public static function run($l0, $l1, $l2) {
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
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 112) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, 0, 48);
F688::run(($l3 + 8) & 0xFFFFFFFF, $l1, 47);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1;
do {
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
$t3 = (((int)(($l6 === 0))) === 0);
if ($t3) { break 1; }
F344::run($l1, 0, $l5);
break 2;
} while (false);
F1921::run(($l3 + 112) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
if (($addr = $l3 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
if (($addr = $l3 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
do {
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
$t9 = ($l10 !== 0);
if ($t9) { break 1; }
do {
$t10 = ($l7 === 0);
if ($t10) { break 1; }
F85::run($l4);
} while (false);
do {
$t11 = ($l8 === 0);
if ($t11) { break 1; }
F85::run($l9);
} while (false);
F344::run($l1, $l6, $l5);
$l4 = 0;
break 2;
} while (false);
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t12;
F1922::run(($l3 + 80) & 0xFFFFFFFF, $l9, $l10);
do {
$t13 = ($l8 === 0);
if ($t13) { break 1; }
F85::run($l9);
} while (false);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t14;
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t15;
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t16;
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t17;
$t18 = F1923::run((($l11 === 0)) ? 1298688 : $l4, $l11);
$l8 = $t18;
do {
$t19 = ($l7 === 0);
if ($t19) { break 1; }
F85::run($l4);
} while (false);
do {
do {
do {
$t20 = ($l6 === 1);
if ($t20) { break 1; }
F1921::run(($l3 + 32) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2);
F344::run($l1, $l6, $l5);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t22;
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t23;
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t24;
do {
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t25;
$t26 = ($l11 === 0);
if ($t26) { break 1; }
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t27;
F1922::run(($l3 + 80) & 0xFFFFFFFF, $l4, $l11);
do {
$t28 = ($l6 === 0);
if ($t28) { break 1; }
F85::run($l4);
} while (false);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t29;
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t30;
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t31;
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t32;
$t33 = F1923::run((($l7 === 0)) ? 1298688 : $l1, $l7);
$l6 = $t33;
do {
$t34 = ($l5 === 0);
if ($t34) { break 1; }
F85::run($l1);
} while (false);
__storeI64($l0 + 64, $l6);
__storeI64($l0 + 56, $l8);
__storeF64($l0 + 32, $l12);
__storeF64($l0 + 24, $l13);
__storeF64($l0 + 16, $l14);
__storeF64($l0 + 8, $l15);
__storeF32($l0 + 52, __f32($l16));
__storeF32($l0 + 48, __f32($l17));
__storeF32($l0 + 44, __f32($l18));
__storeF32($l0 + 40, __f32($l19));
break 4;
} while (false);
do {
$t35 = ($l5 === 0);
if ($t35) { break 1; }
F85::run($l1);
} while (false);
$t36 = ($l6 === 0);
if ($t36) { break 2; }
F85::run($l4);
break 2;
} while (false);
F344::run($l1, 1, $l5);
} while (false);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 56, $l8);
__storeI64($l0 + 48, -4647714812233515008);
__storeI64($l0 + 40, -4647714812233515008);
__storeF64($l0 + 32, $l12);
__storeF64($l0 + 24, $l13);
__storeF64($l0 + 16, $l14);
__storeF64($l0 + 8, $l15);
} while (false);
$l4 = 1;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 160) & 0xFFFFFFFF;
}
}
