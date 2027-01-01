<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F973 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F944::run(($l5 + 32) & 0xFFFFFFFF, $l1, 44);
$t0 = __loadI64($l5 + 48);
$l6 = $t0;
$t1 = __loadI32($l5 + 32);
$l1 = $t1;
do {
do {
$t2 = __loadI64($l5 + 40);
$l7 = $t2;
$t3 = ($l7 === 3);
if ($t3) { break 1; }
F347::run($l1, $l7, $l6);
__storeI328($l0, 0);
break 2;
} while (false);
F880::run(($l5 + 8) & 0xFFFFFFFF, $l1);
$t4 = __loadI64($l5 + 24);
$l8 = $t4;
$t5 = __loadI32($l5 + 8);
$l9 = $t5;
do {
do {
$t6 = __loadI64($l5 + 16);
$l7 = $t6;
$t7 = __ltu64($l7, 2);
if ($t7) { break 1; }
$t8 = __loadI64($l9 + 16);
$l10 = $t8;
$t9 = __loadI64($l9 + 8);
$l11 = (int)(($l10 < -6917529027641081856));
$t10 = ((($l11) ? ((__shru64($l10, 56)) & 31) : $t9) !== 2);
if ($t10) { break 1; }
$t11 = __loadI32($l9);
$t12 = __loadI3216U((($l11) ? $l9 : $t11));
$t13 = ($t12 === 28265);
if ($t13) { break 2; }
} while (false);
F347::run($l9, $l7, $l8);
F347::run($l1, 3, $l6);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI64($l5 + 72, 0);
__storeI64($l5 + 64, 66);
__storeI32($l5 + 60, 0);
__storeI32($l5 + 56, 1086917);
do {
$t14 = F63::run(($l5 + 56) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF);
$l11 = $t14;
$t15 = (__s32($l11) > __s32(4294967295));
if ($t15) { break 1; }
F347::run($l9, $l7, $l8);
F347::run($l1, 3, $l6);
__storeI328($l0, 0);
break 2;
} while (false);
do {
do {
$t16 = ($l7 === 2);
if ($t16) { break 1; }
do {
do {
$t17 = ($l7 !== 4);
if ($t17) { break 1; }
$t18 = ((int)((($l11 & 2147483646) !== 2))) & ((int)((($l11 & 2147483645) !== 5)));
if ($t18) { break 1; }
$t19 = __loadI64((($l9 + 88) & 0xFFFFFFFF));
$l10 = $t19;
$t20 = __loadI64((($l9 + 80) & 0xFFFFFFFF));
$l12 = (int)(($l10 < -6917529027641081856));
$t21 = ((($l12) ? ((__shru64($l10, 56)) & 31) : $t20) !== 3);
if ($t21) { break 1; }
$l13 = ($l9 + 72) & 0xFFFFFFFF;
$t22 = __loadI32($l13);
$t23 = F21::run(($l12) ? $l13 : $t22, 1057557, 3);
$t24 = ($t23 === 0);
if ($t24) { break 2; }
} while (false);
F347::run($l9, $l7, $l8);
F347::run($l1, 3, $l6);
__storeI328($l0, 0);
break 4;
} while (false);
$t25 = F63::run(1230568, ($l9 + 48) & 0xFFFFFFFF);
$l12 = $t25;
F347::run($l9, 4, $l8);
$t26 = (__s32($l12) > __s32(4294967295));
if ($t26) { break 2; }
F347::run($l1, 3, $l6);
__storeI328($l0, 0);
break 3;
} while (false);
F347::run($l9, 2, $l8);
$l12 = 0;
} while (false);
F2132::run(($l5 + 136) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2, $l3, $l4);
do {
do {
$t27 = __loadI328U($l5 + 136);
$t28 = ($t27 !== 1);
if ($t28) { break 1; }
$t29 = __loadF64($l5 + 184);
$l14 = $t29;
F2132::run(($l5 + 80) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF, $l2, $l3, $l4);
F347::run($l1, 3, $l6);
$t30 = __loadI328U($l5 + 80);
$t31 = ($t30 === 1);
if ($t31) { break 2; }
__storeI328($l0, 0);
break 3;
} while (false);
F347::run($l1, 3, $l6);
__storeI328($l0, 0);
break 2;
} while (false);
do {
$t32 = __loadF64($l5 + 128);
$l15 = $t32;
$l1 = (int)(($l15 < (0.0)));
$l16 = (($l14 < (0.0))) ? (($l1) ? (0.5) : ((1.0) - $l15)) : $l14;
$l15 = ($l1) ? ((1.0) - $l16) : $l15;
$l14 = $l16 + $l15;
$t33 = (((int)(($l14 <= (0.0)))) === 0);
if ($t33) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
F1955::run($l0, ($l5 + 144) & 0xFFFFFFFF, ($l5 + 88) & 0xFFFFFFFF, __fdiv($l16, $l14), __fdiv($l15, $l14), (($l14 < (1.0))) ? $l14 : (1.0), $l11, $l12);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
}
}
